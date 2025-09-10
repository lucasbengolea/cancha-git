<?php require_once __DIR__.'/../src/config/db.php'; require_once __DIR__.'/assets/header.php';
$sport_id=(int)($_GET['sport_id']??1); $city=trim($_GET['city']??'');
$st=App\Config\DB::pdo()->prepare('SELECT v.*, o.first_name, o.last_name FROM venues v JOIN owners o ON o.id=v.owner_id WHERE v.city LIKE ? ORDER BY v.trade_name');
$st->execute(['%'.$city.'%']);
?>
<div class="container">
<h2>Locales en "<?= htmlspecialchars($city) ?>"</h2>
<?php foreach($st as $v): ?>
<div class="card">
<div class="flex"><strong><?= htmlspecialchars($v['trade_name']) ?></strong>
<span class="badge"><?= htmlspecialchars($v['address']) ?></span>
</div>
<a class="btn" href="venue.php?id=<?= (int)$v['id'] ?>&sport_id=<?= $sport_id ?>">Ver canchas</a>
</div>
<?php endforeach; ?>
</div>
<?php require_once __DIR__.'/assets/footer.php'; ?>