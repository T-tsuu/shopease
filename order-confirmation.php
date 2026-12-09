<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$orderId = (int) ($_SESSION['last_order'] ?? 0);
$order = null;
$lines = [];

if ($orderId) {
    $stmt = db()->prepare('SELECT * FROM orders WHERE id = ? LIMIT 1');
    $stmt->execute([$orderId]);
    $order = $stmt->fetch() ?: null;

    if ($order) {
        $lineStmt = db()->prepare('SELECT * FROM order_items WHERE order_id = ? ORDER BY id ASC');
        $lineStmt->execute([$orderId]);
        $lines = $lineStmt->fetchAll();
    }
}

$page_title = 'Commande confirmée';
$meta_robots = 'noindex, follow';
include __DIR__ . '/includes/header.php';
?>

<div class="container page-top">
    <?php if (!$order): ?>
        <div class="empty-state glass" style="padding:80px 20px">
            <?= icon('package', '', 42) ?>
            <h1 style="margin:18px 0 8px">Aucune commande récente</h1>
            <p>La confirmation n'est plus disponible. Retrouvez vos commandes depuis votre compte.</p>
            <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin-top:22px">
                <a class="btn btn--primary" href="<?= url('shop.php') ?>">Visiter la boutique</a>
                <a class="btn btn--ghost" href="<?= url('account.php') ?>">Mon compte</a>
            </div>
        </div>
    <?php else: ?>
        <div class="confirmation">
            <div class="confirmation__icon"><?= icon('check', '', 46) ?></div>
            <span class="eyebrow">C'est dans la boîte</span>
            <h1>Merci, <?= e($order['customer_name']) ?> !</h1>
            <p style="color:var(--muted);max-width:560px;margin:14px auto 0">
                Votre commande est enregistrée. Un e-mail de confirmation a été envoyé à <strong style="color:var(--text)"><?= e($order['email']) ?></strong>.
            </p>

            <div class="confirmation__card glass">
                <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;margin-bottom:18px">
                    <div>
                        <span style="font-size:.72rem;color:var(--muted);text-transform:uppercase;letter-spacing:.12em">Numéro de commande</span>
                        <div style="font-family:var(--font-display);font-size:1.35rem;font-weight:700"><?= e($order['order_number']) ?></div>
                    </div>
                    <span class="badge-status badge-status--pending"><?= e(ucfirst($order['status'])) ?></span>
                </div>

                <h2>Vos articles</h2>
                <?php foreach ($lines as $line): ?>
                    <div class="order-line">
                        <span><?= e($line['product_name']) ?> <small style="color:var(--muted)">× <?= (int) $line['quantity'] ?></small></span>
                        <span><?= money($line['subtotal']) ?></span>
                    </div>
                <?php endforeach; ?>

                <div class="summary__divider"></div>
                <div class="order-line"><span>Sous-total</span><span><?= money($order['subtotal']) ?></span></div>
                <div class="order-line"><span>Remise</span><span>- <?= money($order['discount']) ?></span></div>
                <div class="order-line"><span>Livraison</span><span><?= (float) $order['shipping_fee'] > 0 ? money($order['shipping_fee']) : 'Offerte' ?></span></div>
                <div class="order-line" style="font-size:1.1rem;border-bottom:0;margin-top:8px">
                    <span><strong>Total payé</strong></span><span><strong><?= money($order['total']) ?></strong></span>
                </div>

                <div class="summary__divider"></div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;font-size:.84rem">
                    <div>
                        <span style="color:var(--muted)">Livraison à</span>
                        <p style="margin-top:4px"><?= e($order['customer_name']) ?><br><?= e($order['address_line']) ?><br><?= e($order['postal_code']) ?> <?= e($order['city']) ?>, <?= e($order['country']) ?></p>
                    </div>
                    <div>
                        <span style="color:var(--muted)">Paiement</span>
                        <p style="margin-top:4px"><?= $order['payment_method'] === 'card' ? 'Carte bancaire (démo)' : 'Paiement à la livraison' ?></p>
                        <span style="color:var(--muted)">Passée le</span>
                        <p style="margin-top:4px"><?= e(date('d/m/Y à H:i', strtotime($order['created_at']))) ?></p>
                    </div>
                </div>
            </div>

            <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-top:30px">
                <a class="btn btn--primary" href="<?= url('shop.php') ?>">Continuer mes achats <?= icon('arrow-right', '', 16) ?></a>
                <a class="btn btn--ghost" href="<?= url('account.php') ?>">Suivre ma commande</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
