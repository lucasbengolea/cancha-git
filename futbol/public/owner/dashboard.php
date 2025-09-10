<?php
require_once __DIR__.'/../../src/config/db.php'; require_once __DIR__.'/../../src/lib/auth.php';
use function App\Lib\owner_required; owner_required();
$pdo=App\Config\DB::pdo(); $owner_id=$_SESSION['owner_id'];
// métricas simples
$sql="SELECT
SUM(CASE WHEN rs.status='reservada' THEN rs.total_amount ELSE 0 END) AS ingresos,
SUM(CASE WHEN rs.status IN ('pendiente') THEN rs.total_amount ELSE 0 END) AS proyectado,
DATE_FORMAT(rs.play_date,'%w') AS dow
FROM reservations rs
JOIN courts c ON c.id=rs.court_id
JOIN venues v ON v.id=c.venue_id
WHERE v.owner_id=? AND rs.play_date>=CURDATE() - INTERVAL 30 DAY
GROUP BY dow";
$st=$pdo->prepare($sql); $st->execute([$owner_id]); $rows=$st->fetchAll();
$ingresos=array_sum(array_map(fn($r)=>(float)$r['ingresos'],$rows));
$proy=array_sum(array_map(fn($r)=>(float)$r['proyectado'],$rows));
?>
<!doctype html><html><head><meta charset="utf-8"><link rel="stylesheet" href="/cancha/public/assets/css/style.css"><title>Panel</title></head><body>
<header class="header"><div class="container flex"><strong>Panel</strong><a class="right" href="/cancha/public/auth/owner_logout.php">Salir</a></div></header>
<div class="container grid grid-3">
<div class="card"><h3>Ingresos 30d</h3><p>$<?= number_format($ingresos,2,',','.') ?></p></div>
<div class="card"><h3>Proyectado</h3><p>$<?= number_format($proy,2,',','.') ?></p></div>
<div class="card"><h3>Días más reservados</h3><ul class="list">
<?php foreach($rows as $r): $dias=['Dom','Lun','Mar','Mié','Jue','Vie','Sáb']; ?>
<li><?= $dias[(int)$r['dow']] ?> — $<?= number_format($r['ingresos'],2,',','.') ?></li>
<?php endforeach; ?></ul></div>
</div>
<div class="container grid">
<a class="btn" href="venues.php">Locales</a>
<a class="btn" href="courts.php">Canchas</a>
<a class="btn" href="prices.php">Precios</a>
<a class="btn" href="reservations.php">Reservas</a>
<a class="btn" href="settings.php">Horarios</a>
</div>
</body></html>