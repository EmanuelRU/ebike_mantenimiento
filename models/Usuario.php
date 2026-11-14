<?php
class Usuario {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function login(string $email, string $password) {
        $sql = "SELECT 
                    u.id_usuarios,
                    u.nombre,
                    u.apellido,
                    u.email,
                    u.password,
                    u.estado,
                    u.telefono,
                    u.id_rol,
                    r.nombre_rol
                FROM usuarios u
                INNER JOIN roles r ON u.id_rol = r.id_rol
                WHERE u.email = :email
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            if (strtolower($user['estado'] ?? '') === 'activo') {
                return $user;
            }
        }

        return false;
    }
}
?>