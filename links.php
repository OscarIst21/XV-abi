<?php
require __DIR__ . '/db.php';
$addedToken = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $qty = (int)($_POST['qty'] ?? 1);
  if ($name) {
    $token = crearInvitado($pdo, $name, $qty > 0 ? $qty : 1);
    header('Location: links.php?added=1&token=' . urlencode($token));
    exit;
  }
}
$stmt = $pdo->query("SELECT id,nombre,cantidad_invitados,confirmado,fecha_confirmacion,fecha_registro,token FROM invitados ORDER BY fecha_registro DESC");
$guests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Invitados</title>
<style>
body{font-family:system-ui,Segoe UI,Roboto,sans-serif;margin:20px}
h1{margin:0 0 12px}
form{display:grid;grid-template-columns:1fr 120px auto;gap:8px;margin-bottom:16px}
input,button{padding:10px;border:1px solid #ddd;border-radius:8px}
table{width:100%;border-collapse:collapse}
th,td{padding:10px;border-bottom:1px solid #eee;text-align:left;font-size:14px}
.link a{color:#0a7;text-decoration:none}
.badge{display:inline-block;padding:4px 8px;border-radius:999px;background:#eee}
.ok{background:#d1fae5}
.no{background:#fee2e2}
.pen{background:#e5e7eb}
.alert{padding:10px 12px;border-radius:8px;background:#f0fdf4;margin-bottom:12px}
</style>
</head>
<body>
<h1>Invitados</h1>
<?php if (isset($_GET['added'])) { ?>
<div class="alert">Invitado creado. Link: <a href="index.php?t=<?php echo htmlspecialchars($_GET['token']); ?>" target="_blank">index.php?t=<?php echo htmlspecialchars($_GET['token']); ?></a></div>
<?php } ?>
<form method="post">
  <input type="text" name="name" placeholder="Nombre" required>
  <input type="number" name="qty" placeholder="Cantidad" min="1" value="1">
  <button type="submit">Agregar</button>
</form>
<table>
  <thead>
    <tr>
      <th>Nombre</th>
      <th>Cantidad</th>
      <th>Link</th>
      <th>Confirmado</th>
      <th>Fecha confirmación</th>
      <th>Registro</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($guests as $g) { ?>
    <tr>
      <td><?php echo htmlspecialchars($g['nombre']); ?></td>
      <td><?php echo htmlspecialchars($g['cantidad_invitados']); ?></td>
      <td class="link"><a href="index.php?t=<?php echo htmlspecialchars($g['token']); ?>" target="_blank">index.php?t=<?php echo htmlspecialchars($g['token']); ?></a></td>
      <td>
        <?php if ($g['confirmado'] === null) { ?>
          <span class="badge pen">Pendiente</span>
        <?php } elseif ($g['confirmado']) { ?>
          <span class="badge ok">Sí</span>
        <?php } else { ?>
          <span class="badge no">No</span>
        <?php } ?>
      </td>
      <td><?php echo htmlspecialchars($g['fecha_confirmacion'] ?: ''); ?></td>
      <td><?php echo htmlspecialchars($g['fecha_registro'] ?: ''); ?></td>
    </tr>
    <?php } ?>
  </tbody>
</table>
</body>
</html>
