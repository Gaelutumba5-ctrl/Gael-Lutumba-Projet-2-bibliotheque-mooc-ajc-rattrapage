<?php include 'includes/header.php'; ?>
<main>
<div class="banniere-europeana">
  <div class="overlay-flou">
    <h1>Découvrez le patrimoine culturel numérique</h1>
    <p>Découvrez notre collection complète de livres et ressources en ligne</p>
  </div>
</div>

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

<div class="container mt-4 mb-4">
    <input 
        type="text" 
        id="search-livres" 
        class="form-control" 
        placeholder="Rechercher un livre..."
        aria-label="Rechercher un livre">
</div>

<section class="explore-themes" id="carrousel-livres">
  <h2>Explorez par thème</h2>

  <div class="carousel-container">
    <button class="prev" type="button" aria-label="Voir les livres précédents">&#10094;</button>

    <div class="carousel">
      <?php foreach ($livres as $livre): ?>
        <a href="<?= htmlspecialchars($livre['lien']) ?>"
           target="_blank"
           rel="noopener noreferrer"
           class="card text-decoration-none text-dark">
          <img src="<?= htmlspecialchars($livre['image']) ?>"
               alt="Couverture du livre : <?= htmlspecialchars($livre['titre']) ?>">
          <p><?= htmlspecialchars($livre['titre']) ?></p>
        </a>
      <?php endforeach; ?>
    </div>

    <button class="next" type="button" aria-label="Voir les livres suivants">&#10095;</button>
  </div>
</section>
</main>


<script src="/Projet_AJC-main/assets/js/livres-carousel.js"></script>
<script src="/Projet_AJC-main/assets/js/livres-search.js"></script>
<?php include 'includes/footer.php'; ?>
