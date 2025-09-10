<?php
require_once __DIR__.'/../src/config/db.php'; require_once __DIR__.'/../src/lib/utils.php';
use App\Config\DB; use function App\Lib\ensure_post;
ensure_post(); $pdo=DB::pdo();
$room_id=(int)$_POST['room_id']; $name=trim($_POST['member_name']??''); $pass=$_POST['passcode']??null;
$room=$pdo->prepare('SELECT r.*, rs.total_amount FROM rooms r JOIN reservations rs ON rs.id=r.reservation_id WHERE r.id=?');
$room->execute([$room_id]); $room=$room->fetch();
if(!$room) die('Sala no existe');
if($room['is_private'] && $room['passcode']!==$pass){ die('Código inválido'); }
if(strtotime($room['expires_at'])<time()) die('Sala expirada');


$amount_due = $room['payment_mode']==='individual' ? round((float)$room['total_amount']/5,2) : 0; // ejemplo: dividir por 5 jugadores
$pdo->prepare('INSERT INTO room_members(room_id,member_name,amount_due) VALUES(?,?,?)')->execute([$room_id,$name,$amount_due]);
header('Location: room.php?id='.$room_id);