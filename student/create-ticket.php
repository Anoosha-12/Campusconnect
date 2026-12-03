<?php require '../includes/auth.php'; require_login('student'); $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check();
  $sub=trim($_POST['subject']??''); $cat=$_POST['category']??''; $pri=$_POST['priority']??'Medium'; $d=trim($_POST['description']??'');
  if($sub===''||$d===''||!in_array($cat,CATEGORIES)||!in_array($pri,['Low','Medium','High'])) $err='Fill in every field.';
  else { $pdo->prepare('INSERT INTO tickets(user_id,subject,category,priority,description) VALUES(?,?,?,?,?)')->execute([user()['id'],$sub,$cat,$pri,$d]);
    flash('Request submitted. We will reply here.'); redirect('student/my-tickets.php'); } }
$title='New request'; require '../includes/header.php'; ?>
<div class="panel mx-auto" style="max-width:640px"><h1 class="h4">Submit a support request</h1>
<?php if($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?>
<label class="form-label">Subject</label><input name="subject" class="form-control mb-3" maxlength="150" required value="<?= e($_POST['subject']??'') ?>">
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Category</label><select name="category" class="form-select"><?php foreach(CATEGORIES as $c) echo "<option>".e($c)."</option>"; ?></select></div>
<div class="col-md-6 mb-3"><label class="form-label">Priority</label><select name="priority" class="form-select"><option>Low</option><option selected>Medium</option><option>High</option></select></div></div>
<label class="form-label">What happened?</label><textarea name="description" rows="6" class="form-control mb-3" required><?= e($_POST['description']??'') ?></textarea>
<button class="btn btn-ink">Submit request</button></form></div>
<?php require '../includes/footer.php'; ?>
