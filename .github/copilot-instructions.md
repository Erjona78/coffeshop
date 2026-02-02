# Copilot / Agent Instructions for Lutova Caffe Shop

## Quick summary ✅
- Small PHP monolith (no framework). PHP 7.4+ / 8+ is expected (typed properties, return types).
- DB-backed site using PDO singleton: see `classes/Database.php` and `config.php` for DB constants.
- `init.php` is the bootstrap: it starts session and instantiates main models ($auth, $content, $menu, $product, $review, $blog, $contactModel).
- Templates are plain PHP files using `includes/header.php` and `includes/footer.php`.

## Architecture & important files 🔧
- Bootstrap: `init.php` (require this at top of pages to get $auth and model objects).
- Config: `config.php` (DB_HOST, DB_NAME, DB_USER, DB_PASS, SITE_URL). Update for local dev.
- DB connection: `classes/Database.php` (singleton PDO; throws on connection error).
- Models: `classes/*.php` (each model uses `Database::getInstance()` and follows simple patterns: `getAll()`, `create()`, `findByX()`).
- Auth: `classes/Auth.php` (use `$auth->isLoggedIn()`, `$auth->isAdmin()`, protect admin pages with `$auth->requireAdmin()`).
- Validation: `classes/Validator.php` (rule strings like `required|min:3|confirmed`; `confirmed` expects a `field_confirmation` key).
- Templates: `includes/header.php` and `includes/footer.php` (set `$pageTitle`, `$extraHead`, `$extraScripts` before including header).
- Admin area: `admin/*.php` (protected; admin pages use `dirname(__DIR__) . '/init.php'` to include bootstrap).
- Schema: `database.sql` contains the DB schema to import locally.

## Project-specific conventions & examples 💡
- Content storage: `site_content` rows are queried by `Content::get($pageKey, $sectionKey)` (example: `index.php` uses `$content->get('home', 'title')`).
- Validation/confirmation: registration expects `password_confirmation` (Validator's `confirmed` checks `<field>_confirmation`).
- Auth flow: `Auth::login()` sets `$_SESSION['user_id']`, `$_SESSION['username']`, `$_SESSION['role']` (role values: `admin` or `user`). Use `$auth->isAdmin()` to guard routes.
- Escaping: Templates use `htmlspecialchars()` consistently when outputting values—follow that pattern.
- Error messages and UI copy are in Albanian in many places; preserve localization where applicable.

## Development & debugging tips 🐞
- Local run: edit `config.php` to point to a local MySQL instance and import `database.sql`.
- No composer or test runner present; this is a lightweight repo—use the PHP built-in server for dev: `php -S localhost:8000 -t .` (run from repo root, ensure `config.php` points to your DB).
- Database errors currently `die()` with the error message in `Database::getInstance()`—be careful not to expose DB errors in production.
- If you need verbose errors during development, enable error display in your local php.ini or add `ini_set('display_errors', 1); error_reporting(E_ALL);` locally during debugging.

## What to watch out for ⚠️
- No DI container: models are constructed in `init.php` (when adding a new model, add instantiation there).
- There are no automated tests or CI files—be conservative with changes and test manually.
- Some code assumes associative arrays of errors and other times loops error arrays (be cautious when changing error shapes).

## Good first changes for an agent ✍️
- Add a `.github/` folder with CI or a simple checklist if you want to add tests/linters.
- Add a README with local dev steps (importing `database.sql`, updating `config.php`, running the dev server).
- Small refactors: extract repeated HTML snippets into include files, keep escaping patterns intact.

---
If any section above is unclear or you want more detail about a specific file or workflow (DB schema, admin flows, or validator rules), tell me what to expand and I’ll update this file.