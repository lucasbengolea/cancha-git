<?php
require_once __DIR__.'/../../src/config/db.php';
require_once __DIR__.'/../../src/lib/auth.php';
use function App\Lib\owner_required;
owner_required();

$pdo = App\Config\DB::pdo();
$owner_id = $_SESSION['owner_id'];

// Crear nuevo local
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create'])) {
    $st = $pdo->prepare('INSERT INTO venues(owner_id, trade_name, city, address, open_time, close_time) VALUES (?,?,?,?,?,?)');
    $st->execute([$owner_id, $_POST['trade_name'], $_POST['city'], $_POST['address'], $_POST['open_time'], $_POST['close_time']]);
    header('Location: venues.php');
    exit;
}

// Eliminar local
if (isset($_GET['delete'])) {
    $pdo->prepare('DELETE FROM venues WHERE id=? AND owner_id=?')->execute([(int)$_GET['delete'], $owner_id]);
    header('Location: venues.php');
    exit;
}

// Listado de locales
$st = $pdo->prepare('SELECT * FROM venues WHERE owner_id=? ORDER BY trade_name');
$st->execute([$owner_id]);
$venues = $st->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <link rel="stylesheet" href="/cancha/public/assets/css/style.css">
  <title>Locales</title>
</head>
<body>
<header class="header"><a href="dashboard.php" class="btn">← Volver</a></header>
<div class="container">
  <h2>Mis Locales</h2>
  <div class="card">
    <form method="post" class="grid">
      <input class="input" name="trade_name" placeholder="Nombre Comercial" required>
      <input class="input" name="city" placeholder="Ciudad" required>
      <input class="input" name="address" placeholder="Dirección" required>
      <label>Apertura <input type="time" name="open_time" required></label>
      <label>Cierre <input type="time" name="close_time" required></label>
      <button class="btn primary" name="create">Agregar Local</button>
    </form>
  </div>
  <ul class="list">
    <?php foreach($venues as $v): ?>
      <li class="flex">
        <span><?= htmlspecialchars($v['trade_name']) ?> (<?= htmlspecialchars($v['city']) ?>)</span>
        <a class="btn right" href="?delete=<?= (int)$v['id'] ?>" onclick="return confirm('¿Eliminar local?')">Eliminar</a>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
</body>
</html>
