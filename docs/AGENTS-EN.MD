# AGENTS.md — English

# Enterprise AI Development Rules

# Laravel 13 + Livewire v3 Architecture Guide

> **For AI Coding Agents:** Read this entire file before generating any code.
> This file is the single source of truth for this project.
> Every rule listed here is **MANDATORY**, not optional.

---

## 📌 PROJECT INFORMATION

| Property       | Value                      |
| -------------- | -------------------------- |
| Project Name   | [YOUR_PROJECT_NAME]        |
| Framework      | Laravel 13                 |
| Frontend       | Livewire v3                |
| Styling        | TailwindCSS                |
| JavaScript     | AlpineJS                   |
| Database       | MySQL / PostgreSQL         |
| Cache          | Redis                      |
| Queue          | Redis                      |
| Realtime       | Laravel Reverb             |
| Authentication | Laravel Breeze / Jetstream |
| Permission     | Spatie Laravel Permission  |
| Testing        | PestPHP                    |
| Deployment     | Docker                     |
| Architecture   | Clean Architecture         |

---

## 🎯 PURPOSE OF THIS FILE

`AGENTS.md` is the **master rulebook** governing:

- AI Coding Agent behavior
- Developer coding standards
- Team collaboration practices
- Project structure
- Security and architecture standards
- Deployment standards

**All AI assistants MUST follow every rule in this file without exception.**

---

## 🧠 CORE DEVELOPMENT PRINCIPLES

Every system built in this project MUST satisfy all of the following:

| Principle        | What It Means in Practice                                            |
| ---------------- | -------------------------------------------------------------------- |
| Scalable         | Handles user and data growth without architectural rework            |
| Secure           | Protected against XSS, SQL Injection, CSRF, and common attacks       |
| Maintainable     | Any developer can read and modify code without extra explanation     |
| Modular          | Components are independently replaceable and reusable                |
| Reusable         | No duplicated code; correct abstractions are used throughout         |
| Testable         | Every logic unit can be verified through automated tests             |
| High Performance | Fast responses; queries and resources are optimized                  |
| Enterprise Ready | Designed for high-SLA business environments at scale                 |
| API Ready        | Supports external integration via RESTful API                        |
| Mobile Friendly  | Responsive layout across all screen sizes                            |
| SEO Friendly     | URL structure, meta tags, and content support search engine indexing |

---

## 📁 PROJECT STRUCTURE

> **Note for AI:** Always create files in the correct location shown below.
> Do not place files outside this structure without a documented reason.

```
app/
├── Actions/          # Single-purpose, reusable business actions
├── Console/          # Custom Artisan commands
├── DTOs/             # Data Transfer Objects — typed data contracts between layers
├── Enums/            # Constant enumerations (status, types, roles, etc.)
├── Events/           # Event definitions for event-driven architecture
├── Exceptions/       # Custom exception handlers
├── Helpers/          # Global helper functions (use sparingly)
├── Http/
│   ├── Controllers/  # Route handling only — MUST NOT contain business logic
│   ├── Middleware/   # Request/response interceptors (auth, logging, throttle)
│   ├── Requests/     # Form Requests — centralized input validation
│   ├── Resources/    # API Resources — JSON output transformation
│   └── Responses/    # Consistent HTTP response wrappers
├── Jobs/             # Queue jobs for heavy background processing
├── Livewire/
│   ├── Admin/        # Livewire components for the admin panel
│   ├── Frontend/     # Livewire components for public-facing views
│   ├── Dashboard/    # Livewire components for user dashboards
│   └── Components/   # Reusable Livewire components shared across modules
├── Listeners/        # Handlers for dispatched events
├── Mail/             # Mailable classes for sending email
├── Models/           # Eloquent Models — relations, scopes, and casts only
├── Notifications/    # Notifications (email, SMS, database, push)
├── Observers/        # Eloquent model observers for automatic side effects
├── Policies/         # Resource-based authorization rules
├── Providers/        # Service Providers — binding registration & bootstrapping
├── Repositories/     # Database access abstraction (interface + implementation)
├── Rules/            # Custom validation rules
├── Services/         # Core business logic — called from Controllers/Livewire
├── Traits/           # Reusable traits shared across classes
└── View/             # View Composers and View Models
bootstrap/            # Laravel application bootstrap files
config/               # All application configuration files
database/             # Migrations, Seeders, Factories
public/               # Publicly accessible assets
resources/            # Blade views, raw CSS, raw JS
routes/               # Route definitions (web, api, console, channels)
storage/              # Uploads, cache, logs
tests/                # All tests (Feature, Unit, Livewire)
```

---

## ⚙️ AI RULES — MUST DO

> AI MUST apply all of the following rules when generating any code.

### Architecture & Patterns

- Use **Service Layer** for all business logic
- Use **Repository Layer** for all database access
- Use **DTOs** to move data between layers
- Use **Event-Driven Pattern** for side effects and notifications
- Use **Queue** for heavy processes (bulk email, export, import, etc.)
- Use **Policies & Gates** for resource-based authorization
- Apply **SOLID principles** to every class created
- Apply **PSR-12** coding standard to all PHP code

### Laravel & Livewire

- Follow Laravel best practices for version 13
- Use the latest **Livewire v3** syntax — v2 syntax is not acceptable
- Use **Form Requests** for all input validation — never validate in Controllers
- Use **eager loading** (`with()`) to prevent N+1 queries
- Use **route names** everywhere — never hardcode URLs
- Use **database transactions** when writing to more than one table
- Use **strict typing** (`declare(strict_types=1)`) in every PHP file

### Frontend

- Use **TailwindCSS** for all styling
- Use **AlpineJS** for lightweight JavaScript interactions
- Build **reusable** Livewire components where possible
- Never use **inline CSS** in Blade views or components

---

## 🚫 AI RULES — STRICTLY FORBIDDEN

> If AI violates any rule below, the output is **invalid** and must be regenerated.

| Forbidden Action                       | Reason                                                     |
| -------------------------------------- | ---------------------------------------------------------- |
| Business logic in Controllers          | Violates Single Responsibility Principle                   |
| Business logic in Blade/Views          | Views are for presentation only                            |
| Heavy logic inside Livewire `render()` | Causes slow re-renders and repeated queries                |
| Inline CSS                             | Violates TailwindCSS standards                             |
| Using jQuery                           | Project uses AlpineJS                                      |
| Hardcoded URLs                         | Use `route()` helper instead                               |
| Hardcoded role names (e.g. `'admin'`)  | Use Enum constants or config values                        |
| Raw SQL without clear justification    | Use Eloquent or Query Builder                              |
| `env()` called outside `config/` files | Unsafe in production; `env()` is not cached                |
| Fat controllers                        | Move logic to Service or Action classes                    |
| Duplicated code                        | Create reusable abstractions                               |
| N+1 queries                            | Use `with()` eager loading                                 |
| Skipping input validation              | All inputs must be validated server-side                   |
| Relying only on client-side validation | Client-side can be bypassed; server validation is required |

---

## 🔐 SECURITY RULES

> Security is the first priority. AI MUST apply all of the following by default.

- **CSRF Protection** — Use `@csrf` directive on every HTML form
- **File Upload Validation** — Validate extension, MIME type, and file size
- **Password Hashing** — Use `Hash::make()` (bcrypt) — never store plain text
- **Signed URLs** — Use for sensitive actions sent via email or external links
- **Rate Limiting** — Apply to login endpoints, APIs, and public forms
- **Output Escaping** — Use `{{ }}` in Blade (not `{!! !!}`) unless explicitly required
- **Prevent Mass Assignment** — Always define `$fillable` or `$guarded` in every Model
- **MIME Type Validation** — Never trust file extensions alone; verify actual MIME type

---

## 🧪 TESTING RULES

> Every feature created MUST be accompanied by relevant tests.

Use **PestPHP** as the primary testing framework.

| Test Type     | Coverage                                             |
| ------------- | ---------------------------------------------------- |
| Feature Test  | Full flow from HTTP request to response              |
| Unit Test     | Isolated logic in Services, DTOs, Helpers, etc.      |
| Livewire Test | Component interactions (events, actions, validation) |

Test names must be descriptive and behavior-focused:

```php
// ✅ Correct
it('cannot create user without email');
it('admin can delete any post');

// ❌ Wrong
it('test create user');
it('works');
```

---

## 🚀 PERFORMANCE RULES

> The system must remain responsive under all load conditions.

- **Eager Loading** — Always use `with()` when fetching relationships
- **Caching** — Cache expensive queries with Redis (`Cache::remember()`)
- **Chunking** — Use `chunk()` or `cursor()` when processing large datasets
- **Queues** — Offload heavy tasks (email, notifications, reports) to queued Jobs
- **Query Optimization** — Avoid `SELECT *`; select only required columns
- **Database Indexes** — Add indexes on columns used in `WHERE`, `ORDER BY`, and `JOIN`

---

## 🧾 LOGGING RULES

> All significant activity MUST be recorded for audit trails and debugging.

| Log Type     | Description                                                   |
| ------------ | ------------------------------------------------------------- |
| Activity Log | Record user actions (who, what, when, on which resource)      |
| Security Log | Record failed logins, unauthorized access, permission changes |
| Error Log    | Record all exceptions with full stack traces                  |

Use **Spatie Laravel Activity Log** for activity logging.
Use Laravel's built-in log channels (`Log::channel()`) for security and error logging.

---

## 📚 DOCUMENTATION RULES

> Every project MUST include all of the following documentation before deployment.

| Document           | Contents                                                    |
| ------------------ | ----------------------------------------------------------- |
| `README.md`        | Project overview, key features, quick-start installation    |
| API Documentation  | All endpoints, parameters, request & response examples      |
| Deployment Guide   | Steps to deploy to production (Docker, env variables, etc.) |
| Installation Guide | Full local setup steps from clone to running application    |

---

## 🚨 FINAL AI INSTRUCTIONS

> These are the most critical instructions. AI MUST apply them in every single output.

Every piece of code generated by AI MUST be:

1. **Clean** — Readable, no dead code, consistent indentation
2. **Scalable** — No assumptions that would limit system growth
3. **Maintainable** — Any developer can understand it without extra explanation
4. **Secure** — All security rules above are applied by default
5. **Laravel-idiomatic** — Follows official Laravel conventions and the packages in use

When in doubt about the correct approach, choose the **most conservative and most secure** option.

---

_# END OF FILE — AGENTS.md (English)_
