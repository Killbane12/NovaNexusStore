# NovaNexus Store — Project map

Where files live and what role they play. Use this to avoid editing demo or dev-only paths by mistake.

## Active storefront

| Path | Role |
|------|------|
| `index.php` | Home (carousel, featured products) |
| `store.php` | Catalog, search, filters |
| `details.php` | Product detail + add to cart links |
| `contact.php`, `About.php` | Static-style pages |
| `login.html` | Customer login form → `php/login.php` |
| `template/header.php`, `template/footer.html` | Shared chrome |
| `php/db_connection.php` | DB connection (requires `php/config.php`) |
| `php/config.php` | Shared DB credentials |
| `php/functions.php` | Categories, products, filters, HTML helpers |
| `php/login.php`, `php/logout.php` | Session auth |
| `php/addToCart.php` | Cart/wishlist writes (redirects to missing `cart.php` today) |

## Active admin

| Path | Role |
|------|------|
| `NovaNexus-Admin/admin_panel.php` | Admin dashboard |
| `NovaNexus-Admin/admin_login.php` | Admin login |
| `NovaNexus-Admin/conn.php` | Admin DB connection (uses `php/config.php`) |
| `NovaNexus-Admin/*.php` | CRUD scripts (products, categories, stock, orders, etc.) |

## Orders module

| Path | Role |
|------|------|
| `orders/index.php` | Order history UI |
| `orders/OrderHistoryconnection.php` | JSON data for orders table |
| `orders/OrderHistoryscript.js` | Client table + search |

## Styles and scripts

| Path | Role |
|------|------|
| `scss/` | SCSS source (edit here) |
| `css/` | Compiled CSS (served by pages) |
| `js/app.js` | Home carousel, header dropdown |
| `js/storeTest.js` | Store sidebar (partial) |
| `js/details.js` | Product page |
| `js/jquery-3.7.1.min.js` | Vendored jQuery |

Compile SCSS: see [DEVELOPMENT.md](./DEVELOPMENT.md).

## Dev / test utilities (not storefront)

| Path | Role |
|------|------|
| `dev/README.md` | How to use dev scripts safely |
| `dev/php/dummy.php` | Login redirect test stub |
| `dev/php/filterTest.php` | Filter/search SQL debugger |

Do not deploy `dev/` to a public production docroot without access controls.

## Stubs and incomplete features

| Path | Status |
|------|--------|
| `profile.php` | UI mock; not wired to session/DB |
| `checkout-form.html` | Static form only |
| `register/register.html` | No `register.php` handler |
| `cart.php`, `wishlist.php` | **Missing** — linked from header/addToCart |
| `cart.html`, `js/cart.js` | **Removed** (was standalone demo) |

## Data

| Path | Role |
|------|------|
| `db/novanexus.sql` | Schema + seed data |

## Docs

| Path | Role |
|------|------|
| `README.md` | Project entry point |
| `docs/DEVELOPMENT.md` | Dev workflow |
| `docs/TECHNICAL-AUDIT.md` | Audit and technical debt |

## Intentionally unchanged in hygiene cleanup

- `.htaccess` — rewrite rules untouched
- `contact.php` — login test `alert()` kept for author testing
- `php/fetch_customer_cart_item_count.php` — no edits in cleanup pass
- `img/slide1 - Copy.jpg` — retained
