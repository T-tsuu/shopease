<?php
require_once __DIR__ . '/functions.php';

$cartTotals = cart_totals();
$cartLines  = cart_items();
$categories = get_categories();
$flashes    = take_flashes();
$user       = current_user();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#070814">
    <meta name="description" content="<?= e($page_description ?? 'ShopEase — une boutique en ligne aux objets choisis, avec une expérience fluide et aérienne.') ?>">
    <meta name="robots" content="<?= e($meta_robots ?? 'index, follow') ?>">
    <meta name="csrf-token" content="<?= e(CSRF_TOKEN) ?>">
    <title><?= e(isset($page_title) ? $page_title . ' · ShopEase' : 'ShopEase · Le shopping en apesanteur') ?></title>

    <link rel="canonical" href="<?= e(seo_url($canonical_path ?? '')) ?>">
    <meta property="og:type" content="<?= e($og_type ?? 'website') ?>">
    <meta property="og:site_name" content="ShopEase">
    <meta property="og:title" content="<?= e($page_title ?? 'ShopEase') ?>">
    <meta property="og:description" content="<?= e($page_description ?? 'ShopEase — une boutique en ligne aux objets choisis, avec une expérience fluide et aérienne.') ?>">
    <meta property="og:url" content="<?= e(seo_url($canonical_path ?? '')) ?>">
    <meta property="og:image" content="<?= e($og_image ?? 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=1200&q=80') ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($page_title ?? 'ShopEase') ?>">
    <meta name="twitter:description" content="<?= e($page_description ?? '') ?>">
    <meta name="twitter:image" content="<?= e($og_image ?? 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=1200&q=80') ?>">

    <?php
    $graph = [
        ['@type' => 'Organization', '@id' => seo_url('/#organization'), 'name' => 'ShopEase', 'url' => seo_url('/'), 'email' => 'bonjour@shopease.ma'],
        ['@type' => 'WebSite', '@id' => seo_url('/#website'), 'url' => seo_url('/'), 'name' => 'ShopEase', 'publisher' => ['@id' => seo_url('/#organization')], 'inLanguage' => 'fr'],
    ];
    if (!empty($page_schema) && is_array($page_schema)) {
        $graph = array_merge($graph, $page_schema);
    }
    echo ld_json(['@context' => 'https://schema.org', '@graph' => $graph]);
    ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop stop-color='%237C5CFF'/%3E%3Cstop offset='1' stop-color='%2300E5C4'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='64' height='64' rx='18' fill='%230b0d1f'/%3E%3Cpath d='M42 20c-3-3-7-5-12-5-8 0-13 4-13 10 0 13 27 6 27 19 0 6-6 10-14 10-5 0-10-2-13-5' fill='none' stroke='url(%23g)' stroke-width='7' stroke-linecap='round'/%3E%3C/svg%3E">
</head>
<body class="<?= e($body_class ?? '') ?>">

<!-- Ambient background: soft aurora orbs + a faint perspective grid -->
<div class="site-bg" aria-hidden="true">
    <div class="site-bg__orb site-bg__orb--1" data-parallax="0.12"></div>
    <div class="site-bg__orb site-bg__orb--2" data-parallax="-0.08"></div>
    <div class="site-bg__orb site-bg__orb--3" data-parallax="0.05"></div>
    <div class="site-bg__grid"></div>
    <div class="site-bg__noise"></div>
</div>

<header class="navbar" id="navbar">
    <div class="container navbar__inner">
        <a class="brand" href="<?= url() ?>" aria-label="ShopEase, accueil">
            <span class="brand__mark"><span>S</span></span>
            <span class="brand__word">Shop<strong>Ease</strong></span>
        </a>

        <nav class="nav" id="mainNav" aria-label="Navigation principale">
            <a class="nav__link<?= nav_active('index.php') ?>" href="<?= url() ?>">Accueil</a>
            <a class="nav__link<?= nav_active('shop.php') ?>" href="<?= url('shop.php') ?>">Boutique</a>
            <div class="nav__dropdown">
                <button type="button" class="nav__link nav__link--drop" aria-expanded="false">
                    Catégories <?= icon('chevron-down', '', 14) ?>
                </button>
                <div class="nav__menu glass">
                    <?php foreach (array_slice($categories, 0, 6) as $cat): ?>
                        <a href="<?= url('shop.php?category=' . rawurlencode($cat['slug'])) ?>">
                            <span class="nav__menu-icon" style="--cat-accent:<?= e($cat['accent']) ?>"><?= icon($cat['icon'], '', 18) ?></span>
                            <span><strong><?= e($cat['name']) ?></strong><small><?= (int) $cat['product_count'] ?> produits</small></span>
                            <?= icon('arrow-up-right', '', 14) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <a class="nav__link<?= nav_active('about.php') ?>" href="<?= url('about.php') ?>">À propos</a>
            <a class="nav__link<?= nav_active('contact.php') ?>" href="<?= url('contact.php') ?>">Contact</a>
        </nav>

        <div class="navbar__actions">
            <button type="button" class="icon-btn" data-search-open aria-label="Ouvrir la recherche"><?= icon('search', '', 20) ?></button>
            <a class="icon-btn icon-btn--account" href="<?= url($user ? 'account.php' : 'login.php') ?>" aria-label="<?= $user ? 'Mon compte' : 'Se connecter' ?>">
                <?= icon('user', '', 20) ?>
                <?php if ($user): ?><span class="online-dot" aria-hidden="true"></span><?php endif; ?>
            </a>
            <a class="icon-btn icon-btn--wishlist" href="<?= url('wishlist.php') ?>" aria-label="Mes favoris"<?= nav_active('wishlist.php') ? ' data-active="true"' : '' ?>>
                <?= icon('heart', '', 20) ?>
                <span class="cart-badge wishlist-badge" data-wishlist-count><?= count($_SESSION['wishlist'] ?? []) ?></span>
            </a>
            <button type="button" class="icon-btn icon-btn--cart" data-cart-open aria-label="Ouvrir le panier">
                <?= icon('cart', '', 20) ?>
                <span class="cart-badge" data-cart-count><?= cart_count() ?></span>
            </button>
            <button type="button" class="icon-btn icon-btn--menu" data-menu-toggle aria-label="Ouvrir le menu"><?= icon('menu', '', 22) ?></button>
        </div>
    </div>
</header>

<!-- Search overlay -->
<div class="search-overlay" id="searchOverlay" aria-hidden="true">
    <div class="search-overlay__panel container">
        <form action="<?= url('shop.php') ?>" method="get" class="search-form">
            <?= icon('search', '', 26) ?>
            <input type="search" name="q" id="searchInput" placeholder="Que recherchez-vous ?" autocomplete="off" aria-label="Rechercher un produit">
            <button type="submit" class="btn btn--primary btn--sm">Rechercher <?= icon('arrow-right', '', 16) ?></button>
        </form>
        <div class="search-overlay__suggest">
            <span>Populaire :</span>
            <?php foreach (['casque', 'montre', 'sneakers', 'sérum'] as $term): ?>
                <a href="<?= url('shop.php?q=' . rawurlencode($term)) ?>"><?= e($term) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
    <button type="button" class="search-overlay__close" data-search-close aria-label="Fermer la recherche"><?= icon('close', '', 22) ?></button>
</div>

<!-- Cart drawer -->
<div class="drawer-backdrop" data-cart-close aria-hidden="true"></div>
<aside class="cart-drawer" id="cartDrawer" aria-hidden="true" aria-label="Mon panier">
    <div class="cart-drawer__head">
        <div>
            <span class="eyebrow eyebrow--small">Votre sélection</span>
            <h2>Mon panier <span class="cart-drawer__count" data-cart-count><?= cart_count() ?></span></h2>
        </div>
        <button type="button" class="icon-btn" data-cart-close aria-label="Fermer le panier"><?= icon('close', '', 20) ?></button>
    </div>

    <div class="cart-drawer__shipping" data-shipping-bar>
        <?php if ($cartLines && $cartTotals['free_left'] > 0): ?>
            <?= icon('truck', '', 16) ?> Encore <strong><?= money($cartTotals['free_left']) ?></strong> pour la livraison offerte
        <?php elseif ($cartLines): ?>
            <?= icon('check-circle', '', 16) ?> Livraison offerte débloquée !
        <?php else: ?>
            <?= icon('gift', '', 16) ?> Livraison offerte dès <?= money(FREE_SHIPPING_THRESHOLD) ?>
        <?php endif; ?>
    </div>

    <div class="cart-drawer__body" id="drawerItems" data-cart-items><?= cart_items_html(true) ?></div>

    <div class="cart-drawer__foot" data-cart-foot<?= $cartLines ? '' : ' hidden' ?>>
        <div class="cart-drawer__subtotal">
            <span>Sous-total</span>
            <strong data-cart-subtotal><?= money($cartTotals['subtotal']) ?></strong>
        </div>
        <p class="cart-drawer__note">Frais de livraison calculés à la commande.</p>
        <a class="btn btn--primary btn--block" href="<?= url('cart.php') ?>">Voir mon panier <?= icon('arrow-right', '', 17) ?></a>
        <a class="btn btn--ghost btn--block" href="<?= url('checkout.php') ?>">Passer commande</a>
    </div>
</aside>

<!-- Toast notifications -->
<div class="toast-stack" id="toastStack" aria-live="polite"></div>
<?php foreach ($flashes as $flash): ?>
    <div class="js-flash" data-type="<?= e($flash['type']) ?>" data-message="<?= e($flash['message']) ?>" hidden></div>
<?php endforeach; ?>

<main id="main">
