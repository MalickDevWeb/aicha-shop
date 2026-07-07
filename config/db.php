<?php

$host = getenv('DB_HOST') ?: 'localhost';
$port = getenv('DB_PORT') ?: '3306';
$dbname = getenv('DB_NAME') ?: 'aishastore_db';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';
$socket = getenv('DB_SOCKET') ?: '';

if ($socket) {
    $dsn = "mysql:unix_socket={$socket};dbname={$dbname};charset=utf8mb4";
} else {
    if ($host === 'localhost') {
        $host = '127.0.0.1';
    }
    $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
}

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    $message = $e->getMessage();
    if (strpos($message, 'Connection refused') !== false) {
        $message .= ' - Vérifiez que MySQL est bien démarré et que les paramètres DB_HOST/DB_PORT ou DB_SOCKET sont corrects.';
    }
    if (strpos($message, 'No such file or directory') !== false || strpos($message, 'Aucun fichier ou répertoire de ce type') !== false) {
        $message .= ' - Le socket MySQL est introuvable. Essayez DB_HOST=127.0.0.1 et DB_PORT=3306 ou définissez DB_SOCKET avec le chemin du socket.';
    }
    die("Erreur de connexion : " . $message);
}
?>