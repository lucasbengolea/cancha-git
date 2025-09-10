<?php
namespace App\Lib;
use App\Config\Env; use MercadoPago\SDK; use MercadoPago\Preference; use MercadoPago\Item;


require_once __DIR__.'/../../vendor/autoload.php';


function mp_bootstrap(){
SDK::setAccessToken(Env::get('MP_ACCESS_TOKEN')); // sandbox/producción según token
}


function mp_create_preference(string $title, float $unit_price, int $quantity, array $back_urls, array $metadata=[]): array {
mp_bootstrap();
$pref = new Preference();
$item = new Item();
$item->title = $title;
$item->quantity = $quantity;
$item->unit_price = (float)$unit_price;
$pref->items = [$item];
$pref->back_urls = $back_urls; // success, pending, failure
$pref->auto_return = 'approved';
$pref->metadata = $metadata;
$pref->notification_url = Env::get('MP_WEBHOOK_URL');
$pref->save();
return ['id'=>$pref->id, 'init_point'=>$pref->init_point, 'sandbox_init_point'=>$pref->sandbox_init_point];
}