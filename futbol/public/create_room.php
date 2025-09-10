<?php
require_once __DIR__.'/../src/config/db.php'; require_once __DIR__.'/../src/lib/utils.php';
use App\Config\DB; use function App\Lib\now_mysql; use function App\Lib\ensure_post;
ensure_post();
$pdo=DB::pdo();
$court_id=(int)$_POST['court_id'];
$play_date=$_POST['play_date'];
$start_time=$_POST['start_time'];
$end_time=date('H:i', strtotime($start_time)+3600);
$payment_mode=$_POST['payment_mode']==='grupal'?'grupal':'individual';
$is_private=($_POST['privacy']??'public')==='private'?1:0;
$creator_name=trim($_POST['creator_name']??'');
$passcode=$is_private?strtoupper(substr(bin2hex(random_bytes(4)),0,6)):null;


$pdo->beginTransaction();
// Precio base (simplificado)
$p=$pdo->prepare('SELECT base_price FROM courts WHERE id=?'); $p->execute([$court_id]); $base=(float)$p->fetchColumn();


// Verificar disponibilidad
$chk=$pdo->prepare('SELECT id,status FROM reservations WHERE court_id=? AND play_date=? AND start_time=? LIMIT 1');
$chk->execute([$court_id,$play_date,$start_time]); $ex=$chk->fetch();
if($ex && $ex['status']!=='libre'){ $pdo->rollBack(); header('Location: court.php?id='.$court_id.'&date='.$play_date); exit; }


if(!$ex){
$ins=$pdo->prepare('INSERT INTO reservations(court_id, play_date, start_time, end_time, status, total_amount) VALUES(?,?,?,?,"pendiente",?)');
$ins->execute([$court_id,$play_date,$start_time,$end_time,$base]);
$res_id=(int)$pdo->lastInsertId();
} else {
$res_id=(int)$ex['id'];
$pdo->prepare('UPDATE reservations SET status="pendiente", total_amount=? WHERE id=?')->execute([$base,$res_id]);
}


$expires_at=date('Y-m-d H:i:s', time()+60*30); // 30 min
$room=$pdo->prepare('INSERT INTO rooms(reservation_id,is_private,passcode,creator_name,payment_mode,expires_at) VALUES(?,?,?,?,?,?)');
$room->execute([$res_id,$is_private,$passcode,$creator_name,$payment_mode,$expires_at]);
$room_id=(int)$pdo->lastInsertId();
$pdo->prepare('UPDATE reservations SET room_id=? WHERE id=?')->execute([$room_id,$res_id]);


// Creador como miembro (si paga individual, debe figurar)
$pdo->prepare('INSERT INTO room_members(room_id,member_name,amount_due,is_creator) VALUES(?,?,?,1)')->execute([$room_id,$creator_name,$payment_mode==='individual'?$base:0]);


$pdo->commit();
header('Location: room.php?id='.$room_id);