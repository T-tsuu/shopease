<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect('account.php');
}

$page_title = 'Connexion';
$meta_robots = 'noindex, follow';
$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    if (!csrf_valid_post()) {
        $error = 'Session expirée, veuillez réessayer.';
    } elseif (!throttle_check('login', 5, 300)) {
        $error = 'Trop de tentatives de connexion. Réessayez dans quelques minutes.';
    } else {
        $result = attempt_login($email, (string) ($_POST['password'] ?? ''));
        if ($result['ok']) {
            set_flash('success', $result['message']);
            $allowed = ['cart.php', 'checkout.php', 'shop.php', 'account.php'];
            $target = (string) ($_POST['redirect'] ?? '');
            redirect(in_array($target, $allowed, true) ? $target : 'account.php');
        }
        $error = $result['message'];
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="container auth-page">
    <div class="auth-card glass">
        <div class="auth-card__form">
            <span class="eyebrow">Espace client</span>
            <h1>Bon retour 👋</h1>
            <p>Connectez-vous pour retrouver vos commandes et vos favoris.</p>

            <?php if ($error): ?>
                <div class="notice notice--error"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= url('login.php') ?>">
                <?= csrf_input() ?>
                <div class="form-grid">
                    <div class="field field--full">
                        <label for="loginEmail">Adresse e-mail</label>
                        <input class="input" id="loginEmail" type="email" name="email" value="<?= e($email) ?>" required autocomplete="email" placeholder="vous@exemple.com">
                    </div>
                    <div class="field field--full">
                        <label for="loginPassword">Mot de passe</label>
                        <input class="input" id="loginPassword" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
                    </div>
                </div>
                <button class="btn btn--primary btn--block" type="submit" style="margin-top:24px;height:52px">
                    Se connecter <?= icon('arrow-right', '', 17) ?>
                </button>
            </form>

            <p class="auth-alt">Pas encore de compte ? <a href="<?= url('register.php') ?>">Créer un compte</a></p>
            <p style="font-size:.76rem;color:var(--muted-2);margin-top:18px">
                Compte de démonstration : <strong style="color:var(--violet-soft)">demo@shopease.ma</strong> / <strong style="color:var(--violet-soft)">password</strong>
            </p>
        </div>

        <div class="auth-card__art">
            <div class="auth-art__orb"></div>
            <div class="auth-art__card">
                <img src="<?= e(product_img(get_products(['limit' => 1])[0]['image'] ?? '', 600)) ?>" alt="">
            </div>
            <blockquote>« Une boutique qui va à l'essentiel, sans jamais sacrifier le style. »<cite>— La team ShopEase</cite></blockquote>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
