<?php
namespace App\Lib;
use App\Config\DB; use PDO;


session_start();


function owner_login(string $email, string $pass): bool {
$st = DB::pdo()->prepare('SELECT * FROM owners WHERE email=? LIMIT 1');
$st->execute([$email]);
$u = $st->fetch();
if ($u && password_verify($pass, $u['password_hash'])){
$_SESSION['owner_id'] = (int)$u['id'];
$_SESSION['owner_name'] = $u['first_name'];
return true;
}
return false;
}


function owner_logout(){ session_destroy(); }


function owner_required(){ if(!isset($_SESSION['owner_id'])){ header('Location: /cancha/public/auth/owner_login.php'); exit; } }