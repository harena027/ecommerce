<section class="hero">
  <div class="hero-copy">
    <span class="eyebrow">Boutique en ligne · Mode femme, homme, enfant</span>
    <h1 class="hero-title">Les détails font <em>toute la différence.</em></h1>
    <p class="hero-text">Des pièces choisies une à une, des coupes simples et des matières qui durent. Bienvenue chez Hexashop.</p>
    <div class="hero-actions">
      <a class="button button-primary" href="/produits">Découvrir la collection</a>
      <a class="text-link" href="#nouveautes">Voir les nouveautés</a>
    </div>
  </div>
  <div class="hero-collage">
    <img class="hero-main-image" src="/assets/images/left-banner-image.jpg" alt="Femme en robe bordeaux avec des sacs">
    <img class="hero-round-image" src="/assets/images/baner-right-image-01.jpg" alt="Femme avec lunettes et sac">
    <img class="hero-small-image" src="/assets/images/explore-image-01.jpg" alt="Sac matelassé et accessoires">
    <div class="collection-seal">Nouvelle collection</div>
  </div>
</section>

<div class="category-ribbon">
  <div class="category-ribbon-inner">
    <?php foreach ($categories as $categorie): ?>
      <span><?= htmlspecialchars($categorie['nom']) ?></span>
    <?php endforeach; ?>
  </div>
</div>

<section class="universes">
  <div class="section-heading">
    <h2>Quatre façons<br>de s'habiller.</h2>
    <p>Chaque univers a sa collection, ses coupes et ses nouveautés de la saison.</p>
  </div>
  <div class="universe-grid">
    <?php foreach ($categories as $index => $categorie): ?>
      <?php $offsetClass = in_array($index, [1, 3], true) ? ' universe-card-offset' : ''; ?>
      <a class="universe-card<?= $offsetClass ?>" href="/produits#<?= htmlspecialchars($categorie['slug']) ?>">
        <img src="<?= htmlspecialchars($categorie['image']) ?>" alt="<?= htmlspecialchars($categorie['nom']) ?>">
        <span class="card-heading">
          <span class="card-title"><?= htmlspecialchars($categorie['nom']) ?></span>
          <span class="card-number"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
        </span>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<section id="nouveautes" class="new-products">
  <h2 class="section-title">Les nouveautés</h2>

  <?php $categoryIndex = 0; ?>
  <?php foreach ($categories as $categorie): ?>
    <?php if ($categorie['slug'] === 'accessoires') continue; ?>
    <?php
      $produitsCategorie = array_values(array_filter(
          $nouveautes,
          fn(array $produit): bool => $produit['categorie_slug'] === $categorie['slug']
      ));
    ?>
    <?php if (empty($produitsCategorie)) continue; ?>
    <?php $categoryIndex++; ?>
    <div id="<?= htmlspecialchars($categorie['slug']) ?>" class="product-row<?= $categoryIndex === 3 ? ' product-row-last' : '' ?>">
      <div class="category-intro">
        <h3><?= htmlspecialchars($categorie['nom']) ?></h3>
        <p><?= htmlspecialchars($categorie['description']) ?></p>
        <a class="text-link" href="/produits?categorie=<?= urlencode($categorie['slug']) ?>">Tout voir</a>
      </div>
      <?php foreach (array_slice($produitsCategorie, 0, 2) as $produit): ?>
        <a class="product-card" href="/produit/<?= urlencode($produit['slug']) ?>">
          <img src="<?= htmlspecialchars($produit['image']) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>">
          <span class="product-info">
            <span class="product-name"><?= htmlspecialchars($produit['nom']) ?></span>
            <span class="product-price">$<?= number_format((float) $produit['prix'], 2) ?></span>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
</section>

<section class="newsletter">
  <h2>Abonnez-vous et recevez <em>30 % de réduction.</em></h2>
  <p>Une lettre de temps en temps : nouveautés, ventes privées et coulisses de la boutique.</p>
  <form class="newsletter-form">
    <label class="visually-hidden" for="mail-a">Adresse e-mail</label>
    <input id="mail-a" type="email" placeholder="votre@email.com">
    <button type="button">Je m'abonne</button>
  </form>
</section>
