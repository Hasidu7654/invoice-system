# Simple Multi‑Brand Invoice System — Markdown Implementation Guide

> This document shows a practical step‑by‑step guide to build a simple invoice system (3 brands/companies) using **Laravel + MySQL** and designed to be developed inside the **Windsurf** IDE. It includes database schema, migrations, models, controllers, routes, PDF generation (DOMPDF), Google One Tap sign-in notes, partial payments, invoice numbering per company, duplicate invoice, editable protected fields, and history logs.

---

## 1. Goals / Features

- Manage 3 company/brand profiles (name, logo, website, reg no., bank details...)
- Create / Edit / Duplicate invoices per company
- Line items with quantity, unit price, tax, discount, subtotal, total
- Partial / multiple payments per invoice (payments table)
- Invoice numbering per company: e.g. `MW0000001` (auto increment per company)
- Save generated PDF on disk and allow re-download
- Draft / Sent / Paid / Cancelled statuses
- User accounts + Google One Tap login + Laravel auth
- Activity history logs (who did what and when)
- Protected field editing with audit trail
- Lightweight UI (Blade + Tailwind/Bootstrap)

---

## 2. Prerequisites

- PHP 8.1+ and Composer
- MySQL 5.7+ 
- Laravel 10+
- Bootstrap (for frontend assets)
- Windsurf IDE (optional — recommended for rapid iteration)

Packages to install:

```bash
composer require barryvdh/laravel-dompdf laravel/socialite spatie/laravel-activitylog
# spatie activity log for history logs
```

> Note: Google One Tap uses Google Identity Services on the frontend and token verification on backend. You can use Socialite for server-side token verification or manually verify Google ID tokens.

---

## 3. Database schema (tables)

### companies

- id (PK)
- name
- logo_path
- website
- address
- contact_number
- email
- reg_number
- Vat_number
- bank_details (nullable)
- invoice_prefix (e.g. `MW`)
- invoice_last_number (integer) — helps generate MW0000001
- created_at, updated_at
- deleted_at

### clients

- id (PK)
- name
- business_name
- company_reg_number
- Vat_number
- email
- whatsapp
- phone
- address
- linked_company_id (FK → companies.id)
- notes
- created_at, updated_at
- deleted_at

### invoices

- id (PK)
- invoice_number (string, unique)
- invoice_template (string)
- company_id (FK)
- client_id (FK)
- issue_date (date)
- due_date (date, nullable)
- status (enum: draft,sent,paid,cancelled)
- Project_Name (string) 
- subtotal (decimal)
- tax (decimal)
- discount (decimal)
- total (decimal)
- currency (string, default `USD`)
- notes (text)
- pdf_path (string, nullable)
- is_locked (boolean default false) — optional protect flag
- created_by (FK → users.id)
- updated_by (FK → users.id)
- created_at, updated_at
- deleted_at

### invoice_items

- id
- invoice_id (FK)
- Item
- description
- quantity
- unit_price
- line_total
- created_at, updated_at

### payments

- id
- invoice_id (FK)
- amount (decimal)
- paid_at (datetime)
- method (string)
- reference (string)
- note (text)
- created_at, updated_at

### users (Laravel default)

Use standard Laravel user table plus `provider_id`/`provider_name` if you use Socialite.

### activity_logs (spatie activity log)

Spatie package will create tables to track model events and custom logs.

---
## 3.1. Invoice template (per company)
add company specific invocie template alread save in a folder.[t has footer signature, terms  ,color theme etc]

## 4. Invoice Numbering (per company)

Strategy: maintain `invoice_last_number` in `companies` and generate `invoice_number` as: `{$prefix}{$lastNumber+1 padded to 7 digits}`.
{$prefix} is company name 1st 2 characters in capital . 
Example generator (pseudocode):

```php
DB::transaction(function() use($company){
  $company->lockForUpdate();
  $company->invoice_last_number++;
  $next = str_pad($company->invoice_last_number, 7, '0', STR_PAD_LEFT);
  $invoiceNumber = $company->invoice_prefix . $next; // MW0000001
  $company->save();
  // create invoice with invoice_number = $invoiceNumber
});
```

Using DB transaction and `lockForUpdate()` prevents race conditions.

---

## 5. Google One Tap (frontend + backend)

1. Register app in Google Cloud Console and get `client_id`.
2. On frontend, include Google Identity Services script and call `google.accounts.id.initialize()` and `google.accounts.id.prompt()` to show One Tap.
3. When Google returns credential (JWT), send token to Laravel endpoint `/auth/google-onetap`.
4. On backend, verify ID token with Google library or by requesting Google's tokeninfo endpoint, then create or find the user and log them in (create personal access token or standard session).

Security: Accept only verified tokens and check `aud` matches your `client_id`.
combine if user already register with same email address [unique] using normal signup form . 

---

## 6. PDF generation

- Use `barryvdh/laravel-dompdf`.
- Create a Blade invoice view (`resources/views/invoice/pdf.blade.php`) styled for print and render to PDF.

Example:

```php
$pdf = PDF::loadView('invoice.pdf', compact('invoice'));
$path = 'invoices/' . $invoice->invoice_number . '.pdf';
Storage::disk('public')->put($path, $pdf->output());
$invoice->pdf_path = $path; $invoice->save();
```

---

## 7. Protected fields & edit flow

- `is_locked` flag on invoice: when `true`, restrict editing of key fields but allow adding payments or notes.
- To change protected fields, create an `invoice_edits` audit request model (or require admin role). Use activity logs to track who changed what.

---

## 8. History / Activity logs

- Use `spatie/laravel-activitylog` to automatically log model changes.
- Log custom events for payments, PDF generation, duplicate actions.

---

## 9. Duplicate invoice

Controller action `InvoicesController@duplicate($id)`:

- Load invoice and items, copy to new invoice record with `status = draft`, generate new invoice number using company counter, set `created_by` to current user.
- Optionally append "(copy)" to notes.

---

## 10. Partial payments

- `payments` table stores each payment. When a payment is recorded, recalculate invoice `status` (if sum(payments) >= total → `paid`).
- Provide endpoints to list payments, refund (if needed), and show outstanding amount.

---

## 11. Routes (example)

```
GET /invoices
GET /invoices/{id}
POST /invoices
PUT /invoices/{id}
POST /invoices/{id}/duplicate
POST /invoices/{id}/payments
GET /invoices/{id}/download
POST /auth/google-onetap
```

---

## 12. Windsurf tips

- Create the Laravel project in Windsurf or open your repository there for fast file generation.
- Use Windsurf's file scaffolding and AI assistant to quickly write migrations, controllers, and Blade templates. Always review generated code.

---

## 13. Suggested file/migration generator order

1. `companies` migration & model
2. `clients` migration & model
3. `invoices` migration & model
4. `invoice_items` migration & model
5. `payments` migration & model
6. `users` (Auth scaffolding) and Google One Tap endpoint
7. Install and configure DOMPDF & spatie activity log
8. Blade views + PDF layout
9. Seeds for sample companies and one test client

---

## 14. Security & backup notes

- Store PDFs in `storage/app/public/invoices` and serve via signed URLs if needed.
- Regular DB backups (daily) and offsite storage for important invoices.
- Validate all numeric inputs (prices/quantities) and sanitize text fields.

---

## 15. Next steps (if you want me to expand)

- I can generate: migrations, models, controllers, and a Blade PDF template.
- Or produce a full repository scaffold (commit-ready) — tell me which piece you want first.

---

*End of guide.*
