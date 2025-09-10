<?php
require_once __DIR__.'/../src/config/db.php';
require_once __DIR__.'/../src/lib/mp.php';
require_once __DIR__.'/../src/lib/utils.php';
use App\Config\DB; use function App\Lib\ensure_post; use function App\Lib\json; use function App\Lib\mp_create_preference;
ensure_post(); $pdo=DB::pdo();
$room_id=(int)$_POST['room_id']; $mode=$_POST['mode']??'individual'; $payer_email=$_POST['payer_email']??'';


$st=$pdo->prepare('SELECT r.*, rs.total_amount, c.court_name FROM rooms r JOIN reservations rs ON rs.id=r.reservation_id JOIN courts c ON c.id=rs.court_id WHERE r.id=?');
$st->execute([$room_id]); $room=$st->fetch(); if(!$room) die('Sala no existe');


if ($mode==='grupal') {
$amount=(float)$room['total_amount'];
$title='Reserva completa: '.$room['court_name'].' '.$room['play_date'].' '.$room['start_time'];
} else {
// tomar al último miembro sin pagar o fallback a monto fijo
$m=$pdo->prepare('SELECT * FROM room_members WHERE room_id=? AND paid=0 ORDER BY id DESC LIMIT 1');
$m->execute([$room_id]); $mem=$m->fetch();
$amount=(float)($mem['amount_due'] ?? round($room['total_amount']/5,2));
$title='Pago individual: '.$room['court_name'].' '.$room['play_date'].' '.$room['start_time'];
}


$back_base=rtrim($_ENV['APP_URL'] ?? 'http://localhost/cancha/public', '/');
$pref = mp_create_preference($title, $amount, 1, [
'success' => $back_base.'/payment_return.php?room_id='.$room_id,
'pending' => $back_base.'/payment_pending.php?room_id='.$room_id,
'failure' => $back_base.'/payment_failure.php?room_id='.$room_id
], ['room_id'=>$room_id,'mode'=>$mode,'payer_email'=>$payer_email]);


$pdo->prepare('INSERT INTO payments(room_id, mp_preference_id, amount, status, payer_email) VALUES(?,?,?,?,?)')
->execute([$room_id, $pref['id'], $amount, 'pending', $payer_email]);


header('Location: '.($pref['sandbox_init_point'] ?? $pref['init_point']));