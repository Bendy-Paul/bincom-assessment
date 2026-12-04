# INEC Election Results Portal (Delta State) - Bincom Assessment

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![MySQL](https://img.shields.io/badge/MySQL-5.7%2B%20%2F%208.0%2B-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)

A web-based election results aggregation and management portal developed for the **Bincom ICT Developer Assessment**. The system processes, computes, and presents election results from the **2011 INEC General Elections** across **Delta State, Nigeria** (State ID: 25) based on the provided relational dataset.

---

## 📋 Table of Contents

- [Overview](#overview)
- [Assessment Solutions](#assessment-solutions)
  - [Question 1: Individual Polling Unit Results](#question-1-individual-polling-unit-results)
  - [Question 2: Summed LGA Total Results](#question-2-summed-lga-total-results)
  - [Question 3: New Polling Unit & Party Results Entry](#question-3-new-polling-unit--party-results-entry)
- [Chained Combo Box APIs](#chained-combo-box-apis)
- [Database Architecture & Legacy Schema](#database-architecture--legacy-schema)
- [Tech Stack](#tech-stack)
- [Project Directory Structure](#project-directory-structure)
- [Installation & Local Setup](#installation--local-setup)
- [Routes Reference](#routes-reference)
- [Testing & Quality Assurance](#testing--quality-assurance)

---

## 🔎 Overview

During Nigerian elections, results are collated at polling units, summarized at wards, and aggregated across Local Government Areas (LGAs). This application solves three core assessment requirements:

1. **Viewing announced results** for any individual polling unit in Delta State.
2. **Aggregating and calculating the summed total result** for all polling units within any chosen Local Government Area (LGA), with reporting rate analytics and cross-referencing against declared LGA totals.
3. **Recording a new polling unit** along with announced vote counts for **all registered political parties**, utilizing dynamic chained dropdowns (LGA &rarr; Ward) and atomic database transactions.

---

## 🚀 Assessment Solutions

### Question 1: Individual Polling Unit Results
- **Route**: `GET /polling-units` (`name: polling-unit.index`)
- **Controller Action**: `PollingUnitResultsController@index`
- **View**: `resources/views/polling_units/index.blade.php`
- **Features**:
  - Filter polling units by Local Government Area (LGA) in Delta State (`state_id = 25`).
  - Select any polling unit to inspect its official party vote breakdown.
  - Automatically displays metadata: Polling Unit Name, PU Code, Ward, LGA, and Geographic/Landmark description.
  - Computes and highlights **Total Votes Cast** across all political parties.
  - Clean, color-coded tabular breakdown of scores per party with percentage vote shares.

### Question 2: Summed LGA Total Results
- **Route**: `GET /lga-total` (`name: lga.total`)
- **Controller Action**: `PollingUnitResultsController@lgaTotal`
- **View**: `resources/views/lga/index.blade.php`
- **Features**:
  - Select any LGA in Delta State to aggregate votes across all polling units under it.
  - Direct real-time SQL summation (`SUM(party_score) GROUP BY party_abbreviation`) querying the `announced_pu_results` table for all polling units belonging to the selected LGA.
  - **Reporting Analytics**: Displays total votes cast, number of polling units that reported results vs total polling units in that LGA, and the calculated reporting rate percentage.
  - Highlights the leading political party for the selected LGA.
  - **Cross-Check Section**: Cross-references the calculated sum against the official pre-recorded totals in `announced_lga_results` to detect collation discrepancies.

### Question 3: New Polling Unit & Party Results Entry
- **Routes**:
  - `GET /polling-units/create` (`name: polling-unit.create`)
  - `POST /polling-units` (`name: polling-unit.store`)
- **Controller Actions**: `PollingUnitResultsController@create`, `PollingUnitResultsController@store`
- **View**: `resources/views/polling_units/create.blade.php`
- **Features**:
  - **Chained Combo Box**: Selecting an LGA dynamically loads all associated Wards via an asynchronous JSON endpoint (`/api/wards-by-lga/{lga_id}`).
  - **Automated Polling Unit ID & Code**: Automatically increments and assigns the unit ID and formats unique code identifiers (`DT{lga_id}{sequence}`).
  - Captures presiding officer credentials (`entered_by_user`), client IP address (`user_ip_address`), and timestamp (`date_entered`).
  - **All Registered Parties Included**: Dynamically pulls all parties from the `party` table (PDP, DPP, ACN, PPA, CDC, JP, ANPP, LABO, CPP, etc.) and generates vote input fields for every single party.
  - **Atomic DB Transactions**: Executes the creation of both the `polling_unit` record and all corresponding `announced_pu_results` records inside a `DB::transaction()`. If any party score entry fails, the entire transaction rolls back.
  - Automatically redirects to the newly created polling unit's result page with a success notification.

---

## ⚡ Chained Combo Box APIs

The application provides lightweight REST JSON endpoints for responsive, client-side dynamic selection:

| Endpoint | Method | Description |
| :--- | :---: | :--- |
| `/api/wards-by-lga/{lga_id}` | `GET` | Returns JSON array of all wards under the specified LGA. Used in PU creation. |
| `/api/polling-units-by-lga/{lga_id}` | `GET` | Returns JSON array of all polling units under the specified LGA. Used in filtering. |

---

## 🗄️ Database Architecture & Legacy Schema

The application is backed by the assessment's legacy dataset (`database/bincom_test.sql`). The schema uses custom primary keys, non-standard naming conventions, and lacks default Laravel timestamps. The Eloquent models are configured accordingly (`public $timestamps = false`):

| Model | Database Table | Primary Key | Key Relationships / Details |
| :--- | :--- | :--- | :--- |
| `PollingUnits` | `polling_unit` | `uniqueid` | Belongs to `LGAs` (`lga_id`), belongs to `Wards` (`uniquewardid` &rarr; `uniqueid`), has many `PuResults` (`uniqueid` &rarr; `polling_unit_uniqueid`). |
| `PuResults` | `announced_pu_results` | `result_id` | Stores party score per polling unit (`party_abbreviation`, `party_score`, `polling_unit_uniqueid`). |
| `LGAs` | `lga` | `uniqueid` | Delta State LGAs have `state_id = 25`. Has many `pollingUnits`, `wards`, and `announcedResults`. |
| `Wards` | `ward` | `uniqueid` | Belongs to `LGAs` (`lga_id`), has many `pollingUnits` (`uniquewardid`). |
| `Parties` | `party` | `id` | Registered political parties (`partyid`, `partyname`). |
| `LGAResults` | `announced_lga_results` | `result_id` | Declared LGA-level aggregates (`lga_name` matches LGA ID string). |
| `States` | `states` | `state_id` | Nigerian states metadata (Delta State = ID 25). |

---

## 🛠️ Tech Stack

- **Backend Framework**: [Laravel 12](https://laravel.com) / PHP 8.3+
- **Database**: MySQL 5.7+ / 8.0+ (or SQLite for local test environments)
- **Frontend**: Blade Templating Engine, Tailwind CSS (via CDN), FontAwesome 6
- **Architecture**: MVC Pattern with Eloquent ORM relationships, DB Transactions, Form Request Validation, and AJAX Fetch API
- **Dev Environment**: Laragon / Composer / Git

---

## 📂 Project Directory Structure

```text
bincom-assesment/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── PollingUnitResultsController.php  # Handles Q1, Q2, Q3 & AJAX logic
│   └── Models/
│       ├── LGAResults.php                        # announced_lga_results
│       ├── LGAs.php                              # lga
│       ├── Parties.php                           # party
│       ├── PollingUnits.php                      # polling_unit
│       ├── PuResults.php                         # announced_pu_results
│       ├── States.php                            # states
│       └── Wards.php                             # ward
├── database/
│   ├── bincom_test.sql                           # Provided 2011 INEC Delta State SQL dump
│   ├── database.sqlite                           # SQLite fallback / testing database
│   └── migrations/                               # Standard framework migrations
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php                     # Navigation, Tailwind setup & flash messages
│       ├── lga/
│       │   └── index.blade.php                   # Q2: Summed LGA total view & analytics
│       └── polling_units/
│           ├── create.blade.php                  # Q3: Form to create PU & record all party scores
│           └── index.blade.php                   # Q1: Individual polling unit results viewer
├── routes/
│   └── web.php                                   # Application routes & API endpoints
├── tests/                                        # Feature & Unit test suites
├── AGENTS.md                                     # AI Agent instructions & Boost guidelines
├── CLAUDE.md                                     # Claude Code instructions & site context
└── README.md                                     # Project documentation
```

---

## 💻 Installation & Local Setup

### 1. Prerequisites
Ensure you have the following installed on your machine:
- PHP >= 8.3
- Composer >= 2.0
- MySQL (Laragon, XAMPP, or standalone MySQL service)

### 2. Clone the Repository
```bash
git clone https://github.com/your-username/bincom-assesment.git
cd bincom-assesment
```

### 3. Install PHP Dependencies
```bash
composer install
```

### 4. Environment Configuration
Copy `.env.example` to `.env`:
```bash
copy .env.example .env
```
Generate an application key:
```bash
php artisan key:generate
```

Configure your database connection in `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bincom-assesment
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Import the Database Dump
Create the MySQL database named `bincom-assesment`:
```sql
CREATE DATABASE `bincom-assesment` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Import the provided SQL dump (`database/bincom_test.sql`):
- **Via MySQL CLI**:
  ```bash
  mysql -u root -p bincom-assesment < database/bincom_test.sql
  ```
- **Via phpMyAdmin / HeidiSQL / DBeaver**:
  Open your client, select the `bincom-assesment` database, and import `database/bincom_test.sql`.

Run default framework migrations if needed (for sessions/cache):
```bash
php artisan migrate
```

### 6. Start the Development Server
- If using **Laragon**, access the site directly at:
  ```
  http://bincom-assesment.test
  ```
- Or run the built-in PHP development server:
  ```bash
  php artisan serve
  ```
  Then visit `http://localhost:8000` in your web browser.

---

## 🚦 Routes Reference

| Method | URI | Name | Description |
| :---: | :--- | :--- | :--- |
| `GET` | `/` | - | Redirects to `/polling-units` |
| `GET` | `/polling-units` | `polling-unit.index` | **Q1**: View results for any individual polling unit |
| `GET` | `/lga-total` | `lga.total` | **Q2**: View summed total results for an LGA |
| `GET` | `/polling-units/create` | `polling-unit.create` | **Q3**: Form to add new polling unit & party results |
| `POST` | `/polling-units` | `polling-unit.store` | **Q3**: Store new polling unit and all party scores |
| `GET` | `/api/wards-by-lga/{lga_id}` | `api.wards.by.lga` | AJAX endpoint returning wards for an LGA |
| `GET` | `/api/polling-units-by-lga/{lga_id}` | `api.pu.by.lga` | AJAX endpoint returning polling units for an LGA |

---

## 🧪 Testing & Quality Assurance

Run the automated test suite:
```bash
php artisan test
```

Format code according to Laravel standards using Laravel Pint:
```bash
vendor/bin/pint --dirty --format agent
```

---

## 📄 Assessment Submission Notes

- **Candidate Assessment**: Bincom ICT Web Developer Assessment.
- **Dataset**: 2011 INEC General Elections (Delta State, Nigeria).
- **Core Criteria Met**:
  - Individual PU result display with total vote sums.
  - Real-time LGA aggregation with polling unit reporting coverage.
  - New Polling Unit creation capturing all registered political parties with chained dropdowns and transaction protection.
