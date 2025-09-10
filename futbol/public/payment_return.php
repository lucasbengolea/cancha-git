<?php
require_once __DIR__.'/../src/config/db.php';
require_once __DIR__.'/../src/lib/mp.php';
use App\Config\DB;
\App\Lib\mp_bootstrap();

$pdo = DB::pdo();
$room_id = (int)($_GET['room_id'] ?? 0);
$payment_id = $_GET['payment_id'] ?? null;

if (!$payment_id) {
    die('Error: Falta payment_id');
}

$payment = MercadoPago\Payment::find_by_id($payment_id);

if (!$payment || $payment->status !== 'approved') {
    die('Pago no aprobado');
}

$amount = $payment->transaction_amount;
$payer_name = $payment->payer->first_name . ' ' . $payment->payer->last_name;
$payer_email = $payment->payer->email;
$mp_preference_id = $payment->metadata->preference_id ?? '';
$mode = $payment->metadata->mode ?? 'individual';

$pdo->beginTransaction();

// Guardar el pago como aprobado
$pdo->prepare("UPDATE payments SET status='approved', mp_payment_id=?, payer_name=?, payer_email=? WHERE room_id=? AND mp_preference_id=?")
    ->execute([$payment_id, $payer_name, $payer_email, $room_id, $mp_preference_id]);

if ($mode === 'grupal') {
    $pdo->prepare('UPDATE room_members SET paid=1 WHERE room_id=?')->execute([$room_id]);
    $pdo->prepare('UPDATE rooms SET status="pagada" WHERE id=?')->execute([$room_id]);
    $pdo->prepare('UPDATE reservations SET status="reservada" WHERE id=(SELECT reservation_id FROM rooms WHERE id=?)')->execute([$room_id]);
} else {
    $pdo->prepare('UPDATE room_members SET paid=1 WHERE room_id=? AND member_contact=?')->execute([$room_id, $payer_email]);
    $st = $pdo->prepare('SELECT COUNT(*) FROM room_members WHERE room_id=? AND paid=0');
    $st->execute([$room_id]);
    if ((int)$st->fetchColumn() === 0) {
        $pdo->prepare('UPDATE rooms SET status="pagada" WHERE id=?')->execute([$room_id]);
        $pdo->prepare('UPDATE reservations SET status="reservada" WHERE id=(SELECT reservation_id FROM rooms WHERE id=?)')->execute([$room_id]);
    }
}

$pdo->commit();
header('Location: room.php?id='.$room_id);
