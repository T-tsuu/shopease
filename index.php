<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Le shopping en apesanteur';
$categories = get_categories();
$heroPicks  = get_products(['featured' => true, 'limit' => 3]);
if (count($heroPicks) < 3) {
    $heroPicks = array_merge($heroPicks, get_products(['limit' => 3 - count($heroPicks)]));
}
$featured = get_products(['featured' => true, 'limit' => 4]);
$latest   = get_products(['limit' => 4, 'sort' => 'newest']);

include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container hero__grid">
        <div class="hero__copy">
            <span class="eyebrow">Nouvelle collection · Livraison offerte dès <?= money(FREE_SHIPPING_THRESHOLD) ?></span>
            <h1 class="hero__title">Le shopping,<br><span class="gradient-text">en apesanteur.</span></h1>
            <p class="hero__lead">Des objets choisis pour leur design et leur utilité. Une boutique fluide, légère et pensée pour ceux qui aiment aller à l'essentiel.</p>
            <div class="hero__actions">
                <a class="btn btn--primary" href="<?= url('shop.php') ?>">Découvrir la boutique <?= icon('arrow-right', '', 17) ?></a>
                <a class="btn btn--ghost" href="<?= url('about.php') ?>">Notre histoire</a>
            </div>
            <div class="hero__stats">
                <div><strong>18 000+</strong><span>clients satisfaits</span></div>
                <div><strong>4,9/5</strong><span>note moyenne</span></div>
                <div><strong>24 h</strong><span>livraison express</span></div>
            </div>
        </div>

        <div class="hero__stage" aria-hidden="true">
            <div class="stage-glow"></div>
            <div class="iso-grid"></div>

            <?php if (!empty($heroPicks[0])): ?>
            <div class="hero-card hero-card--main">
                <img src="<?= e(product_img($heroPicks[0]['image'], 640)) ?>" width="268" height="318" fetchpriority="high" alt="<?= e($heroPicks[0]['name']) ?>">
                <div class="hero-card__label"><strong><?= e($heroPicks[0]['name']) ?></strong><span><?= money($heroPicks[0]['price']) ?></span></div>
            </div>
            <?php endif; ?>
            <?php if (!empty($heroPicks[1])): ?>
            <div class="hero-card hero-card--top">
                <img src="<?= e(product_img($heroPicks[1]['image'], 400)) ?>" width="168" height="190" alt="<?= e($heroPicks[1]['name']) ?>">
            </div>
            <?php endif; ?>
            <?php if (!empty($heroPicks[2])): ?>
            <div class="hero-card hero-card--bottom">
                <img src="<?= e(product_img($heroPicks[2]['image'], 420)) ?>" width="182" height="205" alt="<?= e($heroPicks[2]['name']) ?>">
            </div>
            <?php endif; ?>

            <div class="float-pill float-pill--1"><?= icon('star', '', 15) ?> 4,9/5 clients</div>
            <div class="float-pill float-pill--2"><?= icon('truck', '', 15) ?> Livraison 24 h</div>
        </div>
    </div>
    <div class="hero__scroll">Défiler</div>
</section>

<div class="marquee" aria-hidden="true">
    <div class="marquee__track">
        <?php for ($i = 0; $i < 2; $i++): ?>
            <span class="marquee__item">Design <?= icon('sparkles', '', 15) ?> Qualité <?= icon('sparkles', '', 15) ?> Rapidité <?= icon('sparkles', '', 15) ?> Simplicité <?= icon('sparkles', '', 15) ?></span>
        <?php endfor; ?>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Explorer</span>
                <h2>Choisissez votre <span class="gradient-text">univers</span></h2>
                <p>Six catégories, une même obsession : ne garder que ce qui vaut le détour.</p>
            </div>
            <a class="text-link" href="<?= url('shop.php') ?>">Toute la boutique <?= icon('arrow-right', '', 16) ?></a>
        </div>
        <div class="cat-grid reveal-group">
            <?php foreach ($categories as $cat): ?>
                <a class="cat-card" href="<?= url('shop.php?category=' . rawurlencode($cat['slug'])) ?>" style="--cat-accent:<?= e($cat['accent']) ?>">
                    <span class="cat-card__icon"><?= icon($cat['icon'], '', 26) ?></span>
                    <span class="cat-card__title"><?= e($cat['name']) ?></span>
                    <span class="cat-card__meta"><?= (int) $cat['product_count'] ?> produits</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Sélection</span>
                <h2>Les <span class="gradient-text">essentiels</span> du moment</h2>
                <p>Nos coups de cœur, choisis pour leur qualité et leur allure intemporelle.</p>
            </div>
            <a class="text-link" href="<?= url('shop.php?sort=popular') ?>">Voir les favoris <?= icon('arrow-right', '', 16) ?></a>
        </div>
        <div class="product-grid reveal-group">
            <?php foreach ($featured as $product): ?>
                <?= render_product_card($product) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Fraîchement arrivé</span>
                <h2>Nouveautés <span class="gradient-text">à découvrir</span></h2>
                <p>Les dernières pièces ajoutées à la boutique, avant tout le monde.</p>
            </div>
            <a class="text-link" href="<?= url('shop.php?sort=newest') ?>">Tout voir <?= icon('arrow-right', '', 16) ?></a>
        </div>
        <div class="product-grid reveal-group">
            <?php foreach ($latest as $product): ?>
                <?= render_product_card($product) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <div class="glass" style="padding:clamp(30px,6vw,64px);text-align:center;position:relative;overflow:hidden">
            <div class="site-bg__orb site-bg__orb--1" aria-hidden="true" style="top:-180px;right:-80px"></div>
            <span class="eyebrow">Livraison offerte</span>
            <h2 style="font-size:clamp(1.8rem,4vw,3rem);margin:16px 0 12px">Encore un petit geste pour <span class="gradient-text">vous simplifier la vie</span></h2>
            <p style="color:var(--muted);max-width:620px;margin:0 auto 28px">Dès <?= money(FREE_SHIPPING_THRESHOLD) ?> d'achat, la livraison est pour nous. Retours faciles sous 14 jours et paiement sécurisé à chaque commande.</p>
            <a class="btn btn--primary" href="<?= url('shop.php') ?>">Je découvre <?= icon('arrow-right', '', 17) ?></a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
