<?php
require_once 'includes/functions.php';
$id=(int)($_GET['id'] ?? $_POST['event_id'] ?? 0);
$stmt=db()->prepare("SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id=e.id AND r.status='active') registered FROM events e WHERE e.id=?");
$stmt->execute([$id]); $event=$stmt->fetch();
if (!$event) { http_response_code(404); exit('Event not found.'); }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 $name=trim($_POST['student_name']??''); $email=strtolower(trim($_POST['email']??'')); $student=trim($_POST['student_id']??'');
 if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || $student==='') $error='Please complete all fields with a valid email address.';
 elseif ((int)$event['registered'] >= (int)$event['capacity']) $error='Sorry, this event is full.';
 else {
  $check=db()->prepare("SELECT id FROM registrations WHERE event_id=? AND email=? AND status='active'"); $check->execute([$id,$email]);
  if ($check->fetch()) $error='This email is already registered for this event.';
  else {
   $code=strtoupper(bin2hex(random_bytes(4)));
   $ins=db()->prepare("INSERT INTO registrations(event_id,student_name,email,student_id,registration_code) VALUES(?,?,?,?,?)");
   $ins->execute([$id,$name,$email,$student,$code]);
   flash('success',"Registration successful. Your cancellation code is $code. Save it for your records.");
   redirect('index.php');
  }
 }
}
$page_title='Register | CampusConnect'; require 'includes/header.php';
?>
<div class="form-wrap"><a class="back" href="index.php">← Back to events</a><div class="form-card"><p class="eyebrow">EVENT REGISTRATION</p><h1><?= e($event['title']) ?></h1><p class="muted"><?= e($event['event_date']) ?> · <?= e($event['venue']) ?></p>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="event_id" value="<?= $id ?>">
<label>Full name<input name="student_name" required maxlength="100" value="<?= e($_POST['student_name']??'') ?>"></label>
<label>Student ID<input name="student_id" required maxlength="40" value="<?= e($_POST['student_id']??'') ?>"></label>
<label>University email<input type="email" name="email" required maxlength="150" value="<?= e($_POST['email']??'') ?>"></label>
<button class="btn" type="submit">Confirm registration</button></form></div></div>
<?php require 'includes/footer.php'; ?>
