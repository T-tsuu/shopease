<?php
declare(strict_types=1);

// Serve the correct status whether we arrived via a rewrite, a redirect or directly.
http_response_code(404);
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Page introuvable';
$meta_robots = 'noindex, follow';
$body_class = 'page-404';

// A few suggestions, but the page still works if the database is unavailable.
$picks = [];
try {
    $picks = get_products(['featured' => true, 'limit' => 3]);
} catch (Throwable $e) {
    $picks = [];
}

include __DIR__ . '/includes/header.php';
?>

<section class="notfound">
    <div class="container notfound__inner">
        <div class="notfound__code" aria-hidden="true">404</div>
        <span class="eyebrow">Page introuvable</span>
        <h1>Cette page s'est <span class="gradient-text">envolée.</span></h1>
        <p class="notfound__lead">Le lien est peut-être ancien, ou la page a changé d'adresse. Pas de panique : la boutique est juste à côté, et la recherche vous ramènera en un clin d'œil.</p>

        <form class="search-form notfound__search" action="<?= url('shop.php') ?>" method="get">
            <?= icon('search', '', 24) ?>
            <label class="sr-only" for="notfoundSearch">Rechercher un produit</label>
            <input type="search" id="notfoundSearch" name="q" placeholder="Rechercher un produit…" autocomplete="off" required>
            <button type="submit" class="btn btn--primary btn--sm">Rechercher <?= icon('arrow-right', '', 16) ?></button>
        </form>

        <div class="notfound__links">
            <a class="notfound__link" href="<?= url() ?>"><?= icon('home', '', 20) ?><span><strong>Accueil</strong><small>Repartir du début</small></span></a>
            <a class="notfound__link" href="<?= url('shop.php') ?>"><?= icon('layers', '', 20) ?><span><strong>Boutique</strong><small>Voir tous les produits</small></span></a>
            <a class="notfound__link" href="<?= url('wishlist.php') ?>"><?= icon('heart', '', 20) ?><span><strong>Favoris</strong><small>Retrouver vos envies</small></span></a>
            <a class="notfound__link" href="<?= url('contact.php') ?>"><?= icon('chat', '', 20) ?><span><strong>Contact</strong><small>On vous aide à trouver</small></span></a>
            <a class="notfound__link" href="<?= url('about.php') ?>"><?= icon('sparkles', '', 20) ?><span><strong>À propos</strong><small>Découvrir ShopEase</small></span></a>
            <a class="notfound__link" href="<?= url('shop.php?category=tech') ?>"><?= icon('cpu', '', 20) ?><span><strong>Tech</strong><small>Catégorie populaire</small></span></a>
        </div>
    </div>
</section>

<?php if ($picks): ?>
<section class="section section--tight">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Peut-être cherchiez-vous…</span>
                <h2>Nos <span class="gradient-text">essentiels</span></h2>
            </div>
            <a class="text-link" href="<?= url('shop.php') ?>">Toute la boutique <?= icon('arrow-right', '', 16) ?></a>
        </div>
        <div class="product-grid reveal-group">
            <?php foreach ($picks as $product): ?>
                <?= render_product_card($product) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
