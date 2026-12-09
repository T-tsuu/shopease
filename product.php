<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$product = $slug !== '' ? get_product_by_slug($slug) : null;

if (!$product) {
    http_response_code(404);
    $page_title = 'Produit introuvable';
    $meta_robots = 'noindex, follow';
    include __DIR__ . '/includes/header.php';
    ?>
    <div class="container page-top">
        <div class="empty-state glass" style="padding:90px 20px">
            <?= icon('package', '', 42) ?>
            <h1 style="margin:18px 0 8px">Ce produit s'est envolé</h1>
            <p>La page demandée n'existe pas ou n'est plus disponible.</p>
            <a class="btn btn--primary" href="<?= url('shop.php') ?>" style="margin-top:22px">Retour à la boutique</a>
        </div>
    </div>
    <?php
    include __DIR__ . '/includes/footer.php';
    exit;
}

$page_title = $product['name'];
$page_description = (string) $product['short_description']; // header.php escapes it once
$body_class = 'page-product';
$canonical_path = 'product.php?slug=' . rawurlencode($product['slug']);
$og_type = 'product';


$gallery = json_decode((string) $product['gallery'], true);
if (!is_array($gallery) || !$gallery) {
    $gallery = [$product['image']];
}
$reviews = get_reviews((int) $product['id']);
$related = related_products($product, 4);
$wished  = wishlist_has((int) $product['id']);

$og_image = product_img($product['image'], 1200);
$page_schema = [
    [
        '@type' => 'Product',
        '@id' => seo_url($canonical_path . '#product'),
        'name' => $product['name'],
        'description' => trim(strip_tags((string) $product['description'])),
        'image' => array_map(fn($img) => product_img($img, 1200), $gallery),
        'sku' => $product['sku'],
        'brand' => ['@type' => 'Brand', 'name' => 'ShopEase'],
        'offers' => [
            '@type' => 'Offer',
            'url' => seo_url($canonical_path),
            'priceCurrency' => 'DZD',
            'price' => (string) $product['price'],
            'availability' => (int) $product['stock'] > 0
                ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
        ],
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => (string) $product['rating'],
            'reviewCount' => (string) count($reviews),
        ],
    ],
    [
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => seo_url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Boutique', 'item' => seo_url('shop.php')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $product['category_name'], 'item' => seo_url('shop.php?category=' . rawurlencode($product['category_slug']))],
            ['@type' => 'ListItem', 'position' => 4, 'name' => $product['name']],
        ],
    ],
];

include __DIR__ . '/includes/header.php';
?>

<div class="container page-top">
    <nav class="breadcrumb" aria-label="Fil d'Ariane">
        <a href="<?= url() ?>">Accueil</a><?= icon('chevron-right', '', 13) ?>
        <a href="<?= url('shop.php') ?>">Boutique</a><?= icon('chevron-right', '', 13) ?>
        <a href="<?= url('shop.php?category=' . rawurlencode($product['category_slug'])) ?>"><?= e($product['category_name']) ?></a><?= icon('chevron-right', '', 13) ?>
        <span><?= e($product['name']) ?></span>
    </nav>

    <div class="pdp__grid">
        <div class="pdp__gallery reveal">
            <div class="pdp__main-img glass">
                <img id="mainProductImage" src="<?= e(product_img($gallery[0], 1100)) ?>" alt="<?= e($product['name']) ?>">
            </div>
            <?php if (count($gallery) > 1): ?>
                <div class="pdp__thumbs">
                    <?php foreach ($gallery as $i => $image): ?>
                        <button type="button" class="pdp__thumb<?= $i === 0 ? ' is-active' : '' ?>"
                                data-src="<?= e(product_img($image, 1100)) ?>"
                                data-alt="<?= e($product['name']) ?> - vue <?= $i + 1 ?>">
                            <img src="<?= e(product_img($image, 180)) ?>" alt="Vue <?= $i + 1 ?>">
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="pdp__info reveal">
            <a class="pdp__cat" href="<?= url('shop.php?category=' . rawurlencode($product['category_slug'])) ?>" style="color:<?= e($product['category_accent']) ?>"><?= e($product['category_name']) ?></a>
            <h1 class="pdp__title"><?= e($product['name']) ?></h1>

            <div class="pdp__rating">
                <?= stars_html($product['rating']) ?>
                <strong><?= e(number_format((float) $product['rating'], 1)) ?>/5</strong>
                <span>· <?= count($reviews) ?> avis vérifiés</span>
            </div>

            <p class="pdp__desc"><?= e($product['short_description']) ?></p>

            <div class="pdp__price">
                <strong><?= money($product['price']) ?></strong>
                <?php if ($product['compare_price']): ?>
                    <del><?= money($product['compare_price']) ?></del>
                    <span class="badge" style="position:static"><?= e($product['badge'] ?? 'Promotion') ?></span>
                <?php endif; ?>
            </div>

            <div class="pdp__stock">
                <?= icon('check-circle', '', 16) ?>
                <?= (int) $product['stock'] > 0 ? 'En stock — expédié sous 24 h' : 'Momentanément épuisé' ?>
            </div>

            <?php if ((int) $product['stock'] > 0): ?>
                <form class="pdp__buy" data-ajax-cart method="post" action="<?= url('add-to-cart.php') ?>">
                    <?= csrf_input() ?>
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                    <div class="qty" data-stepper data-max="<?= min(10, (int) $product['stock']) ?>">
                        <button type="button" data-step="-1" aria-label="Diminuer"><?= icon('minus', '', 15) ?></button>
                        <span data-stepper-value>1</span>
                        <button type="button" data-step="1" aria-label="Augmenter"><?= icon('plus', '', 15) ?></button>
                        <input type="hidden" name="quantity" value="1">
                    </div>
                    <button class="btn btn--primary" type="submit"><?= icon('cart', '', 18) ?> Ajouter au panier</button>
                </form>
            <?php endif; ?>

            <div class="pdp__actions">
                <button type="button" class="wish-toggle<?= $wished ? ' is-active' : '' ?>" data-wish="<?= (int) $product['id'] ?>">
                    <?= icon('heart', '', 17) ?> <?= $wished ? 'Dans mes favoris' : 'Ajouter aux favoris' ?>
                </button>
                <button type="button" id="shareProduct"><?= icon('globe', '', 17) ?> Partager</button>
            </div>

            <div class="benefits">
                <div class="benefit"><?= icon('truck', '', 20) ?> Livraison offerte dès <?= money(FREE_SHIPPING_THRESHOLD) ?></div>
                <div class="benefit"><?= icon('refresh', '', 20) ?> Retour sous 14 jours</div>
                <div class="benefit"><?= icon('shield', '', 20) ?> Paiement sécurisé</div>
            </div>

            <div class="acc">
                <div class="acc__item is-open">
                    <button type="button" class="acc__head">Description <?= icon('chevron-down', '', 17) ?></button>
                    <div class="acc__panel"><?= safe_html((string) $product['description']) ?></div>
                </div>
                <div class="acc__item">
                    <button type="button" class="acc__head">Caractéristiques <?= icon('chevron-down', '', 17) ?></button>
                    <div class="acc__panel">
                        <ul>
                            <li>Référence : <strong><?= e($product['sku']) ?></strong></li>
                            <li>Catégorie : <?= e($product['category_name']) ?></li>
                            <li>Disponibilité : <?= (int) $product['stock'] ?> unités</li>
                            <li>Note clients : <?= e(number_format((float) $product['rating'], 1)) ?>/5</li>
                        </ul>
                    </div>
                </div>
                <div class="acc__item">
                    <button type="button" class="acc__head">Avis clients (<?= count($reviews) ?>) <?= icon('chevron-down', '', 17) ?></button>
                    <div class="acc__panel">
                        <?php if ($reviews): ?>
                            <?php foreach ($reviews as $review): ?>
                                <div class="review">
                                    <div class="review__avatar"><?= e(mb_strtoupper(mb_substr($review['author_name'], 0, 1))) ?></div>
                                    <div>
                                        <div class="review__head">
                                            <strong><?= e($review['author_name']) ?></strong>
                                            <span class="review__meta"><?= str_repeat('★', (int) $review['rating']) . str_repeat('☆', 5 - (int) $review['rating']) ?></span>
                                            <span style="color:var(--muted-2);font-size:.74rem"><?= e(date('d/m/Y', strtotime($review['created_at']))) ?></span>
                                        </div>
                                        <p><?= e($review['comment']) ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p>Aucun avis pour le moment. Soyez le premier à partager votre expérience !</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($related): ?>
<section class="section section--tight">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Vous aimerez aussi</span>
                <h2>Dans la même <span class="gradient-text">vibe</span></h2>
            </div>
            <a class="text-link" href="<?= url('shop.php?category=' . rawurlencode($product['category_slug'])) ?>">Voir la catégorie <?= icon('arrow-right', '', 16) ?></a>
        </div>
        <div class="product-grid reveal-group">
            <?php foreach ($related as $item): ?>
                <?= render_product_card($item) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
