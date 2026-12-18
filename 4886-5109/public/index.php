<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/models/CategorieModel.php';
require_once __DIR__ . '/../app/models/ProduitModel.php';

Flight::register('db', PDO::class, ['sqlite:' . __DIR__ . '/../database/app.sqlite'], function (PDO $pdo): void {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

Flight::set('flight.views.path', __DIR__ . '/../app/views');

$categories = CategorieModel::liste(Flight::db());

$renderPage = function (string $view, string $title, string $active = '', array $data = [], string $scripts = '') use ($categories): void {
    $commonData = array_merge(['categories' => $categories], $data);

    ob_start();
    Flight::render('header', array_merge($commonData, ['active' => $active]));
    $headerContent = ob_get_clean();

    ob_start();
    Flight::render($view, $commonData);
    $bodyContent = ob_get_clean();

    ob_start();
    Flight::render('footer', $commonData);
    $footerContent = ob_get_clean();

    Flight::render('layout', [
        'title' => $title,
        'header_content' => $headerContent,
        'body_content' => $bodyContent,
        'footer_content' => $footerContent,
        'scripts' => $scripts,
    ]);
};

Flight::route('GET /', function () use ($renderPage): void {
    $nouveautes = ProduitModel::nouveautes(Flight::db(), 6);
    $renderPage('home', 'HexaShop - Atelier éditorial', '', ['nouveautes' => $nouveautes]);
});

Flight::route('GET /produits', function () use ($renderPage): void {
    $categorieSlug = isset($_GET['categorie']) ? trim((string) $_GET['categorie']) : null;
    $produits = ProduitModel::liste(Flight::db(), $categorieSlug);
    $renderPage('products', 'HexaShop - Produits', 'produits', [
        'produits' => $produits,
        'categorieActive' => $categorieSlug,
    ]);
});

Flight::route('GET /produit/@slug', function (string $slug) use ($renderPage): void {
    $produit = ProduitModel::parSlug(Flight::db(), $slug);

    if ($produit === null) {
        Flight::notFound();
        return;
    }

    $similaires = ProduitModel::similaires(Flight::db(), (int) $produit['categorie_id'], $produit['slug'], 3);
    $prix = (float) $produit['prix'];

    $scripts = '<script>
(function () {
  var quantity = 1;
  var price = ' . json_encode($prix) . ';
  var qty = document.getElementById("qty");
  var total = document.getElementById("total");
  function update() {
    qty.textContent = quantity;
    total.textContent = "$" + (price * quantity).toFixed(2);
  }
  document.getElementById("dec").addEventListener("click", function () {
    quantity = Math.max(1, quantity - 1);
    update();
  });
  document.getElementById("inc").addEventListener("click", function () {
    quantity = Math.min(99, quantity + 1);
    update();
  });
})();
</script>';

    $renderPage('product', 'HexaShop - ' . $produit['nom'], 'produits', [
        'produit' => $produit,
        'similaires' => $similaires,
    ], $scripts);
});

Flight::start();
