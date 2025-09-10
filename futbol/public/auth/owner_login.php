<?php
require_once __DIR__.'/../../src/config/db.php'; require_once __DIR__.'/../../src/lib/auth.php';
use function App\Lib\owner_login;
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
if(owner_login($_POST['email']??'', $_POST['password']??'')){
header('Location: /cancha/public/owner/dashboard.php'); exit;
} else $msg='Credenciales inválidas';
}
?>
<!doctype html><html><head><meta charset="utf-8"><link rel="stylesheet" href="/cancha/public/assets/css/style.css"><title>Login Dueño</title></head><body>
<div class="container">
<h2>Ingresar</h2>
<?php if($msg): ?><div class="card"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<form method="post" class="card grid">
<input class="input" name="email" placeholder="Email" required>
<input class="input" type="password" name="password" placeholder="Contraseña" required>
<button class="btn primary">Entrar</button>
</form>
</div></body></html>