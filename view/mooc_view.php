<?php include 'includes/header.php'; ?>


    <main class="text-center mb-4">
    <h1>Centre MOOC</h1>
    <p class="text-muted mb-0">Découvrez nos formations en ligne et MOOC.</p>

    

    <section aria-label="Liste des MOOC disponibles">
        <div class="row g-4 justify-content-center">

            <?php if ($totalMoocs == 0): ?>
                <div class="col-12 text-center">
                    <div class="alert alert-warning" role="alert">
                        Aucun MOOC disponible<?= $q !== '' ? " pour la recherche « " . htmlspecialchars($q) . " »" : "" ?>.
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($currentMoocs as $mooc): ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="card h-100 mooc-card">

                            <img 
                                src="<?php echo filter_var($mooc['image'], FILTER_VALIDATE_URL) 
                                    ? htmlspecialchars($mooc['image']) 
                                    : '../' . htmlspecialchars($mooc['image']); ?>" 
                                class="card-img-top mooc-image" 
                                alt="Illustration du MOOC : <?= htmlspecialchars($mooc['titre']) ?>" 
                                style="max-height:200px; object-fit:cover;">

                            <div class="card-body d-flex flex-column">
                                <h2 class="card-title">
                                    <?= htmlspecialchars($mooc['titre']) ?>
                                </h2>

                                <p class="card-text">
                                    <?= htmlspecialchars($mooc['description']) ?>
                                </p>
                                <a href="/Projet_AJC-main/details/mooc_detail.php?id=<?= intval($mooc['id']) ?>" 
   class="btn btn-primary mt-auto"
   aria-label="Voir le détail du MOOC <?= htmlspecialchars($mooc['titre']) ?>">
   Voir le MOOC
</a>

                            </div>

                        </article>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </section>

    <?php if ($totalPages > 1): ?>
    <nav class="mt-5" aria-label="Pagination des MOOC">
        <ul class="pagination justify-content-center">

            <li class="page-item <?= ($page == 1) ? 'disabled' : '' ?>">
                <a class="page-link"
                   href="index.php?page=mooc&q=<?= urlencode($q) ?>&p=<?= $page-1 ?>"
                   aria-label="Page précédente"
                   <?= ($page == 1) ? 'tabindex="-1" aria-disabled="true"' : '' ?>>
                    &laquo; Précédent
                </a>
            </li>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link"
                       href="index.php?page=mooc&q=<?= urlencode($q) ?>&p=<?= $i ?>"
                       <?= ($i == $page) ? 'aria-current="page"' : '' ?>>
                        <?= $i ?>
                    </a>
                </li>
            <?php endfor; ?>

            <li class="page-item <?= ($page == $totalPages) ? 'disabled' : '' ?>">
                <a class="page-link"
                   href="index.php?page=mooc&q=<?= urlencode($q) ?>&p=<?= $page+1 ?>"
                   aria-label="Page suivante"
                   <?= ($page == $totalPages) ? 'tabindex="-1" aria-disabled="true"' : '' ?>>
                    Suivant &raquo;
                </a>
            </li>

        </ul>
    </nav>
    <?php endif; ?>

</main>

<?php include 'includes/footer.php'; ?>

