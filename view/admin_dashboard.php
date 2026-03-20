<?php
include 'includes/admin_check.php';
include 'includes/header.php';
?>

<main class="container py-5">

    <header class="mb-4">
        <h1>Gestion des MOOC</h1>
    </header>

    <?php if (!empty($message)): ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <section class="mb-5" aria-labelledby="add-mooc-title">
        <h2 id="add-mooc-title">Ajouter un MOOC</h2>

        <form method="post">
            <input type="hidden" name="action" value="ajouter">

            <div class="mb-3">
                <label for="titre" class="form-label">Titre</label>
                <input type="text" id="titre" name="titre" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" class="form-control" required></textarea>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Chemin de l'image</label>
                <input type="text" id="image" name="image" class="form-control">
            </div>

            <button type="submit" class="btn btn-success">
                Ajouter
            </button>
        </form>
    </section>

    <section aria-labelledby="list-mooc-title">
        <h3 id="list-mooc-title">Liste des MOOC</h3>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Titre</th>
                        <th scope="col">Description</th>
                        <th scope="col">Image</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($moocs as $mooc): ?>
                        <tr>
                            <td><?= $mooc['id'] ?></td>
                            <td><?= htmlspecialchars($mooc['titre']) ?></td>
                            <td><?= htmlspecialchars($mooc['description']) ?></td>
                            <td><?= htmlspecialchars($mooc['image']) ?></td>
                            <td>
                                <form method="post" class="d-inline">
                                    <input type="hidden" name="id" value="<?= $mooc['id'] ?>">
                                    <button type="submit" name="action" value="modifier"
                                            class="btn btn-primary btn-sm">
                                        Modifier
                                    </button>
                                </form>

                                <form method="post" class="d-inline delete-form">
                                    <input type="hidden" name="id" value="<?= $mooc['id'] ?>">
                                    <button type="submit" name="action" value="supprimer"
                                            class="btn btn-danger btn-sm">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
