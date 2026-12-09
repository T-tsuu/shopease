<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

if (!csrf_valid_header()) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Session expirée, rechargez la page.']);
    exit;
}

if (!throttle_check('newsletter', 5, 600)) {
    echo json_encode(['ok' => false, 'message' => 'Trop de tentatives d’inscription. Réessayez plus tard.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$email = trim((string) ($_POST['email'] ?? ''));
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['ok' => false, 'message' => 'Entrez une adresse e-mail valide.'], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $stmt = db()->prepare('INSERT IGNORE INTO newsletter_subscribers (email) VALUES (?)');
    $stmt->execute([mb_strtolower($email)]);
    echo json_encode(['ok' => true, 'message' => 'Merci ! Vous êtes dans la bulle.'], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    echo json_encode(['ok' => false, 'message' => 'Inscription momentanément indisponible.'], JSON_UNESCAPED_UNICODE);
}
