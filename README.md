# Library System (Laravel) - ITM 112 Finals

Lightweight library borrowing system built with Laravel + Breeze, hardened for a Red/Blue Team exercise.

## Features
- Roles: **Admin** (librarian) and **Standard User** (registration + login)
- Books catalog: admin manages (CRUD + cover upload); everyone can search/filter
- Borrowings: users create/edit/cancel **their own** pending requests; admin manages all
- Attack surfaces: search/filter bars (books, borrowings), cover image upload

## Security controls (Blue Team)
| Control | Implementation |
|---|---|
| Strong passwords | `Password::defaults` (min 12, mixed case, numbers, symbols, breach check in production) |
| RBAC | `Gate admin`, `can:admin` middleware, `BookPolicy`, `BorrowingPolicy` |
| IDOR / ownership | `Gate::authorize` + policy ownership checks, `user_id` from session |
| Mass assignment | `role`, `user_id`, `status`, `cover_path` not in `$fillable` |
| SQLi | Eloquent bindings, validated input, LIKE wildcard escaping |
| XSS | Blade `{{ }}` escaping + CSP header |
| CSRF | `@csrf` on all state-changing forms (419 if missing) |
| Login rate limit | Breeze `LoginRequest` (5 attempts) + `throttle` on register/create routes |
| File upload | `mimes` + `mimetypes` + size + dimensions, private disk, random filename, served via controller with `nosniff` |
| Config | `APP_DEBUG=false` (see `ENV-HARDENED.txt`), secure/HttpOnly/SameSite cookies |
| Logging | `storage/logs/security-*.log` (failed logins, suspicious input, access denied) |

## Local setup (Laravel Herd)
```bash
composer install
npm install && npm run build
cp .env.example .env && php artisan key:generate
php artisan migrate:fresh --seed
herd secure
php artisan test
```
Open https://library.test

## Seeded test accounts (staging only)
| Role | Email | Password |
|---|---|---|
| Admin | admin@library.test | Staging#Pass2026! |
| User | user1@library.test | Staging#Pass2026! |
| User | user2@library.test | Staging#Pass2026! |

## Team
- Vinz Subingsubing - database, models, seeder
- Oliver Rey Matiga - access control (policies, gates, password rules)
- Farah Gwyneth Juntilla - controllers and routes
- Mary Cris Pepito - views
- Nino Angelo Cuizon - security middleware, logging, tests, docs

## Scope / testing window
Staging URL: _TBA_ · Testing window: _TBA_ · Test only the assigned target. No DoS, no data deletion, no account lockouts.
