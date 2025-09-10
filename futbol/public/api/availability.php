<?php
require_once __DIR__.'/../../src/config/db.php'; require_once __DIR__.'/../../src/lib/utils.php';
use App\Config\DB; use function App\Lib\json;
$pdo=DB::pdo(); $court_id=(int)($_GET['court_id']??0); $date=$_GET['date']??date('Y-m-d');
$st=$pdo->prepare('SELECT start_time, status FROM reservations WHERE court_id=? AND play_date=?');
$st->execute([$court_id,$date]); $map=[]; foreach($st as $r){ $map[$r['start_time']]=$r['status']; }
json(['status'=>'ok','slots'=>$map]);