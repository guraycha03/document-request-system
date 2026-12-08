# Document Request and Generation System

A Laravel-based web application for submitting document requests and generating requested documents.

## Laboratory Reports

Click a document icon to open the corresponding report.

| | | | |
|:---:|:---:|:---:|:---:|
| <a href="https://github.com/guraycha03/document-request-system/raw/main/submissions/Germina_Samanta_Bianca,Guray_Charisse_Lab1.pdf"><img src="public/images/document.png" width="64" alt="Laboratory 1"></a><br>**Laboratory 1**<br>Establish the Laravel project | <a href="https://github.com/guraycha03/document-request-system/raw/main/submissions/Germina_Samantha_Bianca_Guray_Charisse_Lab2.docx"><img src="public/images/document.png" width="64" alt="Laboratory 2"></a><br>**Laboratory 2**<br>Request data model | <a href="https://github.com/guraycha03/document-request-system/raw/main/submissions/Germina_Samantha_Bianca_Guray_Charisse_Lab3.docx"><img src="public/images/document.png" width="64" alt="Laboratory 3"></a><br>**Laboratory 3**<br>Role-based access control | <a href="https://github.com/guraycha03/document-request-system/raw/main/submissions/Germina_Samantha_Bianca_Guray_Charisse_Lab4.docx"><img src="public/images/document.png" width="64" alt="Laboratory 4"></a><br>**Laboratory 4**<br>Container environment |
| <a href="https://github.com/guraycha03/document-request-system/raw/main/submissions/Germina_Samantha_Bianca_Guray_Charisse_Lab8.docx"><img src="public/images/document.png" width="64" alt="Laboratory 8"></a><br>**Laboratory 8**<br>Controlled staging release | <a href="https://github.com/guraycha03/document-request-system/raw/main/submissions/Germina_Samantha_Bianca_Guray_Charisse_Lab9.docx"><img src="public/images/document.png" width="64" alt="Laboratory 9"></a><br>**Laboratory 9**<br>Audit and automate secure configuration | <a href="https://github.com/guraycha03/document-request-system/raw/main/submissions/Germina_Samantha_Bianca_Guray_Charisse_Lab10.docx"><img src="public/images/document.png" width="64" alt="Laboratory 10"></a><br>**Laboratory 10**<br>Monitoring and incident response | <a href="https://github.com/guraycha03/document-request-system/raw/main/submissions/Germina_Samantha_Bianca_Guray_Charisse_Lab8and9.docx"><img src="public/images/document.png" width="64" alt="Laboratories 8 and 9"></a><br>**Laboratories 8 & 9**<br>Combined report |

> **Laboratory 11** and the combined **Laboratories 10 & 11** report are added here once that laboratory's evidence is complete.

---

## Laboratory 4 Documentation

**[Germina_Samantha_Bianca_Guray_Charisse_Lab4.docx — Download](https://github.com/guraycha03/document-request-system/raw/main/submissions/Germina_Samantha_Bianca_Guray_Charisse_Lab4.docx)**


**External copy:** 

The completed Laboratory 3 & 4 Word document.

[Open the Laboratory 3 docx file in Google Docs](https://docs.google.com/document/d/1_eXyKYUQcL4RLG5xBM083O3a8d5Ah6L5/edit?usp=sharing&ouid=117313599197372143557&rtpof=true&sd=true)

[Open the Laboratory 4 docx file in Google Docs](https://docs.google.com/document/d/1wzKMWB86FFJDXnh6es2O_Q_m0NkX9ZmN/edit?usp=sharing&ouid=117313599197372143557&rtpof=true&sd=true)

---

## Screenshots

![Document Request and Generation System](screenshots/lab-04.png)


## Student Information

- Samantha Bianca Germina
- Charisse G. Guray
- **Course/Year/Section:** BSIT 4-3

## Driver and Reviewer Responsibilities (Laboratory 3)

| Role | Assigned to | Responsibilities |
| :--- | :--- | :--- |
| **Driver** | Charisse G. Guray (`guraycha03`) | Implements the change: policies, controllers, routes, Blade views, migrations, seeders, and tests. |
| **Reviewer** | Samantha Bianca Germina | Inspects and tests the change from her own GitHub account: authentication, policy enforcement, list scoping, trusted field assignment, validation, escaping, CSRF, secret exclusion, and test evidence. Adds review comments and gives the final approval. The author never approves their own change. |

### Who maintains what

| Area | File(s) | Maintained by |
| :--- | :--- | :--- |
| Authorization policy | `app/Policies/DocumentRequestPolicy.php` | Driver |
| Controller (list, view, create, update status) | `app/Http/Controllers/DocumentRequestController.php` | Driver |
| Routes | `routes/web.php` | Driver |
| Views (dashboard, detail, forms) | `resources/views/**` | Driver |
| Tests | `tests/Feature/DocumentRequestAccessTest.php` | Driver |
| Access policy (rules and acceptance checks) | GitHub Issue #1, this README | Reviewer verifies, driver records |

`.github/CODEOWNERS` marks the driver as the default code owner so every pull request routes to a reviewer.

## User Roles (Laboratory 3)

Laboratory 3 replaces the Laboratory 2 roles (requester, staff reviewer, record keeper) with two roles and three fictional accounts. Every request row now stores the `user_id` of its owner, so a user only reaches the records allowed by their role.

| Role | Value in `users.role` | Accounts | Access |
| :--- | :--- | :--- | :--- |
| Student | `student` | `maria.santos@school.edu` / `student123`<br>`juan.cruz@school.edu` / `student123` | Submits document requests and views **only their own** records (`requests.user_id = users.id`) |
| Administrator | `administrator` | `admin.reyes@school.edu` / `admin123` | Views **all** records, approves or rejects pending requests, and audits `created_at` / `updated_at` |

**User stories (Laboratory 3)**

1. **Student:** As a student, I want to submit a document request under my own user account so that only my requests are attached to my user id.
   - **AC1:** A logged-in student's request is saved with `user_id = auth()->id()` and `status = 'pending'`.
   - **AC2:** The student dashboard lists only the records whose `user_id` matches the logged-in student.

2. **Administrator:** As an administrator, I want to access every document request record based on my role so that I can review and audit the whole system.
   - **AC1:** The administrator dashboard shows all records, including other users' requests.
   - **AC2:** Only an administrator can change a request status to `approved` or `rejected`; students receive a 403 error.

## Secure Access Control (Laboratory 3)

### Ownership rules

1. A student lists **only** their own records, scoped in SQL with `where('user_id', $user->id)`.
2. The **owner or an administrator** may view a single record. Ownership is always taken from `requests.user_id`, never from `requester_name` or `requester_email`.
3. Any authenticated student may create a request. `user_id`, `requester_name`, `requester_email`, and the initial `status = 'pending'` are assigned **on the server** from the signed-in account.
4. **Only an administrator** may change a status. Students are denied even when they send a direct `PATCH` with a valid session and CSRF token.

### Denial response: 403 Forbidden

Another student's record returns **403 Forbidden** rather than 404. The record exists, so hiding its existence adds little protection inside an authenticated campus system, while 403 makes the ownership rule obvious and easy to evidence during testing. The choice is applied consistently in `DocumentRequestPolicy::view()` and `DocumentRequestPolicy::updateStatus()`.

### Route summary

| Method | URI | Purpose | Authorization |
| :--- | :--- | :--- | :--- |
| GET | `/login` | Login form | Guests only (`guest` middleware) |
| POST | `/login` | Submit credentials | Guests only |
| POST | `/logout` | Sign out | `auth` middleware |
| GET | `/` | List requests | `auth` + `viewAny`; content scoped by role |
| GET | `/document-requests/{id}` | View one request | `auth` + `view` (owner or administrator) |
| POST | `/document-requests` | Create a request | `auth` + `create` (students only) |
| PATCH | `/document-requests/{id}` | Change status | `auth` + `updateStatus` (administrator only) |

All request routes sit inside the `auth` middleware group in `routes/web.php`, so a guest is redirected to login and no request data is disclosed. GET is used for reads, POST for creation, and PATCH for status updates.

### Policy enforcement (server side)

> **Naming note:** the Laboratory 3 instruction sheet uses the generic name `ServiceRequestPolicy` / `ServiceRequest`. This project kept the Laboratory 2 model name `DocumentRequest` (mapped to the `requests` table), so the policy is `App\Policies\DocumentRequestPolicy`. It defines exactly the four abilities the instruction asks for.

`app/Policies/DocumentRequestPolicy.php` is auto-discovered for the `DocumentRequest` model (Laravel matches `App\Models\DocumentRequest` to `App\Policies\DocumentRequestPolicy` by convention, so no manual registration is needed). Every protected action calls `Gate::authorize()` before any data is returned or written:

```php
Gate::authorize('viewAny', DocumentRequest::class);   // list
Gate::authorize('view', $documentRequest);            // detail
Gate::authorize('create', DocumentRequest::class);    // submit form
Gate::authorize('updateStatus', $documentRequest);    // approve / reject
```

A Blade `@can('updateStatus', $documentRequest)` directive only hides the status form from non-administrators; the server-side check is what actually blocks the write.

### Validation and trusted field assignment

Student input is validated on the server against the Laboratory 2 field types:

| Field | Rules |
| :--- | :--- |
| `item_name` | `required`, `string`, `max:150` |
| `quantity` | `required`, `integer`, `min:1` |
| `purpose` | `required`, `string`, `max:2000` |

`user_id`, `requester_name`, `requester_email`, `status`, `is_admin`, and `role` are **prohibited** in student creation input. Only the three validated fields are read from the request, and the rest are written from the signed-in account:

```php
$documentRequest->user_id = $request->user()->id;
$documentRequest->requester_name = $request->user()->name;
$documentRequest->requester_email = $request->user()->email;
$documentRequest->status = 'pending';
```

`$request->all()` is never used for insertion or updating, no submitted value is concatenated into SQL, and `$fillable` on `DocumentRequest` only lists `item_name`, `quantity`, and `purpose` so the trusted columns cannot be mass-assigned.

### Escaping, CSRF, and safe errors

- User-provided text is printed with escaped Blade output (`{{ $documentRequest->purpose }}`), so `<b>LAB3</b>` and apostrophes render literally.
- Every POST and PATCH form carries `@csrf` and `@method('PATCH')`; web CSRF protection stays enabled. A missing or invalid token returns HTTP **419** and nothing is written.
- Account passwords use Laravel's `hashed` cast and `Hash::make()`.
- `.env` is listed in `.gitignore` and is never committed; `.env.example` contains no real credentials or application key.
- Debug output (`APP_DEBUG`) is left on only for the local lab machine. For any deployed or shared environment it must be set to `false` so visitors see a safe error page with no SQL details or secrets.

## Data Schema (`requests` Table)

| Field Name | Data Type | Constraints | Purpose |
| :--- | :--- | :--- | :--- |
| `id` | Big Integer | Primary Key, Auto-increment | Unique identifier for each request |
| `user_id` | Big Integer | Foreign Key → `users.id`, Nullable, `ON DELETE SET NULL` | Owner of the request (user id ownership); set on submission, used for role-based access |
| `requester_name` | String (100) | Required (NOT NULL) | Full name of the student submitting the request |
| `requester_email` | String (255) | Required (NOT NULL) | Contact email address of the student |
| `item_name` | String (150) | Required (NOT NULL) | Name of requested document or service |
| `quantity` | Unsigned Int | Required (NOT NULL), > 0 | Quantity of items requested (must be positive) |
| `purpose` | Text | Required (NOT NULL) | Detailed reason for the request |
| `status` | String (20) | Default: `'pending'` | Current status of the request |
| `created_at` | Timestamp | Nullable / Auto | Record creation timestamp |
| `updated_at` | Timestamp | Nullable / Auto | Record last update timestamp |

### Design Notes

- **Quantity > 0**: An `unsignedInteger` permits zero, but a request for zero items is meaningless. The application enforces `quantity >= 1` via validation (see `DocumentRequestController::store()`). Sample entries use positive quantities.
- **Default status = 'pending'**: New requests begin as `pending` so the administrator can triage them. The migration sets `DEFAULT 'pending'`; omitting `status` on insert relies on this default (verified by sample row 1).
- **User id ownership**: `DocumentRequestController::store()` writes `user_id = auth()->id()` on every submission. The student dashboard filters with `where('user_id', Auth::id())`, while the administrator dashboard loads all rows, so each role only reaches the records it is allowed to see.

## Laboratory 4 — Reproducible Container Environment

The application and its MySQL database now run in Docker containers. The Laboratory 1–3 documentation below (XAMPP / `php artisan serve`) is preserved unchanged as the local development path; the container path is the reproducible deployment path used for this laboratory.

### Docker Requirements

| Software | Version used | Purpose |
| -------- | ------------ | ------- |
| Docker Engine / Docker Desktop | 29.9.2 | Builds images and runs containers |
| Docker Compose | v5.6.1 (plugin v5) | Starts and stops the multi-container stack |
| Git | Latest | Version control and reproduction |
| Web browser | Latest | Accessing `http://127.0.0.1:8080` |

**Recorded versions:** Laravel `13.x` (`php artisan --version`) · Docker `29.9.2` · Docker Compose `v5.6.1` · starting Git commit `221b94c` · container database `laravel_request_container_db`.

### Container Architecture

```
                        127.0.0.1:8080 (published, loopback only)
  Browser  ────────────────────────────────┐
                                           ▼
                              ┌──────────────────────────┐
                              │  web  (nginx:1.27-alpine)│
                              │  serves /var/www/public  │
                              └────────────┬─────────────┘
                    FastCGI, internal network laravel_net │
                                           ▼ app:9000
                              ┌──────────────────────────┐
                              │  app  (php:8.3-fpm-alpine)│
                              │  Laravel + PHP-FPM        │
                              │  non-root user laravel    │
                              └────────────┬─────────────┘
                            MySQL, internal network only │
                                           ▼ db:3306
                              ┌──────────────────────────┐
                              │  db   (mysql:8.0)         │
                              │  named volume db_data     │
                              │  healthcheck enabled      │
                              │  no published ports       │
                              └──────────────────────────┘
```

### Service Table

| Service | Purpose | Connection | Configuration |
| :--- | :--- | :--- | :--- |
| `web` | Serves the Laravel public directory through Nginx at `http://127.0.0.1:8080` | Receives browser traffic on `127.0.0.1:8080`, passes PHP to `app:9000` | `nginx:1.27-alpine`, mounts `./docker/nginx/default.conf`, `depends_on: app` |
| `app` | Runs Laravel using PHP-FPM and communicates with the database | Talks to `db:3306` over `laravel_net` | `php:8.3-fpm-alpine`, `env_file: .env.container`, `depends_on: db (service_healthy)`, runs as `laravel` (uid 1000) |
| `db` | Runs MySQL and stores records in a persistent Docker volume | Listens on `3306` **inside the network only** (not published to the host) | `mysql:8.0`, volume `db_data:/var/lib/mysql`, `healthcheck` via `mysqladmin ping` |

Supporting definitions: network `laravel_net` (bridge) isolates the three containers from other Docker projects; named volume `db_data` holds MySQL files so records survive container replacement; the only published port is `127.0.0.1:8080`.

### Environment Configuration (placeholders only)

The committed template is **`.env.container.example`**. It contains variable names and placeholder values only:

```env
APP_NAME=Laravel
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8080

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=laravel_request_container_db
DB_USERNAME=container_user
DB_PASSWORD=
```

To configure a local environment, copy it and fill in real values **outside** of Git:

```bash
copy .env.container.example .env.container
```

`.env.container` is listed in `.gitignore` and is never committed. `APP_KEY` is generated **once** for this environment and stays consistent across container replacements, so sessions and encrypted data remain valid after `--force-recreate`.

### Build and Startup Commands

```bash
docker compose config --quiet     # validate the configuration (no output = valid)
docker compose up -d --build      # build the image and start all services
docker compose ps                 # verify every service is running
```

### Migration Commands (inside the container)

Run these only after `docker compose ps` reports the database as `healthy`:

```bash
docker compose exec app php artisan migrate
docker compose exec app php artisan migrate:status
```

`migrate:fresh` and `migrate:reset` are **not** used — they would delete existing records. The original XAMPP database `laravel_request_system_db` is left untouched; containers use the separate `laravel_request_container_db`.

### Health-Check Instructions

The `db` service declares a readiness check, and `app` waits on it through `depends_on: condition: service_healthy`. Laravel therefore starts only after MySQL answers queries, not merely after the container process begins.

```yaml
healthcheck:
  test: ["CMD-SHELL", "mysqladmin ping -h 127.0.0.1 -uroot -p$$MYSQL_ROOT_PASSWORD"]
  interval: 10s
  timeout: 5s
  retries: 12
  start_period: 60s
```

Verification:

```bash
docker compose ps                  # STATUS shows: Up X minutes (healthy)
docker compose exec app id         # uid=1000(laravel) — application is non-root
```

### Persistence Testing

`db_data` is a named volume owned by the `db` service. Replacing or recreating the `app` container does not touch it, so records remain.

```bash
docker compose ps -q app                          # capture app container ID (before)
# create the request record CONTAINER-PERSIST-01 and note its request ID
docker compose up -d --force-recreate --no-deps app
docker compose restart web
docker compose ps -q app                          # capture app container ID (after)
# reload http://127.0.0.1:8080 — the same record must still be listed
```

| Check | Before | After | Result |
| :--- | :--- | :--- | :--- |
| App container ID (`docker compose ps -q app`) | *(record it)* | *(record it — must differ)* | Container replaced |
| Request ID of `CONTAINER-PERSIST-01` | *(record it)* | *(identical)* | Data persisted |
| Request details (item, quantity, status) | *(record them)* | *(identical)* | Data persisted |

Second test — stop and restart the whole environment (records must survive):

```bash
docker compose down
docker compose up -d
# confirm the same request is still listed
```

> **Never run `docker compose down -v`, and never delete `db_data`.** A persistent volume protects against container replacement only; it is **not** a database backup — it has no point-in-time recovery, no replication, and deleting the volume destroys every record permanently.

### Reproduction Procedure (reviewer)

1. Clone the repository into a **clean** directory and check out the reviewed commit of `feature/lab4-containers`.
2. `copy .env.container.example .env.container`, then fill in the locally shared runtime values (provided privately, never committed).
3. Use an isolated Compose project name and a different free port, for example:

   ```bash
   set COMPOSE_PROJECT_NAME=request-repro
   # change the web port mapping in compose.yaml to "127.0.0.1:8081:80"
   ```

4. `docker compose config --quiet && docker compose up -d --build && docker compose ps`
5. `docker compose exec app php artisan migrate && docker compose exec app php artisan migrate:status`
6. Open `http://127.0.0.1:8081` (or the chosen port) and verify login, student ownership rules, and administrator status updates.
7. Confirm the reproduced stack created its **own** database volume with `docker volume ls`.

### Why Credentials Must Not Be Stored Inside Docker Images

- **Images are copied, not controlled.** Anyone with the image can run `docker history` or `docker save` and read every `ENV`, `ARG`, and `COPY` layer — including `.env` files accidentally added to the build context.
- **Images are shared.** A pushed image is downloadable by anyone with registry access, and by teammates, CI runners, and future developers indefinitely.
- **Secrets outlive the image.** Rotating a leaked password requires rebuilding and redeploying every image built from it, because the value is baked into a layer.
- **Layer caching keeps deleted files.** Removing a secret from a later `RUN` step does not remove it from earlier layers.

For those reasons the project keeps real values in `.env.container` (git-ignored, mounted/excluded at runtime), commits only the placeholder template `.env.container.example`, and excludes environment files through `.dockerignore`.

---

## Technologies Used

- Laravel 13.33.0
- PHP 8.3.16
- Composer 2.9.5
- MySQL
- XAMPP
- Git / GitHub

## Software Requirements (Prerequisites)

Before running the project, make sure the following are installed and available on your system:

| Software | Minimum Version | Purpose |
| -------- | --------------- | ------- |
| PHP | 8.3.0 or higher | Laravel runtime |
| Composer | 2.0 or higher | Dependency management |
| MySQL | 5.7 or higher | Database server |
| XAMPP | Latest | Provides Apache + MySQL (phpMyAdmin) |
| Git | Latest | Version control / cloning the repository |
| Web browser | Latest | Accessing the application |

## Installation & Setup

Follow these steps to run the project locally.

### 1. Clone the Repository

```bash
git clone [https://github.com/guraycha03/document-request-system.git](https://github.com/guraycha03/document-request-system.git)
cd document-request-system
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install JavaScript Dependencies and Build Assets

The Blade layout loads the compiled stylesheet with Vite, so the CSS must be built once:

```bash
npm install
npm run build
```

### 4. Configure the Environment

Copy `.env.example` to `.env`:

```bash
copy .env.example .env
```

Then generate the application key:

```bash
php artisan key:generate
```

### 5. Configure the Database

1. Start **Apache** and **MySQL** from the XAMPP Control Panel.
2. Open **phpMyAdmin** at `http://localhost/phpmyadmin`.
3. Create a database named:

```
laravel_request_system_db
```

Update the database settings in your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_request_system_db
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Run Migrations & Verification

To create the database tables (including the requests table):

```bash
php artisan migrate
```

Verify that the migrations executed successfully:

```bash
php artisan migrate:status
```

Laboratory 3 adds two **reversible** migrations on top of the Laboratory 2 tables. They never delete Laboratory 2 request records:

| Migration | What it does | How to reverse |
| :--- | :--- | :--- |
| `2026_10_08_050945_update_user_roles_for_lab3` | Changes `users.role` default to `student` and remaps the Laboratory 2 roles (`requester` → `student`, `staff_reviewer` / `record_keeper` → `administrator`) | `php artisan migrate:rollback` |
| `2026_10_08_050946_add_user_id_to_requests_table` | Adds the nullable `requests.user_id` foreign key (`ON DELETE SET NULL`) and links every existing row to its owner by matching `requester_email` | `php artisan migrate:rollback` |

Seed the two student accounts and one administrator account (trusted setup):

```bash
php artisan db:seed --class=RoleUserSeeder
```

| Account label | Role | Owns request IDs |
| :--- | :--- | :--- |
| Jane Lim — `jane.lim@school.edu` | student | 1, 2, 3 |
| Alon Cruz — `alon.cruz@school.edu` | student | 4, 5 |
| Mike Santos — `mike.s@gmail.com` | administrator | — (reviews all) |

To verify the table structure and data in phpMyAdmin:

1. Navigate to laravel_request_system_db > requests.
2. Execute the SQL query to verify stored records and their owners:

```sql
SELECT id, user_id, requester_name, item_name, quantity, status FROM requests;
```

### 7. Run the Development Server

```bash
php artisan serve
```

Open your browser and visit:

```
http://127.0.0.1:8000
```

## Project Structure

```
app/Http/Controllers/   DocumentRequestController (list, view, create, update status)
app/Models/             Eloquent models (User, DocumentRequest)
app/Policies/           DocumentRequestPolicy (viewAny, view, create, updateStatus)
database/migrations/    Database table migrations (including the two reversible Lab 3 migrations)
database/seeders/       RoleUserSeeder (two students and one administrator)
resources/views/        Blade views (dashboard, request detail, login)
tests/Feature/          DocumentRequestAccessTest (T01-T08 and T10 checks)
routes/web.php          Web route definitions
```

## Testing

### Automated tests

```bash
php artisan test --filter=DocumentRequestAccessTest
```

The suite uses an in-memory SQLite database and covers the access and input rules: guest redirect, student list scoping, 403 on another student's record, denied student status updates, administrator access, rejected invalid quantities and blank item names, ignored spoofed trusted fields, escaped markup, and rejected invalid statuses. CSRF (T09) is deliberately **not** covered by the automated suite because Laravel disables the CSRF middleware in feature tests; T09 is verified with a live browser request that returns HTTP 419.

### Manual access and input matrix

Each test is recorded with expected result, actual result, pass or fail, and an evidence reference in `lab3-test-matrix.md` and in the submitted Laboratory 3 document. Tests run on the local project with separate browser sessions (or a logout) between accounts:

| ID | Check |
| :--- | :--- |
| T01 | Guest opens the request list and a detail page |
| T02 | Student A and Student B each see only their own records |
| T03 | Each student opens the other student's record ID directly |
| T04 | Each student sends a status PATCH with a valid session and token |
| T05 | Administrator lists, views, and updates a request |
| T06 | Quantity 0, -1, non-integer, and blank item name |
| T07 | Student submits `user_id`, `status`, `is_admin`, or `role` |
| T08 | Text contains `<b>LAB3</b>` or an apostrophe |
| T09 | Missing or invalid CSRF token (live request, expect 419) |
| T10 | Administrator submits an invalid status |

Denied writes are confirmed by comparing the `requests` row in phpMyAdmin **before and after** each attempt.

## Dependency Audit and Secret Handling

Run the audits and record the actual output:

```bash
composer audit
npm audit
```

**Result recorded for Laboratory 3:**

- `composer audit` — *No security vulnerability advisories found.*
- `npm audit` — 2 critical advisories in `shell-quote` (pulled in by `concurrently`). Both are **development-only** tooling dependencies: `concurrently` is not referenced by any npm script and is never executed by the Laravel application or its visitors. The proposed follow-up is to review and upgrade `concurrently` to a release that depends on a patched `shell-quote`, then commit the updated `package-lock.json`. No unreviewed upgrade was applied during the lab.

**Secrets and safe errors**

- Passwords are stored only as Laravel hashes (`'password' => 'hashed'` cast plus `Hash::make()`); plaintext passwords never reach the database.
- `.env` is excluded by `.gitignore`, and `.env.example` holds no application key, database password, or token.
- If a secret is ever committed, deleting the file is **not** enough. The credential must be **revoked or rotated first**, then removed from the working tree, and the repository history cleaned (for example with `git filter-repo`) or the repository recreated, because old commits and forks still expose it.
- With `APP_DEBUG=false`, Laravel returns a generic error page without SQL, credentials, or stack traces.

## Summary of Commands

| Step | Command |
| ---- | ------- |
| Install PHP dependencies | `composer install` |
| Install JS dependencies and build assets | `npm install` && `npm run build` |
| Create `.env` file | `copy .env.example .env` |
| Generate app key | `php artisan key:generate` |
| Create migration file | `php artisan make:migration create_requests_table` |
| Run migrations | `php artisan migrate` |
| Check migration status | `php artisan migrate:status` |
| Seed Lab 3 accounts | `php artisan db:seed --class=RoleUserSeeder` |
| Run the automated access tests | `php artisan test --filter=DocumentRequestAccessTest` |
| Dependency audit | `composer audit` |
| Start the server | `php artisan serve` |
| Access the app | `http://127.0.0.1:8000` |

## License

This project is for academic purposes (Laboratory 1, Laboratory 2 & Laboratory 3, BSIT 4-3).


## Laboratory 3 Verification

Verification instruction: Test student ownership and deny access to another student's request.

Verification instruction: Test administrator access and administrator-only status updates.

