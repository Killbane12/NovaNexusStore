# NovaNexus Store

Computer parts e-commerce prototype for Sri Lanka — **PHP**, **HTML**, **CSS** (compiled from SCSS), and **JavaScript** only. No Node.js build step.

## Quick start

1. Import the database: `mysql -u root -p novanexus < db/novanexus.sql`
2. Set DB credentials in [php/config.php](php/config.php) (shared by storefront and admin).
3. Serve this folder as your web docroot (often as `/compstore` — see [index.php](index.php)).
4. Open `http://localhost/compstore/` (adjust host/path to match your setup).

Full setup, SCSS compilation, and entry points: **[docs/DEVELOPMENT.md](docs/DEVELOPMENT.md)**

## What runs in production vs stubs

See **[docs/PROJECT-MAP.md](docs/PROJECT-MAP.md)** for:

- Active storefront and admin paths
- Incomplete stubs (`profile.php`, checkout, register, missing `cart.php`)
- Dev/test utilities under `dev/` (not part of the live site)

## Documentation

| Doc | Purpose |
|-----|---------|
| [docs/DEVELOPMENT.md](docs/DEVELOPMENT.md) | Local dev, Sass, PHP layout |
| [docs/PROJECT-MAP.md](docs/PROJECT-MAP.md) | Canonical file inventory |
| [docs/TECHNICAL-AUDIT.md](docs/TECHNICAL-AUDIT.md) | Security, debt, remediation priorities |

## Backend model

There is **no REST API**. PHP scripts handle forms, sessions, and MySQL; one JSON endpoint serves order history (`orders/OrderHistoryconnection.php`).

## License

See [LICENSE.txt](LICENSE.txt).
