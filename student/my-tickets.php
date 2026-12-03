<?php require '../includes/auth.php'; require_login('student');
$s=$pdo->prepare('SELECT * FROM tickets WHERE user_id=? ORDER BY created_at DESC'); $s->execute([user()['id']]); $rows=$s->fetchAll();
$title='My tickets'; require '../includes/header.php'; ?>
<div class="d-flex justify-content-between mb-3"><h1 class="h3">My requests</h1><a class="btn btn-accent" href="create-ticket.php">New request</a></div>
<div class="panel table-responsive"><table class="table mb-0"><thead><tr><th>#</th><th>Subject</th><th>Category</th><th>Status</th><th>Updated</th></tr></thead><tbody>
<?php foreach($rows as $t): ?><tr><td><?= $t['id'] ?></td><td><a href="<?= url('ticket.php?id='.$t['id']) ?>"><?= e($t['subject']) ?></a></td><td><?= e($t['category']) ?></td><td><?= badge($t['status']) ?></td><td><?= e($t['updated_at']) ?></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="5" class="text-muted">You have not submitted any requests yet.</td></tr><?php endif; ?></tbody></table></div>
<?php require '../includes/footer.php'; ?>
