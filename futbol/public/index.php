<?php require_once __DIR__.'/../src/config/db.php'; require_once __DIR__.'/assets/header.php'; ?>
<div class="container">
<h1>Reservá tu deporte</h1>
<form action="venues.php" method="get" class="card">
<div class="grid grid-3">
<div>
<label>Deporte</label>
<select name="sport_id" class="input">
<?php $st=App\Config\DB::pdo()->query('SELECT * FROM sports ORDER BY name'); foreach($st as $r): ?>
<option value="<?= (int)$r['id'] ?>"><?= htmlspecialchars($r['name']) ?></option>
<?php endforeach; ?>
</select>
</div>
<div>
<label>Ciudad</label>
<input class="input" name="city" placeholder="Rufino, Rosario, ..." required>
</div>
<div class="flex" style="align-items:flex-end">
<button class="btn primary" type="submit">Buscar locales</button>
</div>
</div>
</form>
</div>
<?php require_once __DIR__.'/assets/footer.php'; ?>