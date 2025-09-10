<?php
require_once __DIR__.'/../../src/config/db.php';
require_once __DIR__.'/../../src/lib/auth.php';
use function App\Lib\owner_required;
owner_required();

$pdo = App\Config\DB::pdo();
$owner_id = $_SESSION['owner_id'];

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $pdo->prepare("UPDATE venues SET open_time=?, close_time=? WHERE id=? AND owner_id=?")
        ->execute([$_POST['open_time'], $_POST['close_time'], $_POST['venue_id'], $owner_id]);
    header('Location: settings.php');
    exit;
}

$st = $pdo->prepare("SELECT * FROM venues WHERE owner_id=?");
$st->execute([$owner_id]);
$venues = $st->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><link rel="stylesheet" href="/cancha/public/assets/css/style.css"></head>
<body>
<header class="header"><a href="dashboard.php" class="btn">← Volver</a></header>
<div class="container">
  <h2>Configurar Horarios</h2>
  <?php foreach($venues as $v): ?>
    <div class="card">
      <h3><?= htmlspecialchars($v['trade_name']) ?></h3>
      <form method="post" class="flex">
        <input type="hidden" name="venue_id" value="<?= $v['id'] ?>">
        <label>Apertura <input type="time" name="open_time" value="<?= $v['open_time'] ?>"></label>
        <label>Cierre <input type="time" name="close_time" value="<?= $v['close_time'] ?>"></label>
        <button class="btn primary">Guardar</button>
      </form>
    </div>
  <?php endforeach; ?>
</div>
</body>
</html>
