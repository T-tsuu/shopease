<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

if (!csrf_valid_header()) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Session expirée, rechargez la page.']);
    exit;
}

if (!empty($_POST['clear'])) {
    $_SESSION['wishlist'] = [];
    echo json_encode([
        'ok' => true,
        'active' => false,
        'count' => 0,
        'empty_html' => wishlist_empty_html(),
        'message' => 'Liste d’envies vidée.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$productId = (int) ($_POST['id'] ?? 0);
if (!get_product_by_id($productId)) {
    echo json_encode(['ok' => false, 'message' => 'Produit introuvable.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$result = wishlist_toggle($productId);
$result['count'] = count($_SESSION['wishlist'] ?? []);
echo json_encode($result, JSON_UNESCAPED_UNICODE);
