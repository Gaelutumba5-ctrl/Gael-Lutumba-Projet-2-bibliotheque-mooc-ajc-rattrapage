<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $isEdit ? 'Modifier' : 'Créer' ?> un Livre - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Projet_AJC-main/assets/css/admin.css?v=1.5">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-md-block bg-dark sidebar" aria-label="Menu administration">
            <div class="position-sticky pt-3">
                <h1 class="text-white px-3 mb-4 ">
                    <i class="fas fa-shield-alt" aria-hidden="true"></i> Admin Panel
                </h1>

                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="index.php?page=admin_dashboard">
                            <i class="fas fa-chart-line" aria-hidden="true"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="index.php?page=admin_moocs">
                            <i class="fas fa-graduation-cap" aria-hidden="true"></i> MOOCs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white active" href="index.php?page=admin_livres" aria-current="page">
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
                    <i class="fas fa-book" aria-hidden="true"></i> <?= $isEdit ? 'Modifier' : 'Créer' ?> un Livre
                </h2>
                <a href="index.php?page=admin_livres" class="btn btn-secondary">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i> Retour
                </a>
            </header>

            <?php if (!empty($message)): ?>
                <div class="alert alert-<?= htmlspecialchars($type) ?> alert-dismissible fade show" role="alert" aria-live="polite">
                    <?= htmlspecialchars($message) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            <?php endif; ?>

            <section aria-label="Formulaire livre">
                <form method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="titre" class="form-label">Titre *</label>
                                <input type="text" class="form-control" id="titre" name="titre"
                                       value="<?= htmlspecialchars($livre['titre'] ?? '') ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="auteur" class="form-label">Auteur *</label>
                                <input type="text" class="form-control" id="auteur" name="auteur"
                                       value="<?= htmlspecialchars($livre['auteur'] ?? '') ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description *</label>
                                <textarea class="form-control" id="description" name="description" rows="4" required><?= htmlspecialchars($livre['description'] ?? '') ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="image_url">Image</label>
                                <div class="input-group mb-2">
                                    <input type="text" class="form-control" id="image_url" name="image_url"
                                           placeholder="URL de l'image (ex: https://...)"
                                           value="<?= htmlspecialchars($livre['image'] ?? '') ?>">
                                </div>

                                <div class="text-center my-2"><strong>OU</strong></div>

                                <input type="file" class="form-control" id="image_file" name="image_file"
                                       accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
                                <small class="text-muted">Formats acceptés : JPG, JPEG, PNG, GIF, WEBP (max 5 Mo)</small>

                                <?php if (!empty($livre['image'])): ?>
                                    <div class="mt-2">
                                        <img src="../<?= htmlspecialchars($livre['image']) ?>"
                                             id="image_preview"
                                             alt="Aperçu de l'image du livre"
                                             style="max-width: 200px; max-height: 150px; object-fit: cover;">
                                    </div>
                                <?php else: ?>
                                    <img id="image_preview" src="#" alt="Aperçu de l'image du livre"
                                         style="max-width: 200px; max-height: 150px; display: none; margin-top: 10px; object-fit: cover;">
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="fichier_url">Fichier</label>
                                <input type="text" class="form-control" id="fichier_url" name="fichier_url"
                                       placeholder="URL du fichier"
                                       value="<?= htmlspecialchars($livre['fichier'] ?? '') ?>">
                            </div>

                            <div class="mb-3">
                                <label for="lien" class="form-label">Lien de lecture en ligne</label>
                                <input type="url"
                                       class="form-control"
                                       id="lien"
                                       name="lien"
                                       placeholder="https://..."
                                       value="<?= htmlspecialchars($livre['lien'] ?? '') ?>">
                                <small class="text-muted">
                                    Lien externe (Google Books, PDF en ligne, site officiel…)
                                </small>
                            </div>

                            <div class="text-center my-2"><strong>OU</strong></div>

                            <input type="file" class="form-control" id="fichier_file" name="fichier_file"
                                   accept=".pdf,.doc,.docx,.txt,.epub,.mobi,.azw,.azw3,.fb2,.rtf,.odt,.xls,.xlsx,.ppt,.pptx,.zip,.rar">
                            <small class="text-muted">Formats acceptés : PDF, DOC, DOCX, TXT, EPUB, MOBI, AZW, AZW3, FB2, RTF, ODT, XLS, XLSX, PPT, PPTX, ZIP, RAR (max 50 Mo)</small>

                            <?php if (!empty($livre['fichier']) && !filter_var($livre['fichier'], FILTER_VALIDATE_URL)): ?>
                                <div class="mt-2 alert alert-info" role="alert" aria-live="polite">
                                    <i class="fas fa-file" aria-hidden="true"></i> Fichier actuel : <?= htmlspecialchars(basename($livre['fichier'])) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save" aria-hidden="true"></i> <?= $isEdit ? 'Mettre à jour' : 'Créer' ?>
                        </button>
                        <a href="index.php?page=admin_livres" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </section>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="/Projet_AJC-main/assets/js/adminlivre.js"></script>
</body>
</html>