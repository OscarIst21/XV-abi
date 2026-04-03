<?php
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'abixv';
$pdoRoot = new PDO("mysql:host=$dbHost;charset=utf8mb4", $dbUser, $dbPass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdoRoot->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec("
CREATE TABLE IF NOT EXISTS invitados (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  cantidad_invitados INT NOT NULL DEFAULT 1,
  confirmado BOOLEAN DEFAULT NULL,
  fecha_confirmacion DATETIME NULL,
  fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  token VARCHAR(64) UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");
try {
  $pdo->exec("ALTER TABLE invitados ADD COLUMN token VARCHAR(64) UNIQUE");
} catch (PDOException $e) {
}
try {
  $pdo->exec("ALTER TABLE invitados ADD COLUMN confirmados_cantidad INT NULL");
} catch (PDOException $e) {
}
function generarTokenInvitado(PDO $pdo) {
  do {
    $token = bin2hex(random_bytes(16));
    $stmt = $pdo->prepare("SELECT id FROM invitados WHERE token = ?");
    $stmt->execute([$token]);
    $existe = $stmt->fetch(PDO::FETCH_ASSOC);
  } while ($existe);
  return $token;
}
function crearInvitado(PDO $pdo, $nombre, $cantidad = 1) {
  $token = generarTokenInvitado($pdo);
  $stmt = $pdo->prepare("INSERT INTO invitados (nombre, cantidad_invitados, token) VALUES (?, ?, ?)");
  $stmt->execute([$nombre, (int)$cantidad, $token]);
  return $token;
}
$stmt = $pdo->query("SELECT id FROM invitados WHERE token IS NULL OR token = ''");
$faltantes = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($faltantes as $fila) {
  $nuevoToken = generarTokenInvitado($pdo);
  $u = $pdo->prepare("UPDATE invitados SET token = ? WHERE id = ?");
  $u->execute([$nuevoToken, $fila['id']]);
}
