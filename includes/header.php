<?php require_once __DIR__.'/auth.php'; $u=user(); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title ?? 'CampusConnect') ?> · CampusConnect</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<link href="<?= url('assets/css/style.css') ?>" rel="stylesheet"></head><body>
<nav class="navbar navbar-expand-md cc-nav"><div class="container">
<a class="navbar-brand" href="<?= url() ?>">Campus<b>Connect</b></a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="nav"><ul class="navbar-nav ms-auto align-items-md-center gap-md-2">
<li class="nav-item"><a class="nav-link" href="<?= url('index.php#faq') ?>">Help centre</a></li>
<?php if(!$u): ?>
<li class="nav-item"><a class="nav-link" href="<?= url('login.php') ?>">Log in</a></li>
<li class="nav-item"><a class="btn btn-accent" href="<?= url('register.php') ?>">Create account</a></li>
<?php elseif($u['role']==='admin'): ?>
<li class="nav-item"><a class="nav-link" href="<?= url('admin/dashboard.php') ?>">Dashboard</a></li>
<li class="nav-item"><a class="nav-link" href="<?= url('admin/manage-tickets.php') ?>">Tickets</a></li>
<li class="nav-item"><a class="nav-link" href="<?= url('admin/manage-faqs.php') ?>">FAQs</a></li>
<li class="nav-item"><a class="nav-link" href="<?= url('logout.php') ?>">Log out</a></li>
<?php else: ?>
<li class="nav-item"><a class="nav-link" href="<?= url('student/dashboard.php') ?>">Dashboard</a></li>
<li class="nav-item"><a class="nav-link" href="<?= url('student/my-tickets.php') ?>">My tickets</a></li>
<li class="nav-item"><a class="btn btn-accent" href="<?= url('student/create-ticket.php') ?>">New request</a></li>
<li class="nav-item"><a class="nav-link" href="<?= url('logout.php') ?>">Log out</a></li>
<?php endif; ?></ul></div></div></nav>
<main class="container py-4">
<?php if($m=flash()): ?><div class="alert alert-success"><?= e($m) ?></div><?php endif; ?>
