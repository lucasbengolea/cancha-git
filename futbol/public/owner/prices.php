<?php
require_once __DIR__.'/../../src/config/db.php';
require_once __DIR__.'/../../src/lib/auth.php';
use function App\Lib\owner_required;
owner_required();

$pdo = App\Config\DB::pdo();
$owner_id = $_SESSION['owner_id'];

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $pdo->prepare('UPDATE courts SET base_price=? WHERE id=?')->execute([(float)$_POST['price'], (int)$_POST['court_id']]);
    header('Location: prices.php'); exit;
}

$st = $pdo->prepare("SELECT c.*, v.trade_name FROM courts c JOIN venues v ON v.id=c.venue_id WHERE v.owner_id=?");
$st->execute([$owner_id]);
$courts = $st->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><link rel="stylesheet" href="/cancha/public/assets/css/style.css"></head>
<body>
<header class="header"><a href="dashboard.php" class="btn">← Volver</a></header>
<div class="container">
  <h2>Actualizar Precios</h2>
  <ul class="list">
    <?php foreach($courts as $c): ?>
      <li class="flex">
        <?= htmlspecialchars($c['court_name']) ?> — <?= htmlspecialchars($c['trade_name']) ?> 
        <form method="post" class="flex right">
          <input type="hidden" name="court_id" value="<?= $c['id'] ?>">
          <input class="input" name="price" value="<?= $c['base_price'] ?>">
          <button class="btn">Guardar</button>
        </form>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
</body>
</html>
