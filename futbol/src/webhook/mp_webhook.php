<?php
use App\Config\DB; use App\Lib\utils; // sólo para estructura
require_once __DIR__.'/../../vendor/autoload.php';
require_once __DIR__.'/../config/db.php';


// MP envía notificaciones: capturamos payment_id y actualizamos
$body = file_get_contents('php://input');
$event = json_decode($body, true) ?: [];


$topic = $_GET['type'] ?? $event['type'] ?? '';
if ($topic === 'payment' || ($event['data']['id'] ?? null)) {
$mp_payment_id = $event['data']['id'] ?? $_GET['data.id'] ?? null;
if ($mp_payment_id) {
// En producción: llamar API MP para obtener estado del pago por ID
// Aquí simplificado: guardamos ID y marcamos pagado a modo demo
$pdo = App\Config\DB::pdo();
$st = $pdo->prepare('UPDATE payments SET status="approved", mp_payment_id=? WHERE mp_payment_id IS NULL AND mp_preference_id=(SELECT mp_preference_id FROM payments WHERE id=(SELECT MAX(id) FROM payments))');
$st->execute([$mp_payment_id]);
}
}
http_response_code(200);
echo 'ok';