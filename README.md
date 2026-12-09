# ShopEase

Application e-commerce **fonctionnelle** en PHP (HTML/CSS/JS + MySQL/TiDB), avec une interface « Antigravity » : glassmorphism, profondeur spatiale, cartes flottantes, grille isométrique et animations GSAP / CSS.

## Démarrer

### Option A — XAMPP / MySQL local
1. Copier le dossier dans `htdocs/` (ex. `htdocs/shopease`).
2. Créer la base `shopease` et importer `sql/schema.sql` :
   ```bash
   mysql -u root -p < sql/schema.sql
   ```
3. Ouvrir `http://localhost/shopease/`.

Par défaut, `includes/db.php` utilise `localhost`, port `3306`, utilisateur `root`, mot de passe vide et base `shopease`.

### Option B — TiDB Cloud (variables d'environnement)
Définir avant de lancer le serveur :
```bash
TIDB_HOST=... TIDB_PORT=4000 TIDB_USERNAME=... TIDB_PASSWORD=... SHOPEASE_DB=shopease
php -S 127.0.0.1:8000
```
`includes/db.php` tente TLS puis se replie sur une connexion simple. Aucun secret n'est écrit dans le code.

### Option C — Wasmer Edge (déploiement en production)

Site déployé : **https://shopease.wasmer.app**

Les fichiers `wasmer.toml` (package PHP/WASI) et `app.yaml` (app Edge) sont à la racine. Pour redéployer :

```bash
W=/c/Users/dell/.wasmer/bin/wasmer.exe   # ou `wasmer` si le CLI est dans le PATH
MSYS2_ARG_CONV_EXCL='*' "$W" deploy --publish-package --non-interactive
```

Les identifiants TiDB sont stockés comme *secrets* Wasmer (`TIDB_HOST`, `TIDB_PORT`, `TIDB_USERNAME`, `TIDB_PASSWORD`, `SHOPEASE_DB`) — jamais dans le dépôt. Si la base TiDB est nouvelle, autoriser les IP de sortie de Wasmer Edge dans l'allow-list du cluster TiDB Cloud.

Note : éviter de changer `locality.regions` sur une app existante (une région obsolète peut empêcher le démarrage de l'instance) ; en cas de doute, supprimer et recréer l'app avec `wasmer app delete shopease` puis redéployer.

## Comprendre le code

Ouvrez [`docs/codebase-map.html`](docs/codebase-map.html) dans un navigateur : carte interactive des fichiers, flux d'une requête, modèle de données et index « où changer quoi ? ». Aucun serveur n'est nécessaire.

Les maquettes visuelles du cahier de charges sont dans [`docs/wireframes.html`](docs/wireframes.html) ; le cahier complet est disponible en Markdown, HTML, PDF et Word dans `docs/`.

## Sécurité

[`docs/SECURITY.md`](docs/SECURITY.md) documente l'audit (limitations de débit, rotation de session, cookies, en-têtes, CSRF, XSS), ce qui a été corrigé et ce qui reste à faire avant une mise en production réelle.

## SEO

[`docs/SEO.md`](docs/SEO.md) documente l'audit SEO (canonical, noindex, métadonnées uniques, JSON-LD, Open Graph, sitemap dynamique, images) et ce qui a été corrigé.

## Fonctionnalités

- Accueil avec hero animé, catégories, sélection et nouveautés
- Boutique : recherche, filtres (catégorie, prix, promos), tri, pagination
- Fiche produit : galerie, avis, caractéristiques, produits associés
- Panier ajax (ajout, quantités, suppression), code promo `SHOPEASE10` (-10 %)
- Prix affichés en **DZD** (conversion des prix initiaux en MAD au taux 1 MAD ≈ 13,5 DZD)
- Commande : formulaire validé, transaction SQL, confirmation par e-mail simulée
- Comptes clients : inscription, connexion, historique de commandes
- Favoris : bouton cœur sur chaque produit et page dédiée `wishlist.php` (favoris conservés en session)
- Pages légales : `terms.php` et `privacy.php` (Loi n° 18-07 du 10 juin 2018 modifiée par la Loi n° 25-11 du 24 juillet 2025) ; consentements cochés à l'inscription et enregistrés dans `users`
- Contact (messages enregistrés en base), FAQ, newsletter, page À propos

**Compte de démonstration :** `demo@shopease.ma` / `password`

## Structure

```
index.php, shop.php, product.php, cart.php, checkout.php,
order-confirmation.php, login.php, register.php, logout.php,
account.php, wishlist.php, contact.php, about.php,
terms.php, privacy.php, 404.php            → pages (PHP)
add-to-cart.php, update-cart.php,
wishlist-toggle.php, newsletter.php        → endpoints JSON
router.php + .htaccess                     → 404 + blocage des fichiers cachés
sitemap.php                                → sitemap XML généré depuis la base
includes/config.php, db.php, functions.php,
security.php, header.php, footer.php       → noyau réutilisable
assets/css/style.css                       → design system
assets/js/app.js                           → interactions + GSAP
sql/schema.sql                             → schéma + données de départ
```

## Technologies réellement utilisées

HTML5, CSS3 (glassmorphism, 3D CSS, responsive), JavaScript (fetch, événements, GSAP + ScrollTrigger via CDN), PHP 8 (session, PDO, validation, transactions), MySQL / TiDB.
