# NovaNexus Store — Technical Audit Report

**Project:** NovaNexusStore  
**Audit date:** May 31, 2026  
**Last updated:** May 31, 2026 (`codebase_cleanup` hygiene pass)  
**Scope:** Full workspace (~250 files)  
**Stack:** PHP, HTML, CSS (SCSS source), JavaScript only  

---

## Executive summary

NovaNexus Store is a **classic server-rendered PHP + MySQL** computer-parts e-commerce prototype. The stack is **PHP, HTML, CSS, and JavaScript only** — no Node.js runtime or build step in the repository.

**May 2026 cleanup:** Node/npm/Webpack removed; SCSS via Dart Sass ([DEVELOPMENT.md](./DEVELOPMENT.md)). **Repo hygiene** on branch `codebase_cleanup`: demo cart removed, dev scripts under `dev/php/`, shared [php/config.php](../php/config.php), [README.md](../README.md) + [PROJECT-MAP.md](./PROJECT-MAP.md), portable `orders/` includes.

**Verdict:** Suitable as a learning prototype or catalog demo. **Not production-ready** without major security and commerce-path work (auth, admin protection, cart/checkout, schema consistency).


| Area                 | Grade       | Notes                                                           |
| -------------------- | ----------- | --------------------------------------------------------------- |
| Architecture         | D+          | Monolith without boundaries; deploy path locked to `/compstore` |
| Feature completeness | D           | Browse partially works; buy/register/checkout incomplete        |
| Code quality         | D+          | Some prepared statements; heavy duplication and dead code       |
| Security             | F           | Plaintext passwords, open admin, SQLi, no CSRF                  |
| Performance          | C-          | OK for demo traffic; no pagination or caching                   |
| Operability          | C-          | README, PROJECT-MAP, DEVELOPMENT.md; `php/config.php`; no tests/CI yet |
| Toolchain            | **Aligned** | Node removed; SCSS → CSS via Dart Sass (see DEVELOPMENT.md)     |


---

## Node.js / Webpack — historical note (removed)

### Status: removed from codebase

The following files were **deleted** on May 31, 2026. They were never used by the PHP storefront at runtime; they came from an HTML5 Boilerplate / Webpack starter template.

**Local cleanup:** If you still have a `node_modules/` folder on disk from an old clone, delete it manually — it is not part of the repo.

### Current styling workflow


| Layer                  | Location                            |
| ---------------------- | ----------------------------------- |
| SCSS source            | `scss/*.scss`                       |
| CSS served to browsers | `css/*.css` (+ optional `.css.map`) |
| Authoring docs         | [DEVELOPMENT.md](./DEVELOPMENT.md)  |


Pages link only to compiled CSS, for example:

```html
<link href="/compstore/css/main.css" rel="stylesheet">
```

Compile with **Dart Sass** after SCSS edits; commit updated `css/` files. Full commands are in [DEVELOPMENT.md](./DEVELOPMENT.md).

### Client ↔ server communication (not a separate “API”)

There is **no REST/JSON API layer** (no `/api/v1/...`). Interaction is:


| Pattern              | Examples                                                                     |
| -------------------- | ---------------------------------------------------------------------------- |
| Full page navigation | `login.html` → POST → `php/login.php` → redirect                             |
| GET side effects     | `php/addToCart.php?add_to_cart=…`                                            |
| Server-rendered HTML | `store.php` calls `generateFilteredProducts()` and echoes product markup     |
| One JSON endpoint    | `orders/OrderHistoryconnection.php` returns JSON for `OrderHistoryscript.js` |


**PHP is the server-side backend** (sessions, MySQL, auth, cart writes). There is no separate API server.

---

## 1. System architecture and foundation

### 1.1 Overall architecture and tech stack


| Layer        | Technology                                                                                       |
| ------------ | ------------------------------------------------------------------------------------------------ |
| Runtime      | PHP 8.x (implied by SQL dump), Apache + `.htaccess` rewrites                                     |
| Data         | MySQL/MariaDB (`db/novanexus.sql`)                                                               |
| Storefront   | Server-rendered PHP (`index.php`, `store.php`, `details.php`) + includes (`template/header.php`) |
| Admin        | Separate PHP scripts under `NovaNexus-Admin/`                                                    |
| Client       | jQuery 3.7.1, hand-written JS (`js/app.js`, `js/storeTest.js`), **compiled CSS from SCSS**       |
| Styles build | **Dart Sass** (CLI) — `scss/` → `css/`; see [DEVELOPMENT.md](./DEVELOPMENT.md)                   |


There is **no PHP framework** (Laravel/Symfony), **no Composer**, and **no REST API**.

### 1.2 How core components interact

```mermaid
flowchart TB
  Browser --> Apache
  Apache --> PHPPages[index.php / store.php / details.php]
  PHPPages --> DB[(MySQL novanexus)]
  PHPPages --> Header[template/header.php]
  PHPPages --> Functions[php/functions.php]
  details.php --> AddCart[php/addToCart.php]
  AdminBrowser --> AdminPHP[NovaNexus-Admin/*.php]
  AdminPHP --> DB
  OrdersUI[orders/index.php] --> OrderJSON[OrderHistoryconnection.php]
  OrderJSON --> DB
```



- **Catalog:** `php/functions.php` queries `Product` / `Category` and echoes HTML.
- **Sessions:** `session_start()` per page; `$_SESSION['customer_id']` drives login UI.
- **Cart:** GET requests to `php/addToCart.php` mutate `Cart` / `Cart_Item`.
- **Admin:** Direct script-per-action (`delete_product.php`, `update_product.php`, etc.).

### 1.3 Architectural anti-patterns and structural flaws


| Severity     | Issue                               | File(s)                                                                                                                                             | Why                                     | Recommendation                                       |
| ------------ | ----------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------- | ---------------------------------------------------- |
| **Critical** | Hard-coded deploy path `/compstore` | `index.php`, `store.php`, `template/header.php`, `php/login.php`                                                                                    | Breaks on any other host/path           | Single `BASE_URL` from env; helper for all links     |
| **Major**    | Duplicated DB bootstrap (remaining) | `php/login.php`, `php/fetch_customer_cart_item_count.php`, `orders/OrderHistoryconnection.php`                                                        | Credential drift                        | Use [php/config.php](../php/config.php) everywhere   |
| **Major**    | No front controller / router        | Entire repo                                                                                                                                         | Inconsistent auth and includes          | `public/index.php` + router or framework             |
| **Major**    | Side-effect includes                | `details.php` requires `php/addToCart.php`                                                                                                          | Cart logic on every product page load   | Split service from view; invoke only on cart actions |
| **Major**    | Two admin auth/data models          | `admin_login.php` → `log_in`; `insert_admin.php` → `admin`                                                                                          | Login and CRUD may use different tables | One `admin` table; migrate and drop `log_in`         |
| **Minor**    | `other/` archives (gitignored)      | `other/`                                                                                                                                            | Local bloat if present                  | Do not commit; delete locally                        |


---

## 2. Implementation status

### 2.1 Fully implemented (with local DB)


| Feature                                                   | Evidence                                                         |
| --------------------------------------------------------- | ---------------------------------------------------------------- |
| Home + hardcoded carousel                                 | `index.php`, `js/app.js`                                         |
| Product listing + search/filter (GET)                     | `store.php`, `generateFilteredProducts()` in `php/functions.php` |
| Product detail page                                       | `details.php` (prepared statement for product)                   |
| Featured products on home                                 | `fetchFeaturedProducts()`                                        |
| Admin product/category/stock CRUD (if DB matches scripts) | `NovaNexus-Admin/admin_panel.php` + update/delete scripts        |
| Customer login (happy path only)                          | `login.html` → `php/login.php`                                   |
| Add to cart (DB write)                                    | `php/addToCart.php` when session valid                           |


### 2.2 Partial, stubbed, or abandoned


| Feature                    | State                                        | File(s)                                                             |
| -------------------------- | -------------------------------------------- | ------------------------------------------------------------------- |
| User registration          | HTML only, no PHP handler                    | `register/register.html`                                            |
| Checkout / payments        | Static form, no backend                      | `checkout-form.html`                                                |
| Store cart (real)          | Redirects to missing `cart.php`              | `php/addToCart.php`                                                 |
| Cart UI                    | Demo removed; server cart page still missing | `cart.html`, `js/cart.js` removed; `cart.php` still missing         |
| Wishlist                   | Table in DB; no page; header `#`             | `php/addToCart.php`, `template/header.php`                          |
| Profile                    | Static mock, wrong paths                     | `profile.php`                                                       |
| Store sidebar filters (JS) | Incomplete                                   | `js/storeTest.js`                                                   |
| Order history              | Broken session + SQL + field names           | `orders/OrderHistoryconnection.php`, `orders/OrderHistoryscript.js` |
| Admin login vs CRUD        | Different tables/columns                     | `NovaNexus-Admin/admin_login.php` vs `insert_admin.php`             |
| Storefront carousel        | Hardcoded slides; admin has `carousel` table | `index.php` vs `NovaNexus-Admin/update_carousel.php`                |
| Dev login redirect stub    | Leaks password in URL if misused             | `dev/php/dummy.php` (relocated from `php/`)                         |
| Dev filter debugger        | Exposed test output if URL reachable         | `dev/php/filterTest.php` (relocated from `php/`)                    |


### 2.3 Missing for standard e-commerce

- Order placement from storefront (cart → checkout → `orders`)
- Payment gateway
- Customer `password_hash` + `password_verify`
- CSRF, rate limiting, security headers
- Transactional email
- Inventory decrement on purchase
- Tests, CI, `README`, `.env` configuration
- REST API (intentionally absent; OK if PHP forms remain)
- Centralized logging/monitoring

---

## 3. Code quality and best practices

### 3.1 DRY / SOLID violations


| Severity  | Issue                                       | File(s)                                         | Why           | Fix                                    |
| --------- | ------------------------------------------- | ----------------------------------------------- | ------------- | -------------------------------------- |
| **Major** | God file: fetch, filter, HTML               | `php/functions.php`                             | SRP violation | Split repository, view, filter service |
| **Major** | HTML via string concat, inconsistent escape | `php/functions.php` `generateProductItemHTML()` | XSS risk      | Template layer; escape all fields      |
| **Major** | Copy-paste DB connection                    | Multiple `php/*.php`                            | DRY           | Shared bootstrap                       |
| **Minor** | Large commented dead JS                     | `js/app.js`, `js/details.js`                    | Noise         | Remove or rely on git history          |


### 3.2 Naming and organization


| Severity  | Issue                                      | File(s)                            | Why                          | Fix                          |
| --------- | ------------------------------------------ | ---------------------------------- | ---------------------------- | ---------------------------- |
| **Major** | Table name casing (`Product` vs `product`) | `php/functions.php`, admin scripts | Linux MySQL case sensitivity | Standardize lowercase in SQL |
| ~~**Major**~~ | ~~Typos in filenames~~                 | `insert_featured.php`              | **Fixed** (May 2026)         | —                            |
| **Minor** | Mixed HTML/PHP/JS in one file              | Most admin scripts                 | Hard to review               | Separate views               |
| **Minor** | `other/` with `.rar` archives              | `other/`                           | Bloat                        | Remove from repo             |


### 3.3 Dead code and complexity


| Severity  | Issue                                   | File(s)                   | Why                          | Fix                 |
| --------- | --------------------------------------- | ------------------------- | ---------------------------- | ------------------- |
| **Major** | `js/cart.js` not used by real store     | `js/cart.js`, `cart.html` | Misleading cart              | Delete or integrate |
| **Major** | `sleep(5)` on login                     | `php/login.php`           | Blocks request; DoS-friendly | Remove              |
| **Minor** | `filterStoreProducts()` never navigates | `js/storeTest.js`         | Dead client path             | Finish or remove    |


---

## 4. Logic and security issues

### 4.1 Authentication and session


| Severity     | Issue                                    | File(s)                                                | Why                                          | Fix                                       |
| ------------ | ---------------------------------------- | ------------------------------------------------------ | -------------------------------------------- | ----------------------------------------- |
| **Critical** | Plaintext password compare               | `php/login.php`                                        | No `password_verify`; sample passwords in DB | Hash on register; verify on login         |
| **Critical** | Credentials in URL (dev script)          | `dev/php/dummy.php`                                    | Query string logging / Referer leak          | Do not deploy `dev/`; do not use in prod  |
| **Critical** | Admin panel no auth gate                 | `NovaNexus-Admin/admin_panel.php`                      | Open admin UI and delete URLs                | Session check on every admin script       |
| **Critical** | State-changing GET                       | `php/addToCart.php`, `NovaNexus-Admin/delete_*.php`    | CSRF / prefetch                              | POST + CSRF token                         |
| **Major**    | Broken logged-in check                   | `template/header.php` L3: `== !''`                     | Logic bug                                    | `!== '' && isset(...)`                    |
| **Major**    | Session key mismatch                     | `orders/OrderHistoryconnection.php` vs `php/login.php` | Order history auth broken                    | Align on `customer_id` / `customer_email` |
| **Major**    | Admin `log_in` vs `admin` table          | `admin_login.php`, `db/novanexus.sql`                  | Fresh DB may not login                       | Single schema                             |
| **Major**    | Passwords shown in admin grid            | `NovaNexus-Admin/admin_panel.php`                      | Compliance / insider risk                    | Never display; hash only                  |
| **Major**    | Admin customer password update plaintext | `NovaNexus-Admin/customer_update.php`                  | Misnamed column stores raw password          | `password_hash()`                         |
| **Minor**    | Logout echoes before `header()`          | `php/logout.php`                                       | Headers already sent                         | Redirect only                             |
| **Minor**    | No `session_regenerate_id` on login      | `php/login.php`                                        | Session fixation                             | Regenerate after auth                     |


### 4.2 Injection and XSS


| Severity     | Issue                   | File(s)                              | Why                                  | Fix                        |
| ------------ | ----------------------- | ------------------------------------ | ------------------------------------ | -------------------------- |
| **Critical** | SQL injection           | `NovaNexus-Admin/insert_record.php`  | Concatenated POST into SQL           | Prepared statements        |
| **Critical** | SQL injection           | `orders/OrderHistoryconnection.php`  | Interpolated `$username`, `$user_id` | Prepared statements        |
| **Major**    | Reflected XSS in search | `template/header.php`                | Unescaped `$searchParam`             | `htmlspecialchars`         |
| **Major**    | XSS in product tags     | `details.php`                        | Unescaped `$keyword` in HTML         | Escape output              |
| **Major**    | JSON in HTML attribute  | `NovaNexus-Admin/filter_results.php` | Attribute breakout                   | Use `data-product-id` only |


### 4.3 Other logic bugs


| Severity  | Issue                                | File(s)                       | Why                               | Fix                        |
| --------- | ------------------------------------ | ----------------------------- | --------------------------------- | -------------------------- |
| **Major** | Redirect to missing `cart.php`       | `php/addToCart.php`           | 404 after add                     | Implement server cart page |
| **Major** | Order history SQL wrong              | `OrderHistoryconnection.php`  | `order_item` has no `customer_id` | Join via `orders`          |
| **Major** | `Payment_status` vs `payment_status` | `OrderHistoryscript.js` vs DB | Empty UI column                   | Match DB names             |
| **Major** | Wrong INSERT bind columns            | `insert_order_item.php`       | Data corruption                   | Fix prepared statement     |
| **Major** | Invalid SQL `DISTINCT` twice         | `insert_order_item.php` L15   | Query fails                       | Valid `SELECT DISTINCT`    |
| **Minor** | 404 redirect to `404.php`            | `details.php`                 | File is `404.html`                | Fix target                 |
| **Minor** | Wrong `isset` / `||` on phone        | `php/login.php`               | Always sets phone                 | Use `&&`                   |


### 4.4 Error handling and hygiene


| Severity  | Issue                          | File(s)                 | Why                  | Fix                   |
| --------- | ------------------------------ | ----------------------- | -------------------- | --------------------- |
| **Major** | `die()` with connection errors | `php/db_connection.php` | Info leak            | Log + generic message |
| **Major** | DB credentials in source       | All connection files    | Repo leak risk       | `.env` + `getenv()`   |
| **Major** | Sample weak passwords in dump  | `db/novanexus.sql`      | Trivial compromise   | Hashed seeds only     |
| **Major** | No CSRF                        | All forms               | Forged requests      | Session tokens        |
| **Minor** | `display_errors` in admin      | `update_admin.php`      | Stack traces in prod | Env-based reporting   |


---

## 5. Performance and scalability


| Severity  | Issue                             | File(s)                          | Why                      | Fix                         |
| --------- | --------------------------------- | -------------------------------- | ------------------------ | --------------------------- |
| **Major** | Full catalog HTML per request     | `store.php`, `php/functions.php` | No pagination            | LIMIT/OFFSET or lazy load   |
| **Major** | Order history poll every 5s       | `orders/OrderHistoryscript.js`   | Wasted load              | Fetch on load / user action |
| **Minor** | `LIKE '%term%'` search            | `php/functions.php`              | Full table scan at scale | FULLTEXT or search service  |
| **Minor** | No cache headers on static assets | `css/`, `img/`                   | Repeat bandwidth         | Cache-Control, versioning   |
| **Minor** | `sleep(5)` on login               | `php/login.php`                  | Throughput               | Remove                      |


**Scaling ceiling:** Single Apache + MySQL, PHP sessions, no queue, no read replicas.

---

## 6. Unknown unknowns and technical debt


| Severity     | Issue                                    | File(s)                                              | Why                          | Fix                                            |
| ------------ | ---------------------------------------- | ---------------------------------------------------- | ---------------------------- | ---------------------------------------------- |
| **Critical** | Schema drift vs code                     | SQL dump vs `carousel`, `log_in`, admin column names | Fresh import may break admin | Migrations / single source of truth            |
| **Major**    | No root README / deploy doc              | —                                                    | Onboarding partial           | Add `README.md`; optional `docs/DEPLOYMENT.md` |
| **Major**    | Debug alerts on contact page             | `contact.php`                                        | Bad UX                       | Remove                                         |
| ~~**Major**~~ | ~~Windows-only includes in orders~~      | `orders/index.php`                                   | **Fixed** — `__DIR__` includes (May 2026)    | —                                              |
| **Major**    | Duplicate `.htaccess` rules              | `.htaccess`                                          | Maintenance                  | Consolidate                                    |
| **Minor**    | No Composer / autoload / static analysis | —                                                    | Quality decay                | Optional Composer for dev tools only           |


---

## Priority remediation roadmap

### Immediate (before any public deploy)

1. Fix customer auth with `password_verify` and hashed passwords (`dev/php/dummy.php` is dev-only; block `dev/` in production).
2. Protect every `NovaNexus-Admin/*.php` with session check; block unauthenticated deletes.
3. Replace `insert_record.php` and `OrderHistoryconnection.php` with prepared statements.
4. Fix `template/header.php` session check; escape all echoed user input.
5. Unify admin tables (`admin` vs `log_in`) with `db/novanexus.sql`.

### Short term (MVP commerce)

1. Implement `cart.php`, checkout handler, order transaction.
2. Add `register.php` with validation and hashed passwords.
3. ~~Central `config.php`~~ **Done** for storefront + admin conn; add `.env.example` and reduce hardcoded `/compstore`.
4. CSRF on POST; cart/wishlist/delete via POST only.

### Stack alignment — completed May 2026

- ~~Remove npm/Webpack files~~ **Done**
- ~~Document Dart Sass workflow~~ **Done** — [DEVELOPMENT.md](./DEVELOPMENT.md)
- ~~Add README + project map~~ **Done** — [README.md](../README.md), [PROJECT-MAP.md](./PROJECT-MAP.md)
- ~~Remove demo cart~~ **Done** — `cart.html`, `js/cart.js` deleted
- ~~Relocate dev PHP scripts~~ **Done** — `dev/php/dummy.php`, `dev/php/filterTest.php`
- ~~Shared DB config (partial)~~ **Done** — [php/config.php](../php/config.php) for `db_connection.php` + `conn.php`

### Repo hygiene (`codebase_cleanup`) — completed May 2026

**Done:** portable `orders/index.php` includes; rename `insert_featurd.php` → `insert_featured.php`.

**Explicitly not changed:** `.htaccess`; `contact.php` test `alert()`; JS comment blocks in `app.js` / `details.js`; `php/fetch_customer_cart_item_count.php`; `img/slide1 - Copy.jpg`.

### Medium term

1. Framework or routing + templating + repository layer.
2. Pagination, caching, logging.
3. PHPUnit + CI.
4. Implement `cart.php` / checkout (demo cart removed).

---

## Appendix A — Active runtime file map


| Role             | Paths                                                                                   |
| ---------------- | --------------------------------------------------------------------------------------- |
| Storefront pages | `index.php`, `store.php`, `details.php`, `contact.php`, `About.php`, `login.html`, …    |
| Shared UI        | `template/header.php`, `template/footer.html`                                           |
| Server logic     | `php/*.php` (excludes relocated dev scripts)                                            |
| Shared DB config | `php/config.php`                                                                        |
| Admin            | `NovaNexus-Admin/*.php`                                                                 |
| Orders UI        | `orders/index.php`, `orders/OrderHistoryscript.js`, `orders/OrderHistoryconnection.php` |
| Dev utilities    | `dev/php/dummy.php`, `dev/php/filterTest.php` — see `dev/README.md`                     |
| Styles (served)  | `css/*.css`                                                                             |
| Styles (source)  | `scss/*.scss` (compile via Dart Sass — see DEVELOPMENT.md)                              |
| Scripts (served) | `js/app.js`, `js/storeTest.js`, `js/details.js`, `js/jquery-3.7.1.min.js`               |
| Data             | `db/novanexus.sql`                                                                      |
| Developer docs   | `README.md`, `docs/DEVELOPMENT.md`, `docs/PROJECT-MAP.md`, `docs/TECHNICAL-AUDIT.md`    |
| **Removed**      | `cart.html`, `js/cart.js`, `php/dummy.php`, `php/filterTest.php` (moved to `dev/php/`)  |


## Appendix B — “Backend” vs “API” glossary for this repo


| Term         | In this project                                                                                 |
| ------------ | ----------------------------------------------------------------------------------------------- |
| **Backend**  | Yes — PHP scripts on the server talking to MySQL (login, cart, admin CRUD, JSON order history). |
| **REST API** | No — no versioned JSON API or API gateway.                                                      |
| **Frontend** | HTML + CSS + JS in the browser; pages mostly full reload, not SPA.                              |
| **AJAX**     | Minimal — `OrderHistoryscript.js` GETs `OrderHistoryconnection.php` only.                       |


---

## Appendix C — Changelog (audit document)


| Date       | Change                                                                                            |
| ---------- | ------------------------------------------------------------------------------------------------- |
| 2026-05-31 | Initial technical audit                                                                           |
| 2026-05-31 | Removed Node/npm/Webpack from repo; added `docs/DEVELOPMENT.md`; updated audit to reflect removal |
| 2026-05-31 | `codebase_cleanup`: demo cart removed; dev scripts under `dev/php/`; README, PROJECT-MAP, `php/config.php`; orders includes; `insert_featured` rename |


*End of audit.*