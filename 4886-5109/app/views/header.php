<div class="announcement">Livraison offerte dès 100 $ · Nouvelle collection de printemps</div>

<header class="site-header">
  <a class="brand" href="/">Hexashop</a>
  <nav class="main-nav">
    <a href="/">Accueil</a>
    <?php foreach ($categories as $categorie): ?>
      <?php if ($categorie['slug'] !== 'accessoires'): ?>
        <a href="/#<?= htmlspecialchars($categorie['slug']) ?>"><?= htmlspecialchars($categorie['nom']) ?></a>
      <?php endif; ?>
    <?php endforeach; ?>
    <a class="<?= $active === 'produits' ? 'nav-active' : '' ?>" href="/produits">Produits</a>
    <a href="/#nouveautes">Nouveautés</a>
    <a href="/#contact">Contact</a>
  </nav>
  <a class="cart-button" href="#">Panier (0)</a>
</header>
