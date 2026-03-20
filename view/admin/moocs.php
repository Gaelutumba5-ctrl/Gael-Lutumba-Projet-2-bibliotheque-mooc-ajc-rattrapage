<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des MOOCs - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Projet_AJC-main/assets/css/admin.css?v=1.5">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 d-md-block bg-dark sidebar" aria-label="Menu administration">
                <div class="position-sticky pt-3">
                    <h1 class="text-white px-3 mb-4">
                        <i class="fas fa-shield-alt" aria-hidden="true"></i> Admin Panel
                    </h1>

                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link text-white" href="index.php?page=admin_dashboard">
                                <i class="fas fa-chart-line" aria-hidden="true"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white active" href="index.php?page=admin_moocs" aria-current="page">
                                <i class="fas fa-graduation-cap" aria-hidden="true"></i> MOOCs
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="index.php?page=admin_livres">
                                <i class="fas fa-book" aria-hidden="true"></i> Livres
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="index.php?page=admin_users">
                                <i class="fas fa-users" aria-hidden="true"></i> Utilisateurs
                            </a>
                        </li>
                        <li class="nav-item mt-3">
                            <a class="nav-link text-warning" href="index.php?page=home">
                                <i class="fas fa-home" aria-hidden="true"></i> Retour au site
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-danger" href="index.php?page=admin_logout">
                                <i class="fas fa-sign-out-alt" aria-hidden="true"></i> Déconnexion
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <main class="col-md-10 ms-sm-auto px-md-4">
                <header class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h2 class="mb-0">
                        <i class="fas fa-graduation-cap" aria-hidden="true"></i> Gestion des MOOCs
                    </h2>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="index.php?page=admin_mooc_create" class="btn btn-primary">
                            <i class="fas fa-plus" aria-hidden="true"></i> Nouveau MOOC
                        </a>
                    </div>
                </header>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert" aria-live="polite">
                        <i class="fas fa-check-circle" aria-hidden="true"></i> <?= htmlspecialchars($success); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                    </div>
                <?php endif; ?>

                <section aria-label="Liste des MOOCs">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th scope="col"><i class="fas fa-hashtag" aria-hidden="true"></i> ID</th>
                                            <th scope="col"><i class="fas fa-heading" aria-hidden="true"></i> Titre</th>
                                            <th scope="col"><i class="fas fa-calendar" aria-hidden="true"></i> Date</th>
                                            <th scope="col"><i class="fas fa-cogs" aria-hidden="true"></i> Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($moocs)): ?>
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-4">
                                                    <i class="fas fa-graduation-cap fa-2x mb-2" aria-hidden="true"></i>
                                                    <br>Aucun MOOC trouvé.
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($moocs as $m): ?>
                                                <tr>
                                                    <td><?= intval($m['id']); ?></td>
                                                    <td><strong><?= htmlspecialchars($m['titre']); ?></strong></td>
                                                    <td><?= htmlspecialchars($m['date']); ?></td>
                                                    <td>
                                                        <div class="btn-group" role="group" aria-label="Actions MOOC">
                                                            <a href="index.php?page=admin_mooc_edit&id=<?= intval($m['id']); ?>" class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-edit" aria-hidden="true"></i> Éditer
                                                            </a>
                                                            <a href="index.php?page=admin_mooc_delete&id=<?= intval($m['id']); ?>"
                                                               class="btn btn-sm btn-outline-danger js-confirm-delete"
                                                               data-confirm="Êtes-vous sûr de vouloir supprimer ce MOOC ?">
                                                                <i class="fas fa-trash" aria-hidden="true"></i> Supprimer
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/Projet_AJC-main/assets/js/adminmoocconfirm.js"></script>
</body>
</html>