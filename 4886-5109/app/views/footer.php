<footer id="contact" class="site-footer">
  <div class="footer-grid">
    <div class="footer-column">
      <span class="footer-brand">Hexashop</span>
      <p>16501 Collins Ave, Sunny Isles Beach, FL 33160, United States</p>
      <p>hexashop@company.com<br>010-020-0340</p>
    </div>
    <div class="footer-column">
      <b>Boutique</b>
      <?php foreach ($categories as $categorie): ?>
        <a href="/produits#<?= htmlspecialchars($categorie['slug']) ?>"><?= htmlspecialchars($categorie['nom']) ?></a>
      <?php endforeach; ?>
    </div>
    <div class="footer-column">
      <b>Liens utiles</b>
      <a href="/">Accueil</a>
      <a href="/produits">Produits</a>
      <a href="#">Aide</a>
      <a href="#contact">Contact</a>
    </div>
    <div class="footer-column">
      <b>Horaires</b>
      <span>Tous les jours<br>07:30 - 21:30</span>
      <span>North Miami Beach</span>
    </div>
  </div>
  <div class="copyright">Copyright © 2022 HexaShop Co., Ltd. Tous droits réservés.</div>
</footer>
