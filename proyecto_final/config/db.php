<?php
$DB_HOST = 'localhost';
$DB_NAME = 'denuncias_db';
$DB_USER = 'root';
$DB_PASS = '';

$is_dev_mode = true;

try {
    // Conexión a la base de datos
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    if ($is_dev_mode) {
        die("DB connection failed: " . $e->getMessage());
    } else {
        // No mostrar errores sensibles en producción
        error_log("Fallo crítico de conexión a la DB: " . $e->getMessage());
        http_response_code(500);
        die("Error interno del servidor. Inténtalo más tarde.");
    }
}
?>
