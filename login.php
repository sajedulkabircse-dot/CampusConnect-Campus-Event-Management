<?php
require_once '../includes/functions.php'; if(is_admin()) redirect('index.php'); $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$username=trim($_POST['username']??'');$password=$_POST['password']??'';
 $q=db()->prepare("SELECT id,username,password_hash FROM admins WHERE username=?");$q->execute([$username]);$a=$q->fetch();
 if($a && password_verify($password,$a['password_hash'])){session_regenerate_id(true);$_SESSION['admin_id']=$a['id'];$_SESSION['admin_name']=$a['username'];redirect('index.php');}
 $error='Incorrect username or password.';
}
$page_title='Admin login';$asset_prefix='../';$home_prefix='../';require '../includes/header.php';
?>
<div class="form-wrap"><div class="form-card"><p class="eyebrow">ADMINISTRATION</p><h1>Sign in</h1><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Username<input name="username" required></label><label>Password<input type="password" name="password" required></label><button class="btn" type="submit">Sign in</button></form><p class="hint">Demo credentials are listed in README.md. Change them before deployment.</p></div></div>
<?php require '../includes/footer.php'; ?>
