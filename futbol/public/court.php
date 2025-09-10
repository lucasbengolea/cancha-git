<?php require_once __DIR__.'/../src/config/db.php'; require_once __DIR__.'/assets/header.php';
$pdo=App\Config\DB::pdo(); $id=(int)($_GET['id']??0);
$c=$pdo->prepare('SELECT c.*, v.open_time, v.close_time FROM courts c JOIN venues v ON v.id=c.venue_id WHERE c.id=?');
$c->execute([$id]); $court=$c->fetch();
$date = $_GET['date'] ?? date('Y-m-d');
?>
<div class="container">
<h2><?= htmlspecialchars($court['court_name']) ?> — Disponibilidad</h2>
<form class="card" method="get">
<input type="hidden" name="id" value="<?= (int)$id ?>">
<div class="flex">
<input class="input" type="date" name="date" value="<?= htmlspecialchars($date) ?>">
<button class="btn">Ver</button>
</div>
</form>


<div class="card">
<h3>Horarios</h3>
<ul class="list">
<?php
$start=strtotime($date.' '.$court['open_time']);
$end=strtotime($date.' '.$court['close_time']);
for($t=$start; $t<$end; $t+=60*60){
$slotStart=date('H:i',$t); $slotEnd=date('H:i',$t+3600);
// Buscar reserva existente
$st=$pdo->prepare('SELECT * FROM reservations WHERE court_id=? AND play_date=? AND start_time=? LIMIT 1');
$st->execute([$id,$date,$slotStart]); $res=$st->fetch();
$status=$res['status']??'libre';
echo '<li class="flex">';
echo '<span>'.$slotStart.' - '.$slotEnd.'</span>';
echo '<span class="right">';
if($status==='libre'){
echo '<form action="create_room.php" method="post" class="flex">';
echo '<input type="hidden" name="court_id" value="'.(int)$id.'">';
echo '<input type="hidden" name="play_date" value="'.htmlspecialchars($date).'">';
echo '<input type="hidden" name="start_time" value="'.htmlspecialchars($slotStart).'">';
echo '<select name="payment_mode" class="input"><option value="individual">Pagan individual</option><option value="grupal">Paga uno</option></select>';
echo '<select name="privacy" class="input"><option value="public">Pública</option><option value="private">Privada</option></select>';
echo '<input class="input" name="creator_name" placeholder="Tu nombre" required>';
echo '<button class="btn primary">Crear sala</button>';
echo '</form>';
} elseif($status==='pendiente'){
echo '<a class="btn" href="room.php?id='.(int)$res['room_id'].'">Unirse</a>';
} elseif($status==='reservada'){
echo '<span class="badge">Reservado</span>';
} else {
echo '<span class="badge">No disponible</span>';
}
echo '</span></li>';
}
?>
</ul>
</div>
</div>
<?php require_once __DIR__.'/assets/footer.php'; ?>