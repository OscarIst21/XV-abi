<?php
require __DIR__ . '/db.php';
$token = isset($_POST['token']) ? $_POST['token'] : '';
$status = isset($_POST['status']) ? $_POST['status'] : '';
$count = isset($_POST['count']) ? (int)$_POST['count'] : null;
if (!$token || !in_array($status, ['si','no','menos'])) {
  header('Location: index.php?error=1');
  exit;
}
$stmt = $pdo->prepare("SELECT id FROM invitados WHERE token = ?");
$stmt->execute([$token]);
$inv = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$inv) {
  header('Location: index.php?error=1');
  exit;
}
$confirm = 0;
$confirmados = 0;
if ($status === 'si') {
  $confirm = 1;
  $stmtCap = $pdo->prepare("SELECT cantidad_invitados FROM invitados WHERE token = ?");
  $stmtCap->execute([$token]);
  $cap = (int)$stmtCap->fetchColumn();
  $confirmados = $cap > 0 ? $cap : 1;
} elseif ($status === 'menos') {
  $stmtCap = $pdo->prepare("SELECT cantidad_invitados FROM invitados WHERE token = ?");
  $stmtCap->execute([$token]);
  $cap = (int)$stmtCap->fetchColumn();
  if ($count === null || $count < 1 || $count > $cap) {
    header('Location: index.php?t=' . urlencode($token) . '&error=1');
    exit;
  }
  $confirm = 1;
  $confirmados = $count;
} else {
  $confirm = 0;
  $confirmados = 0;
}
$stmt = $pdo->prepare("UPDATE invitados SET confirmado = ?, confirmados_cantidad = ?, fecha_confirmacion = NOW() WHERE token = ?");
$stmt->execute([$confirm, $confirmados, $token]);
header('Location: index.php?t=' . urlencode($token) . '&ok=1');
exit;
