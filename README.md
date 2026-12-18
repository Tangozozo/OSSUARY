<div align="center">

# OSSUARY

**Full-stack dark-archive e-commerce store built with vanilla PHP 8.1+, PDO SQLite, atomic checkout transactions, and a full admin back-office.**

[![Live Demo](https://img.shields.io/badge/Static_Demo-GitHub_Pages-111111?style=flat-square&logo=githubpages&logoColor=white)](https://tangozozo.github.io/OSSUARY/)
[![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=flat-square&logo=php&logoColor=white)](#quick-start)
[![SQLite](https://img.shields.io/badge/Database-SQLite_PDO-003B57?style=flat-square&logo=sqlite&logoColor=white)](#database-schema--checkout-flow)
[![Zero Frameworks](https://img.shields.io/badge/Dependencies-0-10b981?style=flat-square)](#architecture)

**🇬🇧 English** · [🇫🇷 Français](README.fr.md) · [Static Demo](https://tangozozo.github.io/OSSUARY/) · [Screenshots](#screenshots) · [Features](#key-features) · [Security](#security-controls) · [Quick Start](#quick-start)

<br />

<img src="docs/screenshots/catalogue.png" alt="OSSUARY archive catalog interface" width="100%" />

</div>

---

## Overview

**OSSUARY** is a fictional dark-archive clothing storefront built from scratch in **vanilla PHP and SQLite** without any framework or ORM. Designed to demonstrate clean relational modeling, defense-in-depth web security, and race-condition-free inventory management, it includes a filterable storefront, session-backed cart, atomic SQL checkout, and a protected administration dashboard.

> [!NOTE]
> This is an academic portfolio project (Year 1 Computer Science / BUT Informatique). All garments, prices, and orders are fictional.

## Screenshots

| Product Detail & Sizing | Admin Back-Office |
| :---: | :---: |
| <img src="docs/screenshots/piece.png" alt="OSSUARY garment detail page" width="100%" /> | <img src="docs/screenshots/admin.png" alt="OSSUARY administration panel" width="100%" /> |

## Key Features

- **Filterable Archive Catalog:** Filter pieces by category and season, sort by price using a strict server-side allowlist.
- **Garment Detail & Stock Tracking:** Per-piece detail view with size selection, live remaining inventory, and product photography (`public/img/`).
- **Session Cart & Atomic Checkout:** Checkout runs inside an explicit **SQL transaction** that atomically decrements stock, preventing overselling under concurrent requests.
- **Admin Back-Office (`public/admin.php`):** Authenticated dashboard to create new pieces, upload product images (JPEG / PNG / WebP, max 3 MB, server-side MIME verification), adjust stock levels, remove items, and review placed orders.

## Database Schema & Checkout Flow

```mermaid
erDiagram
    PRODUCTS ||--o{ ORDER_ITEMS : "referenced in"
    ORDERS ||--|{ ORDER_ITEMS : "contains"
    USERS {
        int id PK
        string email UK
        string password_hash
    }
    PRODUCTS {
        int id PK
        string name
        string category
        string season
        int price_cents
        int stock
        string image
    }
    ORDERS {
        int id PK
        string customer_email
        int total_cents
        datetime created_at
    }
    ORDER_ITEMS {
        int id PK
        int order_id FK
        int product_id FK
        string size
        int quantity
    }
```

## Security Controls

| Threat | Mitigation Implemented |
| :--- | :--- |
| **SQL Injection** | 100% prepared statements via `PDO` across every query |
| **Cross-Site Scripting (XSS)** | Systematic output escaping with `htmlspecialchars` via shared helpers |
| **Cross-Site Request Forgery (CSRF)** | Per-session CSRF token validated on every `POST` form |
| **Credential & Session Abuse** | `password_hash` / `password_verify` + `session_regenerate_id` on login |
| **Parameter Tampering** | Strict allowlist validation on catalog sort columns and directions |
| **Malicious File Uploads** | Server-side MIME type verification (JPEG/PNG/WebP) and 3 MB size cap |

## Architecture

```text
OSSUARY/
├── setup.php              # Initializes SQLite schema and seeds starter archive catalog
├── database/
│   ├── schema.sql         # Relational schema (products, orders, order_items, users)
│   └── ossuary.sqlite     # Generated local SQLite database
├── src/
│   ├── db.php             # PDO connection bootstrap
│   └── helpers.php        # Auth, CSRF tokens, HTML escaping, and shared layout helpers
├── public/                # Web root (index.php, piece.php, cart.php, checkout.php, admin.php)
│   ├── css/               # Dark editorial stylesheet
│   └── img/               # Product photography
└── docs/screenshots/      # Catalog, garment detail, and admin previews
```

## Quick Start

Requires **PHP 8.1+** with the `pdo_sqlite` extension enabled (default in standard PHP builds).

```bash
git clone https://github.com/Tangozozo/OSSUARY.git
cd OSSUARY
php setup.php
php -S localhost:8000 -t public
```

Open [http://localhost:8000](http://localhost:8000) in your browser.

- **Default Admin Login:** `admin@ossuary.test` / `ossuary` (accessible via the **Admin** link).
- Re-run `php setup.php` at any time to reset the SQLite database and default seed catalog.

### Migrating to MySQL

To run against MySQL instead of SQLite:
1. Update the PDO DSN in `src/db.php` to `mysql:host=...;dbname=ossuary;charset=utf8mb4`.
2. Replace `AUTOINCREMENT` with `AUTO_INCREMENT` in `database/schema.sql`.
3. Replace SQLite's `MAX(total, ?)` with `GREATEST(total, ?)` in `public/admin.php`.

---

<div align="center">

Built by **[Tanguy Delalandre](https://tangozozo.github.io/portfolio/)** · [GitHub](https://github.com/Tangozozo)

</div>
