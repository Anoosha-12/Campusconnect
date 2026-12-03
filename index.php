<?php $title='Help centre'; require 'includes/header.php';
$q=trim($_GET['q']??''); $faqs=[];
if($q!==''){ $s=$pdo->prepare("SELECT * FROM faqs WHERE question LIKE ? OR answer LIKE ? OR category LIKE ? ORDER BY id DESC"); $l="%$q%"; $s->execute([$l,$l,$l]); }
else { $s=$pdo->query("SELECT * FROM faqs ORDER BY id DESC LIMIT 20"); }
$faqs=$s->fetchAll(); ?>
<section class="hero"><h1>Stuck on something? Get it sorted.</h1>
<p class="lead">Report a technical problem, ask about registration, or find an answer in seconds.</p>
<?php if(!user()): ?><a class="btn btn-accent btn-lg" href="<?= url('register.php') ?>">Create account</a> <a class="btn btn-outline-dark btn-lg" href="<?= url('login.php') ?>">Log in</a>
<?php else: ?><a class="btn btn-accent btn-lg" href="<?= url('student/create-ticket.php') ?>">Submit a request</a><?php endif; ?></section>
<div class="row g-4"><div class="col-lg-5"><div class="panel"><h2 class="h5">Ask the support assistant</h2>
<form id="ai-form" class="d-flex gap-2"><input id="ai-q" class="form-control" placeholder="e.g. How do I reset my password?" aria-label="Your question" required>
<button class="btn btn-ink">Ask</button></form><div id="ai-answers" aria-live="polite"></div></div></div>
<div class="col-lg-7" id="faq"><div class="panel"><h2 class="h5">Knowledge base</h2>
<form class="d-flex gap-2 mb-3"><input name="q" value="<?= e($q) ?>" class="form-control" placeholder="Search FAQs" aria-label="Search FAQs"><button class="btn btn-outline-dark">Search</button></form>
<?php if(!$faqs): ?><p class="text-muted">No FAQs match “<?= e($q) ?>”. Try another word or submit a request.</p><?php endif; ?>
<div class="accordion"><?php foreach($faqs as $i=>$f): ?>
<div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#f<?= $i ?>"><?= e($f['question']) ?></button></h3>
<div id="f<?= $i ?>" class="accordion-collapse collapse"><div class="accordion-body"><?= nl2br(e($f['answer'])) ?><div class="small text-muted mt-2"><?= e($f['category']) ?></div></div></div></div>
<?php endforeach; ?></div></div></div></div>
<?php require 'includes/footer.php'; ?>
