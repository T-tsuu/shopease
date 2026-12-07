<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

if (!csrf_valid_header()) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Session expirée, rechargez la page.']);
    exit;
}

$productId = (int) ($_POST['id'] ?? 0);
$remove    = !empty($_POST['remove']);

try {
    $result = $remove
        ? cart_remove($productId)
        : cart_update($productId, max(0, min(99, (int) ($_POST['qty'] ?? 0))));
} catch (Throwable $e) {
    $result = ['ok' => false, 'message' => 'Une erreur est survenue. Réessayez.'];
}

$result['count']         = cart_count();
$result['items_html']    = cart_items_html(false);
$result['totals']        = cart_totals_payload();
$result['shipping_html'] = shipping_bar_html();

echo json_encode($result, JSON_UNESCAPED_UNICODE);
