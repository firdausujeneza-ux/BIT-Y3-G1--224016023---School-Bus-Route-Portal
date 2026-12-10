# Online School Bus Route Planning System

An academic web application built using **only vanilla Day 1 – Day 10 skills**:
- **HTML5 + CSS3 + Responsive Design** (Pure CSS Grid, Flexbox, custom media queries — zero Bootstrap or CSS frameworks)
- **Vanilla JavaScript** (DOM manipulation, event handling, client-side validation, asynchronous Fetch/AJAX, vanilla carousel)
- **PHP** (Session handling, modular includes, secure prepared statements, strict MVC architectural structure)
- **MySQL** (Normalized 3NF relational database schema, Primary/Foreign key constraints, PDO with prepared statements)
- **Asynchronous JSON API Endpoint** (Live search for routes + automated test suite execution via `fetch()`)
- **Web Security** (Full `htmlspecialchars()` XSS protection, CSRF token validation on all POST requests, robust server-side validation, secure `password_hash()` and `password_verify()` with BCRYPT)

---

## 1. Deliverables Checklist & Rubric Compliance

| Criterion | Weight | Implementation Details in Codebase |
|---|---|---|
| **Database Design** | 20% | 4 entities (`users`, `routes`, `stops`, `buses`), PK/FK relational constraints, 3NF normalization in `schema.sql` and `seed.sql`. |
| **PHP Server-Side Logic** | 20% | MVC structure (`Controllers`, `Models`, `Views`, `Support`, `Services`), 100% prepared statements via PDO, strict session management. |
| **Front-End & Responsive Design** | 15% | Vanilla HTML5 + CSS3, CSS Grid + Flexbox, mobile-friendly media queries, pure JS DOM validation, no Bootstrap, no external icon fonts. |
| **Async Feature (Fetch / JSON API)** | 10% | Live route search endpoint (`/api/routes?q=...`) dynamically querying DB via Fetch API with debounced instant DOM updates. |
| **Security** | 10% | Robust CSRF tokens (`Csrf::field()` & `hash_equals()`), complete XSS escaping (`View::e()`), input validation (`Validator.php`), BCRYPT hashing. |
| **Working CRUD for All 4 Entities** | 15% | Full CRUD on `routes`, `stops`, `buses`, and `users` (plus public registration & login). |
| **Documentation & Test Plan** | 10% | Setup steps, DB credentials, routing table, and an interactive Test Plan page at `/tests` running ≥12 test cases. |

---

## 2. Database Design & 3NF Normalization

The database `school_bus_db` is designed in strict **Third Normal Form (3NF)**:
1. **First Normal Form (1NF)**: All column values are atomic (distinct `arrival_time`, unique `plate_no`, unique auto-increment primary keys).
2. **Second Normal Form (2NF)**: All tables have explicit primary keys, and all non-key attributes are fully functionally dependent on the entire primary key.
3. **Third Normal Form (3NF)**: No transitive functional dependencies exist:
   - Route metadata resides solely in `routes`.
   - Stops reference `route_id` with `ON DELETE CASCADE` and store stop sequences and arrival times.
   - Fleet vehicles reside in `buses` referencing `route_id` with `ON DELETE SET NULL`.
   - User credentials and permissions reside exclusively in `users`.

### Entity Relationship & Tables
- **`users`** (`user_id` PK, `username` UNIQUE, `email` UNIQUE, `password_hash`, `role`, `created_at`)
- **`routes`** (`route_id` PK, `name`, `description`, `created_at`)
- **`stops`** (`stop_id` PK, `route_id` FK -> `routes(route_id)` ON DELETE CASCADE, `stop_name`, `sequence_no`, `arrival_time`)
- **`buses`** (`bus_id` PK, `route_id` FK -> `routes(route_id)` ON DELETE SET NULL, `plate_no` UNIQUE, `driver_name`, `capacity`)

---

## 3. Setup & Installation Instructions

### Prerequisites
- **XAMPP** (Apache + MySQL / MariaDB + PHP 8.x)

### Steps
1. **Clone or Copy Project**:
   Place the project folder anywhere inside your XAMPP `htdocs` folder, for example:
   ```
   C:\xampp\htdocs\school_bus_route\
   ```

2. **Import Database Schema & Seed Data**:
   In **phpMyAdmin** (`http://localhost/phpmyadmin/`), import `database/schema.sql` first and then `database/seed.sql`. Or, from Command Prompt, run:
   ```text
   C:\xampp\mysql\bin\mysql.exe -u root < C:\xampp\htdocs\school_bus_route\database\schema.sql
   C:\xampp\mysql\bin\mysql.exe -u root < C:\xampp\htdocs\school_bus_route\database\seed.sql
   ```
   Change the file paths if your XAMPP folder is somewhere else. The schema script drops and recreates the project tables, so do not import it if you need to keep existing project data.

3. **Database Configuration**:
   Configured in `src/Config/Database.php`:
   - Host: `127.0.0.1`
   - Database: `school_bus_db`
   - Username: `root`
   - Password: `""` (empty by default in XAMPP)

4. **Run the Application**:
   Open your web browser and navigate to:
   ```
   http://localhost/school_bus_route/public/
   ```
   Replace `school_bus_route` in the URL and SQL file paths with the actual project folder name and XAMPP location if yours differs.

---

## 4. Default Database Credentials & Roles

All accounts are seeded with secure bcrypt hashes for the password: **`password123`**

| Role | Username | Email | Password | Access & Responsibilities |
|---|---|---|---|---|
| **Administrator** | `admin` | `admin@school.ac.rw` | `password123` | Full CRUD on Routes, Stops, Buses, Users, plus Interactive Test Plan |
| **Driver** | `driver_john` | `driver.john@school.ac.rw` | `password123` | Driver Dashboard, Assigned vehicle details, Itinerary |
| **Driver** | `driver_eric` | `driver.eric@school.ac.rw` | `password123` | Driver Dashboard, Assigned vehicle details, Itinerary |

*Note: New users can also register themselves on the public **Register** page (`/register`).*

---

## 5. Application Routes & Endpoints

| HTTP Method | Route | Controller & Action | Access Control | Description |
|---|---|---|---|---|
| `GET` | `/` | `HomeController@index` | Public | Homepage, hero carousel, live search, route catalog |
| `GET` | `/route?id={id}` | `HomeController@routeDetails` | Public | Sequential stops timeline and vehicle details |
| `GET` | `/login` | `AuthController@loginView` | Public | Clean user sign-in form |
| `POST` | `/login/post` | `AuthController@login` | Public (CSRF) | Authenticates credentials with `password_verify()` |
| `GET` | `/register` | `AuthController@registerView` | Public | Public user registration form |
| `POST` | `/register/post` | `AuthController@register` | Public (CSRF) | Registers account with `password_hash()` |
| `GET` | `/logout` | `AuthController@logout` | Authenticated | Clears session and logs user out |
| `GET` | `/dashboard` | `DashboardController@index` | Authenticated | Role-tailored dashboard (Admin / Driver) |
| `GET` | `/routes` | `RouteController@index` | Admin | Route management and edit form |
| `POST` | `/routes/save` | `RouteController@save` | Admin (CSRF) | Create or update route (Prepared statement) |
| `POST` | `/routes/delete` | `RouteController@delete` | Admin (CSRF) | Delete route (Cascades to stops) |
| `GET` | `/stops` | `StopController@index` | Admin | Sequential stop management |
| `POST` | `/stops/save` | `StopController@save` | Admin (CSRF) | Create or update stop |
| `POST` | `/stops/delete` | `StopController@delete` | Admin (CSRF) | Remove stop from route sequence |
| `GET` | `/buses` | `BusController@index` | Admin | Fleet vehicles & bus operator management |
| `POST` | `/buses/save` | `BusController@save` | Admin (CSRF) | Register or edit bus vehicle |
| `POST` | `/buses/delete` | `BusController@delete` | Admin (CSRF) | Remove bus from fleet |
| `GET` | `/users` | `UserController@index` | Admin | System user accounts and role manager |
| `POST` | `/users/save` | `UserController@save` | Admin (CSRF) | Create or update user accounts |
| `POST` | `/users/delete` | `UserController@delete` | Admin (CSRF) | Delete user account |
| `GET` | `/tests` | `TestController@index` | Admin | Interactive Test Plan execution suite |
| `GET` | `/api/routes` | `ApiController@searchRoutes` | Public | JSON API for live route search |
| `GET` | `/api/route` | `ApiController@routeDetails` | Public | JSON API for route details |
| `GET` | `/api/tests` | `TestController@runApi` | Admin | JSON API for automated test results |

---

## 6. Test Plan & Execution Evidence (≥12 Test Cases)

Administrators can navigate directly to the **Test Plan** menu at `/tests` inside the portal to execute all test cases interactively via the Fetch API.

| Test ID | Category | Type | Test Description | Expected Result | Actual Result / Evidence |
|---|---|---|---|---|---|
| **TC-01** | Routes / Search | **Happy Path** | Search for existing route keyword ("Kimironko") | Matches route with status 200 and JSON results | **PASSED** — Found matching route via prepared statement |
| **TC-02** | Validation / Routes | **Failure Path** | Submit route name with < 3 characters | Server-side validation catches error and rejects insert | **PASSED** — Caught: `Route name must be at least 3 characters` |
| **TC-03** | Security / Auth | **Happy Path** | Authenticate valid credentials using `password_verify()` | Password verified with BCRYPT hash and session initialized | **PASSED** — User authenticated successfully with bcrypt hash |
| **TC-04** | Security / Auth | **Failure Path** | Attempt login with incorrect password | Rejection of credentials, flash error set, no session | **PASSED** — Properly rejected invalid password attempt |
| **TC-05** | Security / CSRF | **Happy Path** | Generate 32-byte CSRF token and validate via `hash_equals()` | Valid token matches session token | **PASSED** — Valid 64-char hex token generated and matched |
| **TC-06** | Security / CSRF | **Failure Path** | Submit forged or tampered CSRF token on POST request | Request rejected and redirected with security warning | **PASSED** — Forged token correctly rejected |
| **TC-07** | Fleet / Buses | **Happy Path** | Retrieve all fleet buses with linked route data | Returns vehicle list with capacity, driver, and route | **PASSED** — Retrieved fleet vehicle(s) successfully |
| **TC-08** | Validation / Stops | **Failure Path** | Provide invalid arrival time string (`25:99:99`) | Regex validation rejects invalid format | **PASSED** — Caught: `Please provide a valid time (e.g. 07:30)` |
| **TC-09** | Stops / Order | **Happy Path** | Retrieve stops ordered by `sequence_no ASC` | Stops returned in strictly sequential order (1, 2, 3...) | **PASSED** — Route 1 stops confirmed in order (1..5) |
| **TC-10** | Security / XSS | **Happy Path** | Sanitize malicious input via `htmlspecialchars()` | Tags converted into safe HTML entities | **PASSED** — Malicious tags converted to safe HTML entities |
| **TC-11** | Registration | **Failure Path** | Attempt to register with already existing username ("admin") | Validation prevents duplicate account creation | **PASSED** — Caught: `Username is already taken` |
| **TC-12** | Database Integrity | **Happy Path** | Verify all 4 entities (users, routes, stops, buses) exist in DB | Non-zero counts returned for all 4 tables | **PASSED** — Users: 3, Routes: 2, Stops: 9, Buses: 2 |

---

## 7. Submission Details
- **Student Name**: Ujeneza Firdaus
- **Registration Number**: 224016023
- **Repository Naming Format**: `BIT-Y3-G1-224016023-SchoolBusRoute`
- **GitHub Collaborator**: `bemmy2005`
## DEMO VIDEO
https://drive.google.com/file/d/1Wp5fspby1oLgU9PjxpmTHcPk5MWQj6v4/view?usp=sharing
