<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$page_title = 'À propos';
$storyImg = 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1100&q=80';
$team = [
    ['Laabassi Moustafa', 'Direction produit & développement'],
    ['Ikhlef Maissoun', 'Design & expérience utilisateur'],
    ['Benechikh Nihad', 'Marketing & contenu'],
];

include __DIR__ . '/includes/header.php';
?>

<div class="container page-top">
    <section class="about-hero">
        <span class="eyebrow">Notre histoire</span>
        <h1>Le e-commerce, <span class="gradient-text">sans le bruit.</span></h1>
        <p>ShopEase est né d'une idée simple : faire du shopping en ligne quelque chose de léger, clair et sincère. Pas de navigation labyrinthique, pas de promotions criardes — juste de belles choses, bien présentées.</p>
    </section>

    <section class="section">
        <div class="about-story">
            <div class="reveal">
                <img src="<?= e($storyImg) ?>" alt="L'espace de travail de l'équipe ShopEase" loading="lazy">
            </div>
            <div class="reveal">
                <span class="eyebrow">Pourquoi nous existons</span>
                <h2>On a voulu une boutique dans laquelle on aurait envie d'entrer.</h2>
                <p>En tant qu'étudiants en marketing, nous passons notre temps à analyser des sites qui promettent la simplicité mais finissent par nous perdre dans des menus interminables. Alors nous avons décidé de construire autre chose.</p>
                <p>ShopEase est notre terrain de jeu : une boutique complète, développée en PHP et MySQL, avec une interface qui flotte littéralement au-dessus de l'ordinaire. Chaque détail — du mouvement des cartes au parcours de commande — a été pensé pour que tout paraisse évident.</p>
                <div class="trust-row" style="margin-top:24px">
                    <span><?= icon('check-circle', '', 16) ?> Sélection curatée</span>
                    <span><?= icon('check-circle', '', 16) ?> Parcours simplifié</span>
                    <span><?= icon('check-circle', '', 16) ?> Mobile-first</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--tight">
        <div class="section-head">
            <div>
                <span class="eyebrow">Nos engagements</span>
                <h2>Ce qui nous <span class="gradient-text">guide</span></h2>
            </div>
        </div>
        <div class="value-grid reveal-group">
            <div class="value-card glass">
                <div class="value-card__icon"><?= icon('sparkles', '', 24) ?></div>
                <h3>Sélection, pas accumulation</h3>
                <p>Moins de produits, mais mieux choisis. Chaque référence est testée et validée avant d'apparaître.</p>
            </div>
            <div class="value-card glass">
                <div class="value-card__icon"><?= icon('layers', '', 24) ?></div>
                <h3>Léger par design</h3>
                <p>Une interface aérée, des animations douces et zéro friction du clic jusqu'à la commande.</p>
            </div>
            <div class="value-card glass">
                <div class="value-card__icon"><?= icon('shield', '', 24) ?></div>
                <h3>Confiance d'abord</h3>
                <p>Paiement sécurisé, retours sous 14 jours et une équipe réellement joignable.</p>
            </div>
            <div class="value-card glass">
                <div class="value-card__icon"><?= icon('globe', '', 24) ?></div>
                <h3>Pensé pour le mobile</h3>
                <p>Parce que la majorité d'entre nous achète depuis son téléphone, chaque page commence par le petit écran.</p>
            </div>
        </div>
    </section>

    <section class="section section--tight">
        <div class="section-head">
            <div>
                <span class="eyebrow">Le trio</span>
                <h2>Les visages derrière <span class="gradient-text">ShopEase</span></h2>
                <p>Un projet de classe, trois personnes, une obsession commune : le détail.</p>
            </div>
        </div>
        <div class="team-grid reveal-group">
            <?php foreach ($team as $member): ?>
                <div class="team-card glass">
                    <div class="team-card__avatar"><?= e(mb_strtoupper(mb_substr($member[0], 0, 1))) ?></div>
                    <h3><?= e($member[0]) ?></h3>
                    <p><?= e($member[1]) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section section--tight">
        <div class="glass" style="padding:clamp(30px,6vw,64px);text-align:center">
            <span class="eyebrow">La suite</span>
            <h2 style="font-size:clamp(1.8rem,4vw,2.8rem);margin:14px 0 26px">Prêt à découvrir la boutique ?</h2>
            <a class="btn btn--primary" href="<?= url('shop.php') ?>">Explorer les produits <?= icon('arrow-right', '', 17) ?></a>
        </div>
    </section>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
