<?php
require_once 'includes/functions.php'; $message=''; $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); $email=strtolower(trim($_POST['email']??'')); $code=strtoupper(trim($_POST['code']??''));
 if(!filter_var($email,FILTER_VALIDATE_EMAIL)||$code==='') $error='Enter the email address and cancellation code.';
 else {
  $q=db()->prepare("SELECT id FROM registrations WHERE email=? AND registration_code=? AND status='active'"); $q->execute([$email,$code]); $reg=$q->fetch();
  if($reg){$u=db()->prepare("UPDATE registrations SET status='cancelled' WHERE id=?");$u->execute([$reg['id']]);$message='Your registration has been cancelled.';}
  else $error='No active registration matched those details.';
 }
}
$page_title='Cancel registration | CampusConnect'; require 'includes/header.php';
?>
<div class="form-wrap"><div class="form-card"><p class="eyebrow">MANAGE YOUR BOOKING</p><h1>Cancel registration</h1><p class="muted">Use the email address and cancellation code received after registering.</p>
<?php if($message): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>University email<input type="email" name="email" required></label><label>Cancellation code<input name="code" required maxlength="8"></label><button class="btn" type="submit">Cancel my registration</button></form></div></div>
<?php require 'includes/footer.php'; ?>
