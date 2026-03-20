<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $isEdit ? 'Modifier' : 'Créer' ?> un MOOC - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Projet_AJC-main/assets/css/admin.css?v=1.5">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 d-md-block bg-dark sidebar" aria-label="Menu administration">
                <div class="position-sticky pt-3">
                    <h1 class="text-white px-3 mb-0">
                        <i class="fas fa-shield-alt" aria-hidden="true"></i> Admin Panel
                    </h1>

                    <ul class="nav flex-column mt-3">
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
                        <i class="fas fa-graduation-cap" aria-hidden="true"></i> <?= $isEdit ? 'Modifier' : 'Créer' ?> un MOOC
                    </h2>
                    <a href="index.php?page=admin_moocs" class="btn btn-secondary">
                        <i class="fas fa-arrow-left" aria-hidden="true"></i> Retour
                    </a>
                </header>

                <?php if (!empty($message)): ?>
                    <div class="alert alert-<?= htmlspecialchars($type) ?> alert-dismissible fade show" role="alert" aria-live="polite">
                        <?= htmlspecialchars($message) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                    </div>
                <?php endif; ?>

                <section aria-label="Formulaire MOOC">
                    <form method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="titre" class="form-label">Titre *</label>
                                    <input type="text" class="form-control" id="titre" name="titre"
                                           value="<?= htmlspecialchars($mooc['titre'] ?? '') ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description *</label>
                                    <textarea class="form-control" id="description" name="description" rows="4" required><?= htmlspecialchars($mooc['description'] ?? '') ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="image_url">Image</label>
                                    <div class="input-group mb-2">
                                        <input type="text" class="form-control" id="image_url" name="image_url"
                                               placeholder="URL de l'image (ex: https://...)"
                                               value="<?= htmlspecialchars($mooc['image'] ?? '') ?>">
                                    </div>

                                    <div class="text-center my-2"><strong>OU</strong></div>

                                    <input type="file" class="form-control" id="image_file" name="image_file"
                                           accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
                                    <small class="text-muted">Formats acceptés : JPG, JPEG, PNG, GIF, WEBP (max 5 Mo)</small>

                                    <?php if (!empty($mooc['image'])): ?>
                                        <div class="mt-2">
                                            <img src="../<?= htmlspecialchars($mooc['image']) ?>"
                                                 id="image_preview"
                                                 alt="Aperçu de l'image du MOOC"
                                                 style="max-width: 200px; max-height: 150px; object-fit: cover;">
                                        </div>
                                    <?php else: ?>
                                        <img id="image_preview" src="#" alt="Aperçu de l'image du MOOC"
                                             style="max-width: 200px; max-height: 150px; display: none; margin-top: 10px; object-fit: cover;">
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="video_url">Vidéo</label>
                                    <div class="input-group mb-2">
                                        <input type="text" class="form-control" id="video_url" name="video_url"
                                               placeholder="URL de la vidéo (YouTube, etc.)"
                                               value="<?= htmlspecialchars($mooc['video'] ?? '') ?>">
                                    </div>

                                    <div class="text-center my-2"><strong>OU</strong></div>

                                    <input type="file" class="form-control" id="video_file" name="video_file"
                                           accept="video/mp4,video/avi,video/quicktime,video/webm">
                                    <small class="text-muted">Formats acceptés : MP4, AVI, MOV, WEBM (max 100 Mo)</small>

                                    <?php if (!empty($mooc['video']) && !filter_var($mooc['video'], FILTER_VALIDATE_URL)): ?>
                                        <div class="mt-2 alert alert-info" role="alert" aria-live="polite">
                                            <i class="fas fa-video" aria-hidden="true"></i> Vidéo actuelle : <?= htmlspecialchars(basename($mooc['video'])) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="audio_url">Audio (MP3)</label>
                                    <div class="input-group mb-2">
                                        <input type="text" class="form-control" id="audio_url" name="audio_url"
                                               placeholder="URL de l'audio"
                                               value="<?= htmlspecialchars($mooc['audio'] ?? '') ?>">
                                    </div>

                                    <div class="text-center my-2"><strong>OU</strong></div>

                                    <input type="file" class="form-control" id="audio_file" name="audio_file"
                                           accept="audio/mpeg,audio/wav,audio/ogg,audio/aac,audio/mp4">
                                    <small class="text-muted">Formats acceptés : MP3, WAV, OGG, AAC, M4A (max 50 Mo)</small>

                                    <?php if (!empty($mooc['audio']) && !filter_var($mooc['audio'], FILTER_VALIDATE_URL)): ?>
                                        <div class="mt-2 alert alert-info" role="alert" aria-live="polite">
                                            <i class="fas fa-music" aria-hidden="true"></i> Audio actuel : <?= htmlspecialchars(basename($mooc['audio'])) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="duree" class="form-label">Durée</label>
                                    <input type="text" class="form-control" id="duree" name="duree"
                                           placeholder="Ex: 6 semaines"
                                           value="<?= htmlspecialchars($mooc['duree'] ?? '') ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="effort" class="form-label">Effort</label>
                                    <input type="text" class="form-control" id="effort" name="effort"
                                           placeholder="Ex: 15 heures"
                                           value="<?= htmlspecialchars($mooc['effort'] ?? '') ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="rythme" class="form-label">Rythme</label>
                                    <select class="form-select" id="rythme" name="rythme">
                                        <option value="">-- Choisir --</option>
                                        <option value="Auto-rythmé" <?= ($mooc['rythme'] ?? '') == 'Auto-rythmé' ? 'selected' : '' ?>>Auto-rythmé</option>
                                        <option value="Guidé" <?= ($mooc['rythme'] ?? '') == 'Guidé' ? 'selected' : '' ?>>Guidé</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="quizz" class="form-label">Quiz (HTML)</label>
                                    <textarea class="form-control" id="quizz" name="quizz" rows="5" placeholder="<strong>Question :</strong> ...?"><?= htmlspecialchars($mooc['quizz'] ?? '') ?></textarea>
                                    <small class="text-muted">Vous pouvez utiliser du HTML</small>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save" aria-hidden="true"></i> <?= $isEdit ? 'Mettre à jour' : 'Créer' ?>
                            </button>
                            <a href="index.php?page=admin_moocs" class="btn btn-secondary">Annuler</a>
                        </div>
                    </form>
                </section>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/Projet_AJC-main/assets/js/adminmooc.js"></script>
</body>
</html>