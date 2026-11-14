<?php

class MantenimientoModel {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Registra una nueva orden con sus repuestos y hace el inicio de auditoría.
     * Retorna el id_manten generado o false si hubo un error.
     */
    public function registrarDiagnostico(array $datos, array $repuestos = []) {
        try {
            $this->pdo->beginTransaction();

            $sql = "INSERT INTO mantenimientos 
                    (diagnostico, tipo_manten, id_tecnico, costo, estado, modelo, id_bicicleta) 
                    VALUES (:diagnostico, :tipo_manten, :id_tecnico, :costo, :estado, :modelo, :id_bicicleta)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':diagnostico'  => $datos['diagnostico'],
                ':tipo_manten'  => $datos['tipo_manten'],
                ':id_tecnico'   => (int)$datos['id_tecnico'],
                ':costo'        => $datos['costo'],
                ':estado'       => $datos['estado'] ?? 'pendiente',
                ':modelo'       => $datos['modelo'] ?? 'EcoBike',
                ':id_bicicleta' => !empty($datos['id_bicicleta']) ? (int)$datos['id_bicicleta'] : null
            ]);

            $idManten = (int)$this->pdo->lastInsertId();

            // Insertar repuestos si se proporcionaron
            if (!empty($repuestos) && is_array($repuestos)) {
                $sqlRep = "INSERT INTO mantenimiento_repuestos 
                           (id_manten, id_repuesto, cantidad, precio_unitario) 
                           VALUES (:id_manten, :id_repuesto, :cantidad, :precio_unitario)
                           ON DUPLICATE KEY UPDATE cantidad = cantidad + VALUES(cantidad)";

                $stmtRep = $this->pdo->prepare($sqlRep);

                foreach ($repuestos as $item) {
                    $idRep = (int)($item['id_repuesto'] ?? $item['id'] ?? 0);
                    if ($idRep > 0) {
                        $cantidad = max(1, (int)($item['cantidad'] ?? $item['qty'] ?? 1));
                        $precio   = (float)($item['precio_unitario'] ?? $item['price'] ?? 0.00);

                        $stmtRep->execute([
                            ':id_manten'        => $idManten,
                            ':id_repuesto'      => $idRep,
                            ':cantidad'         => $cantidad,
                            ':precio_unitario'  => $precio
                        ]);
                    }
                }
            }

            // Registrar log inicial en auditoría
            $sqlLog = "INSERT INTO logs_auditoria 
                       (id_manten, estado_anterior, estado_nuevo, id_empleado, fecha_hora) 
                       VALUES (:id_manten, 'sin_estado', :estado_nuevo, :id_empleado, NOW())";
            $stmtLog = $this->pdo->prepare($sqlLog);
            $stmtLog->execute([
                ':id_manten'     => $idManten,
                ':estado_nuevo'  => $datos['estado'] ?? 'pendiente',
                ':id_empleado'   => (int)$datos['id_tecnico']
            ]);

            $this->pdo->commit();
            return $idManten;

        } catch (\Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            error_log("Error en MantenimientoModel::registrarDiagnostico: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualiza una orden de mantenimiento existente con sus repuestos.
     */
    public function actualizarDiagnostico(int $idManten, array $datos, array $repuestos = []): bool {
        try {
            $this->pdo->beginTransaction();

            $sql = "UPDATE mantenimientos SET 
                        diagnostico  = :diagnostico,
                        tipo_manten  = :tipo_manten,
                        id_tecnico   = :id_tecnico,
                        costo        = :costo,
                        modelo       = :modelo,
                        id_bicicleta = :id_bicicleta
                    WHERE id_manten  = :id_manten";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':diagnostico'  => $datos['diagnostico'],
                ':tipo_manten'  => $datos['tipo_manten'],
                ':id_tecnico'   => (int)$datos['id_tecnico'],
                ':costo'        => $datos['costo'],
                ':modelo'       => $datos['modelo'] ?? 'EcoBike',
                ':id_bicicleta' => !empty($datos['id_bicicleta']) ? (int)$datos['id_bicicleta'] : null,
                ':id_manten'    => $idManten
            ]);

            // Sincronizar repuestos: eliminar anteriores y poner los nuevos
            $delRep = $this->pdo->prepare("DELETE FROM mantenimiento_repuestos WHERE id_manten = :id_manten");
            $delRep->execute([':id_manten' => $idManten]);

            if (!empty($repuestos) && is_array($repuestos)) {
                $sqlRep = "INSERT INTO mantenimiento_repuestos 
                           (id_manten, id_repuesto, cantidad, precio_unitario) 
                           VALUES (:id_manten, :id_repuesto, :cantidad, :precio_unitario)";
                $stmtRep = $this->pdo->prepare($sqlRep);

                foreach ($repuestos as $item) {
                    $idRep = (int)($item['id_repuesto'] ?? $item['id'] ?? 0);
                    if ($idRep > 0) {
                        $cantidad = max(1, (int)($item['cantidad'] ?? $item['qty'] ?? 1));
                        $precio   = (float)($item['precio_unitario'] ?? $item['price'] ?? 0.00);

                        $stmtRep->execute([
                            ':id_manten'       => $idManten,
                            ':id_repuesto'     => $idRep,
                            ':cantidad'        => $cantidad,
                            ':precio_unitario' => $precio
                        ]);
                    }
                }
            }

            $this->pdo->commit();
            return true;

        } catch (\Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            error_log("Error en MantenimientoModel::actualizarDiagnostico: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualiza el estado de una orden y registra el evento en logs_auditoria.
     */
    public function actualizarEstado(int $id, string $estado, ?int $idUsuario = null): bool {
        try {
            // Consultar el estado anterior para la bitácora
            $stmtActual = $this->pdo->prepare("SELECT estado FROM mantenimientos WHERE id_manten = :id LIMIT 1");
            $stmtActual->execute([':id' => $id]);
            $fila = $stmtActual->fetch(PDO::FETCH_ASSOC);

            if (!$fila) {
                return false;
            }

            $estadoAnterior = $fila['estado'];

            // Si el estado es el mismo, no hay nada que hacer
            if ($estadoAnterior === $estado) {
                return true;
            }

            $this->pdo->beginTransaction();

            // Si el nuevo estado es 'listo', fijar fecha_salida
            if ($estado === 'listo') {
                $sql = "UPDATE mantenimientos SET estado = :estado, fecha_salida = NOW() WHERE id_manten = :id";
            } else {
                $sql = "UPDATE mantenimientos SET estado = :estado WHERE id_manten = :id";
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':estado' => $estado,
                ':id'     => $id
            ]);

            // Insertar log de auditoría directamente en PHP con el usuario real de la sesión.
            // (No dependemos solo del trigger, ya que el trigger usa id_tecnico de la fila,
            //  no el usuario que hizo el cambio en esta sesión.)
            $sqlLog = "INSERT INTO logs_auditoria
                           (id_manten, estado_anterior, estado_nuevo, id_empleado, fecha_hora)
                       VALUES (:id_manten, :estado_anterior, :estado_nuevo, :id_empleado, NOW())";
            $stmtLog = $this->pdo->prepare($sqlLog);
            $stmtLog->execute([
                ':id_manten'      => $id,
                ':estado_anterior' => $estadoAnterior,
                ':estado_nuevo'   => $estado,
                ':id_empleado'    => $idUsuario ?: null
            ]);

            $this->pdo->commit();
            return true;

        } catch (\Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            error_log("Error en MantenimientoModel::actualizarEstado: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtiene una orden de mantenimiento por su ID junto con sus repuestos asociados.
     */
    public function obtenerPorId(int $id): ?array {
        try {
            $sql = "SELECT 
                        m.*,
                        b.modelo AS modelo_bicicleta,
                        u.nombre AS nombre_tecnico,
                        u.apellido AS apellido_tecnico
                    FROM mantenimientos m
                    LEFT JOIN bicicletas b ON m.id_bicicleta = b.id_bicicleta
                    LEFT JOIN usuarios u ON m.id_tecnico = u.id_usuarios
                    WHERE m.id_manten = :id
                    LIMIT 1";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            $orden = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$orden) {
                return null;
            }

            // Consultar los repuestos asociados
            $sqlRep = "SELECT 
                           mr.id_manten_repuesto,
                           mr.id_repuesto,
                           mr.cantidad,
                           mr.precio_unitario,
                           mr.subtotal,
                           i.sku,
                           i.nombre_rep,
                           i.categoria
                       FROM mantenimiento_repuestos mr
                       INNER JOIN inventario_costos_arreglos i ON mr.id_repuesto = i.id_repuesto
                       WHERE mr.id_manten = :id";

            $stmtRep = $this->pdo->prepare($sqlRep);
            $stmtRep->execute([':id' => $id]);
            $orden['repuestos'] = $stmtRep->fetchAll(PDO::FETCH_ASSOC);

            return $orden;

        } catch (\Exception $e) {
            error_log("Error en MantenimientoModel::obtenerPorId: " . $e->getMessage());
            return null;
        }
    }
}
?>
