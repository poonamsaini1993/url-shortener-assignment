# URL Shortener (Laravel 12)

Backend assignment implementation for a role-based URL shortener.

---

## Stack

* PHP 8.2+ (tested with 8.3 on Windows)
* Laravel 12
* SQLite (default) or MySQL
* Laravel Breeze (auth UI)
* Spatie Laravel Permission (roles)

---

## Roles

* `SuperAdmin`
* `Admin`
* `Member`
* `Sales`
* `Manager`

---

## Core Rules Implemented

* `Admin` and `Member` cannot create short URLs.
* `SuperAdmin` cannot create short URLs.
* `SuperAdmin` cannot view short URL listings (no global access).
* `Admin` can only view URLs created by users **outside their own company**.
* `Member` can only view URLs **not created by themselves**.
* `Sales` and `Manager` can create short URLs.
* Short URL redirects are protected by `auth` (not publicly resolvable).
* Guest users are redirected to login when accessing `/r/{code}`.
* Authenticated users can resolve and redirect short URLs.
* Unauthorized access (if any) returns `403`.

---

## Additional Role Behavior

* `Sales`: Can create and primarily view their own URLs.
* `Manager`: Can create and view company-level URLs.

---

## Invitations & Access Control

* Invitations are stored in the `invitations` table with inviter and company reference.
* `SuperAdmin` cannot invite `Admin`.
* `Admin` cannot invite `Admin` or `Member`.
* `Admin` invitations are restricted to their own company (auto-assigned).
* `Member` cannot access invitation routes (`/invite`) — returns `403`.

---

## Features

* URL list filters:

  * `/urls?filter=today`
  * `/urls?filter=last_week`
  * `/urls?filter=last_month`
* CSV export available at `/urls/export`
* SuperAdmin dashboard report download at `/dashboard/report`
* Multi-company support for access rule validation

---

## Local Setup

1. Clone repository
2. Install dependencies:

   * `composer install`
   * `npm install`
3. Create env:

   * `cp .env.example .env`
4. Generate app key:

   * `php artisan key:generate`
5. Configure DB in `.env` (`sqlite` or `mysql`)
6. Run migrations + seeders:

   * `php artisan migrate --seed`
7. Run app:

   * `composer run dev`

---

## Windows (Laragon) Note

If `php` is not in PATH, use full path:

* `& "E:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe" artisan migrate --seed`
* `& "E:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe" artisan test`

---

## Test User Credentials

### SuperAdmin

* Email: `superadmin@yopmail.com`
* Password: `superadmin@123`

### Invited Users (Admin, Member, Sales, Manager)

* Default Password: `123456`
* Users can change password after login

---

## Run Tests

* `php artisan test`

Feature tests:

* `tests/Feature/ShortUrlAccessTest.php`

---

## Quick Demo Flow (for reviewers)

### 1. SuperAdmin Setup

* Login as SuperAdmin
* Create at least **two companies** (e.g., Company A and Company B)

---

### 2. Invite Users

* Invite users from `/invite`
* Role constraints:

  * SuperAdmin cannot invite `Admin`
  * Admin cannot invite `Admin` or `Member`
* Admin-created users are automatically assigned to their company

---

### 3. Sales / Manager Flow

* Login as `Sales` or `Manager`
* Create short URLs from `/urls`

---

### 4. Admin (Company A) Test

* Login as Admin (Company A)
* Go to `/urls`
* Should see **only URLs from other companies (e.g., Company B)**
* Try filters:

  * `/urls?filter=today`
  * `/urls?filter=last_week`
  * `/urls?filter=last_month`
* Export CSV

---

### 5. Member (Company A) Test

* Login as Member
* Should **not see URLs created by themselves**
* Should see URLs created by other users (e.g., Sales)

> Note: Member cannot create URLs via UI. Self-created URL visibility rule exists for completeness/testing.

---

### 6. Sales Test

* Login as Sales
* Can create URLs
* Can view their own URLs

---

### 7. Short URL Access

* Open `/r/{code}`:

  * Logged-in user → redirect works
  * Guest user → redirected to login

---

### 8. SuperAdmin Restrictions

* Login as SuperAdmin
* Visit `/urls` → no data (no global listing access)
* Download report from dashboard (`/dashboard/report`)

---

### 9. Invite Access Edge Cases

* Admin:

  * Can invite only allowed roles
  * Company is auto-assigned
* Member:

  * Accessing `/invite` → `403`

---

## Submission Checklist

* [ ] `composer install` completed
* [ ] `.env` configured (`sqlite` or `mysql`)
* [ ] `php artisan key:generate` executed
* [ ] `php artisan migrate --seed` executed
* [ ] `php artisan test` passes
* [ ] Public GitHub repository link shared
* [ ] AI usage disclosed

---

## Notes

* UI is intentionally minimal and functional as per assignment scope.
* Multi-company setup is required to properly test access rules.
* Some edge cases (e.g., Member self-created URLs) are included for rule completeness.

---

## AI Usage

* Used Cursor to review, verify, and refine Laravel role/authorization logic.
* Used AI assistance for validation and testing workflow checks while preserving original implementation reasoning.
