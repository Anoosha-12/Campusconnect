<?php require '../includes/auth.php'; require_login('admin');
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check(); $a=$_POST['action']??'';
  if($a==='delete') $pdo->prepare('DELETE FROM faqs WHERE id=?')->execute([(int)$_POST['id']]);
  elseif(trim($_POST['question']??'')!=='' && trim($_POST['answer']??'')!=='' && in_array($_POST['category']??'',CATEGORIES)){
    if($a==='update') $pdo->prepare('UPDATE faqs SET question=?,answer=?,category=? WHERE id=?')->execute([trim($_POST['question']),trim($_POST['answer']),$_POST['category'],(int)$_POST['id']]);
    else $pdo->prepare('INSERT INTO faqs(question,answer,category) VALUES(?,?,?)')->execute([trim($_POST['question']),trim($_POST['answer']),$_POST['category']]); }
  flash('FAQs saved.'); redirect('admin/manage-faqs.php'); }
$faqs=$pdo->query('SELECT * FROM faqs ORDER BY id DESC')->fetchAll();
$edit=null; if(isset($_GET['edit'])) foreach($faqs as $f) if($f['id']==(int)$_GET['edit']) $edit=$f;
$title='Manage FAQs'; require '../includes/header.php'; ?>
<h1 class="h3 mb-3">Knowledge base</h1><div class="row g-3"><div class="col-lg-5"><div class="panel"><h2 class="h5"><?= $edit?'Edit FAQ':'Add FAQ' ?></h2>
<form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="<?= $edit?'update':'add' ?>"><input type="hidden" name="id" value="<?= $edit['id']??'' ?>">
<input name="question" class="form-control mb-2" placeholder="Question" required value="<?= e($edit['question']??'') ?>">
<textarea name="answer" rows="5" class="form-control mb-2" placeholder="Answer" required><?= e($edit['answer']??'') ?></textarea>
<select name="category" class="form-select mb-3"><?php foreach(CATEGORIES as $c) echo "<option".(($edit['category']??'')===$c?' selected':'').">".e($c)."</option>"; ?></select>
<button class="btn btn-ink"><?= $edit?'Save changes':'Add FAQ' ?></button></form></div></div>
<div class="col-lg-7"><div class="panel"><?php foreach($faqs as $f): ?><div class="border-bottom py-2"><strong><?= e($f['question']) ?></strong><div class="small text-muted"><?= e($f['category']) ?></div>
<a href="?edit=<?= $f['id'] ?>" class="btn btn-sm btn-outline-dark mt-1">Edit</a>
<form method="post" class="d-inline" onsubmit="return confirm('Delete this FAQ?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $f['id'] ?>"><button class="btn btn-sm btn-outline-danger mt-1">Delete</button></form></div><?php endforeach; ?>
<?php if(!$faqs): ?><p class="text-muted mb-0">No FAQs yet. Add the first one.</p><?php endif; ?></div></div></div>
<?php require '../includes/footer.php'; ?>
