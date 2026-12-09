<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

if (!cart_items()) {
    set_flash('error', 'Votre panier est vide. Ajoutez un produit avant de commander.');
    redirect('cart.php');
}

$page_title  = 'Validation de commande';
$meta_robots = 'noindex, follow';
$user        = current_user();
$items       = cart_items();
$totals      = cart_totals();
$errors      = [];
$old         = [
    'name'    => $user['name'] ?? '',
    'email'   => $user['email'] ?? '',
    'phone'   => '',
    'address' => '',
    'city'    => '',
    'postal'  => '',
    'country' => 'Maroc',
    'notes'   => '',
    'payment' => 'cod',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid_post()) {
        $errors[] = 'Session expirée, veuillez réessayer.';
    } elseif (!throttle_check('checkout', 5, 600)) {
        $errors[] = 'Trop de tentatives de commande. Réessayez dans quelques minutes.';
    }

    foreach ($old as $key => $default) {
        $old[$key] = trim((string) ($_POST[$key] ?? $default));
    }
    if ($old['name'] === '')   $errors[] = 'Indiquez votre nom complet.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Indiquez une adresse e-mail valide.';
    if (strlen($old['phone']) < 8) $errors[] = 'Indiquez un numéro de téléphone valide.';
    if ($old['address'] === '' || $old['city'] === '' || $old['postal'] === '') {
        $errors[] = 'Complétez l\'adresse de livraison.';
    }
    if (!in_array($old['payment'], ['cod', 'card'], true)) $errors[] = 'Choisissez un mode de paiement.';

    if (!$errors) {
        try {
            $pdo = db();
            $pdo->beginTransaction();

            $number = 'SE-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $stmt = $pdo->prepare(
                'INSERT INTO orders
                (order_number, user_id, customer_name, email, phone, address_line, city, postal_code, country, notes,
                 subtotal, shipping_fee, discount, total, payment_method, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "pending")'
            );
            $stmt->execute([
                $number,
                is_logged_in() ? current_user()['id'] : null,
                $old['name'], $old['email'], $old['phone'], $old['address'],
                $old['city'], $old['postal'], $old['country'], $old['notes'] ?: null,
                $totals['subtotal'], $totals['shipping'], $totals['discount'], $totals['total'],
                $old['payment'],
            ]);
            $orderId = (int) $pdo->lastInsertId();

            $lineStmt = $pdo->prepare(
                'INSERT INTO order_items (order_id, product_id, product_name, product_image, price, quantity, subtotal)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            foreach ($items as $item) {
                $lineStmt->execute([
                    $orderId,
                    $item['id'],
                    $item['product']['name'],
                    $item['product']['image'],
                    $item['product']['price'],
                    $item['quantity'],
                    $item['line_total'],
                ]);
            }

            $pdo->commit();
            $_SESSION['last_order'] = $orderId;
            cart_clear();
            set_flash('success', 'Commande passée avec succès !');
            redirect('order-confirmation.php');
        } catch (Throwable $e) {
            if (isset($pdo) && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors[] = 'Impossible d\'enregistrer la commande pour le moment. Réessayez.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="container page-top">
    <div class="page-head">
        <span class="eyebrow">Dernière étape</span>
        <h1>Validation de commande</h1>
        <p>Vérifiez vos informations, puis confirmez. C'est aussi simple que cela.</p>
    </div>

    <?php if ($errors): ?>
        <div class="notice notice--error">
            <strong>Veuillez vérifier :</strong><br><?= implode('<br>', array_map('e', $errors)) ?>
        </div>
    <?php endif; ?>

    <?php if (!$user): ?>
        <div class="notice" style="display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap">
            <span>Vous avez déjà un compte ? <?= icon('arrow-right', '', 14) ?> Connectez-vous pour préremplir vos informations.</span>
            <a class="btn btn--ghost btn--sm" href="<?= url('login.php') ?>">Se connecter</a>
        </div>
    <?php endif; ?>

    <div class="checkout-layout">
        <form method="post" action="<?= url('checkout.php') ?>" class="checkout-form glass">
            <?= csrf_input() ?>

            <section class="form-section">
                <h2 class="form-section__title"><span>1</span> Vos coordonnées</h2>
                <div class="form-grid">
                    <div class="field field--full">
                        <label for="coName">Nom complet *</label>
                        <input class="input" id="coName" name="name" value="<?= e($old['name']) ?>" required autocomplete="name">
                    </div>
                    <div class="field">
                        <label for="coEmail">Adresse e-mail *</label>
                        <input class="input" id="coEmail" type="email" name="email" value="<?= e($old['email']) ?>" required autocomplete="email">
                    </div>
                    <div class="field">
                        <label for="coPhone">Téléphone *</label>
                        <input class="input" id="coPhone" type="tel" name="phone" value="<?= e($old['phone']) ?>" required autocomplete="tel" placeholder="+213 6XX XXX XXX">
                    </div>
                </div>
            </section>

            <section class="form-section">
                <h2 class="form-section__title"><span>2</span> Adresse de livraison</h2>
                <div class="form-grid">
                    <div class="field field--full">
                        <label for="coAddress">Adresse *</label>
                        <input class="input" id="coAddress" name="address" value="<?= e($old['address']) ?>" required autocomplete="street-address" placeholder="N° et nom de rue, quartier">
                    </div>
                    <div class="field">
                        <label for="coCity">Ville *</label>
                        <input class="input" id="coCity" name="city" value="<?= e($old['city']) ?>" required autocomplete="address-level2">
                    </div>
                    <div class="field">
                        <label for="coPostal">Code postal *</label>
                        <input class="input" id="coPostal" name="postal" value="<?= e($old['postal']) ?>" required autocomplete="postal-code">
                    </div>
                    <div class="field field--full">
                        <label for="coCountry">Pays</label>
                        <input class="input" id="coCountry" name="country" value="<?= e($old['country']) ?>" autocomplete="country-name">
                    </div>
                    <div class="field field--full">
                        <label for="coNotes">Note pour le livreur (facultatif)</label>
                        <textarea class="input" id="coNotes" name="notes" rows="3" placeholder="Étage, code d'accès, horaires…"><?= e($old['notes']) ?></textarea>
                    </div>
                </div>
            </section>

            <section class="form-section">
                <h2 class="form-section__title"><span>3</span> Paiement</h2>
                <div class="payment-list">
                    <label class="payment-option">
                        <input type="radio" name="payment" value="cod" <?= $old['payment'] === 'cod' ? 'checked' : '' ?>>
                        <?= icon('truck', '', 20) ?>
                        <span><strong>Paiement à la livraison</strong><small>Vous payez en espèces ou par carte au moment de la réception.</small></span>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment" value="card" <?= $old['payment'] === 'card' ? 'checked' : '' ?>>
                        <?= icon('card', '', 20) ?>
                        <span><strong>Carte bancaire (démo)</strong><small>Simulation de paiement sécurisé — aucun débit réel.</small></span>
                    </label>
                </div>
            </section>

            <button type="submit" class="btn btn--primary btn--block" style="margin-top:26px;height:56px">
                Confirmer ma commande · <?= money($totals['total']) ?> <?= icon('arrow-right', '', 18) ?>
            </button>
            <p style="text-align:center;font-size:.74rem;color:var(--muted-2);margin-top:12px">
                <?= icon('lock', '', 13) ?> Vos données sont protégées et ne sont jamais partagées.
            </p>
        </form>

        <aside class="summary glass">
            <h2>Votre commande</h2>
            <div style="display:grid;gap:10px;margin-bottom:16px">
                <?php foreach ($items as $item): ?>
                    <div style="display:flex;align-items:center;gap:12px">
                        <img src="<?= e(product_img($item['product']['image'], 120)) ?>" alt="" style="width:52px;height:52px;object-fit:cover;border-radius:10px">
                        <div style="flex:1;min-width:0">
                            <strong style="display:block;font-size:.82rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= e($item['product']['name']) ?></strong>
                            <span style="font-size:.74rem;color:var(--muted)">Qté <?= $item['quantity'] ?></span>
                        </div>
                        <strong style="font-size:.84rem"><?= money($item['line_total']) ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="summary__divider"></div>
            <div class="summary__row"><span>Sous-total</span><strong><?= money($totals['subtotal']) ?></strong></div>
            <div class="summary__row"><span>Remise</span><strong style="color:var(--cyan)">- <?= money($totals['discount']) ?></strong></div>
            <div class="summary__row"><span>Livraison</span><strong><?= $totals['shipping'] > 0 ? money($totals['shipping']) : 'Offerte' ?></strong></div>
            <div class="summary__divider"></div>
            <div class="summary__total"><span>Total</span><strong><?= money($totals['total']) ?></strong></div>
            <div class="trust-row">
                <span><?= icon('shield', '', 15) ?> Achat sécurisé</span>
                <span><?= icon('refresh', '', 15) ?> Retour 14 jours</span>
            </div>
        </aside>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
