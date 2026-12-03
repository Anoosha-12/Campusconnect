<?php require '../includes/auth.php'; require_login('admin');
$cnt=array_fill_keys(STATUSES,0); foreach($pdo->query('SELECT status,COUNT(*) c FROM tickets GROUP BY status') as $r) $cnt[$r['status']]=$r['c'];
$cats=$pdo->query('SELECT category,COUNT(*) c FROM tickets GROUP BY category ORDER BY c DESC')->fetchAll();
$stu=$pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
$new=$pdo->query("SELECT t.*,u.name student FROM tickets t JOIN users u ON u.id=t.user_id WHERE t.status='Pending' ORDER BY t.created_at DESC LIMIT 6")->fetchAll();
$title='Admin dashboard'; require '../includes/header.php'; ?>
<h1 class="h3 mb-3">Support overview</h1>
<div class="row g-3 mb-4"><?php foreach($cnt as $k=>$v): ?><div class="col-6 col-md-3"><div class="panel stat"><div class="n"><?= $v ?></div><?= e($k) ?></div></div><?php endforeach; ?>
<div class="col-6 col-md-3"><div class="panel stat"><div class="n"><?= $stu ?></div>Students</div></div></div>
<div class="row g-3"><div class="col-lg-7"><div class="panel"><h2 class="h5">Waiting for a reply</h2>
<?php if(!$new): ?><p class="text-muted mb-0">Nothing pending. Nice work.</p><?php endif; ?>
<?php foreach($new as $t): ?><div class="d-flex justify-content-between border-top py-2"><a href="<?= url('ticket.php?id='.$t['id']) ?>">#<?= $t['id'] ?> <?= e($t['subject']) ?></a><span class="small text-muted"><?= e($t['student']) ?></span></div><?php endforeach; ?></div></div>
<div class="col-lg-5"><div class="panel"><h2 class="h5">Requests by category</h2>
<?php foreach($cats as $c): ?><div class="d-flex justify-content-between border-top py-2"><?= e($c['category']) ?><strong><?= $c['c'] ?></strong></div><?php endforeach; ?>
<?php if(!$cats): ?><p class="text-muted mb-0">No data yet.</p><?php endif; ?></div></div></div>
<?php require '../includes/footer.php'; ?>
