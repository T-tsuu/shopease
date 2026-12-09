<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid_post()) {
        set_flash('error', 'Session expirée, réessayez.');
    } elseif (!empty($_POST['remove_promo'])) {
        unset($_SESSION['promo_code'], $_SESSION['promo_rate']);
        set_flash('success', 'Code promotionnel retiré.');
    } else {
        $code = strtoupper(trim((string) ($_POST['promo_code'] ?? '')));
        if ($code === 'SHOPEASE10') {
            $_SESSION['promo_code'] = $code;
            $_SESSION['promo_rate'] = 0.10;
            set_flash('success', 'Code appliqué : -10 % sur votre panier.');
        } else {
            set_flash('error', 'Ce code n\'est pas valide. Essayez SHOPEASE10.');
        }
    }
    redirect('cart.php');
}

$page_title = 'Mon panier';
$meta_robots = 'noindex, follow';
$items   = cart_items();
$totals  = cart_totals();
include __DIR__ . '/includes/header.php';
?>

<div class="container page-top">
    <div class="page-head">
        <span class="eyebrow">Votre sélection</span>
        <h1>Mon panier</h1>
        <p><?= cart_count() ?> article<?= cart_count() > 1 ? 's' : '' ?> en attente de décollage.</p>
    </div>

    <?php if (!$items): ?>
        <div class="empty-state glass" style="padding:80px 20px">
            <?= icon('cart', '', 44) ?>
            <h2 style="margin:18px 0 8px">Votre panier est vide</h2>
            <p>Il ne demande qu'à être rempli de belles trouvailles.</p>
            <a class="btn btn--primary" href="<?= url('shop.php') ?>" style="margin-top:22px">Découvrir la boutique <?= icon('arrow-right', '', 16) ?></a>
        </div>
    <?php else: ?>
        <div class="cart-layout">
            <div>
                <div class="cart-list" data-cart-items><?= cart_items_html(false) ?></div>
                <div style="margin-top:22px">
                    <a class="text-link" href="<?= url('shop.php') ?>"><?= icon('arrow-left', '', 16) ?> Continuer mes achats</a>
                </div>
            </div>

            <aside class="summary glass">
                <h2>Récapitulatif</h2>

                <div class="cart-drawer__shipping" data-shipping-bar>
                    <?= shipping_bar_html() ?>
                </div>

                <div class="summary__row">
                    <span>Sous-total</span>
                    <strong data-summary-subtotal><?= money($totals['subtotal']) ?></strong>
                </div>
                <div class="summary__row">
                    <span>Remise</span>
                    <strong data-summary-discount style="color:var(--cyan)">- <?= money($totals['discount']) ?></strong>
                </div>
                <div class="summary__row">
                    <span>Livraison</span>
                    <strong data-summary-shipping><?= $totals['shipping'] > 0 ? money($totals['shipping']) : 'Offerte' ?></strong>
                </div>

                <div class="summary__divider"></div>

                <form method="post" action="<?= url('cart.php') ?>" class="promo-form">
                    <?= csrf_input() ?>
                    <input type="text" name="promo_code" placeholder="Code promo (SHOPEASE10)" value="<?= e($totals['promo'] ?? '') ?>">
                    <button type="submit">Appliquer</button>
                </form>
                <?php if ($totals['promo']): ?>
                    <form method="post" action="<?= url('cart.php') ?>" style="margin:-8px 0 12px">
                        <?= csrf_input() ?>
                        <input type="hidden" name="remove_promo" value="1">
                        <button type="submit" class="text-link" style="border:0;background:none;padding:0;font-size:.76rem">Retirer le code</button>
                    </form>
                <?php endif; ?>

                <div class="summary__divider"></div>

                <div class="summary__total">
                    <span>Total</span>
                    <strong data-summary-total><?= money($totals['total']) ?></strong>
                </div>

                <div class="summary__actions">
                    <a class="btn btn--primary btn--block" href="<?= url('checkout.php') ?>">Passer commande <?= icon('arrow-right', '', 17) ?></a>
                    <a class="btn btn--ghost btn--block" href="<?= url('shop.php') ?>">Continuer mes achats</a>
                </div>

                <div class="trust-row">
                    <span><?= icon('shield', '', 15) ?> Paiement sécurisé</span>
                    <span><?= icon('refresh', '', 15) ?> Retour 14 jours</span>
                </div>
            </aside>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
