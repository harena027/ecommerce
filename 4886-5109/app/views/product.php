<section class="product-detail">
  <div class="breadcrumb detail-breadcrumb">
    <a href="/">Accueil</a> &nbsp;/&nbsp; <a href="/produits">Produits</a> &nbsp;/&nbsp; <span><?= htmlspecialchars($produit['nom']) ?></span>
  </div>

  <div class="detail-grid">
    <div class="detail-gallery">
      <img class="detail-main-image" src="<?= htmlspecialchars($produit['image']) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>">
    </div>

    <div class="detail-info">
      <span class="eyebrow detail-category"><?= htmlspecialchars($produit['categorie_nom']) ?></span>
      <h1><?= htmlspecialchars($produit['nom']) ?></h1>
      <span class="detail-price">$<?= number_format((float) $produit['prix'], 2) ?></span>
      <p class="detail-description"><?= htmlspecialchars($produit['description']) ?></p>

      <div class="purchase-panel">
        <div class="quantity-row">
          <span class="quantity-label">Quantité</span>
          <div class="quantity-control">
            <button type="button" id="dec" aria-label="Diminuer la quantité">−</button>
            <span id="qty">1</span>
            <button type="button" id="inc" aria-label="Augmenter la quantité">+</button>
          </div>
        </div>
        <div class="total-row"><span>Total</span><b id="total">$<?= number_format((float) $produit['prix'], 2) ?></b></div>
        <button class="add-to-cart" type="button">Ajouter au panier</button>
      </div>
    </div>
  </div>
</section>

<section class="recommendations">
  <div class="recommendations-heading">
    <h2>Vous aimerez <em>aussi.</em></h2>
    <a class="text-link" href="/produits">Tous les produits</a>
  </div>
  <div class="recommendations-grid">
    <?php foreach ($similaires as $similaire): ?>
      <a class="catalog-card" href="/produit/<?= urlencode($similaire['slug']) ?>">
        <img src="<?= htmlspecialchars($similaire['image']) ?>" alt="<?= htmlspecialchars($similaire['nom']) ?>">
        <span class="catalog-card-info">
          <span class="catalog-card-name recommendations-name"><?= htmlspecialchars($similaire['nom']) ?></span>
          <span class="product-price">$<?= number_format((float) $similaire['prix'], 2) ?></span>
        </span>
      </a>
    <?php endforeach; ?>
  </div>
</section>
