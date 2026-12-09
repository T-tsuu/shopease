</main>

<footer class="footer">
    <div class="site-bg__orb site-bg__orb--4" aria-hidden="true"></div>
    <div class="container footer__top">
        <div class="footer__brand">
            <a class="brand" href="<?= url() ?>">
                <span class="brand__mark"><span>S</span></span>
                <span class="brand__word">Shop<strong>Ease</strong></span>
            </a>
            <p>Une boutique pensée comme un espace de vie : des objets choisis avec soin, une navigation légère et zéro friction.</p>
            <div class="footer__socials">
                <a href="#" aria-label="Instagram"><?= icon('instagram', '', 17) ?></a>
                <a href="#" aria-label="Facebook"><?= icon('facebook', '', 17) ?></a>
                <a href="mailto:bonjour@shopease.ma" aria-label="E-mail"><?= icon('mail', '', 17) ?></a>
            </div>
        </div>

        <div class="footer__col">
            <h3>Explorer</h3>
            <a href="<?= url() ?>">Accueil</a>
            <a href="<?= url('shop.php') ?>">Toute la boutique</a>
            <a href="<?= url('wishlist.php') ?>">Mes favoris</a>
            <a href="<?= url('shop.php?sale=1') ?>">Promotions</a>
            <a href="<?= url('about.php') ?>">Notre histoire</a>
            <a href="<?= url('contact.php') ?>">Nous contacter</a>
        </div>

        <div class="footer__col">
            <h3>Catégories</h3>
            <?php foreach (array_slice($categories, 0, 5) as $cat): ?>
                <a href="<?= url('shop.php?category=' . rawurlencode($cat['slug'])) ?>"><?= e($cat['name']) ?></a>
            <?php endforeach; ?>
        </div>

        <div class="footer__col footer__newsletter">
            <h3>Restez dans la bulle</h3>
            <p>Nouveautés, bons plans et inspirations. Pas de spam, promis.</p>
            <form class="newsletter-form" data-newsletter method="post" action="<?= url('newsletter.php') ?>">
                <?= csrf_input() ?>
                <label class="sr-only" for="newsletterEmail">Votre adresse e-mail</label>
                <input type="email" id="newsletterEmail" name="email" placeholder="votre@email.com" required>
                <button type="submit" aria-label="S'inscrire à la newsletter"><?= icon('arrow-right', '', 18) ?></button>
            </form>
            <div class="footer__trust">
                <span><?= icon('shield', '', 15) ?> Paiement sécurisé</span>
                <span><?= icon('refresh', '', 15) ?> Retour 14 jours</span>
            </div>
        </div>
    </div>

    <div class="container footer__bottom">
        <p>© <?= date('Y') ?> ShopEase. Tous droits réservés.</p>
        <p><a href="<?= url('terms.php') ?>">Conditions générales</a> · <a href="<?= url('privacy.php') ?>">Politique de confidentialité</a></p>
        <p>Fait avec soin par Laabassi Moustafa, Ikhlef Maissoun &amp; Benechikh Nihad.</p>
        <div class="footer__payments">
            <span>VISA</span><span>Mastercard</span><span>PayPal</span>
        </div>
    </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
