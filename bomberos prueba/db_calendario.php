<?php
// db_calendario.php
$DB_HOST = 'localhost';
$DB_PORT = '3306';
$DB_NAME = 'bdbomberos';
$DB_USER = 'root';
$DB_PASS = '';
$CHARSET = 'utf8mb4';

$dsn = "mysql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME;charset=$CHARSET";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
    // Crear tabla si no existe
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS tareas (
            id_tarea INT AUTO_INCREMENT PRIMARY KEY,
            titulo VARCHAR(255) NOT NULL,
            descripcion TEXT,
            fecha DATE NOT NULL
        ) ENGINE=InnoDB CHARSET=utf8mb4;
    ");
} catch (PDOException $e) {
    die('❌ Error de conexión: ' . $e->getMessage());
}
?>
