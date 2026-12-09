# ShopEase — security audit

Scope: the PHP application as delivered for the web-design class ( December 2026 ). This is a self-audit of the code, not a penetration test. The site is a **demo** with simulated payments, so the remaining items are acceptable for the assignment but would need attention before real commercial use.

## Gaps found and status

| # | Gap | Severity | Status | What was done |
|---|-----|----------|--------|---------------|
| 1 | No rate limiting on login / register / contact / checkout / newsletter | High | **Fixed** | `includes/security.php::throttle_check()` — per-session counters with time windows, applied to the five sensitive POST endpoints. |
| 2 | Session fixation: no session ID rotation on login/registration | High | **Fixed** | `session_regenerate_id(true)` on successful `attempt_login()` and `register_user()`. |
| 3 | Cookie flags not explicitly set (`HttpOnly`, `Secure`, `SameSite`) | Medium | **Fixed** | `session_set_cookie_params()` in `includes/security.php`; `Secure` is enabled automatically when the request is HTTPS (including through the Edge proxy). |
| 4 | Logout via plain GET link (CSRF logout) | Medium | **Fixed** | Logout now requires `POST` + valid CSRF token; the account page uses a form. |
| 5 | Product description stored as HTML and echoed raw (stored XSS) | High | **Fixed** | `safe_html()` allowlists formatting tags and strips event handlers / `javascript:` links; used in `product.php`. |
| 6 | No security response headers | Medium | **Fixed** | CSP, `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy` and `Permissions-Policy` sent from `includes/security.php`. |
| 7 | Inline `<script>` in `product.php` forced a loose CSP | Low | **Fixed** | Share-button logic moved into `assets/js/app.js`, so `script-src` no longer needs `'unsafe-inline'`. |
| 8 | Weak password policy (6 characters) | Medium | **Fixed** | Registration now requires 8+ characters, at least one letter and one digit. Demo login is unaffected. |
| 9 | No e-mail verification on signup | Medium | Remaining | Would require a mail service and a verification-token table. |
| 10 | No CAPTCHA on contact / registration | Medium | Remaining | Basic rate limiting is in place; a CAPTCHA would add stronger bot protection. |
| 11 | Per-session rate limit can be bypassed by clearing cookies | Medium | Remaining | Server-side/IP-based limiter with shared storage would be needed for production. |
| 12 | No automated retention / deletion workflow for personal data | Medium | Remaining | The privacy page describes rights; deletion is currently handled manually on request. |
| 13 | No DPO appointed and no ANPDP declaration | Legal | Remaining | Required for a real operator under Loi 18-07 / Loi 25-11; out of scope for a class project. |
| 14 | Database account is not least-privilege | Low | Remaining | Production should use a dedicated user limited to the `shopease` schema. |
| 15 | No login attempt logging / alerting | Low | Remaining | Edge logs exist, but there is no application-level audit trail. |
| 16 | Hidden files and raw config/data files were publicly downloadable (`.env`, `sql/schema.sql`, `wasmer.toml`, …) | Critical | **Fixed** | `router.php` now returns the 404 page for any path containing a dotfile segment or a sensitive extension (`.env`, `.sql`, `.toml`, `.yaml`, `.json`, `.log`, …). |

## Controls already in place (unchanged)

- **SQL injection:** PDO prepared statements for every query driven by user input; sort order and table names come from fixed internal maps.
- **XSS:** `e()` (`htmlspecialchars`) on all echoed user data; `safe_html()` for the one intentionally formatted field.
- **CSRF:** token generated in `includes/config.php`, included in every form (`csrf_input()`) and checked via `csrf_valid_post()` or the `X-CSRF-Token` header for AJAX.
- **Passwords:** `password_hash()` / `password_verify()`; never stored or logged in clear text.
- **Secrets:** TiDB credentials come from environment variables or Wasmer secrets — never committed to the repo (`.env` is git-ignored).
- **Redirects:** login redirect target is whitelisted; no open redirect.
- **Payments:** card payment is a simulation; no card data is collected or stored.
- **Transport:** HTTPS is forced on Wasmer Edge.

## How to verify the fixes locally

```bash
# lint
for f in $(find . -name '*.php'); do php -l "$f"; done

# run
php -S 127.0.0.1:8000
```

Useful checks in the browser:
1. Submit a login with wrong credentials six times → the sixth attempt shows the throttling message.
2. Log in and watch the session cookie value change (rotation on login).
3. Confirm responses contain `Content-Security-Policy` and `X-Frame-Options` headers.
4. Try to log out with a plain `GET /logout.php` → rejected.
5. Confirm the product description still renders paragraphs and bullet lists, but a `<script>` tag inserted into that column would be stripped.

## Note

These measures raise the bar for a student demo but do not make the application production-ready. Items 9–15 should be addressed before handling real customer data or real payments.
