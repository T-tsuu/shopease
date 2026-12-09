<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$page_title = 'La boutique';
$categories = get_categories();

$category = trim((string) ($_GET['category'] ?? ''));
$search   = trim((string) ($_GET['q'] ?? ''));
$minPrice = ($_GET['min'] ?? '') !== '' ? max(0, (float) $_GET['min']) : '';
$maxPrice = ($_GET['max'] ?? '') !== '' ? max(0, (float) $_GET['max']) : '';
$sale     = !empty($_GET['sale']);
$sort     = (string) ($_GET['sort'] ?? 'newest');
$page     = max(1, (int) ($_GET['page'] ?? 1));

$filters = [
    'category'  => $category,
    'search'    => $search,
    'min_price' => $minPrice,
    'max_price' => $maxPrice,
    'sale'      => $sale,
    'sort'      => $sort,
    'limit'     => PRODUCTS_PER_PAGE,
    'offset'    => ($page - 1) * PRODUCTS_PER_PAGE,
];

$products    = get_products($filters);
$total       = count_products($filters);
$totalPages  = max(1, (int) ceil($total / PRODUCTS_PER_PAGE));
$page        = min($page, $totalPages);
$queryParams = array_filter([
    'category' => $category, 'q' => $search, 'min' => $minPrice,
    'max' => $maxPrice, 'sale' => $sale ? '1' : '', 'sort' => $sort,
], fn($v) => $v !== '' && $v !== null);

$activeCategory = null;
foreach ($categories as $cat) {
    if ($cat['slug'] === $category) { $activeCategory = $cat; break; }
}

// Unique metadata per real catalogue view; filtered/sorted URLs canonicalise to a clean view.
$canonical_path = 'shop.php';
if ($activeCategory) {
    $page_title = $activeCategory['name'];
    $page_description = $activeCategory['description'] ?: 'Découvrez la sélection ' . $activeCategory['name'] . ' de ShopEase.';
    $canonical_path = 'shop.php?category=' . rawurlencode($activeCategory['slug']);
} elseif ($search !== '') {
    $page_title = 'Recherche : ' . $search;
    $page_description = 'Résultats de recherche pour « ' . $search . ' » dans la boutique ShopEase.';
}

include __DIR__ . '/includes/header.php';

/** Build a URL with one filter removed. */
$without = function (string $key) use ($queryParams): string {
    $q = $queryParams;
    unset($q[$key], $q['page']);
    return url('shop.php' . ($q ? '?' . http_build_query($q) : ''));
};
$withoutPrices = function () use ($queryParams): string {
    $q = $queryParams;
    unset($q['min'], $q['max'], $q['page']);
    return url('shop.php' . ($q ? '?' . http_build_query($q) : ''));
};
?>

<div class="container shop-layout">
    <aside class="filters glass" aria-label="Filtres">
        <div class="filters__head">
            <h2><?= icon('filter', '', 19) ?> Filtres</h2>
            <a class="text-link" href="<?= url('shop.php') ?>" style="font-size:.76rem">Réinitialiser</a>
        </div>

        <form method="get" action="<?= url('shop.php') ?>" data-auto-submit>
            <div class="filter-group">
                <div class="filter-group__title">Recherche</div>
                <input class="input" type="search" name="q" value="<?= e($search) ?>" placeholder="Nom du produit…">
            </div>

            <div class="filter-group">
                <div class="filter-group__title">Catégories</div>
                <label class="filter-option">
                    <input type="radio" name="category" value="" <?= $category === '' ? 'checked' : '' ?>>
                    <span>Toutes les catégories</span>
                </label>
                <?php foreach ($categories as $cat): ?>
                    <label class="filter-option">
                        <input type="radio" name="category" value="<?= e($cat['slug']) ?>" <?= $category === $cat['slug'] ? 'checked' : '' ?>>
                        <span><?= e($cat['name']) ?></span>
                        <small><?= (int) $cat['product_count'] ?></small>
                    </label>
                <?php endforeach; ?>
            </div>

            <div class="filter-group">
                <div class="filter-group__title">Prix (DZD)</div>
                <div class="price-fields">
                    <label>Min<input type="number" name="min" min="0" step="500" value="<?= $minPrice !== '' ? e($minPrice) : '' ?>" placeholder="0"></label>
                    <label>Max<input type="number" name="max" min="0" step="500" value="<?= $maxPrice !== '' ? e($maxPrice) : '' ?>" placeholder="40000"></label>
                </div>
            </div>

            <div class="filter-group">
                <div class="filter-group__title">Offres</div>
                <label class="filter-option">
                    <input type="checkbox" name="sale" value="1" <?= $sale ? 'checked' : '' ?>>
                    <span>En promotion</span>
                </label>
            </div>

            <button type="submit" class="btn btn--primary btn--block btn--sm">Appliquer les filtres</button>
        </form>
    </aside>

    <div class="shop-results">
        <div class="page-head">
            <span class="eyebrow">Catalogue</span>
            <h1><?= $activeCategory ? e($activeCategory['name']) : ($search !== '' ? 'Résultats pour « ' . e($search) . ' »' : 'Toute la boutique') ?></h1>
            <p><?= $activeCategory ? e($activeCategory['description']) : 'Des produits sélectionnés avec soin, pour tous les styles et tous les budgets.' ?></p>
        </div>

        <div class="shop-toolbar">
            <span class="shop-count"><strong><?= (int) $total ?></strong> produit<?= $total > 1 ? 's' : '' ?> trouvé<?= $total > 1 ? 's' : '' ?></span>
            <form method="get" action="<?= url('shop.php') ?>" data-auto-submit>
                <?php foreach ($queryParams as $key => $value): ?>
                    <input type="hidden" name="<?= e($key) ?>" value="<?= e($value) ?>">
                <?php endforeach; ?>
                <label class="sr-only" for="sortSelect">Trier par</label>
                <select class="select" id="sortSelect" name="sort">
                    <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Nouveautés</option>
                    <option value="popular" <?= $sort === 'popular' ? 'selected' : '' ?>>Populaires</option>
                    <option value="rating" <?= $sort === 'rating' ? 'selected' : '' ?>>Mieux notés</option>
                    <option value="price-asc" <?= $sort === 'price-asc' ? 'selected' : '' ?>>Prix croissant</option>
                    <option value="price-desc" <?= $sort === 'price-desc' ? 'selected' : '' ?>>Prix décroissant</option>
                </select>
            </form>
        </div>

        <?php if ($activeCategory || $search !== '' || $sale || $minPrice !== '' || $maxPrice !== ''): ?>
            <div class="active-filters">
                <span style="font-size:.78rem;color:var(--muted);align-self:center">Filtres actifs :</span>
                <?php if ($activeCategory): ?><a class="filter-chip" href="<?= e($without('category')) ?>"><?= e($activeCategory['name']) ?> <?= icon('close', '', 12) ?></a><?php endif; ?>
                <?php if ($search !== ''): ?><a class="filter-chip" href="<?= e($without('q')) ?>">« <?= e($search) ?> » <?= icon('close', '', 12) ?></a><?php endif; ?>
                <?php if ($sale): ?><a class="filter-chip" href="<?= e($without('sale')) ?>">En promotion <?= icon('close', '', 12) ?></a><?php endif; ?>
                <?php if ($minPrice !== '' || $maxPrice !== ''): ?><a class="filter-chip" href="<?= e($withoutPrices()) ?>"><?= e($minPrice) ?> – <?= e($maxPrice) ?> DZD <?= icon('close', '', 12) ?></a><?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($products): ?>
            <div class="product-grid reveal-group">
                <?php foreach ($products as $product): ?>
                    <?= render_product_card($product) ?>
                <?php endforeach; ?>
            </div>
            <?= render_pagination($page, $totalPages, $queryParams) ?>
        <?php else: ?>
            <div class="empty-state glass">
                <?= icon('search', '', 36) ?>
                <h2 style="margin:14px 0 8px">Aucun produit trouvé</h2>
                <p>Essayez d'élargir vos critères ou de changer de catégorie.</p>
                <a class="btn btn--ghost btn--sm" href="<?= url('shop.php') ?>" style="margin-top:20px">Effacer les filtres</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
