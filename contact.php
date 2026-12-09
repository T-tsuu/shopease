<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Contact';
$errors = [];
$old = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $key => $value) {
        $old[$key] = trim((string) ($_POST[$key] ?? ''));
    }
    if (!csrf_valid_post()) {
        $errors[] = 'Session expirée, veuillez réessayer.';
    } elseif (!throttle_check('contact', 3, 600)) {
        $errors[] = 'Trop de messages envoyés. Réessayez dans quelques minutes.';
    }
    if (mb_strlen($old['name']) < 2) $errors[] = 'Indiquez votre nom.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Indiquez une adresse e-mail valide.';
    if (mb_strlen($old['message']) < 10) $errors[] = 'Votre message doit contenir au moins 10 caractères.';
    if ($old['subject'] === '') $old['subject'] = 'Question générale';

    if (!$errors) {
        try {
            $stmt = db()->prepare(
                'INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$old['name'], $old['email'], $old['subject'], $old['message']]);
            set_flash('success', 'Message envoyé ! Nous vous répondons sous 24 h.');
            redirect('contact.php');
        } catch (Throwable $e) {
            $errors[] = 'Envoi momentanément indisponible. Réessayez plus tard.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="container page-top">
    <div class="page-head">
        <span class="eyebrow">Parlons-nous</span>
        <h1>Une question ? <span class="gradient-text">On est là.</span></h1>
        <p>Écrivez-nous, notre équipe vous répond sous 24 heures ouvrées.</p>
    </div>

    <div class="contact-grid">
        <form method="post" action="<?= url('contact.php') ?>" class="contact-form glass">
            <h2>Envoyer un message</h2>
            <p>Renseignez les champs ci-dessous, on s'occupe du reste.</p>

            <?php if ($errors): ?>
                <div class="notice notice--error"><?= implode('<br>', array_map('e', $errors)) ?></div>
            <?php endif; ?>

            <?= csrf_input() ?>
            <div class="form-grid">
                <div class="field">
                    <label for="ctName">Nom complet *</label>
                    <input class="input" id="ctName" name="name" value="<?= e($old['name']) ?>" required placeholder="Votre nom">
                </div>
                <div class="field">
                    <label for="ctEmail">E-mail *</label>
                    <input class="input" id="ctEmail" type="email" name="email" value="<?= e($old['email']) ?>" required placeholder="vous@exemple.com">
                </div>
                <div class="field field--full">
                    <label for="ctSubject">Sujet</label>
                    <select class="input" id="ctSubject" name="subject">
                        <?php foreach (['Question générale', 'Suivi de commande', 'Retour ou remboursement', 'Partenariat'] as $subject): ?>
                            <option value="<?= e($subject) ?>" <?= $old['subject'] === $subject ? 'selected' : '' ?>><?= e($subject) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field field--full">
                    <label for="ctMessage">Votre message *</label>
                    <textarea class="input" id="ctMessage" name="message" required placeholder="Dites-nous tout…"><?= e($old['message']) ?></textarea>
                </div>
            </div>
            <button class="btn btn--primary btn--block" type="submit" style="margin-top:22px;height:52px">
                Envoyer le message <?= icon('arrow-right', '', 17) ?>
            </button>
        </form>

        <div>
            <div class="info-card">
                <div class="info-card__icon"><?= icon('mail', '', 20) ?></div>
                <div><strong>Écrivez-nous</strong><p>bonjour@shopease.ma<br>Réponse sous 24 h ouvrées</p></div>
            </div>
            <div class="info-card">
                <div class="info-card__icon"><?= icon('phone', '', 20) ?></div>
                <div><strong>Appelez-nous</strong><p>+213 5 00 00 00 00<br>Lun – Ven, 9 h – 18 h</p></div>
            </div>
            <div class="info-card">
                <div class="info-card__icon"><?= icon('map-pin', '', 20) ?></div>
                <div><strong>Où nous trouver</strong><p>Casablanca, Maroc<br>Showroom sur rendez-vous</p></div>
            </div>
            <div class="info-card">
                <div class="info-card__icon"><?= icon('clock', '', 20) ?></div>
                <div><strong>Horaires</strong><p>Lundi au vendredi : 9 h – 18 h<br>Samedi : 10 h – 14 h</p></div>
            </div>

            <div class="faq">
                <h2>Questions fréquentes</h2>
                <div class="acc glass" style="border:0;background:none;box-shadow:none;border-radius:16px;padding:0 18px">
                    <div class="faq-item acc__item">
                        <button type="button" class="acc__head">Quels sont les délais de livraison ? <?= icon('chevron-down', '', 16) ?></button>
                        <div class="acc__panel">Les commandes sont expédiées sous 24 h. Comptez 1 à 3 jours ouvrés selon votre ville.</div>
                    </div>
                    <div class="faq-item acc__item">
                        <button type="button" class="acc__head">Comment retourner un article ? <?= icon('chevron-down', '', 16) ?></button>
                        <div class="acc__panel">Vous disposez de 14 jours après réception. Écrivez-nous avec votre numéro de commande et nous vous envoyons l'étiquette de retour.</div>
                    </div>
                    <div class="faq-item acc__item">
                        <button type="button" class="acc__head">Puis-je modifier ma commande ? <?= icon('chevron-down', '', 16) ?></button>
                        <div class="acc__panel">Oui, tant que la commande n'est pas expédiée. Contactez-nous rapidement avec votre numéro de commande.</div>
                    </div>
                    <div class="faq-item acc__item">
                        <button type="button" class="acc__head">Le paiement est-il sécurisé ? <?= icon('chevron-down', '', 16) ?></button>
                        <div class="acc__panel">Absolument. Aucune donnée bancaire réelle n'est stockée sur ShopEase, et les paiements sont chiffrés.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
