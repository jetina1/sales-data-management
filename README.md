# Field Data Collection & Employee Management System (FDCMS)

Production-ready **Laravel 12** web application for organizations collecting field data across Ethiopian **regions**, **zones**, **districts (woredas)**, and **kebeles**.

## Tech Stack

| Layer | Technology |
|-------|------------|
| **Application** | Laravel 12, PHP 8.2+, Blade, Bootstrap 5 |
| **Auth** | Session-based (web) + Sanctum API (optional/mobile) |
| Database | MySQL |
| Import/Export | Maatwebsite Excel |
| PDF Reports | DomPDF |

## Run the app

```bash
cd minu
composer install
cp .env.example .env
php artisan key:generate
# configure DB in .env
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve
```

Open: **http://127.0.0.1:8000**

No separate frontend server is required. The UI is served by Laravel Blade views in `resources/views/`.

> The `frontend/` Vue SPA folder is **deprecated** and not needed for day-to-day use.

## Roles & workflow

| Role | What they do |
|------|----------------|
| **Sales** (`field_collector`) | Register agents/merchants with all required documents, track data entry status |
| **Data entry officer** | Work assigned documents on external system, mark submitted with subagent code |
| **Admin** | See everything, create users (sales, data entry, admin), distribute queue, review merchants |
| **Supervisor** | Same as admin except cannot create employees |

### Flow

1. **Sales** fills agent/merchant registration form with all required documents → saves draft or submits.
2. Registration is sent to the data entry queue automatically.
3. **Admin** distributes documents to data entry officers (round-robin or manual assign).
4. **Data entry** downloads document → enters on external website → marks **Submitted** with subagent short code (`405900`).
5. **Admin** reviews merchants, manages employees, monitors workflow overview.

## Features

- **Authentication**: Login, logout, password reset, active-user enforcement
- **RBAC**: Admin, Supervisor, Field Collector, Data Entry Officer
- **Merchants**: List, drafts (collectors), review queue (admin/supervisor)
- **Data Entry Queue**: Assign documents, track external-system entry, success counts
- **Field Records**: Capture, attachments, verification workflow
- **Employees, Tasks, Documents, Imports, Reports, Audit logs**

## Default login accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@fdcms.local | password |
| Supervisor | supervisor@fdcms.local | password |
| Field Collector | collector1@fdcms.local (or collector2@) | password |
| Data Entry Officer | dataentry1@fdcms.local (or dataentry2@) | password |

The login page lists all demo roles with one-click fill.

## API (optional)

JSON API routes under `/api/*` remain available for integrations (Sanctum tokens). The Blade UI uses standard web routes and session auth.

## Tests

```bash
php artisan test
```

## License

MIT
