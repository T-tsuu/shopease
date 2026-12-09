<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Politique de confidentialité';
include __DIR__ . '/includes/header.php';
?>

<div class="container page-top">
    <div class="page-head">
        <span class="eyebrow">Vos données</span>
        <h1>Politique de <span class="gradient-text">confidentialité</span></h1>
        <p>Dernière mise à jour : 8 décembre 2026.</p>
    </div>

    <div class="legal-layout">
        <aside class="legal-nav glass">
            <strong>Sommaire</strong>
            <a href="#responsable">1. Responsable de traitement</a>
            <a href="#donnees">2. Données collectées</a>
            <a href="#finalites">3. Finalités et bases légales</a>
            <a href="#destinataires">4. Destinataires</a>
            <a href="#conservation">5. Durée de conservation</a>
            <a href="#droits">6. Vos droits</a>
            <a href="#securite">7. Sécurité</a>
            <a href="#transferts">8. Transferts et cookies</a>
            <a href="#modifications">9. Modifications</a>
        </aside>

        <article class="legal-content glass">
            <p class="notice">Document pédagogique rédigé dans le cadre d'un projet d'études. Il ne constitue pas un avis juridique et doit être relu par un professionnel avant toute exploitation commerciale réelle.</p>

            <section id="responsable" class="legal-section">
                <h2>1. Responsable de traitement</h2>
                <p>Au sens de la <strong>Loi n° 18-07 du 10 juin 2018</strong> modifiée et complétée par la <strong>Loi n° 25-11 du 24 juillet 2025</strong>, le responsable de traitement est l'équipe ShopEase (Laabassi Moustafa, Ikhlef Maissoun, Benechikh Nihad). Vous pouvez nous contacter à l'adresse <a href="mailto:bonjour@shopease.ma">bonjour@shopease.ma</a> ou via la page <a href="<?= url('contact.php') ?>">Contact</a>.</p>
            </section>

            <section id="donnees" class="legal-section">
                <h2>2. Données collectées</h2>
                <p>Nous collectons uniquement les données nécessaires aux finalités annoncées :</p>
                <ul>
                    <li><strong>Compte :</strong> nom, adresse e-mail, téléphone (facultatif), mot de passe haché, date d'inscription et preuve des consentements donnés (conditions générales et politique de confidentialité).</li>
                    <li><strong>Commandes :</strong> nom, e-mail, téléphone, adresse de livraison, ville, code postal, pays, notes éventuelles, détail des articles et total.</li>
                    <li><strong>Panier et favoris :</strong> identifiants des produits sélectionnés, conservés dans votre session de navigation.</li>
                    <li><strong>Contact :</strong> nom, adresse e-mail, objet et contenu du message.</li>
                    <li><strong>Newsletter :</strong> adresse e-mail, uniquement après consentement explicite.</li>
                </ul>
                <p>ShopEase ne collecte ni ne stocke de données bancaires réelles. Des données techniques (adresse IP, type de navigateur) peuvent être générées par notre hébergeur dans le cadre de la sécurité du service.</p>
            </section>

            <section id="finalites" class="legal-section">
                <h2>3. Finalités et bases légales</h2>
                <ul>
                    <li>Création et gestion de votre compte : <strong>consentement</strong> et exécution du contrat.</li>
                    <li>Préparation, suivi et livraison des commandes : <strong>exécution du contrat</strong>.</li>
                    <li>Réponse à vos messages et gestion des réclamations : <strong>intérêt légitime</strong> et consentement.</li>
                    <li>Envoi de la newsletter : <strong>consentement exprès préalable</strong>. Conformément à la Loi 18-07, aucune prospection commerciale n'est effectuée sans accord préalable ; vous pouvez vous désinscrire à tout moment.</li>
                    <li>Sécurité du site et prévention des abus : <strong>intérêt légitime</strong> et obligations légales.</li>
                </ul>
            </section>

            <section id="destinataires" class="legal-section">
                <h2>4. Destinataires</h2>
                <p>Vos données sont accessibles à l'équipe ShopEase et à nos prestataires techniques : la plateforme d'hébergement Wasmer Edge et le fournisseur de base de données TiDB Cloud. Elles ne sont ni vendues, ni louées, ni transmises à des réseaux publicitaires. Aucun paiement réel n'est traité par un tiers dans le cadre de cette démonstration.</p>
            </section>

            <section id="conservation" class="legal-section">
                <h2>5. Durée de conservation</h2>
                <p>Les données de compte sont conservées tant que votre compte est actif. Les données de commande sont conservées pour la gestion des commandes, la garantie et les obligations comptables applicables. Les messages de contact sont conservés le temps nécessaire à leur traitement. Les adresses de newsletter sont conservées jusqu'à votre désinscription. Vous pouvez demander la suppression de vos données en nous écrivant.</p>
            </section>

            <section id="droits" class="legal-section">
                <h2>6. Vos droits</h2>
                <p>Conformément à la Loi 18-07 et à la Loi 25-11, vous disposez notamment d'un droit à l'information, d'un droit d'accès, d'un droit de rectification et d'un droit d'opposition au traitement de vos données. Vous pouvez également retirer votre consentement à tout moment, sans préjudice de la légalité des traitements antérieurs.</p>
                <p>Pour exercer ces droits, adressez votre demande via la page <a href="<?= url('contact.php') ?>">Contact</a> en précisant « Données personnelles » comme objet. Nous vous répondrons dans les délais prévus par la réglementation. Si vous estimez, après nous avoir contactés, que vos droits ne sont pas respectés, vous pouvez introduire une réclamation auprès de l'Autorité Nationale de Protection des Données à caractère Personnel (ANPDP).</p>
            </section>

            <section id="securite" class="legal-section">
                <h2>7. Sécurité</h2>
                <p>Les mots de passe sont stockés sous forme de hachage et jamais en clair. Les échanges avec la base de données utilisent des requêtes préparées, les formulaires sont protégés par un jeton CSRF et le site est servi en HTTPS. L'accès aux données est limité à l'équipe projet. La Loi 25-11 renforce les obligations de traçabilité des traitements ; dans le cadre de ce projet pédagogique, ces mesures restent limitées à ce qui est nécessaire à la démonstration.</p>
            </section>

            <section id="transferts" class="legal-section">
                <h2>8. Transferts à l'étranger et cookies</h2>
                <p>L'hébergement et la base de données pouvant être situés hors d'Algérie, vos données peuvent faire l'objet d'un transfert à l'étranger. De tels transferts sont encadrés par les dispositions de la Loi 18-07 modifiée par la Loi 25-11. ShopEase n'utilise aucun cookie publicitaire ou de suivi : seul un cookie de session est déposé pour mémoriser votre panier, vos favoris et votre connexion.</p>
            </section>

            <section id="modifications" class="legal-section">
                <h2>9. Modifications</h2>
                <p>Cette politique peut être mise à jour pour refléter l'évolution du site ou du cadre légal. La date de dernière mise à jour figure en tête de page. Pour toute question, contactez-nous à <a href="mailto:bonjour@shopease.ma">bonjour@shopease.ma</a>.</p>
            </section>
        </article>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
