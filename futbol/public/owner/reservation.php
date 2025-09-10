<?php
require_once __DIR__.'/../../src/config/db.php';
require_once __DIR__.'/../../src/lib/auth.php';
use function App\Lib\owner_required;
owner_required();

$pdo = App\Config\DB::pdo();
$owner_id = $_SESSION['owner_id'];

$sql = "SELECT rs.*, c.court_name, v.trade_name
        FROM reservations rs
        JOIN courts c ON c.id=rs.court_id
        JOIN venues v ON v.id=c.venue_id
        WHERE v.owner_id=?
        ORDER BY rs.play_date DESC, rs.start_time DESC";
$st = $pdo->prepare($sql);
$st->execute([$owner_id]);
$reservas = $st->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><link rel="stylesheet" href="/cancha/public/assets/css/style.css"></head>
<body>
<header class="header"><a href="dashboard.php" class="btn">← Volver</a></header>
<div class="container">
  <h2>Reservas</h2>
  <ul class="list">
    <?php foreach($reservas as $r): ?>
      <li>
        <?= $r['play_date'] ?> <?= $r['start_time'] ?> — <?= htmlspecialchars($r['court_name']) ?> en <?= htmlspecialchars($r['trade_name']) ?>
        <span class="badge"><?= $r['status'] ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
</body>
</html>
