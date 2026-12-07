<?php
require_once '../includes/functions.php'; require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$action=$_POST['action']??'';
 if($action==='delete'){ $id=(int)($_POST['id']??0);$d=db()->prepare("DELETE FROM events WHERE id=?");$d->execute([$id]);flash('success','Event deleted.');redirect('index.php');}
}
$events=db()->query("SELECT e.*,(SELECT COUNT(*) FROM registrations r WHERE r.event_id=e.id AND r.status='active') registered FROM events e ORDER BY e.event_date DESC")->fetchAll();
$asset_prefix='../';$home_prefix='../';$page_title='Admin dashboard';require '../includes/header.php';
?>
<div class="dashboard-head"><div><p class="eyebrow">CONTROL PANEL</p><h1>Event dashboard</h1><p class="muted">Signed in as <?= e($_SESSION['admin_name']) ?></p></div><a class="btn" href="event_form.php">+ Add event</a></div>
<div class="table-wrap"><table><thead><tr><th>Event</th><th>Date</th><th>Registrations</th><th>Actions</th></tr></thead><tbody>
<?php foreach($events as $ev): ?><tr><td><strong><?= e($ev['title']) ?></strong><small><?= e($ev['category']) ?></small></td><td><?= e($ev['event_date']) ?></td><td><?= (int)$ev['registered'] ?> / <?= (int)$ev['capacity'] ?></td><td class="actions"><a href="event_form.php?id=<?= (int)$ev['id'] ?>">Edit</a><form method="post" onsubmit="return confirm('Delete this event and its registrations?')"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$ev['id'] ?>"><button class="link-danger">Delete</button></form></td></tr><?php endforeach; ?>
</tbody></table></div>
<?php require '../includes/footer.php'; ?>
