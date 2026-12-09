<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

/* --------------------------------------------------------------------------
   Core helpers
   -------------------------------------------------------------------------- */

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Allow a small, fixed set of formatting tags in trusted product descriptions,
 * and strip attributes that could carry scripts or event handlers.
 */
function safe_html(string $html): string
{
    $allowed = '<p><br><strong><b><em><i><ul><ol><li><a>';
    $clean = strip_tags($html, $allowed);
    $clean = preg_replace('/\son[a-z]+\s*=\s*(["\']).*?\1/is', '', $clean) ?? $clean;
    $clean = preg_replace('/\shref\s*=\s*(["\'])\s*javascript:.*?\1/is', '', $clean) ?? $clean;
    return $clean;
}

function money($value): string
{
    return number_format((float) $value, 0, ',', ' ') . ' DZD';
}

/** Absolute URL used for canonical and social tags. */
function seo_url(string $path = ''): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
    $host = preg_replace('/[^A-Za-z0-9.\-:]/', '', (string) ($_SERVER['HTTP_HOST'] ?? 'shopease.wasmer.app'));
    if ($path === '') {
        $path = strtok((string) ($_SERVER['REQUEST_URI'] ?? '/'), '?') ?: '/';
    }
    if ($path === '' || $path[0] !== '/') {
        $path = '/' . ltrim($path, '/');
    }
    return ($https ? 'https' : 'http') . '://' . $host . $path;
}

/** JSON-LD block, safe to inline in <head>. */
function ld_json(array $data): string
{
    return '<script type="application/ld+json">'
        . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG)
        . '</script>';
}

function product_img(string $url, int $width = 900): string
{
    $base = strtok($url, '?') ?: $url;
    return $base . '?auto=format&fit=crop&w=' . $width . '&q=80';
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function is_current(string $file): bool
{
    return basename($_SERVER['PHP_SELF'] ?? '') === $file;
}

function nav_active(string $file): string
{
    return is_current($file) ? ' is-active' : '';
}

function csrf_input(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(CSRF_TOKEN) . '">';
}

function csrf_valid_post(): bool
{
    return isset($_POST['_csrf']) && is_string($_POST['_csrf']) && hash_equals(CSRF_TOKEN, $_POST['_csrf']);
}

function csrf_valid_header(): bool
{
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return is_string($token) && $token !== '' && hash_equals(CSRF_TOKEN, $token);
}

/** Tiny inline SVG icon set (Lucide-like, no external dependency). */
function icon(string $name, string $class = '', int $size = 20): string
{
    $paths = [
        'search'    => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'cart'      => '<circle cx="9" cy="20" r="1.4"/><circle cx="19" cy="20" r="1.4"/><path d="M2 3h2.2l2.3 12.2a2 2 0 0 0 2 1.6h8.6a2 2 0 0 0 2-1.6L21 7H6"/>',
        'user'      => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5"/>',
        'heart'     => '<path d="M20.8 5.6a5.3 5.3 0 0 0-7.5 0L12 6.9l-1.3-1.3a5.3 5.3 0 0 0-7.5 7.5L12 21l8.8-7.9a5.3 5.3 0 0 0 0-7.5Z"/>',
        'arrow-right'  => '<path d="M4 12h15m-6-6 6 6-6 6"/>',
        'arrow-left'   => '<path d="M20 12H5m6-6-6 6 6 6"/>',
        'arrow-up-right' => '<path d="M7 17 17 7M8 7h9v9"/>',
        'menu'      => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close'     => '<path d="M6 6 18 18M18 6 6 18"/>',
        'plus'      => '<path d="M12 5v14M5 12h14"/>',
        'minus'     => '<path d="M5 12h14"/>',
        'trash'     => '<path d="M4 7h16M9 7V5h6v2M6 7l1 13h10l1-13M10 11v6M14 11v6"/>',
        'check'     => '<path d="m5 12 4 4L19 6"/>',
        'star'      => '<path d="m12 2.6 2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.3l-5.8 3.2 1.1-6.5-4.7-4.6 6.5-.9Z" fill="currentColor" stroke="none"/>',
        'truck'     => '<path d="M2 6h12v10H2zM14 9h4l4 4v3h-8z"/><circle cx="7" cy="18" r="1.6"/><circle cx="18" cy="18" r="1.6"/>',
        'shield'    => '<path d="M12 2.5 20 6v6c0 5-3.4 8.2-8 9.5-4.6-1.3-8-4.5-8-9.5V6z"/><path d="m9 12 2 2 4-4"/>',
        'refresh'   => '<path d="M20 11a8 8 0 1 0-1.8 6M20 5v6h-6"/>',
        'headset'   => '<path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="2.5" y="13" width="4" height="6" rx="1.5"/><rect x="17.5" y="13" width="4" height="6" rx="1.5"/><path d="M20 19a4 4 0 0 1-4 3h-2"/>',
        'cpu'       => '<rect x="6" y="6" width="12" height="12" rx="2"/><rect x="9" y="9" width="6" height="6" rx="1"/><path d="M9 2v4M15 2v4M9 18v4M15 18v4M2 9h4M2 15h4M18 9h4M18 15h4"/>',
        'shirt'     => '<path d="M8 3 4 5l2 4 2-1v12h8V8l2 1 2-4-4-2-4 3z"/>',
        'watch'     => '<rect x="7" y="7" width="10" height="10" rx="3"/><path d="M9 7V3h6v4M9 17v4h6v-4M12 10v2l1.5 1"/>',
        'home'      => '<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/><path d="M9 21v-7h6v7"/>',
        'sparkles'  => '<path d="m12 3 1.7 4.3L18 9l-4.3 1.7L12 15l-1.7-4.3L6 9l4.3-1.7zM18.5 15l.8 2.2 2.2.8-2.2.8-.8 2.2-.8-2.2-2.2-.8 2.2-.8zM5 14l.6 1.6L7.2 16l-1.6.6L5 18l-.6-1.4L2.8 16l1.6-.4z"/>',
        'activity'  => '<path d="M3 12h4l3-8 4 16 3-8h4"/>',
        'filter'    => '<path d="M3 5h18l-7 8v6l-4 2v-8z"/>',
        'chevron-down'  => '<path d="m6 9 6 6 6-6"/>',
        'chevron-left'  => '<path d="m15 18-6-6 6-6"/>',
        'chevron-right' => '<path d="m9 18 6-6-6-6"/>',
        'mail'      => '<rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'phone'     => '<path d="M6 3h4l2 5-2.5 1.5a13 13 0 0 0 5 5L16 12l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 3-2z"/>',
        'map-pin'   => '<path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
        'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>',
        'facebook'  => '<path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8a1 1 0 0 1 1-1z"/>',
        'clock'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>',
        'package'   => '<path d="m12 2 9 5v10l-9 5-9-5V7z"/><path d="m3 7 9 5 9-5M12 12v10M7.5 4.5l9 5"/>',
        'gift'      => '<rect x="3" y="8" width="18" height="13" rx="2"/><path d="M3 12h18M12 8v13"/><path d="M12 8S9 3 6.5 5.5 9 8 12 8zM12 8s3-5 5.5-2.5S15 8 12 8z"/>',
        'tag'       => '<path d="M20 13 13 20 3 10V3h7z"/><circle cx="7.5" cy="7.5" r="1.5"/>',
        'logout'    => '<path d="M10 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h5M14 16l4-4-4-4M18 12H9"/>',
        'lock'      => '<rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
        'eye'       => '<path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"/><circle cx="12" cy="12" r="3"/>',
        'play'      => '<path d="m8 5 11 7-11 7z"/>',
        'globe'     => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>',
        'layers'    => '<path d="m12 3 9 5-9 5-9-5z"/><path d="m3 13 9 5 9-5M3 17l9 5 9-5"/>',
        'chat'      => '<path d="M21 12a8 8 0 0 1-8 8H8l-5 3 1.5-5A8 8 0 1 1 21 12z"/>',
        'card'      => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/>',
        'check-circle' => '<circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/>',
    ];

    $body = $paths[$name] ?? $paths['sparkles'];
    return '<svg class="icon' . ($class !== '' ? ' ' . e($class) : '') . '" width="' . $size
        . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor"'
        . ' stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . $body . '</svg>';
}

function stars_html($rating): string
{
    $value = max(0, min(5, (float) $rating));
    $percent = (int) round(($value / 5) * 100);
    return '<span class="stars" aria-label="' . e(number_format($value, 1)) . ' sur 5">'
        . '<span class="stars__base">★★★★★</span>'
        . '<span class="stars__fill" style="width:' . $percent . '%">★★★★★</span>'
        . '</span>';
}

/* --------------------------------------------------------------------------
   Flash messages
   -------------------------------------------------------------------------- */

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return is_array($flashes) ? $flashes : [];
}

/* --------------------------------------------------------------------------
   Catalogue
   -------------------------------------------------------------------------- */

function get_categories(): array
{
    return db()->query(
        'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.is_active = 1) AS product_count
         FROM categories c WHERE c.is_active = 1 ORDER BY c.id ASC'
    )->fetchAll();
}

function get_category_by_slug(string $slug): ?array
{
    $stmt = db()->prepare('SELECT * FROM categories WHERE slug = ? AND is_active = 1 LIMIT 1');
    $stmt->execute([$slug]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function product_where(array $filters, array &$params): string
{
    $where = ['p.is_active = 1'];

    if (!empty($filters['category'])) {
        $where[] = 'c.slug = ?';
        $params[] = $filters['category'];
    }
    if (!empty($filters['category_id'])) {
        $where[] = 'p.category_id = ?';
        $params[] = (int) $filters['category_id'];
    }
    if (!empty($filters['search'])) {
        $term = '%' . trim((string) $filters['search']) . '%';
        $where[] = '(p.name LIKE ? OR p.short_description LIKE ? OR p.description LIKE ? OR c.name LIKE ?)';
        array_push($params, $term, $term, $term, $term);
    }
    if (isset($filters['min_price']) && $filters['min_price'] !== '') {
        $where[] = 'p.price >= ?';
        $params[] = (float) $filters['min_price'];
    }
    if (isset($filters['max_price']) && $filters['max_price'] !== '') {
        $where[] = 'p.price <= ?';
        $params[] = (float) $filters['max_price'];
    }
    if (!empty($filters['sale'])) {
        $where[] = 'p.compare_price IS NOT NULL';
    }
    if (!empty($filters['featured'])) {
        $where[] = 'p.is_featured = 1';
    }
    if (!empty($filters['exclude_id'])) {
        $where[] = 'p.id <> ?';
        $params[] = (int) $filters['exclude_id'];
    }

    return implode(' AND ', $where);
}

function product_order(array $filters): string
{
    $map = [
        'price-asc'  => 'p.price ASC',
        'price-desc' => 'p.price DESC',
        'rating'     => 'p.rating DESC, p.created_at DESC',
        'popular'    => 'p.is_featured DESC, p.rating DESC, p.created_at DESC',
        'newest'     => 'p.created_at DESC, p.id DESC',
    ];
    $sort = $filters['sort'] ?? 'newest';
    return $map[$sort] ?? $map['newest'];
}

function get_products(array $filters = []): array
{
    $params = [];
    $sql = 'SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.accent AS category_accent
            FROM products p JOIN categories c ON c.id = p.category_id
            WHERE ' . product_where($filters, $params)
         . ' ORDER BY ' . product_order($filters);

    if (!empty($filters['limit'])) {
        $limit = max(1, (int) $filters['limit']);
        $offset = max(0, (int) ($filters['offset'] ?? 0));
        $sql .= " LIMIT {$limit} OFFSET {$offset}";
    }

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function count_products(array $filters = []): int
{
    $params = [];
    $sql = 'SELECT COUNT(*) FROM products p JOIN categories c ON c.id = p.category_id
            WHERE ' . product_where($filters, $params);
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return (int) $stmt->fetchColumn();
}

function get_product_by_id(int $id): ?array
{
    $stmt = db()->prepare(
        'SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.accent AS category_accent
         FROM products p JOIN categories c ON c.id = p.category_id WHERE p.id = ? LIMIT 1'
    );
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function get_product_by_slug(string $slug): ?array
{
    $stmt = db()->prepare(
        'SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.accent AS category_accent
         FROM products p JOIN categories c ON c.id = p.category_id WHERE p.slug = ? LIMIT 1'
    );
    $stmt->execute([$slug]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function related_products(array $product, int $limit = 4): array
{
    return get_products([
        'category_id' => $product['category_id'],
        'exclude_id'  => $product['id'],
        'limit'       => $limit,
        'sort'        => 'rating',
    ]);
}

function get_reviews(int $productId): array
{
    $stmt = db()->prepare(
        'SELECT * FROM reviews WHERE product_id = ? AND is_approved = 1 ORDER BY created_at DESC'
    );
    $stmt->execute([$productId]);
    return $stmt->fetchAll();
}

/* --------------------------------------------------------------------------
   Cart (session based — works for guests and logged-in customers)
   -------------------------------------------------------------------------- */

function cart_add(int $productId, int $qty = 1): array
{
    $product = get_product_by_id($productId);
    if (!$product) {
        return ['ok' => false, 'message' => 'Produit introuvable.'];
    }
    if ((int) $product['stock'] < 1) {
        return ['ok' => false, 'message' => 'Ce produit est momentanément en rupture de stock.'];
    }

    $_SESSION['cart'] = $_SESSION['cart'] ?? [];
    $current = (int) ($_SESSION['cart'][$productId] ?? 0);
    $next = min($current + max(1, $qty), (int) $product['stock'], 99);
    $_SESSION['cart'][$productId] = $next;

    return ['ok' => true, 'message' => 'Ajouté au panier.', 'count' => cart_count()];
}

function cart_update(int $productId, int $qty): array
{
    if ($qty <= 0) {
        return cart_remove($productId);
    }
    $product = get_product_by_id($productId);
    if (!$product) {
        return ['ok' => false, 'message' => 'Produit introuvable.'];
    }
    $_SESSION['cart'][$productId] = min($qty, (int) $product['stock'], 99);
    return ['ok' => true, 'message' => 'Panier mis à jour.', 'count' => cart_count()];
}

function cart_remove(int $productId): array
{
    unset($_SESSION['cart'][$productId]);
    if (empty($_SESSION['cart'])) {
        unset($_SESSION['cart']);
    }
    return ['ok' => true, 'message' => 'Produit retiré du panier.', 'count' => cart_count()];
}

function cart_clear(): void
{
    unset($_SESSION['cart'], $_SESSION['promo_code'], $_SESSION['promo_rate']);
}

function cart_count(): int
{
    return (int) array_sum($_SESSION['cart'] ?? []);
}

function cart_items(): array
{
    if (empty($_SESSION['cart'])) {
        return [];
    }

    $ids = array_map('intval', array_keys($_SESSION['cart']));
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = db()->prepare(
        "SELECT p.*, c.name AS category_name, c.slug AS category_slug
         FROM products p JOIN categories c ON c.id = p.category_id
         WHERE p.id IN ({$placeholders}) AND p.is_active = 1"
    );
    $stmt->execute($ids);

    $byId = [];
    foreach ($stmt->fetchAll() as $product) {
        $byId[(int) $product['id']] = $product;
    }

    $items = [];
    foreach ($_SESSION['cart'] as $id => $qty) {
        $id = (int) $id;
        if (!isset($byId[$id])) {
            continue;
        }
        $qty = max(1, min((int) $qty, 99));
        $items[] = [
            'id'          => $id,
            'product'     => $byId[$id],
            'quantity'    => $qty,
            'line_total'  => (float) $byId[$id]['price'] * $qty,
        ];
    }
    return $items;
}

function cart_subtotal(): float
{
    $total = 0.0;
    foreach (cart_items() as $item) {
        $total += $item['line_total'];
    }
    return round($total, 2);
}

function cart_totals(): array
{
    $subtotal = cart_subtotal();
    $rate = (float) ($_SESSION['promo_rate'] ?? 0);
    $discount = round($subtotal * $rate, 0);
    $afterDiscount = max(0.0, round($subtotal - $discount, 0));
    $shipping = ($afterDiscount > 0 && $afterDiscount < FREE_SHIPPING_THRESHOLD)
        ? STANDARD_SHIPPING_FEE : 0.0;

    return [
        'subtotal'  => $subtotal,
        'discount'  => $discount,
        'shipping'  => $shipping,
        'total'     => round($afterDiscount + $shipping, 0),
        'free_left' => max(0.0, round(FREE_SHIPPING_THRESHOLD - $afterDiscount, 2)),
        'promo'     => $_SESSION['promo_code'] ?? null,
    ];
}

/** JSON-friendly totals (raw values + formatted strings). */
function cart_totals_payload(): array
{
    $t = cart_totals();
    return [
        'subtotal'            => $t['subtotal'],
        'discount'            => $t['discount'],
        'shipping'            => $t['shipping'],
        'total'               => $t['total'],
        'subtotal_formatted'  => money($t['subtotal']),
        'discount_formatted'  => money($t['discount']),
        'shipping_formatted'  => $t['shipping'] > 0 ? money($t['shipping']) : 'Offerte',
        'total_formatted'     => money($t['total']),
    ];
}

/** Inner HTML of the free-shipping progress line. */
function shipping_bar_html(): string
{
    $totals = cart_totals();
    if (!cart_items()) {
        return icon('gift', '', 16) . ' Livraison offerte dès ' . money(FREE_SHIPPING_THRESHOLD);
    }
    if ($totals['free_left'] > 0) {
        return icon('truck', '', 16) . ' Encore <strong>' . money($totals['free_left'])
            . '</strong> pour la livraison offerte';
    }
    return icon('check-circle', '', 16) . ' Livraison offerte débloquée !';
}

/** Shared markup for the cart drawer and the full cart page. */
function cart_items_html(bool $compact = false): string
{
    $items = cart_items();
    if (!$items) {
        return '<div class="cart-empty">'
            . '<div class="cart-empty__icon">' . icon('cart', '', 34) . '</div>'
            . '<h3>Votre panier flotte encore vide</h3>'
            . '<p>Ajoutez quelques pièces pour commencer votre expérience ShopEase.</p>'
            . '<a class="btn btn--primary btn--sm" href="' . url('shop.php') . '">Explorer la boutique ' . icon('arrow-right', '', 16) . '</a>'
            . '</div>';
    }

    $html = '';
    foreach ($items as $item) {
        $p = $item['product'];
        $href = url('product.php?slug=' . rawurlencode($p['slug']));
        $html .= '<div class="cart-item' . ($compact ? ' cart-item--compact' : '') . '" data-id="' . $item['id'] . '">'
            . '<a class="cart-item__media" href="' . e($href) . '"><img src="' . e(product_img($p['image'], 220)) . '" alt="' . e($p['name']) . '" loading="lazy"></a>'
            . '<div class="cart-item__info">'
                . '<span class="cart-item__cat">' . e($p['category_name']) . '</span>'
                . '<a class="cart-item__title" href="' . e($href) . '">' . e($p['name']) . '</a>'
                . '<span class="cart-item__unit">' . money($p['price']) . ' / unité</span>'
                . '<div class="qty qty--sm" data-cart-qty="' . $item['id'] . '">'
                    . '<button type="button" data-qty-action="dec" aria-label="Diminuer la quantité">' . icon('minus', '', 13) . '</button>'
                    . '<span>' . $item['quantity'] . '</span>'
                    . '<button type="button" data-qty-action="inc" aria-label="Augmenter la quantité">' . icon('plus', '', 13) . '</button>'
                . '</div>'
            . '</div>'
            . '<div class="cart-item__end">'
                . '<strong>' . money($item['line_total']) . '</strong>'
                . '<button type="button" class="cart-item__remove" data-cart-remove="' . $item['id'] . '" aria-label="Retirer du panier">' . icon('trash', '', 16) . '</button>'
            . '</div>'
        . '</div>';
    }
    return $html;
}

/* --------------------------------------------------------------------------
   Wishlist
   -------------------------------------------------------------------------- */

function wishlist_has(int $productId): bool
{
    return isset($_SESSION['wishlist'][$productId]);
}

function wishlist_toggle(int $productId): array
{
    $_SESSION['wishlist'] = $_SESSION['wishlist'] ?? [];
    if (isset($_SESSION['wishlist'][$productId])) {
        unset($_SESSION['wishlist'][$productId]);
        return ['ok' => true, 'active' => false, 'message' => 'Retiré des favoris.'];
    }
    $_SESSION['wishlist'][$productId] = true;
    return ['ok' => true, 'active' => true, 'message' => 'Ajouté aux favoris.'];
}

/** Products currently in the session wishlist, in the order they were added. */
function wishlist_items(): array
{
    if (empty($_SESSION['wishlist'])) {
        return [];
    }
    $ids = array_map('intval', array_keys($_SESSION['wishlist']));
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = db()->prepare(
        "SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.accent AS category_accent
         FROM products p JOIN categories c ON c.id = p.category_id
         WHERE p.id IN ({$placeholders}) AND p.is_active = 1"
    );
    $stmt->execute($ids);

    $byId = [];
    foreach ($stmt->fetchAll() as $product) {
        $byId[(int) $product['id']] = $product;
    }
    $items = [];
    foreach ($ids as $id) {
        if (isset($byId[$id])) {
            $items[] = $byId[$id];
        }
    }
    return $items;
}

function wishlist_empty_html(): string
{
    return '<div class="empty-state glass" style="grid-column:1/-1;padding:70px 20px">'
        . icon('heart', '', 42)
        . '<h2 style="margin:18px 0 8px">Aucun favori pour le moment</h2>'
        . '<p>Touchez le cœur sur un produit pour le retrouver ici plus tard.</p>'
        . '<a class="btn btn--primary btn--sm" href="' . url('shop.php') . '" style="margin-top:22px">Explorer la boutique ' . icon('arrow-right', '', 16) . '</a>'
        . '</div>';
}

/* --------------------------------------------------------------------------
   Authentication
   -------------------------------------------------------------------------- */

function current_user(): ?array
{
    return isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('error', 'Connectez-vous pour accéder à cette page.');
        redirect('login.php');
    }
}

function attempt_login(string $email, string $password): array
{
    $stmt = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([mb_strtolower(trim($email))]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return ['ok' => false, 'message' => 'Adresse e-mail ou mot de passe incorrect.'];
    }

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id'    => (int) $user['id'],
        'name'  => $user['name'],
        'email' => $user['email'],
        'role'  => $user['role'],
    ];
    throttle_reset('login');
    return ['ok' => true, 'message' => 'Bon retour parmi nous !'];
}

function register_user(string $name, string $email, string $password, string $phone = '', bool $terms = false, bool $privacy = false): array
{
    $email = mb_strtolower(trim($email));
    $stmt = db()->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        return ['ok' => false, 'message' => 'Cette adresse e-mail est déjà utilisée.'];
    }

    $insert = db()->prepare(
        'INSERT INTO users (name, email, password, phone, role, terms_accepted, privacy_accepted, consent_at)
         VALUES (?, ?, ?, ?, "customer", ?, ?, ?)'
    );
    $insert->execute([
        trim($name),
        $email,
        password_hash($password, PASSWORD_DEFAULT),
        trim($phone) !== '' ? trim($phone) : null,
        $terms ? 1 : 0,
        $privacy ? 1 : 0,
        ($terms && $privacy) ? date('Y-m-d H:i:s') : null,
    ]);

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id'    => (int) db()->lastInsertId(),
        'name'  => trim($name),
        'email' => $email,
        'role'  => 'customer',
    ];
    throttle_reset('register');
    return ['ok' => true, 'message' => 'Votre compte est prêt. Bienvenue !'];
}

function logout_user(): void
{
    unset($_SESSION['user']);
}

function get_user_created_at(int $userId): string
{
    static $cache = [];
    if (!isset($cache[$userId])) {
        $stmt = db()->prepare('SELECT created_at FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$userId]);
        $cache[$userId] = $stmt->fetchColumn() ?: date('Y-m-d H:i:s');
    }
    return $cache[$userId];
}

/* --------------------------------------------------------------------------
   Reusable UI fragments
   -------------------------------------------------------------------------- */

function render_product_card(array $p): string
{
    $href = url('product.php?slug=' . rawurlencode($p['slug']));
    $badge = $p['badge'] ? '<span class="badge">' . e($p['badge']) . '</span>' : '';
    $wish = wishlist_has((int) $p['id']);
    $oldPrice = $p['compare_price']
        ? '<del>' . money($p['compare_price']) . '</del>' : '';

    return '<article class="product-card reveal" data-tilt data-id="' . (int) $p['id'] . '">'
        . '<div class="product-card__media">'
            . '<a href="' . e($href) . '" class="product-card__image">'
                . '<img src="' . e(product_img($p['image'], 720)) . '"'
                . ' srcset="' . e(product_img($p['image'], 360) . ' 360w, ' . product_img($p['image'], 720) . ' 720w, ' . product_img($p['image'], 1080) . ' 1080w') . '"'
                . ' sizes="(max-width: 700px) 90vw, (max-width: 1100px) 45vw, 280px"'
                . ' width="720" height="750" alt="' . e($p['name']) . '" loading="lazy">'
            . '</a>'
            . $badge
            . '<button type="button" class="wish-btn' . ($wish ? ' is-active' : '') . '" data-wish="' . (int) $p['id'] . '" aria-label="Ajouter aux favoris">' . icon('heart', '', 18) . '</button>'
            . '<form class="quick-add" data-ajax-cart method="post" action="' . url('add-to-cart.php') . '">'
                . csrf_input()
                . '<input type="hidden" name="product_id" value="' . (int) $p['id'] . '">'
                . '<input type="hidden" name="quantity" value="1">'
                . '<button type="submit" class="quick-add__btn">' . icon('plus', '', 16) . '<span>Ajouter</span></button>'
            . '</form>'
        . '</div>'
        . '<div class="product-card__body">'
            . '<a class="product-card__cat" style="--cat-accent:' . e($p['category_accent']) . '" href="' . url('shop.php?category=' . rawurlencode($p['category_slug'])) . '">' . e($p['category_name']) . '</a>'
            . '<h3 class="product-card__title"><a href="' . e($href) . '">' . e($p['name']) . '</a></h3>'
            . '<p class="product-card__desc">' . e($p['short_description']) . '</p>'
            . '<div class="product-card__foot">'
                . '<div class="price"><strong>' . money($p['price']) . '</strong>' . $oldPrice . '</div>'
                . '<div class="product-card__rating">' . icon('star', '', 13) . ' ' . e(number_format((float) $p['rating'], 1)) . '</div>'
            . '</div>'
        . '</div>'
    . '</article>';
}

function render_pagination(int $page, int $pages, array $query = []): string
{
    if ($pages <= 1) {
        return '';
    }
    $link = function (int $p) use ($query): string {
        $q = $query;
        $q['page'] = $p;
        return url('shop.php?' . http_build_query($q));
    };
    $html = '<nav class="pagination" aria-label="Pagination">';
    $html .= $page > 1
        ? '<a href="' . e($link($page - 1)) . '" class="pagination__arrow">' . icon('arrow-left', '', 16) . '</a>'
        : '<span class="pagination__arrow is-disabled">' . icon('arrow-left', '', 16) . '</span>';

    for ($i = 1; $i <= $pages; $i++) {
        if ($pages > 7 && $i > 2 && $i < $pages - 1 && abs($i - $page) > 1) {
            if ($i === 3 || $i === $pages - 2) {
                $html .= '<span class="pagination__dots">…</span>';
            }
            continue;
        }
        $html .= '<a href="' . e($link($i)) . '" class="pagination__page' . ($i === $page ? ' is-active' : '') . '">' . $i . '</a>';
    }

    $html .= $page < $pages
        ? '<a href="' . e($link($page + 1)) . '" class="pagination__arrow">' . icon('arrow-right', '', 16) . '</a>'
        : '<span class="pagination__arrow is-disabled">' . icon('arrow-right', '', 16) . '</span>';
    return $html . '</nav>';
}
