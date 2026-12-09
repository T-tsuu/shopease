<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect('account.php');
}

$page_title = 'Créer un compte';
$meta_robots = 'noindex, follow';
$errors = [];
$old = ['name' => '', 'email' => '', 'phone' => ''];
$acceptTerms = false;
$acceptPrivacy = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $key => $value) {
        $old[$key] = trim((string) ($_POST[$key] ?? ''));
    }
    $password = (string) ($_POST['password'] ?? '');
    $confirm  = (string) ($_POST['confirm'] ?? '');

    if (!csrf_valid_post()) {
        $errors[] = 'Session expirée, veuillez réessayer.';
    } elseif (!throttle_check('register', 5, 600)) {
        $errors[] = 'Trop de tentatives d’inscription. Réessayez dans quelques minutes.';
    }
    if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $errors[] = 'Le mot de passe doit contenir au moins 8 caractères, dont une lettre et un chiffre.';
    }
    if (mb_strlen($old['name']) < 2) {
        $errors[] = 'Indiquez votre nom (2 caractères minimum).';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Indiquez une adresse e-mail valide.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Les deux mots de passe ne correspondent pas.';
    }
    $acceptTerms   = !empty($_POST['terms']);
    $acceptPrivacy = !empty($_POST['privacy']);
    if (!$acceptTerms) {
        $errors[] = 'Vous devez accepter les conditions générales et la politique de traitement des données (Loi 18-07 / Loi 25-11).';
    }
    if (!$acceptPrivacy) {
        $errors[] = 'Vous devez confirmer avoir lu la politique de confidentialité.';
    }

    if (!$errors) {
        $result = register_user($old['name'], $old['email'], $password, $old['phone'], $acceptTerms, $acceptPrivacy);
        if ($result['ok']) {
            set_flash('success', $result['message']);
            redirect('account.php');
        }
        $errors[] = $result['message'];
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="container auth-page">
    <div class="auth-card glass">
        <div class="auth-card__form">
            <span class="eyebrow">Rejoignez-nous</span>
            <h1>Créer un compte</h1>
            <p>Commandes plus rapides, favoris sauvegardés et offres réservées aux membres.</p>

            <?php if ($errors): ?>
                <div class="notice notice--error"><?= implode('<br>', array_map('e', $errors)) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= url('register.php') ?>">
                <?= csrf_input() ?>
                <div class="form-grid">
                    <div class="field field--full">
                        <label for="regName">Nom complet</label>
                        <input class="input" id="regName" name="name" value="<?= e($old['name']) ?>" required autocomplete="name" placeholder="Prénom Nom">
                    </div>
                    <div class="field field--full">
                        <label for="regEmail">Adresse e-mail</label>
                        <input class="input" id="regEmail" type="email" name="email" value="<?= e($old['email']) ?>" required autocomplete="email" placeholder="vous@exemple.com">
                    </div>
                    <div class="field field--full">
                        <label for="regPhone">Téléphone (facultatif)</label>
                        <input class="input" id="regPhone" type="tel" name="phone" value="<?= e($old['phone']) ?>" autocomplete="tel" placeholder="+213 6XX XXX XXX">
                    </div>
                    <div class="field">
                        <label for="regPassword">Mot de passe</label>
                        <input class="input" id="regPassword" type="password" name="password" required autocomplete="new-password" placeholder="8 caractères, lettre et chiffre">
                    </div>
                    <div class="field">
                        <label for="regConfirm">Confirmer</label>
                        <input class="input" id="regConfirm" type="password" name="confirm" required autocomplete="new-password" placeholder="Répétez le mot de passe">
                    </div>
                </div>

                <div class="consents">
                    <label class="consent">
                        <input type="checkbox" name="terms" value="1" required <?= (!empty($_POST) && $acceptTerms) ? 'checked' : '' ?>>
                        <span>J'ai lu et j'accepte les <a href="<?= url('terms.php') ?>" target="_blank" rel="noopener">conditions générales d'utilisation et de vente</a>, ainsi que la politique de traitement des données prévue par la <strong>Loi n° 18-07 du 10 juin 2018</strong> modifiée et complétée par la <strong>Loi n° 25-11 du 24 juillet 2025</strong>.</span>
                    </label>
                    <label class="consent">
                        <input type="checkbox" name="privacy" value="1" required <?= (!empty($_POST) && $acceptPrivacy) ? 'checked' : '' ?>>
                        <span>J'ai lu la <a href="<?= url('privacy.php') ?>" target="_blank" rel="noopener">politique de confidentialité</a> et je consens au traitement de mes données personnelles pour la création et la gestion de mon compte.</span>
                    </label>
                </div>

                <button class="btn btn--primary btn--block" type="submit" style="margin-top:24px;height:52px">
                    Créer mon compte <?= icon('arrow-right', '', 17) ?>
                </button>
            </form>

            <p class="auth-alt">Déjà membre ? <a href="<?= url('login.php') ?>">Se connecter</a></p>
        </div>

        <div class="auth-card__art">
            <div class="auth-art__orb"></div>
            <div class="auth-art__card">
                <img src="<?= e(product_img(get_products(['limit' => 1, 'offset' => 1])[0]['image'] ?? '', 600)) ?>" alt="">
            </div>
            <blockquote>« Rejoignez des milliers de clients qui ont simplifié leur shopping. »<cite>— La team ShopEase</cite></blockquote>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
