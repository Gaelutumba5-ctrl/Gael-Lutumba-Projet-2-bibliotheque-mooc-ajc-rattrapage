<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' - Centre AJC' : 'Centre AJC' ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/Projet_AJC-main/assets/css/style.css?v=2.0">

    <?php
$current_page = $_GET['page'] ?? '';

if ($current_page === 'mooc'): ?>
    <link rel="stylesheet" href="/Projet_AJC-main/assets/css/mooc.css">
    <link rel="stylesheet" href="/Projet_AJC-main/assets/css/footer.css">
<?php elseif ($current_page === 'bibliotheque' || $current_page === 'livres' || $current_page === 'doc' || $current_page === 'articles'): ?>
    <link rel="stylesheet" href="/Projet_AJC-main/assets/css/bibli.css?v=2.0">
<?php endif; ?>

<?php
// JS spécifiques
if ($current_page === 'articles'): ?>
    <script src="/Projet_AJC-main/assets/js/articles.js" defer></script>
<?php elseif ($current_page === 'livres'): ?>
    <script src="/Projet_AJC-main/assets/js/livres-loadmore.js" defer></script>
<?php endif; ?>
<?php if ($current_page === 'livres'): ?>
    <script src="/Projet_AJC-main/assets/js/livres-search.js" defer></script>
<?php endif; ?>
</head>
<body>

<header role="banner" style="margin-bottom:0; padding-bottom:0;">
    <h1 class="visually-hidden">Centre AJC - Portail de formation</h1>

    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between">

            <a href="index.php?page=home" class="d-flex align-items-center me-4">
                <img src="/Projet_AJC-main/assets/images/logo ajc.png" alt="Logo Centre AJC" width="100">
            </a>

            <nav class="flex-grow-1" aria-label="Menu principal">
                <ul class="nav justify-content-center mb-0">

                    <li class="nav-item">
                        <a class="nav-link text-white" href="index.php?page=home">
                            <i class="fa-solid fa-house" aria-hidden="true"></i> Accueil
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white" href="index.php?page=mooc">
                            <i class="fa-solid fa-headphones" aria-hidden="true"></i> MOOC
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white" href="index.php?page=bibliotheque">
                            <i class="fa-solid fa-book" aria-hidden="true"></i> Bibliothèque
                        </a>
                    </li>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="index.php?page=mes_favoris">
                                <i class="fas fa-heart" aria-hidden="true"></i> Mes favoris
                            </a>
                        </li>
                    <?php endif; ?>

                </ul>
            </nav>

            <div class="ms-auto d-flex gap-2">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="index.php?page=profil" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-user" aria-hidden="true"></i> Profil
                    </a>
                    <a href="index.php?page=deconnexion" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-sign-out-alt" aria-hidden="true"></i> Déconnexion
                    </a>
                <?php else: ?>
                    <a href="index.php?page=connexion" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-sign-in-alt" aria-hidden="true"></i> Connexion
                    </a>
                    <a href="index.php?page=inscription" class="btn btn-primary btn-sm">
                        <i class="fas fa-user-plus" aria-hidden="true"></i> Inscription
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!in_array($current_page, ['connexion', 'inscription', 'mot_de_passe_oublie'])): ?>
            <div class="row mt-3 justify-content-center">
                <div class="col-md-6">
                    <form method="get" action="index.php" class="input-group">
                        <input type="hidden" name="page" value="mooc">
                        <input type="text"
                               name="q"
                               class="form-control"
                               placeholder="Rechercher un cours..."
                               value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
                        <button class="btn btn-outline-light" type="submit">
                            <i class="fas fa-search" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

    </div>
</header>