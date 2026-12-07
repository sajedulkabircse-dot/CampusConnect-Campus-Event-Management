<?php
require_once 'includes/functions.php';
$page_title = 'Campus Events | CampusConnect';
$events = db()->query("SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id=e.id AND r.status='active') AS registered FROM events e WHERE e.event_date >= CURDATE() ORDER BY e.event_date, e.event_time")->fetchAll();
require 'includes/header.php';
?>
<section class="hero"><div><p class="eyebrow">UNIVERSITY LIFE, CONNECTED</p><h1>Find your next<br><span>campus experience.</span></h1><p>Discover workshops, seminars, competitions and student activities in one place.</p><a class="btn" href="#events">Explore events</a></div><div class="hero-mark">CC<span>+</span></div></section>
<section id="events"><div class="section-head"><div><p class="eyebrow">WHAT'S HAPPENING</p><h2>Upcoming events</h2></div><span class="muted"><?= count($events) ?> event(s)</span></div>
<?php if (!$events): ?><div class="empty"><h3>No upcoming events yet</h3><p>Please check again later.</p></div><?php else: ?>
<div class="event-grid">
<?php foreach ($events as $event): $remaining=max(0,(int)$event['capacity']-(int)$event['registered']); ?>
<article class="event-card"><div class="date-tile"><strong><?= e(date('d', strtotime($event['event_date']))) ?></strong><span><?= e(date('M', strtotime($event['event_date']))) ?></span></div>
<div class="event-content"><span class="tag"><?= e($event['category']) ?></span><h3><?= e($event['title']) ?></h3><p><?= e($event['description']) ?></p>
<div class="event-meta"><span>◷ <?= e(date('g:i A', strtotime($event['event_time']))) ?></span><span>⌖ <?= e($event['venue']) ?></span><span><?= $remaining ?> seats left</span></div>
<a class="btn btn-small" href="register.php?id=<?= (int)$event['id'] ?>" <?= $remaining===0?'aria-disabled="true"':'' ?>><?= $remaining===0?'Full':'Register now' ?></a></div></article>
<?php endforeach; ?></div><?php endif; ?></section>
<?php require 'includes/footer.php'; ?>
