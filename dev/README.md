# Development utilities

Scripts in this folder are **manual development and test utilities only**. They are not loaded by the storefront, admin panel, or `.htaccess` rewrites.

## Contents

| Script | Purpose |
|--------|---------|
| `php/dummy.php` | Test redirect stub for login form experiments (do not use in production) |
| `php/filterTest.php` | Debug output for store filter/search query parameters and SQL |

## Usage

Run via your local web server with the repo root as docroot (e.g. under `/compstore`), for example:

- `http://localhost/compstore/dev/php/filterTest.php?search=monitor&min=1000&max=50000`
- `dummy.php` — POST email/password to observe redirect behavior (see script header)

## Production

Do not expose `dev/` on a public production docroot, or block the path in your web server configuration.
