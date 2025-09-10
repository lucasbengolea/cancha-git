<?php require_once __DIR__.'/../src/config/db.php'; require_once __DIR__.'/assets/header.php';
$id=(int)($_GET['id']??0); $sport_id=(int)($_GET['sport_id']??1);
$pdo=App\Config\DB::pdo();
$venue=$pdo->prepare('SELECT * FROM venues WHERE id=?'); $venue->execute([$id]); $venue=$venue->fetch();
$courts=$pdo->prepare('SELECT * FROM courts WHERE venue_id=? AND sport_id=? AND is_active=1 ORDER BY size');
$courts->execute([$id,$sport_id]);
?>
<div class="container">
<h2><?= htmlspecialchars($venue['trade_name']??'Local') ?></h2>
<p class="note">Dirección: <?= htmlspecialchars($venue['address']??'') ?></p>
<ul class="list">
<?php foreach($courts as $c): ?>
<li>
<div class="flex"><strong><?= htmlspecialchars($c['court_name']) ?></strong> <span class="badge"><?= htmlspecialchars($c['size']) ?> vs <?= htmlspecialchars($c['size']) ?></span><span class="right">Desde $<?= number_format((float)$c['base_price'],2,',','.') ?></span></div>
<a class="btn primary" href="court.php?id=<?= (int)$c['id'] ?>">Ver horarios</a>
</li>
<?php endforeach; ?>
</ul>
</div>
<?php require_once __DIR__.'/assets/footer.php'; ?>