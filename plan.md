# Ea Naser Copper Shop — Website Project Plan

> **Full-stack ERP + E-commerce Platform**
> Backend: Laravel 11 · Frontend: Vue 3 + Tailwind CSS · DB: MariaDB · Admin: Filament
> **Hosting target: Shared Hosting (SSH-enabled) — v1.1**

---

## Table of Contents

1. [Project Overview](#1-project-overview)
2. [Tech Stack](#2-tech-stack)
3. [System Modules](#3-system-modules)
4. [Architecture](#4-architecture)
5. [Database Schema](#5-database-schema)
6. [API Routes](#6-api-routes)
7. [Development Phases](#7-development-phases)
8. [Folder Structure](#8-folder-structure)
9. [Key Laravel Decisions](#9-key-laravel-decisions)
10. [Deployment Checklist](#10-deployment-checklist)

---

## 1. Project Overview

**Ea Naser Copper Shop** is a full-stack business platform combining a public-facing e-commerce storefront with a comprehensive back-office ERP system — similar in scope to Odoo. The platform covers online sales, walk-in point-of-sale, inventory management, purchasing, accounting, CRM, HR, and business analytics — all themed around a copper goods shop.

**Goals:**
- Provide customers a beautiful online shop to browse and order copper products
- Equip staff with a browser-based POS for in-store sales
- Give management full ERP visibility: stock, finances, employees, vendors
- Enable the admin team to manage everything from a Filament back-office

---

## 2. Tech Stack

| Layer | Technology | Notes |
|---|---|---|
| Backend framework | Laravel 11 | API, business logic, queues |
| Frontend framework | Vue 3 + Vite | SPA storefront & admin UI |
| CSS framework | Tailwind CSS | Styling |
| State management | Pinia | Client-side state |
| Admin panel | Filament 3 | Back-office CRUD & dashboards |
| Authentication | Laravel Sanctum | Token + session auth |
| Authorization | Spatie Permissions | Role-based access control |
| Database | MariaDB (shared hosting) | MySQL-compatible, provided by host |
| Cache | File driver (default) | Redis object cache as optional upgrade |
| Queue | Database driver + cron | No Supervisor on shared hosting — see §9 |
| Search | Laravel Scout — **Database driver** | Replaces Meilisearch; uses MariaDB FULLTEXT |
| File storage | Local disk (Flysystem) | Unlimited storage on host; no S3 needed |
| Payment gateway | Midtrans (primary) / Stripe | Online payments |
| Courier API | RajaOngkir / JNE API | Shipping rates & tracking |
| Notifications | Mailgun + Twilio WhatsApp | Email & WhatsApp alerts |
| PDF export | DomPDF (barryvdh) | Invoices, reports |
| Excel export | Laravel Excel (Maatwebsite) | Bulk reports |
| Testing | PHPUnit + Pest | Unit & feature tests |
| Web server | Apache + .htaccess | Shared hosting standard (no Nginx) |
| Vite build | Build locally, upload `/public/build` | RAM limits on shared host |

---

## 3. System Modules

### 3.1 Storefront (Public)
- Homepage with featured products, hero banner, copper story section
- Product catalog with category navigation, filters (grade, price, weight), sorting
- Product detail page: gallery, variants, specs, related products
- Search (powered by Laravel Scout with Database driver — MariaDB FULLTEXT)
- Shopping cart (session-based for guests, DB-persisted for logged-in users)
- Wishlist
- Customer account: profile, addresses, order history, loyalty points
- Blog / Copper Craft Guides CMS pages
- Static pages: About, Contact, FAQ

### 3.2 Online Shop / Checkout
- Multi-step checkout: cart → address → shipping → payment → confirmation
- Address book management
- Shipping rate calculation via courier API
- Payment gateway integration (Midtrans virtual account, QRIS, credit card)
- Order confirmation email + WhatsApp notification
- Order tracking page (real-time status updates)
- Returns & refund request flow

### 3.3 Point of Sale (POS)
- Browser-based POS interface (Vue SPA, works on tablet/desktop)
- Cashier session: open shift with float, close shift with Z-report
- Item search by name or barcode scan
- Quantity, discount per item, order-level discount
- Payment: cash (change calculator), QRIS, card
- Split payment support
- Thermal receipt printing (browser print dialog / standard printer)
- **Online-only mode** (no offline sync — shared hosting cannot run service workers reliably)

### 3.4 Inventory Management
- Product catalog with SKU, barcode, copper grade, weight, dimensions
- Product variants (size, finish, packaging type)
- Stock tracking per warehouse/location
- Stock movements: purchase receiving, sale deduction, manual adjustment, transfers
- Low-stock alerts with configurable reorder points
- Stocktake / physical count workflow
- Expiry tracking for treated/coated products

### 3.5 Purchasing
- Vendor / supplier management
- Request for Quotation (RFQ) creation
- Purchase Order (PO) generation and approval workflow
- Receiving: partial and full delivery recording
- Vendor bills auto-created on receipt
- Purchase history and vendor performance tracking

### 3.6 CRM
- Customer profiles with full purchase history
- Customer segmentation by tags, purchase frequency, value
- Loyalty points: earn on purchase, redeem on checkout
- Notes and follow-up reminders
- Bulk messaging via WhatsApp / email (marketing campaigns)
- Discount code management

### 3.7 Accounting
- Chart of accounts (customizable)
- Automatic journal entries from sales, purchases, payments
- Invoice management (auto-created from orders)
- Expense recording
- Accounts Payable / Accounts Receivable tracking
- Bank reconciliation
- Profit & Loss report
- Balance sheet
- Tax (PPN) calculation and reporting

### 3.8 HR
- Employee records (linked to users)
- Roles and departments
- Attendance tracking (manual or RFID-ready)
- Leave management
- Payroll computation (basic + allowances + deductions)
- Payslip generation (PDF)

### 3.9 Analytics & Reports
- Admin dashboard: revenue KPIs, order counts, top products, stock alerts
- Sales report by date range, product, category, channel (online vs POS)
- Inventory valuation report
- Profit & loss summary
- Customer acquisition and retention metrics
- Export to PDF and Excel

### 3.10 Admin Panel (Filament)
- Full CRUD for all entities: products, orders, users, vendors, employees
- Role management (Admin, Manager, Cashier, Warehouse, Customer)
- System settings: shop info, payment keys, courier keys, email config
- Activity log (Spatie Activitylog)

### 3.11 Blog / CMS
- Rich-text article editor (Filament Tiptap or Quill)
- Categories and tags
- SEO fields: meta title, description, Open Graph image
- Scheduled publishing
- Copper craft guides, care instructions, product story pages

### 3.12 Shipping & Logistics
- Courier integration: rate quotes at checkout
- Shipment creation and tracking number recording
- Delivery status tracking (webhook from courier API)
- Shipping zones and free-shipping rules
- Address validation

---

## 4. Architecture

### 4.1 Request Flow

```
Browser / Mobile App
        │
        ▼
  Apache + SSL (Let's Encrypt — provided by host)
        │
   ┌────┴────────────────────┐
   │                         │
   ▼                         ▼
Vue 3 SPA               Laravel API
(served static)         /api/* routes
        │                    │
        │ Axios + Sanctum     │
        └──────────┬──────────┘
                   │
          ┌────────┼────────┐
          │        │        │
          ▼        ▼        ▼
       MariaDB   File     Local
       (data)   Cache    Storage
                          (media)
                   │
                   ▼
           Cron every 1 min
        php artisan schedule:run
        (processes queued jobs:
         emails, notifs, reports)
```

### 4.2 Laravel Application Structure

The API is organized into domain-driven service layers:

- **Routes** — `routes/api.php` grouped by domain (auth, shop, pos, erp, admin)
- **Controllers** — thin controllers, delegate to service classes
- **Services** — business logic (OrderService, InventoryService, PaymentService, etc.)
- **Repositories** — data access abstraction per model
- **Models** — Eloquent models with relationships, scopes, observers
- **Events & Listeners** — OrderPlaced, StockLow, PaymentReceived, etc.
- **Jobs** — SendOrderEmail, SyncCourierStatus, GenerateReport
- **Resources** — API resources for consistent JSON response shaping
- **Policies** — per-model authorization

### 4.3 Authentication & Authorization

- **Sanctum** issues tokens for API clients (Vue SPA, mobile apps, POS)
- **Spatie Permissions** defines roles: `super-admin`, `manager`, `cashier`, `warehouse`, `customer`
- Middleware guards: `auth:sanctum`, `role:cashier`, `permission:manage-products`
- Customers authenticate through the same API with a `customer` role, scoped to their own data

---

## 5. Database Schema

### Core Tables

#### `users`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| name | string | |
| email | string unique | |
| password | string hashed | |
| role | enum | super-admin, manager, cashier, warehouse, customer |
| phone | string | |
| loyalty_points | int default 0 | |
| is_active | boolean | |
| timestamps | | |

#### `products`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| name | string | |
| slug | string unique | |
| sku | string unique | |
| barcode | string | |
| category_id | FK → categories | |
| description | text | |
| price | decimal(12,2) | selling price |
| cost | decimal(12,2) | purchase cost |
| stock_qty | int | |
| min_stock | int | reorder threshold |
| weight_gram | int | |
| copper_grade | string | e.g. C110, C122 |
| is_active | boolean | |
| timestamps | | |

#### `product_variants`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| product_id | FK | |
| name | string | e.g. "500g, Polished" |
| sku | string unique | |
| price_modifier | decimal | added to base price |
| stock_qty | int | |

#### `orders`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| order_no | string unique | e.g. ORD-20240001 |
| user_id | FK → users | null for guest |
| channel | enum | online, pos |
| status | enum | pending, confirmed, packed, shipped, delivered, cancelled |
| subtotal | decimal(12,2) | |
| discount_amount | decimal(12,2) | |
| shipping_cost | decimal(12,2) | |
| tax_amount | decimal(12,2) | |
| total_amount | decimal(12,2) | |
| payment_method | string | |
| note | text | |
| timestamps | | |

#### `order_items`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| order_id | FK | |
| product_id | FK | |
| variant_id | FK nullable | |
| product_name | string | snapshot at time of sale |
| qty | int | |
| unit_price | decimal(12,2) | |
| discount | decimal(12,2) | |
| subtotal | decimal(12,2) | |

#### `payments`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| order_id | FK | |
| gateway | string | midtrans, stripe, cash, qris |
| transaction_id | string | gateway reference |
| amount | decimal(12,2) | |
| status | enum | pending, paid, failed, refunded |
| paid_at | timestamp nullable | |

#### `shipments`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| order_id | FK | |
| address_id | FK | |
| courier | string | JNE, JNT, etc. |
| service | string | REG, OKE, YES |
| tracking_no | string | |
| status | enum | awaiting, picked_up, in_transit, delivered |
| estimated_at | date | |
| delivered_at | timestamp | |

#### `vendors`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| name | string | |
| contact_person | string | |
| phone | string | |
| email | string | |
| address | text | |
| material_type | string | raw copper, fittings, etc. |
| payment_terms | string | e.g. NET30 |

#### `purchase_orders`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| po_number | string unique | |
| vendor_id | FK | |
| created_by | FK → users | |
| status | enum | draft, sent, partial, received, cancelled |
| expected_at | date | |
| total | decimal(12,2) | |
| received_at | timestamp | |

#### `stock_movements`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| product_id | FK | |
| variant_id | FK nullable | |
| type | enum | purchase_in, sale_out, adjustment, transfer |
| qty | int | positive = in, negative = out |
| before_qty | int | snapshot |
| after_qty | int | snapshot |
| reference_type | string | polymorphic |
| reference_id | bigint | polymorphic |
| note | text | |
| created_by | FK → users | |
| created_at | timestamp | |

#### `invoices`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| invoice_no | string unique | |
| order_id | FK nullable | |
| customer_id | FK → users | |
| issue_date | date | |
| due_date | date | |
| subtotal | decimal | |
| tax_amount | decimal | |
| total | decimal | |
| status | enum | draft, sent, paid, overdue |

#### `employees`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| user_id | FK unique | |
| employee_no | string unique | |
| position | string | |
| department | string | |
| basic_salary | decimal | |
| joined_at | date | |
| is_active | boolean | |

#### `pos_sessions`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| cashier_id | FK → users | |
| opening_float | decimal | |
| closing_float | decimal nullable | |
| total_sales | decimal | |
| opened_at | timestamp | |
| closed_at | timestamp nullable | |

#### `addresses`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| user_id | FK | |
| label | string | Home, Office |
| recipient_name | string | |
| phone | string | |
| street | text | |
| city | string | |
| province | string | |
| postal_code | string | |
| is_default | boolean | |

#### `categories`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| name | string | |
| slug | string unique | |
| parent_id | FK self nullable | nested categories |
| image | string | |

#### `discount_codes`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| code | string unique | |
| type | enum | percentage, fixed |
| value | decimal | |
| min_order | decimal | |
| max_uses | int | |
| used_count | int | |
| expires_at | timestamp | |

---

## 6. API Routes

All routes prefixed with `/api`. Protected routes require `Authorization: Bearer {token}` header.

### Auth
| Method | Route | Auth | Description |
|---|---|---|---|
| POST | `/auth/register` | public | Customer registration |
| POST | `/auth/login` | public | Login, returns Sanctum token |
| POST | `/auth/logout` | required | Revoke current token |
| GET | `/auth/me` | required | Current user profile |
| PUT | `/auth/profile` | required | Update profile |
| POST | `/auth/forgot-password` | public | Send reset link |

### Storefront — Products
| Method | Route | Auth | Description |
|---|---|---|---|
| GET | `/products` | public | List with filter, search, pagination |
| GET | `/products/{slug}` | public | Product detail + variants |
| GET | `/categories` | public | Category tree |
| GET | `/search?q=` | public | Full-text product search |

### Storefront — Cart & Orders
| Method | Route | Auth | Description |
|---|---|---|---|
| GET | `/cart` | optional | Get current cart |
| POST | `/cart/items` | optional | Add item to cart |
| PUT | `/cart/items/{id}` | optional | Update quantity |
| DELETE | `/cart/items/{id}` | optional | Remove item |
| POST | `/checkout/shipping-rates` | optional | Get courier rates for cart |
| POST | `/orders` | required | Place order (checkout) |
| GET | `/orders` | required | Customer order history |
| GET | `/orders/{id}` | required | Order detail |
| GET | `/orders/{id}/track` | required | Shipment tracking status |
| POST | `/orders/{id}/cancel` | required | Request cancellation |

### POS
| Method | Route | Auth | Role |
|---|---|---|---|
| POST | `/pos/sessions/open` | required | cashier |
| POST | `/pos/sessions/close` | required | cashier |
| GET | `/pos/sessions/current` | required | cashier |
| POST | `/pos/sales` | required | cashier |
| GET | `/pos/products?q=` | required | cashier |
| POST | `/pos/sales/{id}/receipt` | required | cashier |

### Admin — Products & Inventory
| Method | Route | Auth | Role |
|---|---|---|---|
| GET | `/admin/products` | required | manager+ |
| POST | `/admin/products` | required | manager+ |
| PUT | `/admin/products/{id}` | required | manager+ |
| DELETE | `/admin/products/{id}` | required | manager+ |
| GET | `/admin/inventory/stock` | required | warehouse+ |
| POST | `/admin/inventory/adjust` | required | warehouse+ |
| GET | `/admin/inventory/movements` | required | warehouse+ |

### Admin — Orders
| Method | Route | Auth | Role |
|---|---|---|---|
| GET | `/admin/orders` | required | manager+ |
| GET | `/admin/orders/{id}` | required | manager+ |
| PUT | `/admin/orders/{id}/status` | required | manager+ |
| POST | `/admin/orders/{id}/ship` | required | manager+ |

### Admin — Purchasing
| Method | Route | Auth | Role |
|---|---|---|---|
| GET | `/admin/vendors` | required | manager+ |
| POST | `/admin/vendors` | required | manager+ |
| GET | `/admin/purchase-orders` | required | manager+ |
| POST | `/admin/purchase-orders` | required | manager+ |
| PUT | `/admin/purchase-orders/{id}/receive` | required | warehouse+ |

### Admin — Reports
| Method | Route | Auth | Role |
|---|---|---|---|
| GET | `/admin/reports/sales` | required | manager+ |
| GET | `/admin/reports/inventory` | required | manager+ |
| GET | `/admin/reports/profit-loss` | required | manager+ |
| GET | `/admin/reports/pos-sessions` | required | manager+ |
| POST | `/admin/reports/export` | required | manager+ |

---

## 7. Development Phases

### Phase 1 — Foundation & Setup (Weeks 1–2)

**Goal:** Working skeleton with auth, roles, and CI.

- Laravel 11 project init with API-only structure (`artisan install:api`)
- MySQL schema design — all core migrations in order
- Laravel Sanctum installation and token auth configuration
- Spatie Permissions: define roles (super-admin, manager, cashier, warehouse, customer)
- Filament 3 installation with copper theme (custom primary color #B87333)
- Vue 3 + Vite + Tailwind CSS frontend scaffold
- Pinia store + Vue Router setup
- Axios instance with Sanctum CSRF and token interceptors
- GitHub repository, branch strategy (main / develop / feature/*)
- GitHub Actions CI: run tests on pull requests
- Staging server setup (DigitalOcean / Hetzner) with Nginx + PHP 8.3
- Brand assets: copper color palette, logo, typography choices

**Deliverable:** Login → protected API → role check working end-to-end.

---

### Phase 2 — Product Catalog & Storefront (Weeks 3–6)

**Goal:** Customers can browse and search copper products.

- Category CRUD (Filament resource, nested tree)
- Product CRUD: name, SKU, barcode, copper grade, price, cost, images, description
- Product variants (size, finish) with individual SKU and price modifier
- Image upload to S3 / local with thumbnail generation
- Laravel Scout + Meilisearch integration for product search
- Public API: catalog listing with filter, sort, pagination
- Vue storefront: homepage, category page, product listing, product detail
- Search bar with instant results (debounced)
- Wishlist (authenticated users)
- Product comparison feature
- Blog CMS: Filament Tiptap editor, categories, scheduled publish
- SEO: meta tags component, Open Graph, `sitemap.xml` route
- Static pages: About, Contact, FAQ (CMS-editable)

**Deliverable:** Fully browsable public storefront with search.

---

### Phase 3 — Online Shop & Checkout (Weeks 7–10)

**Goal:** Customers can purchase online end-to-end.

- Cart: add/remove/update items, persisted to DB for auth users, session for guests
- Guest checkout with email capture
- Multi-step checkout Vue component: cart → address → shipping → payment
- Address book (CRUD, set default)
- RajaOngkir / courier API: fetch shipping rates at checkout
- Midtrans integration: virtual account, QRIS, credit card (Snap.js)
- Webhook handler for Midtrans payment callbacks
- Order creation pipeline: validate cart → reserve stock → create order → charge payment
- OrderPlaced event: send confirmation email (Mailgun) + WhatsApp (Twilio)
- Order tracking page: shipment status timeline
- Admin: update order status, enter tracking number, trigger customer notification
- Return request form + admin approval workflow
- Discount code application at checkout

**Deliverable:** Complete purchase flow from cart to delivery notification.

---

### Phase 4 — POS & Inventory (Weeks 11–15)

**Goal:** In-store sales and full stock visibility.

- POS Vue SPA: cashier login, session open/close with float
- POS item search (name or barcode scan via browser input capture)
- Order builder: line items, per-item discount, order discount
- Payment screen: cash (change calculator), QRIS, card
- Split payment support
- POS order saved to `orders` table with `channel = pos`
- Receipt print: ESC/POS format via browser print dialog or Star/Epson WebUSB
- Stock movement recording on every sale and purchase receipt
- Inventory Filament resource: stock view per product per location
- Manual stock adjustment with reason codes
- Low-stock alert: queue job checks daily, sends email/WhatsApp to manager
- Warehouse / bin location model and transfer workflow
- Stocktake module: generate count sheet, record actuals, post adjustment
- Purchase Order Filament resource: create PO, send to vendor, receive goods
- Partial receiving support: receive line items individually
- Vendor bill auto-created on receipt

**Deliverable:** POS operational for walk-in sales; inventory fully tracked.

---

### Phase 5 — ERP Modules: Accounting, HR, CRM (Weeks 16–20)

**Goal:** Full back-office financial and operational data.

**Accounting:**
- Chart of accounts (Filament resource, standard Indonesian COA template)
- Automatic journal entry creation: sales → revenue + COGS, purchase → AP, payment → cash/bank
- Invoice management (auto-created from orders, manual override)
- Expense recording with category and attachment
- AP / AR aging reports
- Bank reconciliation view
- PPN (tax) tracking and period report
- P&L and balance sheet (period selectable)

**HR:**
- Employee records linked to user accounts
- Department and position management
- Attendance: manual entry or import from time clock CSV
- Leave types and leave request approval workflow
- Payroll: basic salary + allowances + deductions computation
- Payslip PDF generation via DomPDF

**CRM:**
- Customer profile page: full order history, total spend, loyalty points balance
- Customer tagging and segment builder
- Loyalty program: configurable earn rate (IDR per point), redeem at checkout
- Bulk WhatsApp / email campaign builder (Filament action)
- Discount code generator with targeting rules

**Deliverable:** Finance team can generate P&L; HR can run payroll; marketing can send campaigns.

---

### Phase 6 — Analytics, Polish & Launch (Weeks 21–24)

**Goal:** Production-ready, performant, and secure.

- Admin dashboard: revenue cards, sales trend chart (ApexCharts), top-selling products, stock alert list
- Sales report with drill-down by date, product, category, channel
- Inventory valuation report (FIFO cost)
- POS session Z-report
- Export to PDF (DomPDF) and Excel (Laravel Excel) for all reports
- Role-based access control audit: verify every route and Filament resource is properly gated
- Performance: eager loading N+1 audit, file-based caching for catalog and reports, DB indexes review, MariaDB query optimization
- Full mobile responsiveness QA on storefront and checkout
- Security hardening: rate limiting (`throttle` middleware), SQL injection review, input sanitization, CORS policy
- Laravel Telescope removal from production; Sentry error tracking integration
- User Acceptance Testing with real copper shop workflows (purchase → POS → invoice → payroll)
- `.env` secrets audit, production `.env.example` documentation
- Apache `.htaccess` tuned: gzip, cache headers for static assets
- Production deployment runbook (shared hosting specific steps)
- Seed data: demo products, categories, users for staging
- Full API documentation (Scribe or Postman collection)
- README with local setup instructions + shared hosting deploy guide

**Deliverable:** Launch-ready application with documentation.

---

## 8. Folder Structure

### Laravel Backend

```
app/
├── Console/Commands/          # Artisan commands (StockAlertCheck, etc.)
├── Events/                    # OrderPlaced, StockLow, PaymentReceived
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   ├── Shop/              # Storefront API controllers
│   │   ├── POS/               # POS API controllers
│   │   └── Admin/             # Admin API controllers
│   ├── Middleware/
│   └── Resources/             # API Resources (JSON shaping)
├── Jobs/                      # Queued jobs
├── Listeners/                 # Event listeners
├── Models/                    # Eloquent models
├── Observers/                 # Model observers (stock on save, etc.)
├── Policies/                  # Authorization policies
└── Services/                  # Business logic
    ├── CheckoutService.php
    ├── InventoryService.php
    ├── OrderService.php
    ├── PaymentService.php
    ├── ShippingService.php
    └── ReportService.php

database/
├── migrations/
└── seeders/

routes/
├── api.php                    # All API routes
└── web.php                    # SPA catch-all

app/Filament/
├── Resources/                 # Filament CRUD resources
├── Widgets/                   # Dashboard widgets
└── Pages/                     # Custom admin pages
```

### Vue 3 Frontend

```
resources/js/
├── components/
│   ├── shop/                  # Storefront components
│   ├── pos/                   # POS terminal components
│   └── common/                # Shared UI components
├── composables/               # Vue composables (useCart, useAuth, etc.)
├── pages/
│   ├── shop/                  # Public storefront pages
│   ├── account/               # Customer account pages
│   └── pos/                   # POS terminal pages
├── stores/                    # Pinia stores
│   ├── auth.js
│   ├── cart.js
│   └── pos.js
├── router/
│   └── index.js
└── api/
    └── index.js               # Axios instance + API helpers
```

---

## 9. Key Laravel Decisions

### Why Filament for Admin?
Filament provides production-grade CRUD, filters, bulk actions, forms, and charts out of the box. Building equivalent UIs manually would cost 4–6 weeks. The Filament resource model maps directly to Eloquent, so it stays in sync with schema changes automatically.

### Why Sanctum over Passport?
The application is a first-party SPA — no third-party OAuth is needed. Sanctum's cookie-based auth works for the SPA and its token auth works for the POS terminal and any future mobile app, without the complexity of OAuth server setup.

### Why Events & Listeners for Notifications?
Decoupling notification logic from controllers keeps code clean. `OrderPlaced` fires → `SendOrderConfirmationEmail` listener queues the email job → `SendWhatsAppNotification` listener queues the WhatsApp job. Adding a new notification type means adding a listener, not modifying the controller.

### Queue Strategy on Shared Hosting
Since Supervisor is unavailable, the queue uses the **database driver** — jobs are stored in a `jobs` table and processed by `php artisan queue:work --stop-when-empty`, triggered every minute via cron (`php artisan schedule:run`). This means notifications and report exports may have up to ~60 seconds delay, which is acceptable for this use case. When upgrading to a VPS, switching to Redis + Supervisor is a single `.env` change.

### Search Strategy on Shared Hosting
Meilisearch requires a persistent running service — not available on shared hosting. Laravel Scout's **database driver** is used instead, which performs `FULLTEXT` queries directly on MariaDB. Performance is sufficient for a catalog of up to ~10,000 products. When upgrading to a VPS, switching to Meilisearch is again a single `.env` + `scout:import` command change.

### Stock Consistency
Stock deduction uses a **database transaction** wrapping the order creation and `stock_movements` insert. The `products.stock_qty` column has an optimistic lock check (`where stock_qty >= ordered_qty`) to prevent overselling under concurrent requests.

### POS Online-Only Mode
On shared hosting there is no persistent process to handle service worker sync reliably. The POS runs in **online-only mode** — a stable internet connection is required at the counter. This is acceptable for most shop setups. If offline support becomes necessary in future, migrating to a VPS restores the full IndexedDB + background sync feature without any code changes to the POS itself.

---

## 10. Deployment Checklist

### Shared Hosting Requirements (verified on plan)
- PHP 8.3+ ✅ (hosting provides this)
- MariaDB ✅ (unlimited databases)
- SSH access ✅ (for artisan commands)
- Node.js ✅ (available, but build locally to save RAM)
- Redis Object Cache ✅ (optional upgrade for cache driver)
- SSL / Let's Encrypt ✅ (free, included)
- Cron jobs ✅ (set via hosting control panel)
- Local file storage ✅ (unlimited storage)

### `.env` Configuration for Shared Hosting

```env
APP_ENV=production
APP_DEBUG=false

# Database
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_db_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

# Queue — use database driver (no Supervisor needed)
QUEUE_CONNECTION=database

# Cache — use file driver (or redis if host exposes it)
CACHE_DRIVER=file
SESSION_DRIVER=file

# Search — Scout database driver (no Meilisearch)
SCOUT_DRIVER=database

# Storage — local disk
FILESYSTEM_DISK=public

# Mail
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailgun.org

# Payment
MIDTRANS_SERVER_KEY=...
MIDTRANS_CLIENT_KEY=...
```

### Pre-launch Steps

**Local (before upload):**
- [ ] Run `npm run build` locally to compile Vue + Tailwind assets
- [ ] Upload `/public/build` folder to server

**Via SSH on server:**
- [ ] `composer install --optimize-autoloader --no-dev`
- [ ] `php artisan migrate --force`
- [ ] `php artisan db:seed --class=ProductionSeeder`
- [ ] `php artisan queue:table && php artisan migrate` (create jobs table)
- [ ] `php artisan storage:link`
- [ ] `php artisan config:cache`
- [ ] `php artisan route:cache`
- [ ] `php artisan view:cache`
- [ ] `php artisan scout:import "App\Models\Product"` (index existing products)

**Hosting Control Panel:**
- [ ] Set cron job: `* * * * * php /home/user/public_html/artisan schedule:run >> /dev/null 2>&1`
- [ ] Point domain to `/public_html/public` as document root (or use `.htaccess` redirect)
- [ ] SSL certificate issued via Let's Encrypt

**Verify:**
- [ ] All `.env` production keys set (Midtrans, Mailgun, RajaOngkir, WhatsApp)
- [ ] `APP_DEBUG=false` confirmed
- [ ] Test checkout flow end-to-end
- [ ] Test POS sale and receipt
- [ ] Test order email notification
- [ ] Sentry DSN configured for error tracking
- [ ] Daily DB backup enabled via hosting panel

### Apache `.htaccess` (place in `/public`)

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /

    # Redirect to HTTPS
    RewriteCond %{HTTPS} off
    RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

    # Handle Laravel front controller
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```

### Upgrading to VPS Later (zero code changes needed)
When traffic grows, migrating to a VPS (Hetzner/DigitalOcean) restores full performance:

| `.env` change | Shared Hosting | VPS |
|---|---|---|
| `QUEUE_CONNECTION` | `database` | `redis` |
| `CACHE_DRIVER` | `file` | `redis` |
| `SCOUT_DRIVER` | `database` | `meilisearch` |
| `FILESYSTEM_DISK` | `public` | `s3` |
| Queue worker | cron every 1 min | Supervisor daemon |
| POS offline sync | disabled | enabled |

No Laravel application code needs to change — only `.env` values.

---

*Plan version 1.1 — Ea Naser Copper Shop*
*Stack: Laravel 11 + Vue 3 + Tailwind + Filament + MariaDB*
*Hosting: Shared Hosting (SSH-enabled) — Rp 29.900/bln*