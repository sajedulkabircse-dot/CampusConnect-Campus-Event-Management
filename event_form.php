<?php
require_once '../includes/functions.php'; require_admin(); $id=(int)($_GET['id']??$_POST['id']??0);$event=['title'=>'','description'=>'','category'=>'Workshop','event_date'=>'','event_time'=>'10:00','venue'=>'','capacity'=>50];$error='';
if($id){$q=db()->prepare("SELECT * FROM events WHERE id=?");$q->execute([$id]);$event=$q->fetch();if(!$event)exit('Event not found.');}
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();foreach(['title','description','category','event_date','event_time','venue'] as $k)$event[$k]=trim($_POST[$k]??'');$event['capacity']=(int)($_POST['capacity']??0);
 if($event['title']===''||$event['description']===''||$event['event_date']===''||$event['venue']===''||$event['capacity']<1)$error='Please complete all required fields. Capacity must be at least 1.';
 else {if($id){$sql="UPDATE events SET title=?,description=?,category=?,event_date=?,event_time=?,venue=?,capacity=? WHERE id=?";db()->prepare($sql)->execute([$event['title'],$event['description'],$event['category'],$event['event_date'],$event['event_time'],$event['venue'],$event['capacity'],$id]);}
 else {$sql="INSERT INTO events(title,description,category,event_date,event_time,venue,capacity) VALUES(?,?,?,?,?,?,?)";db()->prepare($sql)->execute([$event['title'],$event['description'],$event['category'],$event['event_date'],$event['event_time'],$event['venue'],$event['capacity']]);}
 flash('success','Event saved successfully.');redirect('index.php');}
}
$asset_prefix='../';$home_prefix='../';$page_title=$id?'Edit event':'Add event';require '../includes/header.php';
?>
<div class="form-wrap wide"><div class="form-card"><a class="back" href="index.php">← Dashboard</a><p class="eyebrow">EVENT MANAGEMENT</p><h1><?= $id?'Edit event':'Create event' ?></h1><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $id ?>">
<label>Event title<input name="title" required maxlength="150" value="<?= e($event['title']) ?>"></label>
<label>Description<textarea name="description" rows="4" required><?= e($event['description']) ?></textarea></label>
<div class="two-col"><label>Category<select name="category"><?php foreach(['Workshop','Seminar','Competition','Cultural','Sports','Other'] as $cat): ?><option <?= $event['category']===$cat?'selected':'' ?>><?= e($cat) ?></option><?php endforeach; ?></select></label><label>Venue<input name="venue" required value="<?= e($event['venue']) ?>"></label></div>
<div class="two-col"><label>Date<input type="date" name="event_date" required value="<?= e($event['event_date']) ?>"></label><label>Time<input type="time" name="event_time" required value="<?= e(substr($event['event_time'],0,5)) ?>"></label></div>
<label>Seat capacity<input type="number" name="capacity" min="1" required value="<?= (int)$event['capacity'] ?>"></label><button class="btn" type="submit">Save event</button></form></div></div>
<?php require '../includes/footer.php'; ?>
