-- ShopEase — schema + seed data (MySQL / TiDB compatible)
-- Import: mysql -u root -p < sql/schema.sql   (then set SHOPEASE_DB=shopease)

CREATE DATABASE IF NOT EXISTS shopease CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shopease;

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sparkles',
  `accent` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#7C5CFF',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */,
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=30001;

DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int unsigned NOT NULL,
  `name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `compare_price` decimal(10,2) DEFAULT NULL,
  `stock` int unsigned NOT NULL DEFAULT '0',
  `sku` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gallery` json DEFAULT NULL,
  `badge` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating` decimal(2,1) NOT NULL DEFAULT '4.8',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */,
  KEY `idx_products_category` (`category_id`),
  KEY `idx_products_featured` (`is_featured`),
  UNIQUE KEY `slug` (`slug`),
  UNIQUE KEY `sku` (`sku`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=30001;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('customer','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `terms_accepted` tinyint(1) NOT NULL DEFAULT '0',
  `privacy_accepted` tinyint(1) NOT NULL DEFAULT '0',
  `consent_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */,
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=60001;

DROP TABLE IF EXISTS `reviews`;
CREATE TABLE `reviews` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int unsigned NOT NULL,
  `user_id` int unsigned DEFAULT NULL,
  `author_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` tinyint NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */,
  KEY `idx_reviews_product` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=30001;

DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int unsigned DEFAULT NULL,
  `customer_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address_line` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `postal_code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Maroc',
  `notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `shipping_fee` decimal(10,2) NOT NULL DEFAULT '0',
  `discount` decimal(10,2) NOT NULL DEFAULT '0',
  `total` decimal(10,2) NOT NULL,
  `payment_method` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cod',
  `status` enum('pending','processing','shipped','delivered','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */,
  KEY `idx_orders_user` (`user_id`),
  UNIQUE KEY `order_number` (`order_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=4030001;

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int unsigned NOT NULL,
  `product_id` int unsigned DEFAULT NULL,
  `product_name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_image` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int unsigned NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */,
  KEY `idx_order_items_order` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=4030001;

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `newsletter_subscribers`;
CREATE TABLE `newsletter_subscribers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */,
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=2030001;

DROP TABLE IF EXISTS `wishlists`;
CREATE TABLE `wishlists` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `product_id` int unsigned NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */,
  UNIQUE KEY `uniq_wish` (`user_id`,`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data: categories (6 rows)
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `icon`, `accent`, `is_active`, `created_at`) VALUES ('1', 'Tech', 'tech', 'Les essentiels high-tech qui simplifient votre quotidien, du son au portable.', 'cpu', '#7C5CFF', '1', '2026-12-07 22:19:32'),
('2', 'Mode', 'mode', 'Des pièces modernes et confortables pour un style qui vous ressemble.', 'shirt', '#FF6B9D', '1', '2026-12-07 22:19:33'),
('3', 'Accessoires', 'accessoires', 'Les détails qui font la différence : montres, lunettes et sacs.', 'watch', '#00E5C4', '1', '2026-12-07 22:19:33'),
('4', 'Maison', 'maison', 'Des objets design pour rendre votre intérieur plus vivant.', 'home', '#F5A524', '1', '2026-12-07 22:19:33'),
('5', 'Beauté', 'beaute', 'Des rituels de soin simples et efficaces pour rayonner.', 'sparkles', '#A78BFA', '1', '2026-12-07 22:19:34'),
('6', 'Sport', 'sport', 'Du matériel léger et performant pour bouger à votre rythme.', 'activity', '#34D399', '1', '2026-12-07 22:19:34');

-- Data: products (18 rows)
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `price`, `compare_price`, `stock`, `sku`, `image`, `gallery`, `badge`, `rating`, `is_featured`, `is_active`, `created_at`, `updated_at`) VALUES ('1', '1', 'Aura Wireless Headphones', 'aura-wireless-headphones', 'Casque sans fil à réduction de bruit active', '<p>Plongez dans votre propre bulle sonore avec le casque <strong>Aura</strong>. Ses oreillettes moelleuses et sa réduction de bruit active adaptative isolent le monde extérieur, tandis que ses 40 heures d\'autonomie vous suivent toute la semaine.</p><ul><li>Son haute résolution 40 mm, profond et détaillé</li><li>Reduction de bruit active hybride (ANC)</li><li>Jusqu\'à 40 h d\'autonomie, charge rapide 10 min = 5 h</li><li>Bluetooth 5.3, multipoint, repliable et léger (248 g)</li></ul>', '17536.00', '21586.00', '42', 'TEC-AURA-001', 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=900&q=80', '[\"https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1484704849700-f032a568e944?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1583394838336-acd977736f90?auto=format&fit=crop&w=900&q=80\"]', '-19%', '4.9', '1', '1', '2026-12-07 22:19:34', '2026-12-08 13:42:36'),
('2', '1', 'Pulse Smartwatch', 'pulse-smartwatch', 'Montre connectée élégante et sportive', '<p>La <strong>Pulse</strong> suit votre journée entière : pas, sommeil, fréquence cardiaque et plus de 90 modes sportifs. Son écran AMOLED toujours allumé reste parfaitement lisible, même en plein soleil.</p><ul><li>Écran AMOLED 1,4\" Always-On</li><li>GPS intégré et 90+ modes sportifs</li><li>Suivi Cardio, SpO2 et sommeil avancé</li><li>Autonomie 7 jours, étanche 5 ATM</li></ul>', '25636.00', '29686.00', '28', 'TEC-PULS-002', 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=900&q=80', '[\"https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1546868871-7041f2a55e12?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1524805444758-089113d48a6d?auto=format&fit=crop&w=900&q=80\"]', 'Nouveau', '4.8', '1', '1', '2026-12-07 22:19:35', '2026-12-08 13:42:36'),
('3', '1', 'Luma Mini Camera', 'luma-mini-camera', 'Appareil photo compact 24 MP', '<p>Capturez chaque instant avec la <strong>Luma</strong>, un appareil compact qui tient dans la poche mais produit des images dignes d\'un grand appareil. Simple à utiliser, idéal pour voyager léger.</p><ul><li>Capteur 24 MP, vidéo 4K 30 ips</li><li>Objectif grand angle 28 mm, stabilisation optique</li><li>Écran tactile 3\" haute luminosité</li><li>Batterie 350 photos, Wi-Fi et Bluetooth</li></ul>', '33736.00', NULL, '15', 'TEC-LUMA-003', 'https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?auto=format&fit=crop&w=900&q=80', '[\"https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=900&q=80\"]', 'Top vente', '4.9', '0', '1', '2026-12-07 22:19:35', '2026-12-08 13:42:36'),
('4', '2', 'Cloud Runner Sneakers', 'cloud-runner-sneakers', 'Baskets légères et amorties', '<p>Les <strong>Cloud Runner</strong> combinent une semelle ultra-amortie et une tige respirante pour un confort qui dure du matin au soir. Leur silhouette épurée s\'accorde avec absolument tout.</p><ul><li>Semelle en mousse à mémoire de forme</li><li>Tige mesh respirant et doublure douce</li><li>Semelle extérieure en caoutchouc antidérapant</li><li>Unisexe, du 36 au 46</li></ul>', '12136.00', '14836.00', '64', 'MOD-CLOU-004', 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=80', '[\"https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1600185365926-3a2ce3cdb9eb?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1491553895911-0055eca6402d?auto=format&fit=crop&w=900&q=80\"]', '-18%', '4.8', '1', '1', '2026-12-07 22:19:35', '2026-12-08 13:42:36'),
('5', '2', 'Studio Oversized Tee', 'studio-oversized-tee', 'T-shirt oversize en coton bio', '<p>Un t-shirt <strong>oversize</strong> au tombé parfait, confectionné dans un coton biologique doux et épais. Sa coupe décontractée en fait la base idéale de votre garde-robe.</p><ul><li>100% coton biologique 240 g/m²</li><li>Coupe oversize, manches larges</li><li>Col rond renforcé, coutures propres</li><li>Lavable en machine à 30 °C</li></ul>', '4712.00', NULL, '120', 'MOD-STUD-005', 'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=900&q=80', '[\"https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1491553895911-0055eca6402d?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=80\"]', NULL, '4.7', '0', '1', '2026-12-07 22:19:36', '2026-12-08 13:42:36'),
('6', '2', 'Urban Backpack', 'urban-backpack', 'Sac à dos citadin 20 L', '<p>Le <strong>Urban Backpack</strong> protège votre ordinateur et vos affaires avec style. Ses multiples compartiments et son dos rembourré en font le compagnon parfait des journées bien remplies.</p><ul><li>Compartiment ordinateur 15,6\" rembourré</li><li>Capacité 20 L, ouverture grand angle</li><li>Poche avant zippée et porte-bouteille</li><li>Tissu déperlant et bretelles réglables</li></ul>', '8762.00', '10786.00', '37', 'MOD-URBA-006', 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=900&q=80', '[\"https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1560343090-f0409e92791a?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=900&q=80\"]', 'Populaire', '4.9', '1', '1', '2026-12-07 22:19:36', '2026-12-08 13:42:36'),
('7', '3', 'Halo Sunglasses', 'halo-sunglasses', 'Lunettes de soleil polarisées', '<p>Des lunettes <strong>Halo</strong> légères et intemporelles, avec des verres polarisés qui éliminent les reflets et protègent vos yeux des UV.</p><ul><li>Verres polarisés catégorie 3, 100% UV400</li><li>Monture en acétate italien, charnières renforcées</li><li>Protection anti-rayures et hydrofuge</li><li>Livrées avec étui rigide et chiffon</li></ul>', '6196.00', NULL, '55', 'ACC-HALO-007', 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=900&q=80', '[\"https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1524805444758-089113d48a6d?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1546868871-7041f2a55e12?auto=format&fit=crop&w=900&q=80\"]', NULL, '4.7', '0', '1', '2026-12-07 22:19:37', '2026-12-08 13:42:36'),
('8', '3', 'Chrono Steel Watch', 'chrono-steel-watch', 'Montre acier minimaliste', '<p>La <strong>Chrono Steel</strong> affiche l\'heure avec une élégance discrète. Son boîtier en acier brossé et son bracelet ajustable en font une pièce durable, faite pour tous les jours.</p><ul><li>Mouvement quartz japonais précis</li><li>Boîtier acier 316L, verre saphir</li><li>Étanchéité 5 ATM</li><li>Bracelet acier ajustable sans outil</li></ul>', '16186.00', '18886.00', '22', 'ACC-CHRO-008', 'https://images.unsplash.com/photo-1524805444758-089113d48a6d?auto=format&fit=crop&w=900&q=80', '[\"https://images.unsplash.com/photo-1524805444758-089113d48a6d?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1546868871-7041f2a55e12?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=900&q=80\"]', '-14%', '4.8', '1', '1', '2026-12-07 22:19:37', '2026-12-08 13:42:36'),
('9', '3', 'Weekender Duffle', 'weekender-duffle', 'Sac de voyage en toile', '<p>Partez pour un week-end avec le <strong>Weekender</strong>, un sac de voyage en toile épaisse qui allie grande capacité et allure rétro.</p><ul><li>Capacité 40 L, ouverture en U</li><li>Toile de coton traitée et fond renforcé</li><li>Bretelle amovible et poignées cuir</li><li>Poche intérieure zippée</li></ul>', '10786.00', NULL, '19', 'ACC-WEEK-009', 'https://images.unsplash.com/photo-1560343090-f0409e92791a?auto=format&fit=crop&w=900&q=80', '[\"https://images.unsplash.com/photo-1560343090-f0409e92791a?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=900&q=80\"]', NULL, '4.6', '0', '1', '2026-12-07 22:19:37', '2026-12-08 13:42:36'),
('10', '4', 'Nimbus Lounge Chair', 'nimbus-lounge-chair', 'Fauteuil design et confortable', '<p>Le fauteuil <strong>Nimbus</strong> invite à la détente avec ses courbes douces et son assise généreuse. Un meuble statement qui reste léger visuellement.</p><ul><li>Assise mousse haute densité</li><li>Structure en bois massif FSC</li><li>Revêtement tissu déperlant</li><li>Montage simple, notice incluse</li></ul>', '29686.00', '35086.00', '11', 'MAI-NIMB-010', 'https://images.unsplash.com/photo-1503602642458-232111445657?auto=format&fit=crop&w=900&q=80', '[\"https://images.unsplash.com/photo-1503602642458-232111445657?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1578500494198-246f612d3b3d?auto=format&fit=crop&w=900&q=80\"]', '-15%', '4.9', '1', '1', '2026-12-07 22:19:37', '2026-12-08 13:42:36'),
('11', '4', 'Glow Desk Lamp', 'glow-desk-lamp', 'Lampe de bureau LED', '<p>La lampe <strong>Glow</strong> éclaire votre espace de travail sans éblouir. Son bras articulé et sa lumière ajustable s\'adaptent à chaque moment de la journée.</p><ul><li>LED 12 W, 3 températures de couleur</li><li>Variateur tactile continu</li><li>Bras articulé et base stable</li><li>Port USB-C intégré</li></ul>', '5386.00', NULL, '48', 'MAI-GLOW-011', 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=900&q=80', '[\"https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1578500494198-246f612d3b3d?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1503602642458-232111445657?auto=format&fit=crop&w=900&q=80\"]', NULL, '4.7', '0', '1', '2026-12-07 22:19:38', '2026-12-08 13:42:36'),
('12', '4', 'Ceramic Vase Set', 'ceramic-vase-set', 'Lot de 3 vases en céramique', '<p>Un ensemble de trois vases en céramique mate aux formes organiques. Combinez-les ou exposez-les séparément pour sublimer votre intérieur.</p><ul><li>Lot de 3 tailles complémentaires</li><li>Céramique émaillée mate, finition artisanale</li><li>Base antidérapante et étanche</li><li>Convient aux fleurs fraîches et séchées</li></ul>', '3902.00', '4846.00', '33', 'MAI-CERA-012', 'https://images.unsplash.com/photo-1578500494198-246f612d3b3d?auto=format&fit=crop&w=900&q=80', '[\"https://images.unsplash.com/photo-1578500494198-246f612d3b3d?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1503602642458-232111445657?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=900&q=80\"]', '-19%', '4.8', '0', '1', '2026-12-07 22:19:38', '2026-12-08 13:42:36'),
('13', '5', 'Pure Glow Serum', 'pure-glow-serum', 'Sérum éclat à l\'acide hyaluronique', '<p>Le sérum <strong>Pure Glow</strong> hydrate en profondeur et illumine le teint grâce à un complexe d\'acide hyaluronique et de vitamine C stable.</p><ul><li>Acide hyaluronique 2 poids moléculaires</li><li>Vitamine C stabilisée 10%</li><li>Texte légère, absorption rapide</li><li>Sans parfum, testé dermatologiquement</li></ul>', '4442.00', NULL, '72', 'BEA-PURE-013', 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=900&q=80', '[\"https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=900&q=80\"]', 'Nouveau', '4.9', '1', '1', '2026-12-07 22:19:38', '2026-12-08 13:42:36'),
('14', '5', 'Velvet Matte Lipstick', 'velvet-matte-lipstick', 'Rouge à lèvres mat velouté', '<p>Une couleur intense et une sensation de seconde peau. Le <strong>Velvet Matte</strong> reste confortable toute la journée sans dessécher les lèvres.</p><ul><li>Pigmentation forte, finition mat velours</li><li>Formule enrichie en beurre de karité</li><li>Tenue 8 h, transfert limité</li><li>6 teintes universelles</li></ul>', '2552.00', NULL, '90', 'BEA-VELV-014', 'https://images.unsplash.com/photo-1586495777744-4413f21062fa?auto=format&fit=crop&w=900&q=80', '[\"https://images.unsplash.com/photo-1586495777744-4413f21062fa?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=900&q=80\"]', NULL, '4.7', '0', '1', '2026-12-07 22:19:39', '2026-12-08 13:42:36'),
('15', '5', 'Botanical Body Mist', 'botanical-body-mist', 'Brume corporelle aux notes végétales', '<p>Une brume fraîche et légère aux notes botaniques pour parfumer le corps et les cheveux sans alourdir la peau.</p><ul><li>Notes de fleur de coton et de vétiver</li><li>Formule sans alcool agressif</li><li>Flacon 200 ml, vaporisateur fin</li><li>Vegan et non testé sur les animaux</li></ul>', '3362.00', '4036.00', '41', 'BEA-BOTA-015', 'https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=900&q=80', '[\"https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=900&q=80\"]', '-17%', '4.8', '0', '1', '2026-12-07 22:19:39', '2026-12-08 13:42:36'),
('16', '6', 'Flex Yoga Mat', 'flex-yoga-mat', 'Tapis de yoga antidérapant', '<p>Le tapis <strong>Flex</strong> offre une adhérence sûre et un amorti confortable pour toutes vos pratiques, du yoga au HIIT.</p><ul><li>Épaisseur 6 mm, densité haute</li><li>Surface texturée antidérapante</li><li>Matériau TPE sans latex, recyclable</li><li>Livré avec sangle de transport</li></ul>', '4036.00', '4982.00', '58', 'SPO-FLEX-016', 'https://images.unsplash.com/photo-1592432678016-e910b452f9a2?auto=format&fit=crop&w=900&q=80', '[\"https://images.unsplash.com/photo-1592432678016-e910b452f9a2?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=900&q=80\"]', '-19%', '4.8', '1', '1', '2026-12-07 22:19:39', '2026-12-08 13:42:36'),
('17', '6', 'Hydro Bottle', 'hydro-bottle', 'Gourde isotherme 750 ml', '<p>Restez hydraté toute la journée avec la <strong>Hydro Bottle</strong> : acier inoxydable double paroi, elle garde vos boissons froides 24 h ou chaudes 12 h.</p><ul><li>Capacité 750 ml, acier inoxydable 18/8</li><li>Double paroi sous vide, sans condensation</li><li>Bouchon sport étanche et canette integrée</li><li>Sans BPA, compatible lave-vaisselle</li></ul>', '2686.00', NULL, '110', 'SPO-HYDR-017', 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=900&q=80', '[\"https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=900&q=80\"]', NULL, '4.7', '0', '1', '2026-12-07 22:19:40', '2026-12-08 13:42:36'),
('18', '6', 'Active Resistance Bands', 'active-resistance-bands', 'Bandes de résistance semi-élastiques', '<p>Entraînez-vous partout avec ces bandes de résistance légères et robustes. Idéales pour le renforcement musculaire et la mobilité.</p><ul><li>Lot de 5 niveaux de résistance</li><li>Latex naturel durable sans odeur</li><li>Poignées rembourrées incluses</li><li>Sac de transport et guide d\'exercices</li></ul>', '3362.00', '4306.00', '44', 'SPO-ACTI-018', 'https://images.unsplash.com/photo-1599058945522-28d584b6f0ff?auto=format&fit=crop&w=900&q=80', '[\"https://images.unsplash.com/photo-1599058945522-28d584b6f0ff?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=900&q=80\", \"https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=900&q=80\"]', '-22%', '4.9', '0', '1', '2026-12-07 22:19:40', '2026-12-08 13:42:36');

-- Data: users (1 rows)
INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `role`, `created_at`, `terms_accepted`, `privacy_accepted`, `consent_at`) VALUES ('1', 'Compte Démo', 'demo@shopease.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+213 600 000 000', 'customer', '2026-12-07 22:19:50', '1', '1', '2026-12-08 00:00:00');

-- Data: reviews (10 rows)
INSERT INTO `reviews` (`id`, `product_id`, `user_id`, `author_name`, `rating`, `comment`, `is_approved`, `created_at`) VALUES ('1', '1', NULL, 'Yasmine B.', '5', 'Livraison ultra rapide et son vraiment bluffant. Le casque devient mon compagnon de bus quotidien !', '1', '2026-12-07 22:19:47'),
('2', '1', NULL, 'Karim M.', '5', 'Réduction de bruit efficace, confortable même après 4 heures. Je recommande.', '1', '2026-12-07 22:19:48'),
('3', '2', NULL, 'Sarah L.', '4', 'Design magnifique et suivi du sommeil très utile. Une petite appli un peu simple.', '1', '2026-12-07 22:19:48'),
('4', '4', NULL, 'Amine R.', '5', 'Semelle très confortable, je les porte tous les jours. Taille conforme.', '1', '2026-12-07 22:19:48'),
('5', '6', NULL, 'Nadia F.', '5', 'Sac solide avec assez de place pour mon ordi et mes affaires. Excellent rapport qualité/prix.', '1', '2026-12-07 22:19:48'),
('6', '8', NULL, 'Mehdi T.', '5', 'Montre élégante, bracelet facile à ajuster. Très satisfait pour ce prix.', '1', '2026-12-07 22:19:49'),
('7', '10', NULL, 'Lina K.', '4', 'Fauteuil très design et confortable, le montage prend 10 minutes.', '1', '2026-12-07 22:19:49'),
('8', '13', NULL, 'Sofia A.', '5', 'Le sérum a vraiment illuminé mon teint en deux semaines. Texture agréable.', '1', '2026-12-07 22:19:50'),
('9', '16', NULL, 'Omar D.', '5', 'Tapis antidérapant et bien amorti, parfait pour mes séances à la maison.', '1', '2026-12-07 22:19:50'),
('10', '17', NULL, 'Inès C.', '4', 'Gourde vraiment isotherme, l’eau reste froide toute la journée.', '1', '2026-12-07 22:19:50');

-- Data: orders (2 rows)
INSERT INTO `orders` (`id`, `order_number`, `user_id`, `customer_name`, `email`, `phone`, `address_line`, `city`, `postal_code`, `country`, `notes`, `subtotal`, `shipping_fee`, `discount`, `total`, `payment_method`, `status`, `created_at`) VALUES ('4000001', 'SE-20261208-EF0C3C', NULL, 'Moustafa', 'laabassi.moustafa7@gmail.com', '+213795114626', 'cite 500 logts bl 11 n 108, sidi amar, annaba', 'Annaba', '23005', 'Algeria', NULL, '4036.00', '392.00', '0.00', '4428.00', 'card', 'pending', '2026-12-08 14:08:26'),
('4000002', 'SE-20261208-7A6388', '1', 'Compte Démo', 'demo@shopease.ma', '+213795114626', 'cite 500 logts bl 11 n 108, sidi amar, annaba', 'Annaba', '23005', 'Algeria', NULL, '9410.00', '0.00', '0.00', '9410.00', 'cod', 'pending', '2026-12-08 15:22:50');

-- Data: order_items (3 rows)
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `product_image`, `price`, `quantity`, `subtotal`) VALUES ('4000001', '4000001', '16', 'Flex Yoga Mat', 'https://images.unsplash.com/photo-1592432678016-e910b452f9a2?auto=format&fit=crop&w=900&q=80', '4036.00', '1', '4036.00'),
('4000002', '4000002', '18', 'Active Resistance Bands', 'https://images.unsplash.com/photo-1599058945522-28d584b6f0ff?auto=format&fit=crop&w=900&q=80', '3362.00', '2', '6724.00'),
('4000003', '4000002', '17', 'Hydro Bottle', 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=900&q=80', '2686.00', '1', '2686.00');

