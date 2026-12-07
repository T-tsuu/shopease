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

## Fonctionnalités

- Accueil avec hero animé, catégories, sélection et nouveautés
- Boutique : recherche, filtres (catégorie, prix, promos), tri, pagination
- Fiche produit : galerie, avis, caractéristiques, produits associés
- Panier ajax (ajout, quantités, suppression), code promo `SHOPEASE10` (-10 %)
- Commande : formulaire validé, transaction SQL, confirmation par e-mail simulée
- Comptes clients : inscription, connexion, historique de commandes, favoris
- Contact (messages enregistrés en base), FAQ, newsletter, page À propos

**Compte de démonstration :** `demo@shopease.ma` / `password`

## Structure

```
index.php, shop.php, product.php, cart.php, checkout.php,
order-confirmation.php, login.php, register.php, logout.php,
account.php, contact.php, about.php        → pages (PHP)
add-to-cart.php, update-cart.php,
wishlist.php, newsletter.php               → endpoints JSON
includes/config.php, db.php, functions.php,
header.php, footer.php                     → noyau réutilisable
assets/css/style.css                       → design system
assets/js/app.js                           → interactions + GSAP
sql/schema.sql                             → schéma + données de départ
```

## Technologies réellement utilisées

HTML5, CSS3 (glassmorphism, 3D CSS, responsive), JavaScript (fetch, événements, GSAP + ScrollTrigger via CDN), PHP 8 (session, PDO, validation, transactions), MySQL / TiDB.
