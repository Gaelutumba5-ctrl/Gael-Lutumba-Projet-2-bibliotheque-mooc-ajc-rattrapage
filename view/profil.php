<?php include 'includes/header.php'; ?>

<main class="container d-flex flex-column align-items-center justify-content-center min-vh-80">

    <section class="w-100 profil-section" style="max-width:600px;">
        
        <div class="mb-4 text-center">
            <h1>Mon profil</h1>
            </div>


        <?php if (isset($success)): ?>
            <div class="alert alert-success text-center" role="alert" aria-live="polite">
                <?= htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($messages)): ?>
            <div class="alert alert-danger" role="alert" aria-live="assertive">
                <ul class="mb-0">
                    <?php foreach ($messages as $message): ?>
                        <li><?= htmlspecialchars($message) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="index.php?page=profil" novalidate>

            <fieldset>
                <legend class="h2">Informations personnelles</legend>

                <div class="mb-3">
                    <label for="username" class="form-label">Nom d'utilisateur</label>
                    <input type="text"
                           class="form-control"
                           id="username"
                           name="username"
                           autocomplete="username"
                           value="<?= htmlspecialchars($user['username']) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Adresse e-mail</label>
                    <input type="email"
                           class="form-control"
                           id="email"
                           name="email"
                           autocomplete="email"
                           value="<?= htmlspecialchars($user['email']) ?>"
                           required>
                </div>
            </fieldset>

            <fieldset class="mt-4">
                <legend class="h3">Changer le mot de passe</legend>

                <div class="mb-3">
                    <label for="new_password" class="form-label">Nouveau mot de passe</label>
                    <input type="password"
                           class="form-control"
                           id="new_password"
                           name="new_password"
                           autocomplete="new-password">
                </div>

                <div class="mb-4">
                    <label for="confirm_password" class="form-label">Confirmer le mot de passe</label>
                    <input type="password"
                           class="form-control"
                           id="confirm_password"
                           name="confirm_password"
                           autocomplete="new-password">
                </div>
            </fieldset>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">
                    Mettre à jour mon profil
                </button>
            </div>

        </form>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
