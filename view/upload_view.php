<?php include 'includes/header.php'; ?>

<main class="container my-5">

    <section class="text-center mb-4">
        <h1 class="text-center mb-3">Documents numérique</h1>
        <p class="text-center text-muted mb-0">Partagez et consultez des documents informatiques utiles.</p>
    </section>

<?php
$categories = [
    ['label' => 'Bibliotheque', 'url' => 'index.php?page=bibliotheque'],
    ['label' => 'Articles', 'url' => 'index.php?page=articles'],
    ['label' => 'Documents', 'url' => 'index.php?page=doc'],
    ['label' => 'Livres', 'url' => 'index.php?page=livres'],
];
?>

<div class="row mt-4 justify-content-center">
    <?php foreach ($categories as $cat): ?>
        <div class="col-6 col-md-2 mb-2">
            <a href="<?= htmlspecialchars($cat['url']) ?>" class="btn btn-outline-dark w-100">
                <?= htmlspecialchars($cat['label']) ?>
            </a>
        </div>
    <?php endforeach; ?>
</div>

    <?php if (!empty($message)): ?>
        <div class="alert alert-<?= htmlspecialchars($type) ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['user_id'])): ?>

        <section class="card shadow-sm mb-4">
            <div class="card-body py-3">

                <h2 class="card-title mb-2">Partager un document informatique</h2>

                <form method="post" enctype="multipart/form-data" class="mt-2">
                    <div class="mb-2">
                        <label for="document" class="form-label mb-1">Choisir un fichier</label>
                        <input type="file" name="document" id="document" class="form-control" required>
                        <small class="text-muted">Formats autorisés : PDF, DOC, DOCX, PPTX, TXT, ODT, XLSX</small>
                    </div>

                    <button type="submit" class="btn btn-primary mt-2">
                        <i class="fas fa-upload" aria-hidden="true"></i> Uploader
                    </button>
                </form>

                <p class="mt-2 mb-0 text-muted">
                    <small><strong>Astuce :</strong> privilégiez des fichiers légers pour un accès rapide et plus écologique.</small>
                </p>

            </div>
        </section>

    <?php else: ?>
        <div class="alert alert-warning text-center" role="alert">
            Vous devez être <a href="index.php?page=connexion" class="alert-link">connecté</a> pour uploader des documents.
        </div>
    <?php endif; ?>

    <h3 class="mt-5 mb-3 ">📁 Documents disponibles</h3>

    <?php if (!empty($documents)): ?>
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">📄 Nom du document</th>
                        <th scope="col">📅 Date d'upload</th>
                        <th scope="col">⬇️ Télécharger</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($documents as $doc): ?>
                        <tr>
                            <td><?= htmlspecialchars($doc['nom']) ?></td>
                            <td><?= date('d/m/Y à H:i', strtotime($doc['upload_time'])) ?></td>
                            <td>
                                <a href="<?= htmlspecialchars($doc['chemin']) ?>"
                                   class="btn btn-sm btn-outline-primary"
                                   download
                                   aria-label="Télécharger <?= htmlspecialchars($doc['nom']) ?>">
                                    <i class="fas fa-download" aria-hidden="true"></i> Télécharger
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center" role="alert">
            ℹ️ Aucun document n'a encore été uploadé.
        </div>
    <?php endif; ?>

</main>

<?php include 'includes/footer.php'; ?>
