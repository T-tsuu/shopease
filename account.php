<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

require_login();

$page_title = 'Mon compte';
$meta_robots = 'noindex, follow';
$user = current_user();

$stmt = db()->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$user['id']]);
$orders = $stmt->fetchAll();

$spent = 0.0;
foreach ($orders as $order) {
    if ($order['status'] !== 'cancelled') {
        $spent += (float) $order['total'];
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="container page-top">
    <div class="page-head">
        <span class="eyebrow">Espace personnel</span>
        <h1>Mon compte</h1>
        <p>Tout votre univers ShopEase, réuni au même endroit.</p>
    </div>

    <div class="account-hero glass">
        <div class="account-avatar"><?= e(mb_strtoupper(mb_substr($user['name'], 0, 1))) ?></div>
        <div>
            <p class="account-hello">Bonjour, <?= e(explode(' ', $user['name'])[0]) ?></p>
            <p><?= e($user['email']) ?> · Membre depuis <?= e(date('m/Y', strtotime(get_user_created_at($user['id'])))) ?></p>
        </div>
        <form method="post" action="<?= url('logout.php') ?>" style="margin-left:auto">
            <?= csrf_input() ?>
            <button type="submit" class="btn btn--ghost btn--sm"><?= icon('logout', '', 16) ?> Déconnexion</button>
        </form>
    </div>

    <div class="account-stats">
        <div class="stat glass"><strong><?= count($orders) ?></strong><span>Commande<?= count($orders) > 1 ? 's' : '' ?> passée<?= count($orders) > 1 ? 's' : '' ?></span></div>
        <div class="stat glass"><strong><?= money($spent) ?></strong><span>Total dépensé</span></div>
        <div class="stat glass"><strong><?= count($_SESSION['wishlist'] ?? []) ?></strong><span>Favoris sauvegardés</span></div>
    </div>

    <div class="order-table glass">
        <h2>Mes commandes</h2>
        <?php if (!$orders): ?>
            <div class="empty-state" style="padding:50px 20px">
                <?= icon('package', '', 36) ?>
                <p style="margin-top:10px">Vous n'avez pas encore passé de commande.</p>
                <a class="btn btn--primary btn--sm" href="<?= url('shop.php') ?>" style="margin-top:18px">Découvrir la boutique</a>
            </div>
        <?php else: ?>
            <?php foreach ($orders as $order): ?>
                <div class="order-row">
                    <span class="order-row__num"><?= e($order['order_number']) ?></span>
                    <span><?= e(date('d/m/Y', strtotime($order['created_at']))) ?></span>
                    <span><span class="badge-status <?= $order['status'] === 'delivered' ? 'badge-status--delivered' : ($order['status'] === 'pending' ? 'badge-status--pending' : '') ?>"><?= e(ucfirst($order['status'])) ?></span></span>
                    <strong><?= money($order['total']) ?></strong>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
