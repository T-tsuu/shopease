<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Mes favoris';
$meta_robots = 'noindex, follow';
$items = wishlist_items();

include __DIR__ . '/includes/header.php';
?>

<div class="container page-top">
    <div class="page-head">
        <span class="eyebrow">Votre sélection</span>
        <h1>Mes favoris</h1>
        <p>Les produits que vous avez gardés sous le coude, prêts à rejoindre votre panier.</p>
    </div>

    <?php if ($items): ?>
        <div class="shop-toolbar">
            <span class="shop-count"><strong><?= count($items) ?></strong> produit<?= count($items) > 1 ? 's' : '' ?> en favori<?= count($items) > 1 ? 's' : '' ?></span>
            <button type="button" class="text-link" data-wishlist-clear style="border:0;background:none;padding:0">
                <?= icon('trash', '', 15) ?> Tout retirer
            </button>
        </div>
    <?php endif; ?>

    <div class="product-grid reveal-group" id="wishlistGrid">
        <?php if ($items): ?>
            <?php foreach ($items as $product): ?>
                <?= render_product_card($product) ?>
            <?php endforeach; ?>
        <?php else: ?>
            <?= wishlist_empty_html() ?>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
