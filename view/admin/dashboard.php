<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard - Administration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<link rel="stylesheet" href="/Projet_AJC-main/assets/css/admin.css?v=1.5">

</head>

<body>

<div class="container-fluid">

<div class="row">

<!-- MENU ADMIN -->
<nav class="col-md-2 d-md-block bg-dark sidebar" aria-label="Menu administration">

<div class="position-sticky pt-3">

<h1 class="text-white px-3 mb-4">
<i class="fas fa-shield-alt" aria-hidden="true"></i>
Admin Panel
</h1>

<ul class="nav flex-column">

<li class="nav-item">
<a class="nav-link text-white active"
href="index.php?page=admin_dashboard"
aria-current="page">
<i class="fas fa-chart-line" aria-hidden="true"></i>
Dashboard
</a>
</li>

<li class="nav-item">
<a class="nav-link text-white"
href="index.php?page=admin_moocs">
<i class="fas fa-graduation-cap" aria-hidden="true"></i>
MOOCs
</a>
</li>

<li class="nav-item">
<a class="nav-link text-white"
href="index.php?page=admin_livres">
<i class="fas fa-book" aria-hidden="true"></i>
Livres
</a>
</li>

<li class="nav-item">
<a class="nav-link text-white"
href="index.php?page=admin_users">
<i class="fas fa-users" aria-hidden="true"></i>
Utilisateurs
</a>
</li>

<li class="nav-item mt-3">
<a class="nav-link text-warning"
href="index.php?page=home">
<i class="fas fa-home" aria-hidden="true"></i>
Retour au site
</a>
</li>

<li class="nav-item">
<a class="nav-link text-danger"
href="index.php?page=admin_logout">
<i class="fas fa-sign-out-alt" aria-hidden="true"></i>
Déconnexion
</a>
</li>

</ul>

</div>

</nav>


<!-- CONTENU PRINCIPAL -->
<main class="col-md-10 ms-sm-auto px-md-4">

<header class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">

<h2 class="h2 mb-0">
<i class="fas fa-chart-line" aria-hidden="true"></i>
Tableau de bord
</h2>

</header>


<!-- STATISTIQUES -->
<section class="row mb-4" aria-label="Statistiques du site">

<div class="col-md-3 d-flex">

<article class="card text-white bg-primary h-100 w-100">

<div class="card-body">

<h3 class="card-title">
<i class="fas fa-graduation-cap" aria-hidden="true"></i>
MOOCs
</h3>

<p class="display-6 mb-0">
<?= intval($stats['moocs'] ?? 0); ?>
</p>

</div>

</article>

</div>


<div class="col-md-3 d-flex">

<article class="card text-white bg-success h-100 w-100">

<div class="card-body">

<h3 class="card-title">
<i class="fas fa-book" aria-hidden="true"></i>
Livres
</h3>

<p class="display-6 mb-0">
<?= intval($stats['livres'] ?? 0); ?>
</p>

</div>

</article>

</div>


<div class="col-md-3 d-flex">

<article class="card text-white bg-info h-100 w-100">

<div class="card-body">

<h3 class="card-title">
<i class="fas fa-users" aria-hidden="true"></i>
Utilisateurs
</h3>

<p class="display-6 mb-0">
<?= intval($stats['users'] ?? 0); ?>
</p>

</div>

</article>

</div>


<div class="col-md-3 d-flex">

<article class="card text-white bg-warning h-100 w-100">

<div class="card-body">

<h3 class="card-title">
<i class="fas fa-file-alt" aria-hidden="true"></i>
Documents
</h3>

<p class="display-6 mb-0">
<?= intval($stats['documents'] ?? 0); ?>
</p>

</div>

</article>

</div>

</section>


<!-- DERNIERS AJOUTS -->
<section aria-label="Derniers ajouts" class="row">


<div class="col-md-6">

<article class="card">

<header class="card-header bg-primary text-white">

<i class="fas fa-graduation-cap" aria-hidden="true"></i>
Derniers MOOCs

</header>

<div class="card-body">

<?php if (empty($derniers_moocs)): ?>

<p class="text-muted mb-0">Aucun MOOC trouvé.</p>

<?php else: ?>

<ul class="list-group list-group-flush">

<?php foreach ($derniers_moocs as $m): ?>

<li class="list-group-item">

<strong><?= htmlspecialchars($m['titre']); ?></strong>

<br>

<small class="text-muted">
<?= htmlspecialchars($m['date']); ?>
</small>

</li>

<?php endforeach; ?>

</ul>

<?php endif; ?>

</div>

</article>

</div>


<div class="col-md-6">

<article class="card">

<header class="card-header bg-info text-white">

<i class="fas fa-users" aria-hidden="true"></i>
Derniers utilisateurs

</header>

<div class="card-body">

<?php if (empty($derniers_users)): ?>

<p class="text-muted mb-0">Aucun utilisateur trouvé.</p>

<?php else: ?>

<ul class="list-group list-group-flush">

<?php foreach ($derniers_users as $u): ?>

<li class="list-group-item">

<strong><?= htmlspecialchars($u['username']); ?></strong>

<br>

<small class="text-muted">

ID: <?= intval($u['id']); ?>

- Rôle: <?= htmlspecialchars($u['role']); ?>

</small>

</li>

<?php endforeach; ?>

</ul>

<?php endif; ?>

</div>

</article>

</div>


</section>

</main>

</div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>