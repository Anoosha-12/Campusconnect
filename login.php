<?php require 'includes/auth.php'; $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check();
  $s=$pdo->prepare('SELECT * FROM users WHERE email=?'); $s->execute([strtolower(trim($_POST['email']??''))]); $u=$s->fetch();
  if($u && password_verify($_POST['password']??'',$u['password'])){
    session_regenerate_id(true); $_SESSION['user']=['id'=>$u['id'],'name'=>$u['name'],'role'=>$u['role']];
    redirect($u['role']==='admin'?'admin/dashboard.php':'student/dashboard.php'); }
  $err='Email or password is incorrect.'; }
$title='Log in'; require 'includes/header.php'; ?>
<div class="panel mx-auto" style="max-width:420px"><h1 class="h4">Log in</h1>
<?php if($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?>
<label class="form-label">Email</label><input type="email" name="email" class="form-control mb-3" required>
<label class="form-label">Password</label><input type="password" name="password" class="form-control mb-3" required>
<button class="btn btn-ink w-100">Log in</button></form>
<p class="mt-3 mb-0 small">New here? <a href="<?= url('register.php') ?>">Create an account</a></p></div>
<?php require 'includes/footer.php'; ?>
