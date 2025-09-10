<?php
require_once __DIR__.'/../../src/config/db.php';
require_once __DIR__.'/../../src/lib/auth.php';
use function App\Lib\owner_required;
owner_required();

$pdo = App\Config\DB::pdo();
$owner_id = $_SESSION['owner_id'];

// Canchas del dueño
$sql = "SELECT c.*, v.trade_name, s.name as sport FROM courts c
        JOIN venues v ON v.id=c.venue_id
        JOIN sports s ON s.id=c.sport_id
        WHERE v.owner_id=?";
$st = $pdo->prepare($sql);
$st->execute([$owner_id]);
$courts = $st->fetchAll();

// Agregar cancha
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create'])) {
    $st = $pdo->prepare("INSERT INTO courts(venue_id, sport_id, court_name, size, base_price) VALUES(?,?,?,?,?)");
    $st->execute([$_POST['venue_id'], $_POST['sport_id'], $_POST['court_name'], $_POST['size'], $_POST['base_price']]);
    header('Location: courts.php');
    exit;
}

// Locales disponibles
$venues = $pdo->prepare("SELECT * FROM venues WHERE owner_id=?");
$venues->execute([$owner_id]);
$venues = $venues->fetchAll();
$sports = $pdo->query("SELECT * FROM sports ORDER BY name")->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <link rel="stylesheet" href="/cancha/public/assets/css/style.css">
  <title>Canchas</title>
</head>
<body>
<header class="header"><a href="dashboard.php" class="btn">← Volver</a></header>
<div class="container">
  <h2>Mis Canchas</h2>
  <div class="card">
    <form method="post" class="grid">
      <select name="venue_id" class="input">
        <?php foreach($venues as $v): ?>
          <option value="<?= $v['id'] ?>"><?= htmlspecialchars($v['trade_name']) ?></option>
        <?php endforeach; ?>
      </select>
      <select name="sport_id" class="input">
        <?php foreach($sports as $s): ?>
          <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <input class="input" name="court_name" placeholder="Nombre cancha" required>
      <select name="size" class="input">
        <option value="5">5</option><option value="7">7</option><option value="11">11</option>
      </select>
      <input class="input" type="number" name="base_price" placeholder="Precio base" required>
      <button class="btn primary" name="create">Agregar</button>
    </form>
  </div>
  <ul class="list">
    <?php foreach($courts as $c): ?>
      <li><?= htmlspecialchars($c['court_name']) ?> — <?= htmlspecialchars($c['sport']) ?> (<?= $c['size'] ?>) $<?= $c['base_price'] ?></li>
    <?php endforeach; ?>
  </ul>
</div>
</body>
</html>
