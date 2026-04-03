<?php
require __DIR__ . '/db.php';
$eventTitle = 'XV Años de Abi';
$eventDateTime = '2026-06-20 17:00:00';
$eventAddress = 'salon cristal, Calle coyote, Isla Espíritu Santo entre Isla Cerralvo, Los Tabachines, 23084 La Paz, B.C.S.';
$mapsUrl = 'https://maps.app.goo.gl/2XcUxNThUvj2X8737';
$mapsEmbed = 'https://www.google.com/maps?q=' . urlencode($eventAddress) . '&output=embed';
$eventDateText = '20 de junio del 2026';
$inv = null;
if (isset($_GET['t'])) {
  $stmt = $pdo->prepare("SELECT * FROM invitados WHERE token = ?");
  $stmt->execute([$_GET['t']]);
  $inv = $stmt->fetch(PDO::FETCH_ASSOC);
}
$nombre = $inv ? $inv['nombre'] : 'Invitado';
$tokenInv = $inv ? $inv['token'] : '';
$capacidad = $inv ? (int)$inv['cantidad_invitados'] : null;
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?php echo htmlspecialchars($eventTitle); ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php if (isset($_GET['ok'])) { ?>
<div class="alert ok">Tu respuesta fue registrada. Gracias.</div>
<?php } ?>
<?php if (isset($_GET['error'])) { ?>
<div class="alert err">Ocurrió un error al registrar tu respuesta.</div>
<?php } ?>
<div class="cover">
  <div class="panel left"></div>
  <div class="panel right"></div>
  <div class="hint">Desliza hacia abajo</div>
</div>
<section class="invitation">
    <div class="hero">
      <img src="./img/1.jpg" alt="Abi">
    </div>
    <header class="header">
      <h1>Mis XV Años</h1>
      <div class="subtitle">Abi • Hola <?php echo htmlspecialchars($nombre); ?>, Te invito a celebrar</div>
    </header>
    <section class="section">
      <h2>Falta</h2>
      <div class="countdown">
        <div class="box"><div class="num" id="d">0</div><div class="lab">Días</div></div>
        <div class="box"><div class="num" id="h">0</div><div class="lab">Horas</div></div>
        <div class="box"><div class="num" id="m">0</div><div class="lab">Minutos</div></div>
        <div class="box"><div class="num" id="s">0</div><div class="lab">Segundos</div></div>
      </div>
      <div class="event-date"><?php echo htmlspecialchars($eventDateText); ?></div>
    </section>
    <section class="section">
      <h2>Código de vestimenta</h2>
      <div class="dress">Formal</div>
    </section>
    <section class="section">
      <h2>Ubicación</h2>
      <div class="location">
        <div><?php echo htmlspecialchars($eventAddress); ?></div>
        <div class="map">
          <iframe src="<?php echo htmlspecialchars($mapsEmbed); ?>" width="100%" height="280" style="border:0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <div class="cta">
          <a class="btn-map" href="<?php echo htmlspecialchars($mapsUrl); ?>" target="_blank">Cómo llegar</a>
        </div>
      </div>
    </section>
    <section class="section">
      <h2>Itinerario</h2>
      <div class="timeline-vertical">
        <div class="t-item">
          <div class="t-icon">⛪</div>
          <div class="t-content">
            <h3>Ceremonia</h3>
            <p>6:00 PM · Iglesia San José</p>
          </div>
        </div>
        <div class="t-item">
          <div class="t-icon">🥂</div>
          <div class="t-content">
            <h3>Recepción</h3>
            <p>7:30 PM · Salón Cristal</p>
          </div>
        </div>
        <div class="t-item">
          <div class="t-icon">💃</div>
          <div class="t-content">
            <h3>Vals</h3>
            <p>8:00 PM</p>
          </div>
        </div>
      </div>
    </section>
    <section class="section">
      <h2>Fotos</h2>
      <div class="photo-stack">
        <img src="img/2.png" class="photo" alt="Abi">
        <img src="img/3.png" class="photo" alt="Abi">
        <img src="img/1.jpg" class="photo" alt="Abi">
      </div>
    </section>
    <section class="section">
      <h2>Regalos</h2>
      <p>Tu presencia es el mejor regalo. Si lo deseas, puedes hacer un regalo en efectivo el día del evento.</p>
    </section>
    <section class="section">
      <h2>Confirmar asistencia</h2>
      <?php if ($tokenInv) { ?>
      <form method="post" action="rsvp.php">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($tokenInv); ?>">
        <div class="rsvp-info">¿Deseas confirmar tu asistencia <?php echo htmlspecialchars($nombre); ?>?</div>
        <?php if ($capacidad) { ?>
        <div class="rsvp-info">Tu invitación es para <?php echo htmlspecialchars($capacidad); ?> adulto(s)</div>
        <?php } ?>
        <div class="cta">
          <button type="submit" name="status" value="si" class="yes">Confirmar</button>
          <?php if ($capacidad && $capacidad > 1) { ?>
          <div class="rsvp-less">
            <input type="number" name="count" min="1" max="<?php echo htmlspecialchars($capacidad); ?>" value="1" aria-label="Cantidad a confirmar">
            <button type="submit" name="status" value="menos" class="yes">Confirmar para menos</button>
          </div>
          <?php } ?>
          <button type="submit" name="status" value="no" class="no">No puedo asistir</button>
        </div>
      </form>
      <?php } else { ?>
      <p class="muted">Este enlace no está asociado a un invitado. Solicita tu link personal.</p>
      <?php } ?>
    </section>
    <div class="footer">Gracias por ser parte de este día especial</div>
</section>
<script>
const target = new Date('<?php echo $eventDateTime; ?>').getTime();
function tick(){
  const now = Date.now();
  let delta = Math.max(0, target - now);
  const days = Math.floor(delta/86400000);
  delta -= days*86400000;
  const hours = Math.floor(delta/3600000);
  delta -= hours*3600000;
  const minutes = Math.floor(delta/60000);
  delta -= minutes*60000;
  const seconds = Math.floor(delta/1000);
  document.getElementById('d').textContent = days;
  document.getElementById('h').textContent = hours;
  document.getElementById('m').textContent = minutes;
  document.getElementById('s').textContent = seconds;
}
tick();
setInterval(tick, 1000);
const cover = document.querySelector('.cover');
const leftPanel = document.querySelector('.panel.left');
const rightPanel = document.querySelector('.panel.right');
const hint = document.querySelector('.hint');
function updatePanels() {
  const maxScroll = window.innerHeight || 1;
  let progress = window.scrollY / maxScroll;
  if (progress < 0) progress = 0;
  if (progress > 1) progress = 1;
  const move = progress * 100;
  if (leftPanel && rightPanel) {
    leftPanel.style.transform = 'translateX(' + (-move) + '%)';
    rightPanel.style.transform = 'translateX(' + move + '%)';
  }
  if (cover) {
    cover.style.pointerEvents = progress > 0.3 ? 'none' : 'auto';
  }
  if (hint) {
    const opacity = 1 - progress * 2;
    hint.style.opacity = opacity > 0 ? opacity : 0;
  }
}
updatePanels();
window.addEventListener('scroll', updatePanels);
const stack = document.querySelector('.photo-stack');
let startX = 0;
if (stack) {
  stack.addEventListener('click', () => {
    const topPhoto = stack.lastElementChild;
    topPhoto.style.transform = (topPhoto.style.transform || '') + ' translateX(120%) rotate(10deg)';
    topPhoto.style.opacity = '0';
    setTimeout(() => {
      topPhoto.style.transform = '';
      topPhoto.style.opacity = '1';
      stack.prepend(topPhoto);
    }, 600);
  });
  stack.addEventListener('touchstart', e => {
    startX = e.touches[0].clientX;
  });
  stack.addEventListener('touchend', e => {
    const endX = e.changedTouches[0].clientX;
    const diff = endX - startX;
    if (Math.abs(diff) > 50) {
      const topPhoto = stack.lastElementChild;
      const dir = diff > 0 ? 120 : -120;
      topPhoto.style.transform = (topPhoto.style.transform || '') + ' translateX(' + dir + '%) rotate(10deg)';
      topPhoto.style.opacity = '0';
      setTimeout(() => {
        topPhoto.style.transform = '';
        topPhoto.style.opacity = '1';
        stack.prepend(topPhoto);
      }, 600);
    }
  });
}
</script>
</body>
</html>
