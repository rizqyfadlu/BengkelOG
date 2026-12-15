# Project Context & Engineering Rules

## 1. Core Tech Stack

- **Backend:** PHP 8.2+, Laravel 11+ (Eloquent ORM, strictly avoid raw SQL unless optimizing complex aggregations).
- **Frontend:** Laravel Blade Templates, Tailwind CSS (utility-first), Alpine.js for lightweight reactivity. Do NOT use Bootstrap or jQuery.
- **Database:** MySQL / PostgreSQL (ensure migrations have proper foreign keys, indexes, and `down()` methods).

## 2. Architecture & Code Conventions

- **Thin Controllers:** Keep Controllers focused strictly on HTTP request/response handling. Move multi-step business logic into dedicated classes under `app/Services/`.
- **Validation:** Always use Form Request classes (`app/Http/Requests/`) for input validation; never use inline `$request->validate()` inside controllers.
- **Naming:**
    - Database tables & columns: `snake_case` (plural for tables, singular for models).
    - PHP methods, variables, & Blade props: `camelCase`.
    - Routes & URLs: `kebab-case` with dot-notation route names (e.g., `admin.audit-logs.index`).
- **UI & Components:** Extract reusable UI elements (modals, tables, badges, form inputs) into anonymous Blade components (`resources/views/components/`). Maintain responsive layouts (`sm:`, `md:`, `lg:`) and dark-mode readiness if applicable.

## 3. Role-Based Access Control (RBAC)

- **Roles Hierarchy:** Enforce strict role separation (`owner`, `admin`, `user`) via middleware, Laravel Policies (`app/Policies/`), and Gates.
- **Authorization Rules:**
    - Never rely solely on hiding UI buttons in Blade (`@can` / `@role`); always enforce authorization at the route middleware and Controller/Policy level (`$this->authorize()`).
    - Protect sensitive routes (user management, system settings, audit logs) behind explicit role middleware.
    - Prevent privilege escalation: `admin` users cannot modify, demote, or delete accounts with the `owner` role.

## 4. Audit Logging Standards

- **Immutability:** Audit logs are append-only. Never generate `update` or `delete` endpoints, model methods, or UI actions for audit log records.
- **Visibility:** Restrict audit log viewing exclusively to the `owner` role. Hide audit log navigation links and endpoints completely from `admin` and `user` roles (return `403` or `404` on unauthorized access).
- **Tracked Events:** Automatically log critical state changes (create, update, delete, login, role changes, sensitive exports) via Model Observers (`app/Observers/`) or a dedicated `AuditLogger` service.
- **Payload Structure:** Every audit entry must capture `user_id` (actor), `action` (e.g., `created`, `updated`, `deleted`), `auditable_type`, `auditable_id`, `old_values` (JSON), `new_values` (JSON), `ip_address`, and `user_agent`. Exclude sensitive fields (`password`, `remember_token`, API keys) from logged payloads.

## 5. Security & Agent Workflow Constraints

- **Secrets Protection:** NEVER read, print, modify, or expose `.env` files or credential keys.
- **Destructive Commands:** NEVER run `php artisan migrate:fresh`, `db:wipe`, or delete production/local database files without explicit user confirmation.
- **Query Optimization:** Always use eager loading (`with()`) to prevent N+1 query issues in index views and audit log listings.
- **Communication Style:** Provide explanations and summaries in Indonesian, while keeping all code, comments, database schemas, and commit messages in clean English.

Jelaskan dulu rencana file apa saja yang akan dibuat/diubah sebelum menerapkan kode.
