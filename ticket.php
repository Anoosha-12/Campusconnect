<?php require 'includes/auth.php'; require_login(); $u=user(); $id=(int)($_GET['id']??0);
$s=$pdo->prepare('SELECT t.*,us.name student FROM tickets t JOIN users us ON us.id=t.user_id WHERE t.id=?'); $s->execute([$id]); $t=$s->fetch();
if(!$t || ($u['role']!=='admin' && $t['user_id']!=$u['id'])){ http_response_code(404); exit('Ticket not found.'); }
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check();
  $m=trim($_POST['message']??'');
  if($m!=='') $pdo->prepare('INSERT INTO ticket_responses(ticket_id,user_id,message) VALUES(?,?,?)')->execute([$id,$u['id'],$m]);
  if($u['role']==='admin' && in_array($_POST['status']??'',STATUSES)) $pdo->prepare('UPDATE tickets SET status=? WHERE id=?')->execute([$_POST['status'],$id]);
  else $pdo->prepare('UPDATE tickets SET updated_at=NOW() WHERE id=?')->execute([$id]);
  flash('Ticket updated.'); redirect('ticket.php?id='.$id); }
$r=$pdo->prepare('SELECT r.*,us.name,us.role FROM ticket_responses r JOIN users us ON us.id=r.user_id WHERE ticket_id=? ORDER BY r.id'); $r->execute([$id]); $replies=$r->fetchAll();
$title='Ticket #'.$id; require 'includes/header.php'; ?>
<div class="panel mb-3"><div class="d-flex justify-content-between"><h1 class="h4">#<?= $id ?> <?= e($t['subject']) ?></h1><?= badge($t['status']) ?></div>
<p class="text-muted small"><?= e($t['student']) ?> · <?= e($t['category']) ?> · <?= e($t['priority']) ?> priority · <?= e($t['created_at']) ?></p><p><?= nl2br(e($t['description'])) ?></p></div>
<div class="panel"><h2 class="h5">Conversation</h2>
<?php if(!$replies): ?><p class="text-muted">No replies yet.</p><?php endif; ?>
<?php foreach($replies as $x): ?><div class="reply <?= $x['role']==='admin'?'staff':'' ?>"><strong><?= e($x['name']) ?><?= $x['role']==='admin'?' (support)':'' ?></strong> <span class="small text-muted"><?= e($x['created_at']) ?></span><br><?= nl2br(e($x['message'])) ?></div><?php endforeach; ?>
<?php if($t['status']!=='Resolved' || $u['role']==='admin'): ?>
<form method="post"><?= csrf_field() ?><textarea name="message" rows="3" class="form-control mb-2" placeholder="Write a reply"></textarea>
<?php if($u['role']==='admin'): ?><select name="status" class="form-select mb-2 w-auto"><?php foreach(STATUSES as $st) echo "<option".($st===$t['status']?' selected':'').">$st</option>"; ?></select><?php endif; ?>
<button class="btn btn-ink">Send</button></form><?php else: ?><p class="text-muted mb-0">This request is resolved. Submit a new one if the problem returns.</p><?php endif; ?></div>
<?php require 'includes/footer.php'; ?>
