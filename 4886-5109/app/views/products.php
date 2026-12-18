<section class="catalog-heading-section">
  <div class="breadcrumb"><a href="/">Accueil</a> &nbsp;/&nbsp; <span>Produits</span></div>
  <div class="catalog-title-row">
    <h1>Tous nos <em>produits.</em></h1>
    <p>Découvrez l'ensemble de nos pièces pour femmes, hommes et enfants.</p>
  </div>
  <div class="catalog-filters">
    <a class="<?= empty($categorieActive) ? 'filter-active' : '' ?>" href="/produits">Tout</a>
    <?php foreach ($categories as $categorie): ?>
      <?php if ($categorie['slug'] !== 'accessoires'): ?>
        <a class="<?= $categorieActive === $categorie['slug'] ? 'filter-active' : '' ?>" href="/produits?categorie=<?= urlencode($categorie['slug']) ?>"><?= htmlspecialchars($categorie['nom']) ?></a>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
</section>

<section class="catalog-section">
  <div class="catalog-grid">
    <?php if (empty($produits)): ?>
      <p>Aucun produit trouvé dans cette catégorie.</p>
    <?php else: ?>
      <?php foreach ($produits as $index => $produit): ?>
        <?php $offsetClass = $index % 3 === 1 ? ' catalog-card-offset' : ''; ?>
        <a class="catalog-card<?= $offsetClass ?>" href="/produit/<?= urlencode($produit['slug']) ?>">
          <img src="<?= htmlspecialchars($produit['image']) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>">
          <span class="catalog-card-info">
            <span class="catalog-card-name"><?= htmlspecialchars($produit['nom']) ?></span>
            <span class="product-price">$<?= number_format((float) $produit['prix'], 2) ?></span>
          </span>
        </a>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
  <nav class="pagination" aria-label="Pagination">
    <a class="page-current" href="#">1</a>
  </nav>
</section>
