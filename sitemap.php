<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/xml; charset=utf-8');

function sitemap_entry(string $path, string $lastmod, string $freq, string $priority): void
{
    echo '  <url>' . "\n"
        . '    <loc>' . e(seo_url($path)) . '</loc>' . "\n"
        . '    <lastmod>' . e(date('Y-m-d', strtotime($lastmod))) . '</lastmod>' . "\n"
        . '    <changefreq>' . $freq . '</changefreq>' . "\n"
        . '    <priority>' . $priority . '</priority>' . "\n"
        . '  </url>' . "\n";
}

$today = date('Y-m-d');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

sitemap_entry('/', $today, 'daily', '1.0');
sitemap_entry('shop.php', $today, 'daily', '0.9');

foreach (get_categories() as $cat) {
    sitemap_entry('shop.php?category=' . rawurlencode($cat['slug']), $today, 'weekly', '0.8');
}
foreach (get_products(['limit' => 1000]) as $product) {
    sitemap_entry(
        'product.php?slug=' . rawurlencode($product['slug']),
        (string) $product['updated_at'],
        'weekly',
        '0.7'
    );
}

sitemap_entry('about.php', $today, 'monthly', '0.5');
sitemap_entry('contact.php', $today, 'monthly', '0.5');
sitemap_entry('terms.php', $today, 'yearly', '0.3');
sitemap_entry('privacy.php', $today, 'yearly', '0.3');

echo '</urlset>' . "\n";
