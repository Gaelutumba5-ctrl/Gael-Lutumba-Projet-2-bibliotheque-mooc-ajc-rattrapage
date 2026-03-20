<?php include 'includes/header.php'; ?>
<main>
    <section class="mt-0 pt-0 mb-0 pb-0">
        <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php
                $images = [
                    "https://blog.editions-verone.com/wp-content/uploads/2024/03/Les-ressources-en-ligne-pour-les-ecrivains-Sites-web-forums-et-communautes-pour-trouver-du-soutien-et-des-conseils-1536x861.jpg",
                    "https://maisons-alfort.fr/wp-content/uploads/2020/06/base_1110x338_livres.jpg",
                    "https://www.ssf-fr.org/wp-content/uploads/2020/03/951727.large--800x418.png",
                    "https://img.freepik.com/photos-gratuite/nature-morte-livres-contre-technologie_23-2150062975.jpg",
                ];
        
        foreach ($images as $index => $url) {
            $active = $index === 0 ? 'active' : '';
            echo "
                <div class='carousel-item $active'>
                    <img src='$url' class='d-block w-100 img-fluid' alt='carousel image $index' style='object-fit: cover; max-height: 500px;'>
                </div>
            ";
        }
        ?>
    </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
                <span class="visually-hidden">Précédent</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
                <span class="visually-hidden">Suivant</span>
            </button>
        </div>
    </section>

    <section class="container text-center">
        <h1 class="display-5 fw-bold">Bibliothèque numérique</h1>
        <p class="lead">Accédez à une large sélection de ressources pédagogiques pour enrichir votre apprentissage.</p>

        <?php
        $categories = [
            ['label' => 'Bibliothèque', 'url' => 'index.php?page=bibliotheque'],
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
    </section>

    <section class="nouveautes-section container mt-5" aria-labelledby="actu-tech-title">
        <h2 id="actu-tech-title" class="lead">Actualités Tech</h2>

        <?php
        $apiKey = "ae96fb6d699b01c0e5223faa80df57e5";
        $maxNews = 12;
        $url = "https://gnews.io/api/v4/top-headlines?topic=technology&lang=fr&country=fr&max={$maxNews}&apikey={$apiKey}";
        $response = @file_get_contents($url);

        $actualites = [];
        if ($response !== false) {
            $data = json_decode($response, true);
            if (isset($data['articles'])) {
                $actualites = $data['articles'];
            }
        }
        ?>

        <div class="nouveautes-row">
            <?php if (!empty($actualites)): ?>
                <?php foreach ($actualites as $actu): ?>
                    <article class="nouveaute-card">
                        <img src="<?= htmlspecialchars($actu['image'] ?? 'https://via.placeholder.com/300x180?text=Tech') ?>"
                             alt="<?= htmlspecialchars($actu['title'] ?? 'Actualité tech') ?>">
                        <div class="content">
                            <p><?= htmlspecialchars($actu['title'] ?? '') ?></p>
                            <a href="<?= htmlspecialchars($actu['url'] ?? '#') ?>" target="_blank" rel="noopener">
                                Lire l'article
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Aucune actualité pour le moment.</p>
            <?php endif; ?>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
