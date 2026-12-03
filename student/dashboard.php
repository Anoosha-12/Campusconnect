<?php require '../includes/auth.php'; require_login('student'); $u=user();
$s=$pdo->prepare('SELECT status,COUNT(*) c FROM tickets WHERE user_id=? GROUP BY status'); $s->execute([$u['id']]);
$cnt=array_fill_keys(STATUSES,0); foreach($s as $r) $cnt[$r['status']]=$r['c'];
$r=$pdo->prepare('SELECT * FROM tickets WHERE user_id=? ORDER BY updated_at DESC LIMIT 5'); $r->execute([$u['id']]); $recent=$r->fetchAll();
$title='Dashboard'; require '../includes/header.php'; ?>
<h1 class="h3 mb-3">Hello, <?= e($u['name']) ?></h1>
<div class="row g-3 mb-4"><?php foreach($cnt as $k=>$v): ?><div class="col-md-4"><div class="panel stat"><div class="n"><?= $v ?></div><?= e($k) ?></div></div><?php endforeach; ?></div>
<div class="panel"><div class="d-flex justify-content-between"><h2 class="h5">Recent requests</h2><a href="my-tickets.php">View all</a></div>
<?php if(!$recent): ?><p class="text-muted mb-0">No requests yet. <a href="create-ticket.php">Submit your first request</a>.</p><?php endif; ?>
<?php foreach($recent as $t): ?><div class="d-flex justify-content-between border-top py-2"><a href="<?= url('ticket.php?id='.$t['id']) ?>">#<?= $t['id'] ?> <?= e($t['subject']) ?></a><?= badge($t['status']) ?></div><?php endforeach; ?></div>
<?php require '../includes/footer.php'; ?>
