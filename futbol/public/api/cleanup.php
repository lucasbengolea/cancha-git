<?php
require_once __DIR__.'/../../src/config/db.php';
use App\Config\DB; $pdo=DB::pdo();
// Expirar salas vencidas
$pdo->prepare('UPDATE rooms SET status="expirada" WHERE status="abierta" AND expires_at<NOW()')->execute();
$pdo->prepare('UPDATE reservations SET status="expirada" WHERE status="pendiente" AND room_id IN (SELECT id FROM rooms WHERE status="expirada")')->execute();
echo "OK";