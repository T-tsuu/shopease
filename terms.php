<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$page_title = "Conditions générales d'utilisation et de vente";
include __DIR__ . '/includes/header.php';
?>

<div class="container page-top">
    <div class="page-head">
        <span class="eyebrow">Informations légales</span>
        <h1>Conditions générales <span class="gradient-text">d'utilisation et de vente</span></h1>
        <p>Dernière mise à jour : 8 décembre 2026.</p>
    </div>

    <div class="legal-layout">
        <aside class="legal-nav glass">
            <strong>Sommaire</strong>
            <a href="#objet">1. Objet</a>
            <a href="#acceptation">2. Acceptation</a>
            <a href="#compte">3. Compte client</a>
            <a href="#produits">4. Produits et prix</a>
            <a href="#commande">5. Commande et paiement</a>
            <a href="#livraison">6. Livraison</a>
            <a href="#donnees">7. Données personnelles</a>
            <a href="#propriete">8. Propriété intellectuelle</a>
            <a href="#responsabilite">9. Responsabilité</a>
            <a href="#droit">10. Droit applicable et contact</a>
        </aside>

        <article class="legal-content glass">
            <p class="notice">Document pédagogique rédigé dans le cadre d'un projet d'études. Il ne constitue pas un avis juridique et doit être relu par un professionnel avant toute exploitation commerciale réelle.</p>

            <section id="objet" class="legal-section">
                <h2>1. Objet</h2>
                <p>Les présentes conditions générales régissent l'utilisation du site ShopEase et les ventes de produits conclues via celui-ci. ShopEase est un projet de démonstration développé par Laabassi Moustafa, Ikhlef Maissoun et Benechikh Nihad dans le cadre d'un cours de conception et développement web.</p>
            </section>

            <section id="acceptation" class="legal-section">
                <h2>2. Acceptation</h2>
                <p>La création d'un compte, la passation d'une commande ou l'utilisation du site impliquent l'acceptation pleine et entière des présentes conditions. L'utilisateur déclare avoir dix-huit (18) ans révolus ou disposer de l'autorisation de son représentant légal. Si vous n'acceptez pas ces conditions, veuillez ne pas utiliser le site.</p>
            </section>

            <section id="compte" class="legal-section">
                <h2>3. Compte client</h2>
                <p>Pour créer un compte, vous devez fournir des informations exactes et à jour : nom, adresse e-mail, téléphone et mot de passe. Vous êtes responsable de la confidentialité de votre mot de passe et de toute utilisation de votre compte. En cas d'usage non autorisé, avertissez-nous rapidement via la page <a href="<?= url('contact.php') ?>">Contact</a>.</p>
                <p>Lors de l'inscription, vous devez cocher explicitement deux cases : l'une concernant l'acceptation des présentes conditions et du traitement de vos données, l'autre concernant la lecture de la politique de confidentialité. Ces consentements sont enregistrés avec la date de votre inscription.</p>
            </section>

            <section id="produits" class="legal-section">
                <h2>4. Produits et prix</h2>
                <p>Les produits proposés sont décrits avec leur prix en dinars algériens (DZD). Les prix peuvent être modifiés à tout moment ; le prix applicable est celui affiché au moment de la validation de votre commande. Les photographies sont fournies à titre illustratif et n'ont pas de valeur contractuelle. La disponibilité est indiquée sur chaque fiche produit.</p>
            </section>

            <section id="commande" class="legal-section">
                <h2>5. Commande et paiement</h2>
                <p>Votre commande est enregistrée après validation du formulaire de commande et confirmation affichée sur le site. Un numéro de commande unique vous est alors attribué. Deux modes de paiement sont proposés à titre de démonstration : le paiement à la livraison et une simulation de paiement par carte bancaire. Aucun débit réel ni aucune donnée bancaire n'est traité par ShopEase.</p>
            </section>

            <section id="livraison" class="legal-section">
                <h2>6. Livraison</h2>
                <p>La livraison est offerte à partir de <?= money(FREE_SHIPPING_THRESHOLD) ?> d'achat ; en dessous de ce seuil, une participation de <?= money(STANDARD_SHIPPING_FEE) ?> est appliquée. Les délais indicatifs annoncés sur le site sont donnés à titre informatif. Tout problème de livraison doit être signalé via la page <a href="<?= url('contact.php') ?>">Contact</a> en indiquant votre numéro de commande.</p>
            </section>

            <section id="donnees" class="legal-section">
                <h2>7. Données personnelles</h2>
                <p>Le traitement de vos données personnelles est effectué conformément à la <strong>Loi n° 18-07 du 10 juin 2018</strong> relative à la protection des personnes physiques dans le traitement des données à caractère personnel, modifiée et complétée par la <strong>Loi n° 25-11 du 24 juillet 2025</strong>. Les finalités, catégories de données, destinataires, durées de conservation et vos droits sont détaillés dans notre <a href="<?= url('privacy.php') ?>">politique de confidentialité</a>.</p>
                <p>En vous inscrivant, vous consentez expressément à ce traitement pour les besoins de la gestion de votre compte et de vos commandes, comme l'exige l'article 7 de la Loi 18-07. Vous pouvez retirer ce consentement à tout moment en nous contactant.</p>
            </section>

            <section id="propriete" class="legal-section">
                <h2>8. Propriété intellectuelle</h2>
                <p>Le code, la structure, les textes et l'identité visuelle du site sont la propriété de l'équipe ShopEase. Les photographies de produits proviennent d'Unsplash et sont utilisées à titre d'illustration. Toute reproduction ou réutilisation nécessite une autorisation préalable.</p>
            </section>

            <section id="responsabilite" class="legal-section">
                <h2>9. Responsabilité</h2>
                <p>ShopEase est un site de démonstration fourni « en l'état ». Nous mettons en œuvre les mesures raisonnables pour assurer son fonctionnement et la sécurité des données, mais nous ne pouvons garantir une disponibilité permanente ni l'absence totale d'interruption. Les commandes passées sur le site sont simulées et ne donnent lieu à aucune transaction financière réelle.</p>
            </section>

            <section id="droit" class="legal-section">
                <h2>10. Droit applicable et contact</h2>
                <p>Les présentes conditions sont soumises au droit algérien. Pour toute question relative à leur interprétation ou à leur application, écrivez-nous via la page <a href="<?= url('contact.php') ?>">Contact</a> ou à l'adresse <a href="mailto:bonjour@shopease.ma">bonjour@shopease.ma</a>.</p>
            </section>
        </article>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
