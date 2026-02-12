# Ocean Skies PLF — Yacht Crew Payroll API

A small Laravel 12 API that manages yacht crew members and runs monthly payroll calculations. Built with a focus on code quality, domain modeling, and business logic.

## Tech Stack

- **Laravel 12** (API only)
- **SQLite** database
- **Laravel Sanctum** for token-based authentication
- **Pest** for testing
- **Postman** for API testing

## Getting Started

### Prerequisites

- PHP 8.2+
- Composer

### Installation

```bash
larvel new ocean-skies-plf
cd ocean-skies-plf
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
```

### Generating an API Token

The seeder creates a test user (`test@example.com`). To generate a Sanctum token, use Tinker:

```bash
php artisan tinker
```

```php
$user = \App\Models\User::where('email', 'test@example.com')->first();
$token = $user->createToken('api-token')->plainTextToken;
echo $token;
```

Use the token in API requests via the `Authorization` header:

```
Authorization: Bearer <your-token>
```

### Running Tests

```bash
php artisan test
```

## API Endpoints

All endpoints require authentication via `Authorization: Bearer <token>`.

### Crew

| Method | URI | Description |
|--------|-----|-------------|
| `GET` | `/api/crew` | List all active crew members |
| `POST` | `/api/crew` | Create a new crew member |

**POST /api/crew** — request body:

```json
{
    "name": "James Walker",
    "role": "Captain",
    "monthly_salary": 12000.00,
    "tax_rate": 30.00
}
```

### Payroll

| Method | URI | Description |
|--------|-----|-------------|
| `POST` | `/api/payroll/run` | Run payroll for a given month |
| `GET` | `/api/payroll/{month}` | Retrieve payroll entries for a specific month |

**POST /api/payroll/run** — request body:

```json
{
    "month": "2025-06"
}
```

## Payroll Rules

- **Gross pay** = crew member's monthly salary
- **Tax amount** = gross pay × (tax_rate / 100)
- **Net pay** = gross pay − tax amount

### Constraints

- Payroll cannot be run twice for the same crew member and month (enforced at both application and database level via unique constraint)
- Tax rate must be between 0 and 100
- Month must be a valid `YYYY-MM` format

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── CrewMemberController.php
│   │   └── PayrollController.php
│   ├── Requests/
│   │   ├── StoreCrewMemberRequest.php
│   │   └── RunPayrollRequest.php
│   └── Resources/
│       ├── CrewMemberResource.php
│       └── PayrollEntryResource.php
├── Models/
│   ├── CrewMember.php
│   ├── PayrollEntry.php
│   └── User.php
└── Services/
    └── PayrollService.php
tests/
├── Feature/
│   └── PayrollTest.php
└── Unit/
    └── PayrollServiceTest.php
```

## Assumptions & Shortcuts

- **Single user role** — no role-based access control; any authenticated user can access all endpoints. In production, you'd add policies/gates for admin vs. crew roles.
- **Payroll runs for all active crew** — the `POST /api/payroll/run` endpoint processes every active crew member for the given month. A partial re-run is not supported; if any crew member already has an entry for that month, the entire run fails.
- **Soft deletes on crew members** — deleted crew members are excluded from the `GET /api/crew` listing and future payroll runs, but their historical payroll entries are preserved.
- **No currency handling** — all monetary values are stored as decimals. A production system would use a currency/money library.
- **SQLite** — used for simplicity. Production would use MySQL/PostgreSQL.

## What I Would Improve in Production

- **Role-based access control** — admin users run payroll
- **Conditionally ommit data** — e.g salary information not included on all crew list calls based on permissions
- **Filtering** — allow filtering for crew and payroll listings for larger datasets
- **Payroll approval workflow** — draft → review → approved → paid status transitions
- **Currency & locale support** — proper money value objects, multi-currency for international crews
- **Payroll history & audit log** — track who ran payroll, when, and any amendments
- **Bonus/deduction line items** — overtime, allowances, deductions beyond flat tax
- **Tax jurisdiction logic** — real tax calculations based on residency, flag state, etc.
- **PDF payslip generation** — generate and email payslips to crew members
- **Pagination** — paginate crew and payroll listings for larger datasets
- **API versioning** — version the API routes (e.g. `/api/v1/`) for future changes
- **CI/CD pipeline** — automated testing and deployment
