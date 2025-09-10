<?php
namespace App\Config;
use PDO; use PDOException;


require_once __DIR__.'/env.php';


class DB {
public static function pdo(): PDO {
static $pdo = null;
if ($pdo) return $pdo;
$dsn = 'mysql:host='.Env::get('DB_HOST').';dbname='.Env::get('DB_NAME').';charset=utf8mb4';
try {
$pdo = new PDO($dsn, Env::get('DB_USER'), Env::get('DB_PASS'), [
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
return $pdo;
} catch (PDOException $e) {
http_response_code(500);
die('DB Error: '.$e->getMessage());
}
}
}