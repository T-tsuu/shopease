# ShopEase — SEO audit

Scope: the PHP source as delivered (December 2026). This is a self-audit of on-page SEO and crawlability, not a ranking report. The site is a class project; the goal here is clean, unambiguous signals for search engines and social previews.

## Issues found and status

| # | Issue | Severity | Status | What was done |
|---|-------|----------|--------|---------------|
| 1 | No canonical URLs — filter/sort/page query strings looked like separate pages | High | **Fixed** | `seo_url()` in `includes/functions.php`; `<link rel="canonical">` in `includes/header.php`. Per-page overrides: product slugs, category pages, and clean `shop.php` for searches/sorts/pagination. |
| 2 | No `noindex` on private/transactional pages | High | **Fixed** | `cart`, `checkout`, `account`, `login`, `register`, `wishlist`, `order-confirmation`, `404` and missing-product pages now send `noindex, follow`; other pages send `index, follow`. |
| 3 | No structured data | High | **Fixed** | `ld_json()` helper; JSON-LD `Organization` + `WebSite` on every page, plus `Product` (price in DZD, stock, rating, images) and `BreadcrumbList` on product pages. |
| 4 | Duplicate/generic titles and descriptions on shop views | Medium | **Fixed** | `shop.php` now builds a unique title/description per category and per search term. |
| 5 | Product description double-escaped before the meta tag | Medium | **Fixed** | `product.php` passes the raw short description; `header.php` escapes it exactly once. |
| 6 | Two `<h1>` elements on `account.php` | Low | **Fixed** | The greeting is now a styled `<p class="account-hello">`; one `<h1>` per page. |
| 7 | No Open Graph / Twitter Card tags | Medium | **Fixed** | `og:type`, `site_name`, `title`, `description`, `url`, `image` and `twitter:card/title/description/image` added; product pages override type/image. |
| 8 | 404 served after a 302 redirect | Low | Accepted | Kept because a clean address bar was explicitly requested. `404.php` returns the real 404 status, so crawlers still see a not-found result. |
| 9 | Static `sitemap.xml` goes stale | Medium | **Fixed** | Added dynamic `sitemap.php` generated from the database (categories, products, real `lastmod`); `robots.txt` points to it. `sitemap.xml` remains as a static fallback. |
| 10 | Images without `srcset`/dimensions; no priority hint | Medium | **Fixed** | Product-card images have `srcset`/`sizes` and `width`/`height`; hero images have dimensions, descriptive `alt` and `fetchpriority="high"` on the main one. |
| 11 | Hero product images had empty `alt` | Low | **Fixed** | They now use the product names as alt text. |

## Controls that were already good (unchanged)

- `robots.txt` allows crawling and references the sitemap.
- `<html lang="fr">`, viewport, theme-colour and SVG favicon in `includes/header.php`.
- Product URLs are stable and slug-based; HTTPS is forced on Wasmer Edge.
- Internal linking: navbar, category dropdown, footer, related products, breadcrumb navigation.
- Descriptive `alt` on catalogue images; decorative images intentionally use empty `alt`.
- `sitemap.xml` covers 30 public URLs with `lastmod`/`changefreq`/`priority`.

## Verification

```bash
php -l shop.php && php -l product.php && php -l includes/functions.php && php -l sitemap.php
php -S 127.0.0.1:8000 -t . router.php
```

Checks to run in the browser / with curl:
1. `View source` on a product page: one canonical URL, `og:type=product`, JSON-LD containing `Product` and `BreadcrumbList`.
2. Open `shop.php?sort=price-asc&page=2` and confirm the canonical is `…/shop.php`.
3. Open `cart.php` and confirm `<meta name="robots" content="noindex, follow">`.
4. Open `/sitemap.php` — valid XML, generated from the current catalogue.
5. Confirm no CSP console errors from the inline JSON-LD.

## Remaining / out of scope

- Pretty URLs (e.g. `/produit/aura-wireless-headphones`) would need a rewrite map and are not necessary for the assignment.
- No Search Console verification or Core Web Vitals field data (requires a live domain and real traffic).
- `sitemap.xml` is still present as a static fallback and must be regenerated manually if used instead of `sitemap.php`.
