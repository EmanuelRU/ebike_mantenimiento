<?php

class InventarioModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->asegurarColumnas();
    }

    /**
     * Asegura que la tabla contenga las columnas de soporte (sku, categoria, stock_minimo, imagen)
     * para no depender de migraciones manuales en entornos locales.
     */
    private function asegurarColumnas(): void {
        try {
            $cols = $this->pdo->query("SHOW COLUMNS FROM inventario_costos_arreglos")->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('sku', $cols)) {
                $this->pdo->exec("ALTER TABLE inventario_costos_arreglos ADD COLUMN sku VARCHAR(50) DEFAULT NULL AFTER id_repuesto");
            }
            if (!in_array('categoria', $cols)) {
                $this->pdo->exec("ALTER TABLE inventario_costos_arreglos ADD COLUMN categoria VARCHAR(50) DEFAULT 'General' AFTER nombre_rep");
            }
            if (!in_array('stock_minimo', $cols)) {
                $this->pdo->exec("ALTER TABLE inventario_costos_arreglos ADD COLUMN stock_minimo INT DEFAULT 5 AFTER cantidad_disponible");
            }
            if (!in_array('imagen', $cols)) {
                $this->pdo->exec("ALTER TABLE inventario_costos_arreglos ADD COLUMN imagen VARCHAR(500) DEFAULT NULL");
            }
        } catch (\Exception $e) {
            error_log("Aviso en asegurarColumnas (Inventario): " . $e->getMessage());
        }
    }

    /**
     * Obtiene todos los repuestos del inventario.
     */
    public function obtenerTodos(): array {
        $sql = "SELECT * FROM inventario_costos_arreglos ORDER BY id_repuesto DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Inserta un nuevo repuesto en la base de datos.
     */
    public function registrarRepuesto(array $datos): int {
        $sql = "INSERT INTO inventario_costos_arreglos 
                (sku, nombre_rep, categoria, cantidad_disponible, stock_minimo, precio_actual, costo_repuestos, proveedor, costo_mano_obra, imagen)
                VALUES (:sku, :nombre_rep, :categoria, :cantidad_disponible, :stock_minimo, :precio_actual, :costo_repuestos, :proveedor, :costo_mano_obra, :imagen)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':sku'                 => $datos['sku'],
            ':nombre_rep'          => $datos['nombre_rep'],
            ':categoria'           => $datos['categoria'] ?? 'General',
            ':cantidad_disponible' => (int)($datos['cantidad_disponible'] ?? 0),
            ':stock_minimo'        => (int)($datos['stock_minimo'] ?? 5),
            ':precio_actual'       => $datos['precio_actual'],
            ':costo_repuestos'     => $datos['costo_repuestos'] ?? 0.00,
            ':proveedor'           => $datos['proveedor'] ?? 'General',
            ':costo_mano_obra'     => $datos['costo_mano_obra'] ?? 0.00,
            ':imagen'              => $datos['imagen'] ?? null
        ]);

        return (int)$this->pdo->lastInsertId();
    }

    /**
     * Actualiza el stock incrementándolo o decrementándolo.
     */
    public function actualizarStock($identificador, int $delta): bool {
        if (is_numeric($identificador)) {
            $sql = "UPDATE inventario_costos_arreglos 
                    SET cantidad_disponible = GREATEST(0, cantidad_disponible + :delta) 
                    WHERE id_repuesto = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':delta' => $delta, ':id' => (int)$identificador]);
        } else {
            $sql = "UPDATE inventario_costos_arreglos 
                    SET cantidad_disponible = GREATEST(0, cantidad_disponible + :delta) 
                    WHERE sku = :sku";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':delta' => $delta, ':sku' => (string)$identificador]);
        }
    }
}
?>