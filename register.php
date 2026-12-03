<?php require 'includes/auth.php'; $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check();
  $n=trim($_POST['name']??''); $em=strtolower(trim($_POST['email']??'')); $p=$_POST['password']??'';
  if($n===''||!filter_var($em,FILTER_VALIDATE_EMAIL)) $err='Enter your name and a valid email.';
  elseif(strlen($p)<8) $err='Password must be at least 8 characters.';
  else { $c=$pdo->prepare('SELECT id FROM users WHERE email=?'); $c->execute([$em]);
    if($c->fetch()) $err='An account with this email already exists.';
    else { $pdo->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,'student')")->execute([$n,$em,password_hash($p,PASSWORD_DEFAULT)]);
      flash('Account created. You can log in now.'); redirect('login.php'); } } }
$title='Create account'; require 'includes/header.php'; ?>
<div class="panel mx-auto" style="max-width:420px"><h1 class="h4">Create your account</h1>
<?php if($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?>
<label class="form-label">Full name</label><input name="name" class="form-control mb-3" required value="<?= e($_POST['name']??'') ?>">
<label class="form-label">University email</label><input type="email" name="email" class="form-control mb-3" required value="<?= e($_POST['email']??'') ?>">
<label class="form-label">Password</label><input type="password" name="password" class="form-control mb-3" minlength="8" required>
<button class="btn btn-ink w-100">Create account</button></form></div>
<?php require 'includes/footer.php'; ?>
