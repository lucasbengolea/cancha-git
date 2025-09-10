<?php
require_once __DIR__.'/../src/config/db.php'; require_once __DIR__.'/assets/header.php';
use App\Config\DB; $pdo=DB::pdo();
$id=(int)($_GET['id']??0);
$r=$pdo->prepare('SELECT r.*, rs.play_date, rs.start_time, rs.end_time, rs.total_amount, c.court_name FROM rooms r JOIN reservations rs ON rs.id=r.reservation_id JOIN courts c ON c.id=rs.court_id WHERE r.id=?');
$r->execute([$id]); $room=$r->fetch();
$members=$pdo->prepare('SELECT * FROM room_members WHERE room_id=? ORDER BY id'); $members->execute([$id]);
$expired = (strtotime($room['expires_at'])<time()) || $room['status']==='expirada';
?>
<div class="container">
<h2>Sala #<?= (int)$room['id'] ?> — <?= htmlspecialchars($room['court_name']) ?></h2>
<p class="note">Fecha: <?= htmlspecialchars($room['play_date']) ?> • <?= htmlspecialchars($room['start_time']) ?>–<?= htmlspecialchars($room['end_time']) ?> • Expira: <?= htmlspecialchars($room['expires_at']) ?></p>
<?php if($expired): ?><div class="card">Esta sala expiró. Volvé a elegir horario.</div><?php else: ?>
<div class="card">
<h3>Participantes</h3>
<ul class="list">
<?php foreach($members as $m): ?>
<li><?= htmlspecialchars($m['member_name']) ?> <?php if(!$m['paid']): ?><span class="badge">Adeuda $<?= number_format((float)$m['amount_due'],2,',','.') ?></span><?php else: ?><span class="badge">Pagado</span><?php endif; ?></li>
<?php endforeach; ?>
</ul>
<form action="join_room.php" method="post" class="flex">
<input type="hidden" name="room_id" value="<?= (int)$room['id'] ?>">
<?php if($room['is_private']): ?><input class="input" name="passcode" placeholder="Código" required><?php endif; ?>
<input class="input" name="member_name" placeholder="Tu nombre" required>
<button class="btn">Unirme</button>
</form>
</div>


<div class="card">
<h3>Pago</h3>
<?php if($room['payment_mode']==='individual'): ?>
<form action="create_payment.php" method="post" class="flex">
<input type="hidden" name="room_id" value="<?= (int)$room['id'] ?>">
<input class="input" type="email" name="payer_email" placeholder="Tu email" required>
<button class="btn primary">Pagar mi parte</button>
</form>
<?php else: ?>
<form action="create_payment.php" method="post" class="flex">
<input type="hidden" name="room_id" value="<?= (int)$room['id'] ?>">
<input type="hidden" name="mode" value="grupal">
<input class="input" type="email" name="payer_email" placeholder="Email del pagador" required>
<button class="btn primary">Pagar total ($<?= number_format((float)$room['total_amount'],2,',','.') ?>)</button>
</form>
<?php endif; ?>
</div>
<?php endif; ?>
</div>
<?php require_once __DIR__.'/assets/footer.php'; ?>