<?php include 'includes/header.php'; ?>
<main>
<section class="mt-0 pt-0 mb-0 pb-0">
 <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
        <?php
        $images = [
            "https://www.inha.fr//app/uploads/2023/06/doc-hors-format-760x570.jpg",
            "https://media.istockphoto.com/id/467505749/fr/photo/livres-de-droit.jpg?s=612x612&w=0&k=20&c=lMhlIGNMY0BYJ38vz9xQtttarWiIlguxSBXg1-EIP58=",
            "https://www.synomega.com/wp-content/uploads/2020/10/synomega-infogerance-informatique-ile-de-france-Teletravail-se%CC%81curite-informatique-partage-Documents-article.jpg",
            "https://www.puceplume.fr/wp-content/uploads/2021/10/La-GED.png"
        ];

       foreach ($images as $index => $url) {
    $active = $index === 0 ? 'active' : '';
    echo "<div class='carousel-item $active'>
            <img src='" . htmlspecialchars($url) . "' class='d-block w-100 img-fluid' alt='carousel image " . intval($index) . "' style='object-fit: cover; height: 70vh;'>
          </div>";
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

<div class="container mt-5 text-center">
    <h1 class="display-5 fw-bold">Documents</h1>
    <p class="lead">
        Explorez notre collection organisée de documents numériques dédiés à l'informatique.
        Retrouvez des guides pratiques, des manuels, des études et des ressources pédagogiques
        pour enrichir vos connaissances et rester à jour avec les dernières tendances technologiques.
    </p>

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

    <div class="mt-5">
        <h2>Partager un document</h2>
        <p>Uploader un fichier informatique</p>
        <a href="index.php?page=documents" class="btn btn-success">
            ⬆️ Uploader un document
        </a>
    </div>
</div>
  </section>
</main>
<?php include 'includes/footer.php'; ?>
