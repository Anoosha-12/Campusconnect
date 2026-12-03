<?php require '../includes/auth.php'; require_login('admin');
$f=$_GET['status']??''; $sql='SELECT t.*,u.name student FROM tickets t JOIN users u ON u.id=t.user_id'; $a=[];
if(in_array($f,STATUSES)){ $sql.=' WHERE t.status=?'; $a[]=$f; } $sql.=' ORDER BY t.created_at DESC';
$s=$pdo->prepare($sql); $s->execute($a); $rows=$s->fetchAll();
$title='Manage tickets'; require '../includes/header.php'; ?>
<div class="d-flex justify-content-between mb-3"><h1 class="h3">All tickets</h1>
<form class="d-flex gap-2"><select name="status" class="form-select" onchange="this.form.submit()"><option value="">All statuses</option><?php foreach(STATUSES as $st) echo "<option".($st===$f?' selected':'').">$st</option>"; ?></select></form></div>
<div class="panel table-responsive"><table class="table mb-0"><thead><tr><th>#</th><th>Subject</th><th>Student</th><th>Category</th><th>Priority</th><th>Status</th></tr></thead><tbody>
<?php foreach($rows as $t): ?><tr><td><?= $t['id'] ?></td><td><a href="<?= url('ticket.php?id='.$t['id']) ?>"><?= e($t['subject']) ?></a></td><td><?= e($t['student']) ?></td><td><?= e($t['category']) ?></td><td><?= e($t['priority']) ?></td><td><?= badge($t['status']) ?></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="6" class="text-muted">No tickets match this filter.</td></tr><?php endif; ?></tbody></table></div>
<?php require '../includes/footer.php'; ?>
