# Cahier de charges — **ShopEase**

**Projet de création de site web — Trinôme**

| Membre du trinôme | Rôle |
|---|---|
| Laabassi Moustafa | Membre du trinôme |
| Ikhlef Maissoun | Membre du trinôme |
| Benechikh Nihad | Membre du trinôme |

**Date de remise et de soutenance : mardi 08 décembre 2026**

---

## 1. Objectif du projet

Le projet a pour but d'apprendre concrètement à **concevoir, développer et mettre en ligne un site web**. Nous travaillons en trinôme et livrons un **site e-commerce fonctionnel accompagné de son cahier de charges** avant le mardi 08/12/2026, jour de la soutenance.

Le site réalisé, **ShopEase**, est une boutique en ligne de produits design et high-tech. Il présente une expérience d'achat fluide, responsive et « en apesanteur », avec un univers visuel original (glassmorphism, profondeur spatiale et animations).

Livrables attendus : le site déployé, ce cahier de charges (version Markdown et version Word), les captures d'écran du benchmarking et la carte interactive du code (`docs/codebase-map.html`).

---

## 2. Identité et hébergement du site

| Élément | Choix retenu |
|---|---|
| **Titre du site** | **ShopEase** |
| **Slogan / tagline** | « Le shopping, en apesanteur. » |
| **Nom de domaine** | **shopease.wasmer.app** — URL complète : <https://shopease.wasmer.app> (sous-domaine fourni par l'hébergeur, sans achat de domaine supplémentaire) |
| **Hébergeur** | **Wasmer Edge** — déploiement PHP/WASI via `wasmer.toml` et `app.yaml` |
| **Base de données** | TiDB Cloud (MySQL compatible), identifiants stockés comme secrets Wasmer |
| **Contact** | bonjour@shopease.ma |

Le déploiement en production est opérationnel à l'adresse <https://shopease.wasmer.app>. Le code source est organisé en pages PHP, avec un noyau réutilisable dans `includes/` et une feuille de style unique dans `assets/css/style.css`.

---

## 3. Objectifs du site

### Objectif principal

**Vendre des produits en ligne au grand public** : proposer un catalogue de six univers (Tech, Mode, Accessoires, Maison, Beauté, Sport), des fiches produit détaillées, un panier et un parcours de commande complet.

### Objectifs spécifiques

- **Vendre** : catalogue filtrable et recherchable, fiches produits avec galerie, avis et caractéristiques, panier AJAX, code promo `SHOPEASE10` (-10 %), commande validée et confirmation par e-mail simulée.
- **Générer des contacts (leads)** : formulaire de contact enregistré en base de données et formulaire d'inscription à la newsletter.
- **Fidéliser la clientèle** : comptes clients avec historique de commandes, liste de favoris (wishlist), avis clients et promesses de service (paiement sécurisé, retour sous 14 jours, livraison express 24 h).
- **Présenter la boutique** : page « À propos » et FAQ, afin de créer un lien de confiance avec le visiteur.
- **Offrir une expérience utilisateur fluide** : interface responsive, mobile-first, navigation claire et animations légères (GSAP / CSS) sans nuire à la lisibilité.

### Fonctionnalités livrées

- Accueil : hero animé, catégories, sélection « essentiels », nouveautés, statistiques de confiance.
- Boutique : recherche, filtres (catégorie, prix en DZD, promotions), tri, pagination (9 produits par page).
- Fiche produit : galerie d'images, avis, caractéristiques, produits associés, ajout au panier et aux favoris.
- Panier : ajout/suppression/quantités en AJAX, code promo `SHOPEASE10`, récapitulatif, livraison offerte dès 6 737 DZD.
- Commande : formulaire validé, transaction SQL, page de confirmation.
- Espace client : inscription avec consentements, connexion, compte, historique, page Favoris dédiée ; déconnexion sécurisée.
- Pages légales : conditions générales (`terms.php`) et politique de confidentialité (`privacy.php`) conformes à la Loi 18-07 modifiée par la Loi 25-11.
- Contact, newsletter, À propos, page 404 personnalisée.
- Référencement : sitemap XML dynamique (`sitemap.php`), canonical, métadonnées uniques, JSON-LD et Open Graph.
- Sécurité : limitation de débit, rotation de session, en-têtes HTTP, CSRF et assainissement des sorties.

---

## 4. Étude comparative (Benchmarking)

Trois sites e-commerce existants ont été analysés le **08/12/2026**. Pour chacun, une capture d'écran datée est conservée dans `docs/benchmarking/`. Les données chiffrées proviennent des rapports **Google PageSpeed Insights** générés le 08/12/2026 (entre 14 h 52 et 14 h 53) et des données de terrain **Chrome UX Report** (période de collecte : 09/11/2026 au 06/12/2026, mobile, 75e percentile).

| Site analysé | URL | Capture d'écran (08/12/2026) | Donnée chiffrée (mobile) | Points forts | Points faibles | Ce que l'on retient |
|---|---|---|---|---|---|---|
| **Jumia.ma** | <https://www.jumia.ma> | `benchmarking/thum-jumia.png` | Score PageSpeed **65** ; LCP **3,9 s**, FCP **2,5 s**, TTFB **1,5 s**, INP **529 ms**, CLS **0,13** — Core Web Vitals : **échec** | Catalogue très large, nombreuses catégories, promotions visibles, recherche et filtres | Interface dense et surchargée, temps de réponse et interactions lents, CLS trop élevé | La richesse du catalogue et l'efficacité des filtres, mais garder une interface épurée et soigner la performance |
| **Cdiscount.com** | <https://www.cdiscount.com> | `benchmarking/cdiscount.png` | Score PageSpeed **76** ; LCP **1,0 s**, FCP **0,9 s**, TTFB **0,4 s**, INP **196 ms**, CLS **0** — Core Web Vitals : **réussi** | Hiérarchie claire, chargement rapide, nombreux moyens de paiement, promesses de livraison et de retour rassurantes | Interface très « marchande » (beaucoup de bannières), identité visuelle moins distinctive | La rapidité de chargement, la clarté du tunnel de commande et les éléments de confiance (paiement sécurisé, retours) |
| **Zara.com/fr** | <https://www.zara.com/fr> | `benchmarking/zara.png` | Score PageSpeed **24** ; LCP **3,5 s**, FCP **1,2 s**, TTFB **0,4 s**, INP **706 ms**, CLS **0,23** — Core Web Vitals : **échec** | Direction artistique minimaliste, typographie soignée, magnifiques visuels de mode | Performances mobiles dégradées, interactions lentes (INP 706 ms), décalages de mise en page (CLS 0,23) | L'esthétique épurée et la mise en valeur des visuels, mais éviter de sacrifier la fluidité au design |

### 4.1 Jumia.ma

- **URL** : <https://www.jumia.ma>
- **Capture** : ![Capture de la page d'accueil de Jumia.ma, 08/12/2026](benchmarking/thum-jumia.png)
- **Rapport PageSpeed** : <https://pagespeed.web.dev/analysis/https-www-jumia-ma/l1k4yro76pu56s73zuzwdn?form_factor=mobile>
- **Bilan** : Jumia mise sur un catalogue immense et une grande variété de catégories, avec des promotions très visibles. En revanche, la densité d'informations rend la page lourde : LCP de 3,9 s, TTFB de 1,5 s et INP de 529 ms sur mobile. Les Core Web Vitals sont échoués.
- **Retenu pour ShopEase** : garder des filtres et une recherche performants pour explorer le catalogue, mais réduire la surcharge visuelle et optimiser les temps de réponse.

### 4.2 Cdiscount.com

- **URL** : <https://www.cdiscount.com>
- **Capture** : ![Capture de la page d'accueil de Cdiscount.com, 08/12/2026](benchmarking/cdiscount.png)
- **Rapport PageSpeed** : <https://pagespeed.web.dev/analysis/https-www-cdiscount-com/fcr13otja26q6u1vgcmqb5?form_factor=mobile>
- **Bilan** : le site est le plus rapide des trois (score 76, LCP 1,0 s, TTFB 0,4 s, CLS 0) et passe les Core Web Vitals. La hiérarchie de l'information est claire et les signaux de confiance sont nombreux. Son défaut principal est un aspect très commercial, avec beaucoup de bannières qui nuisent à la lecture.
- **Retenu pour ShopEase** : viser la même légèreté technique, simplifier le parcours d'achat et afficher clairement paiement sécurisé, livraison et retours.

### 4.3 Zara.com/fr

- **URL** : <https://www.zara.com/fr>
- **Capture** : ![Capture de la page d'accueil de Zara.com/fr, 08/12/2026](benchmarking/zara.png)
- **Rapport PageSpeed** : <https://pagespeed.web.dev/analysis/https-www-zara-com-fr/oom789sdr1yj3my8nl69ri?form_factor=mobile>
- **Bilan** : Zara propose une direction artistique très maîtrisée, avec beaucoup d'espace et de beaux visuels. Mais le score de performance mobile est faible (24) : INP de 706 ms et CLS de 0,23 traduisent des interactions lentes et des décalages de contenu.
- **Retenu pour ShopEase** : s'inspirer de la simplicité de la mise en page et de la mise en valeur des images, tout en conservant notre identité sombre et en soignant la stabilité visuelle et la réactivité sur mobile.

---

## 5. Public cible

### Cible principale

- **Âge** : 18–35 ans (étudiants et jeunes actifs).
- **Zone** : public francophone, en particulier Maroc / Algérie et diaspora.
- **Profil** : consommateurs connectés, qui achètent principalement depuis leur **smartphone**, sensibles au design, aux bonnes affaires et à la rapidité de livraison.
- **Centres d'intérêt** : high-tech, mode, accessoires, maison, beauté et sport — soit exactement les six catégories proposées.

### Cible secondaire

- 35–45 ans, actifs urbains, à la recherche de produits de qualité, d'un paiement sécurisé et d'une livraison rapide.

### Besoins identifiés

1. Acheter en quelques étapes, sans parcours compliqué.
2. Comparer et filtrer facilement les produits (prix, catégorie, promotions).
3. Voir des prix clairs et des réductions compréhensibles.
4. Bénéficier d'une expérience **mobile-first** fluide.
5. Trouver des garanties : paiement sécurisé, retour sous 14 jours, suivi de commande.
6. Garder ses produits favoris et retrouver son historique grâce à un compte client.

### Persona

> **Sarah, 22 ans, étudiante.** Elle navigue sur son téléphone, aime les objets design et compare rapidement les prix avant d'acheter. Elle abandonne un site si le chargement est lent ou si le panier demande trop d'étapes. ShopEase lui offre une interface claire, des filtres simples et un paiement rassurant.

---

## 6. Maquette et architecture (Sitemap)

### 6.1 Charte graphique

**Concept visuel — « Antigravity »** : une boutique spatiale et légère, avec des cartes flottantes, des halos flous (« orbs »), une grille en perspective isométrique et des animations douces. Le fond sombre fait ressortir les visuels produits et les accents colorés.

**Palette de couleurs** (valeurs réelles de `assets/css/style.css`) :

| Rôle | Couleur | Code hex |
|---|---|---|
| Fond principal | Bleu nuit très foncé | `#070814` |
| Fond secondaire | Bleu nuit | `#0B0D1F` |
| Texte principal | Blanc cassé | `#F4F5FF` |
| Texte secondaire | Gris bleuté | `#9AA1C0` / `#6F7696` |
| Couleur primaire (CTA, logo) | Violet | `#7C5CFF` (dérivé : `#A68CFF`) |
| Accent secondaire | Cyan | `#00E5C4` |
| Accent mode / promotion | Rose | `#FF6B9D` |
| Accent maison | Ambre | `#F5A524` |
| Accent sport / succès | Vert | `#34D399` |
| Surfaces vitrées | Blanc transparent (5,5 % à 14 %) | `rgba(255,255,255,.055 → .14)` |
| Borders | Blanc transparent 11 % à 22 % | `rgba(255,255,255,.11 → .22)` |

**Typographies** (chargées via Google Fonts) :

- **Titres** : `Space Grotesk`, sans-serif, graisses 400–700, letter-spacing négatif.
- **Corps de texte** : `DM Sans`, sans-serif, graisses 400–700.
- **Fallback** : `system-ui, sans-serif`.

**Éléments visuels** :

- Coins arrondis généreux : 22 px pour les cartes vitrées, 13 px pour les petits éléments.
- Ombres profondes + liseré interne clair (effet de verre) ; flou d'arrière-plan `backdrop-filter: blur(20px)`.
- Dégradés violet → cyan pour les textes accentués, les boutons et le logo.
- Icônes SVG en ligne (recherche, panier, utilisateur, flèches, étoiles…) : aucun fichier d'icônes externe.
- Visuels produits chargés depuis des URL d'images distantes avec optimisation (`auto=format&fit=crop&w=…&q=80`).
- Animations : apparitions au défilement (ScrollTrigger), parallaxe des halos, survol des cartes, toasts de confirmation. Respect de `prefers-reduced-motion`.

### 6.2 Maquettes des pages principales (wireframes)

Les maquettes ont été **refaites pour refléter l'interface réellement livrée** : fond sombre, surfaces vitrées, accents violet/cyan, hero flottant avec grille isométrique, panneau de filtres à gauche, cartes produit, panier latéral et parcours de commande en quatre étapes. Elles remplacent les anciens schémas ASCII, trop denses et peu représentatifs du rendu final.

Elles sont regroupées dans un fichier autonome, consultable sans serveur : [`docs/wireframes.html`](wireframes.html).

| Écran | Fichier | Structure représentée |
|---|---|---|
| Accueil | `index.php` | Navbar vitrée, hero en deux colonnes avec cartes flottantes, bandeau défilant, six catégories, grilles de produits, pied de page |
| Boutique | `shop.php` | Filtres à gauche (recherche, catégories, prix DZD, promotions), barre de tri, grille de 9 produits, pagination |
| Fiche produit | `product.php` | Fil d'Ariane, galerie + vignettes, prix DZD, stock, quantité, ajout panier/favoris, onglets, produits associés |
| Panier & commande | `cart.php`, `checkout.php` | Lignes de panier, code promo, récapitulatif latéral, étapes coordonnées → livraison → paiement → confirmation |
| Compte & favoris | `account.php`, `wishlist.php` | Profil, statistiques, historique de commandes, grille des favoris |
| Mobile-first | toutes les pages | Largeur 390 px : hero empilé, cartes en deux colonnes, menu compact |
| Erreur | `404.php` | Grand « 404 », recherche produit, liens internes, suggestions |

> Légende des maquettes : les blocs en pointillé matérialisent une zone de contenu ou une image ; les blocs pleins sont des éléments d'interface ; le dégradé violet → cyan indique un appel à l'action.

### 6.3 Sitemap (plan du site)

```
ShopEase (index.php) — Accueil
│
├── shop.php — Boutique / Catalogue
│   ├── shop.php?category=tech|mode|accessoires|maison|beaute|sport
│   ├── shop.php?sale=1 — Promotions
│   └── product.php?slug=… — Fiche produit (avis + produits associés)
│
├── Panier et commande
│   ├── cart.php — Panier (quantités, code promo SHOPEASE10)
│   ├── checkout.php — Commande (transaction SQL)
│   └── order-confirmation.php — Confirmation
│
├── Espace client
│   ├── login.php — Connexion
│   ├── register.php — Inscription (consentements Loi 18-07 / 25-11)
│   ├── account.php — Mon compte (commandes + statistiques)
│   ├── wishlist.php — Mes favoris
│   └── logout.php — Déconnexion (POST + CSRF)
│
├── Pages informatives
│   ├── about.php — À propos / équipe / valeurs
│   ├── contact.php — Contact + FAQ
│   ├── terms.php — Conditions générales
│   ├── privacy.php — Politique de confidentialité
│   └── 404.php — Page introuvable
│
├── Services AJAX (JSON)
│   ├── add-to-cart.php — Ajout au panier
│   ├── update-cart.php — Quantités / suppression
│   ├── wishlist-toggle.php — Favoris (ajout/retrait/vidage)
│   └── newsletter.php — Inscription newsletter
│
└── Fichiers techniques
    ├── sitemap.php — Sitemap XML généré depuis la base
    ├── robots.txt — directives d'indexation
    ├── router.php + .htaccess — 404 et protection des fichiers sensibles
    ├── wasmer.toml + app.yaml — déploiement Wasmer Edge
    └── docs/codebase-map.html — carte interactive du code
```

---

## 7. Technologies utilisées

Seules les technologies réellement employées dans le projet sont listées ci-dessous.

| Technologie | Utilisation dans ShopEase |
|---|---|
| **HTML5** | Structure sémantique des douze pages, formulaires, métadonnées, accessibilité (labels, `aria-*`, navigation clavier). |
| **CSS3** | Design system complet (variables CSS), mise en page responsive (media queries), glassmorphism (`backdrop-filter`), 3D CSS et grille isométrique, animations et transitions, thème sombre. |
| **JavaScript (ES6+)** | Interactions : ouverture de la recherche et du panier, ajout/suppression en AJAX via `fetch`, toasts, filtres et tri, favoris, newsletter, menu mobile. Bibliothèque **GSAP + ScrollTrigger** (CDN) pour les animations d'apparition et la parallaxe ; respect de `prefers-reduced-motion`. |
| **PHP 8.3** | Génération des pages, sessions, protection CSRF, accès à la base via PDO, validation des formulaires, transactions SQL pour les commandes, endpoints JSON pour le panier, les favoris et la newsletter. |
| **MySQL / TiDB Cloud** | Stockage des catégories, produits, utilisateurs, avis, commandes, messages et inscriptions ; schéma et données de départ dans `sql/schema.sql`. |
| **Wasmer Edge** | Hébergement de production du site (`wasmer.toml`, `app.yaml`) avec exécution PHP en WASI et secrets pour la connexion à la base. |
| **Google Fonts (CDN)** | Chargement de `Space Grotesk` et `DM Sans`. |
| **GSAP / ScrollTrigger (CDN)** | Animations au défilement et effets de profondeur. |

> Note : le serveur local `php -S` et XAMPP/MySQL sont documentés dans le `README.md` pour le développement, mais l'hébergement retenu pour la livraison est Wasmer Edge.

---

## 8. Encadrement de l'intelligence artificielle

**Outil utilisé : Claude.**

**Parties du projet concernées :**

- Une partie du **JavaScript** du site, notamment pour les animations.
- Le **CSS**, avec une aide importante (mise en place du design, effets de verre, responsive, animations).
- Le **HTML**, avec relativement peu de suggestions, principalement pour la structuration des pages.

**Nature de l'aide obtenue :**

- Génération d'extraits de code JavaScript pour les animations (apparitions au défilement, effets de survol, parallaxe).
- Aide à la rédaction et à l'organisation des règles CSS (variables de couleurs, typographies, mise en page responsive, glassmorphism).
- Quelques propositions de structure HTML (balisage sémantique, organisation des sections).

**Vérification :** Laabassi Moustafa, Ikhlef Maissoun et Benechikh Nihad ont **vérifié et compris l'ensemble du code généré** avant son intégration au site. Les trois membres du trinôme assument la responsabilité du code livré.

---

## Annexes

- `docs/benchmarking/thum-jumia.png` — capture Jumia.ma, 08/12/2026.
- `docs/benchmarking/cdiscount.png` — capture Cdiscount.com, 08/12/2026.
- `docs/benchmarking/zara.png` — capture Zara.com/fr, 08/12/2026.
- `docs/wireframes.html` — maquettes visuelles des sept écrans principaux.
- `docs/codebase-map.html` — carte interactive du code et du modèle de données.
- `docs/SECURITY.md` — audit de sécurité et correctifs.
- `docs/SEO.md` — audit SEO et correctifs.
- `sitemap.php` / `robots.txt` — référencement.
- `README.md` — instructions d'installation, de développement et de déploiement.
