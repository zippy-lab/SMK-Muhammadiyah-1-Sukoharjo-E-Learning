# Technical Specification (SPEC)

## SMK Mutuharjo Learning

| Metadata | Value |
|---|---|
| Product | SMK Mutuharjo Learning |
| Document | Technical Specification |
| Version | 1.0.0 |
| Status | Baseline for implementation |
| Related document | `PRD.md` |
| Architecture | Modular Monolith |
| Backend | Laravel 13.x / PHP 8.3+ |
| UI application | Laravel Blade + Livewire 4.x |
| Styling | Tailwind CSS 4.x |
| Database | MySQL 8.4 LTS / InnoDB |
| Cache / queue | Redis recommended for production; database queue allowed in local development |
| Frontend build | Vite |
| Language / timezone | Bahasa Indonesia / Asia/Jakarta |

> **Implementation contract:** The PRD defines product scope and behavior. This SPEC defines technical constraints and implementation rules. Build the system incrementally. Do not create non-functional mock screens as a substitute for working features. Do not invent academic rules, grade formulas, legal retention periods, or parent verification procedures; keep them configurable and record unresolved items for school approval.

---

## 1. Technical Objectives and System Boundaries

### 1.1 Objectives

- Deliver one maintainable web application for a single school.
- Keep academic, learning, assessment, attendance, and parent data within one relational source of truth.
- Separate modules by domain while avoiding unnecessary distributed-system complexity.
- Enforce resource-level authorization at the server boundary.
- Support future integrations through versioned APIs without requiring a separate SPA in the initial release.
- Make the application testable, observable, recoverable, and deployable to a managed Linux server.

### 1.2 System boundary

**Included in this application:** identity, roles, school configuration, academic year/semester, programs/concentrations, class groups, student and teacher profiles, course offerings, lessons, files, assignments, quizzes/exams, gradebook, attendance, practical activities, parent links, announcements, notifications, reports, audit logs, system settings.

**External dependencies:** email delivery (optional), object storage (optional), backup destination, DNS/domain, TLS certificate, server monitoring, and any future school/national education integration.

**Not in initial boundary:** payment processing, public course marketplace, native mobile application, video-conference engine, financial accounting, payroll, admissions workflow, hardware-based attendance, or multi-school tenancy.

### 1.3 Architectural style

Use a **Modular Monolith**:

- one Laravel deployment and one primary database;
- clear domain modules and internal contracts;
- synchronous service/action calls for ordinary operations;
- queued jobs for email, notifications, exports, file processing, reminders, and other slow work;
- no microservices, message broker, or multi-database design unless measurable scale or integration needs justify a future architecture change.

### 1.4 System invariants

1. All academic data belongs to the single configured school.
2. Every course offering belongs to one academic year, one semester, one class group, and one subject.
3. A student has at most one current class-group enrollment per academic year. A transfer is recorded as history, not silently overwritten.
4. Course enrollment is derived from approved academic enrollment and teaching configuration; it is not arbitrary public self-enrollment.
5. A student can only access course resources through an active/valid course enrollment and publication/availability rules.
6. A teacher can only mutate records within an active teaching assignment or another explicit permission.
7. A parent can only read data for a verified, approved, non-revoked parent-student link.
8. Scores are generated and validated on the server. The browser never supplies an authoritative score.
9. Server time is authoritative for exam windows, attempt expiration, due dates, and publication scheduling.
10. Sensitive changes are auditable. Historical academic records are preserved when an account is deactivated or a period is closed.
11. Files are private by default. Public access must be explicit and reserved for non-sensitive assets.
12. Every list/report query is scoped by the authenticated actor's permission; client-supplied filters never expand authority.

---

## 2. Technology Stack and Compatibility

### 2.1 Required stack

| Layer | Technology | Constraint / rationale |
|---|---|---|
| Runtime | PHP 8.3 or later supported by Laravel 13 | Production PHP version must be supported by the selected Laravel release and dependencies. |
| Framework | Laravel 13.x | Core routing, validation, policies, ORM, queues, scheduler, notifications, migrations, and testing. |
| Interactive UI | Livewire 4.x + Blade | Server-driven interactive components; keep server-side authorization in every action. |
| CSS | Tailwind CSS 4.x | Design tokens and responsive utility styling. |
| Build | Vite | Compile CSS and JavaScript assets. |
| Database | MySQL 8.4 LTS, InnoDB | Transactional relational storage and stable LTS release line. |
| Cache | Redis (recommended) | Cache, rate-limiting support, queue backend, and distributed locks when needed. |
| Queue | Redis in production; database queue acceptable locally | Long-running tasks must not block normal web requests. |
| Charts | Chart.js or an accessible chart library | Provide text/table alternatives for important data. |
| Testing | PHPUnit or Pest with Laravel test utilities | Unit, feature, authorization, and integration tests. |
| Web server | Nginx + PHP-FPM (production recommendation) | Serve only Laravel's `public/` directory. |
| Local environment | Laragon or equivalent on Windows; Linux/macOS supported | Local tooling must match PHP/extensions and database requirements. |

### 2.2 Version and package policy

- Pin framework dependencies using supported version constraints in `composer.json` and `package-lock.json`/equivalent.
- Do not install an abandoned or incompatible package solely to save implementation time.
- Before adding a package, verify compatibility with Laravel 13, PHP runtime, Livewire 4, and the current Tailwind toolchain.
- Keep third-party packages to a minimum. Prefer Laravel-native authentication, validation, policies, queues, notifications, storage, and testing.
- A role/permission package is optional. The baseline design uses explicit role tables plus Laravel policies/gates and domain assignments. If a package is added, it must not replace resource-scope checks.
- Keep dependencies updated through a controlled maintenance process. Do not apply major upgrades directly to production.

### 2.3 Runtime extensions

Verify all Laravel deployment extensions from the official deployment documentation. At minimum, the runtime must include the extensions required by Laravel 13 and selected packages, including PDO MySQL, OpenSSL, Mbstring, Fileinfo, Ctype, cURL, XML/DOM, tokenizer, filter, hash, session, and PCRE support. Add GD or Imagick only if image processing requires it.

### 2.4 Environment configuration

Use environment variables for deployment-specific values. `.env` must never be committed.

Required keys (names may follow Laravel conventions):

```dotenv
APP_NAME="SMK Mutuharjo Learning"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost
APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_TIMEZONE=Asia/Jakarta

LOG_CHANNEL=stack
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smk_mutuharjo_learning
DB_USERNAME=
DB_PASSWORD=

CACHE_STORE=database
QUEUE_CONNECTION=database
SESSION_DRIVER=database

FILESYSTEM_DISK=local
MAIL_MAILER=log
```

Production values must use `APP_ENV=production`, `APP_DEBUG=false`, strong unique credentials, restricted database permissions, HTTPS `APP_URL`, an approved queue/cache/session backend, and a private file disk. Never put credentials, tokens, private keys, or real student data in source files, prompts, fixtures, screenshots, or Git history.

---

## 3. Application Architecture

### 3.1 High-level request flow

```mermaid
flowchart TD
    U[User Browser] --> W[HTTPS / Nginx]
    W --> L[Laravel Application]
    L --> A[Authentication Middleware]
    A --> P[Role + Resource Policy]
    P --> UI[Blade / Livewire UI]
    UI --> D[Domain Actions and Services]
    D --> DB[(MySQL 8.4)]
    D --> Q[Queue Jobs]
    Q --> R[(Redis / Queue Backend)]
    Q --> N[Notifications / Reports / File Processing]
    D --> FS[Private File Storage]
```

### 3.2 Domain modules

Organize code around business domains. The exact folder names can be adapted to Laravel conventions, but module boundaries must remain recognizable.

| Module | Responsibility |
|---|---|
| Identity | Users, profiles, authentication events, roles, permissions |
| School | School profile, settings, system configuration |
| Academic | Academic years, semesters, programs, concentrations, grades, class groups, enrollments, subjects, schedules |
| Teaching | Teacher assignments and course offering setup |
| Learning | Course offerings, sections, lessons, resources, progress |
| Assignment | Assignment configuration, submission lifecycle, feedback |
| Examination | Question banks, question types, quizzes, attempts, answers, scoring |
| Assessment | Grade categories, grade items, grade entries, rubrics, competency tracking |
| Attendance | Course meetings and attendance records |
| Vocational | Practical activities, practical submissions, competency evidence, later PKL/Teaching Factory |
| Communication | Announcements, discussions, notifications |
| Parent Portal | Parent-student verification and read-only student views |
| Reporting | Scoped dashboards, aggregate queries, exports |
| Audit | Audit events and security-relevant history |
| Files | Private uploads, metadata, download authorization, retention hooks |

### 3.3 Suggested folder layout

```text
app/
├── Domain/
│   ├── Identity/
│   │   ├── Actions/
│   │   ├── Enums/
│   │   ├── Models/
│   │   ├── Policies/
│   │   └── Services/
│   ├── Academic/
│   ├── Teaching/
│   ├── Learning/
│   ├── Assignment/
│   ├── Examination/
│   ├── Assessment/
│   ├── Attendance/
│   ├── Vocational/
│   ├── Communication/
│   ├── ParentPortal/
│   ├── Reporting/
│   ├── Files/
│   └── Audit/
├── Http/
│   ├── Controllers/
│   ├── Middleware/
│   └── Requests/
├── Livewire/
│   ├── Admin/
│   ├── Teacher/
│   ├── Student/
│   ├── Parent/
│   └── Shared/
├── Jobs/
├── Notifications/
├── Providers/
└── Support/

database/
├── factories/
├── migrations/
└── seeders/
resources/
├── css/
├── js/
└── views/
    ├── layouts/
    ├── components/
    ├── pages/
    └── livewire/
routes/
├── web.php
├── api.php
└── console.php
tests/
├── Feature/
├── Unit/
└── Support/
```

### 3.4 Code responsibility rules

- Controllers and Livewire components coordinate input/output; they must not contain extensive business rules.
- Form Requests or Livewire validation define input validation.
- Policies/Gates enforce authorization. Hiding a button is not authorization.
- Actions represent one meaningful command, such as `PublishLesson`, `SubmitAssignment`, `StartQuizAttempt`, `FinalizeQuizAttempt`, `ApproveParentLink`, or `TransferStudentClass`.
- Services contain reusable domain calculations and orchestration, such as enrollment synchronization and grade calculation.
- Models define relationships, casts, and small domain behavior; avoid putting entire workflows inside model observers.
- Events/jobs handle asynchronous side effects after the database transaction commits.
- Use database transactions for multi-record changes.
- Use enums for controlled states, with database values and display labels kept consistent.
- Avoid generic repositories that merely wrap Eloquent without a domain reason.
- Avoid cross-module direct writes that bypass the owning module's action/service.

### 3.5 Transaction and event rules

For critical actions, commit data first and dispatch side effects after commit:

- course publication;
- enrollment synchronization;
- assignment submission;
- quiz start/finalization;
- grade release/change;
- attendance correction;
- parent-link approval/revocation;
- bulk import commit.

Use after-commit jobs/events for notification and exports. Notification failure must not roll back a successfully persisted student submission or grade. Use idempotency keys or unique database constraints where a repeated request/event could create duplicate records.

---

## 4. Authentication, Roles, Authorization, and Sessions

### 4.1 Authentication

- Use Laravel session-based authentication for the main web application.
- Login identifier accepts username or email; normalize case and whitespace consistently.
- Users are created by an administrator/import process; public self-registration is disabled by default.
- Passwords use Laravel's supported password hashing configuration (Argon2id or bcrypt with secure settings); never implement custom hashing.
- Apply login throttling and generic authentication error messages.
- Require verified email only if the school configures email-based reset/verification.
- Force password update when `must_change_password=true`.
- Reset tokens are single-use, time-limited, and delivered only to a verified channel.
- Regenerate session ID after login and privilege changes. Invalidate sessions on logout and account deactivation as supported by the chosen session backend.
- Configure secure, HttpOnly, and appropriate SameSite cookies; use Secure cookies in HTTPS production.
- Optional administrator MFA may be added as a P1 security enhancement after the base login flow is stable.

### 4.2 Role model

Core tables:

- `roles`: stable role key and display name;
- `permissions`: stable permission key and description;
- `role_user`: user-role assignment;
- `permission_role`: permission mapping.

Suggested permission keys:

```text
users.view / users.create / users.update / users.deactivate
academic.manage / academic.view
programs.manage / classes.manage / subjects.manage
course.view / course.create / course.update / course.publish
lesson.manage / lesson.publish
assignment.manage / assignment.submit / assignment.grade
quiz.manage / quiz.start / quiz.answer / quiz.review / quiz.release
attendance.view / attendance.record / attendance.correct
grades.view / grades.manage / grades.release
parent_link.request / parent_link.approve / parent_link.revoke
reports.view / reports.export
announcements.manage / notifications.view
system.settings.manage / audit.view
```

Do not rely on role names alone. Permissions answer **what** an actor may do; domain relationships answer **which record** the actor may access.

### 4.3 Authorization policy pattern

For each protected domain resource, implement a policy or service check. Example rules:

- `CourseOfferingPolicy::view`: Super Admin/School Admin or assigned teacher or enrolled student, with parent access only through a dedicated read-only parent projection.
- `CourseOfferingPolicy::update`: Super Admin/School Admin or assigned course teacher with an explicit permission.
- `AssignmentPolicy::submit`: the authenticated student is enrolled, assignment is open, and submission is permitted by policy.
- `GradeEntryPolicy::update`: assigned teacher/authorized admin, course period is editable, and correction rules are satisfied.
- `ParentStudentLinkPolicy::view`: parent is the authenticated parent user, link status is approved, and link is not revoked.

Never reuse a student policy for parent access. Parents should use explicit read-only queries/DTOs to avoid accidental exposure of student-only features.

### 4.4 Scope enforcement

- Query data through scoped relationships (e.g. `auth()->user()->courseEnrollments()`), not through an unrestricted model query followed by UI filtering.
- Verify the resource's academic year, course offering, class group, and assignment context server-side.
- Treat IDs from the client as untrusted.
- Use route model binding with policies, but do not assume model binding alone enforces access.
- For batch operations, authorize every target row or authorize the batch scope before mutation.

---

## 5. Database Design

### 5.1 Database conventions

- Engine: InnoDB.
- Character set/collation: `utf8mb4` and a consistent collation supported by deployment MySQL.
- Primary keys: unsigned BIGINT or Laravel's standard big integer IDs; UUID/ULID may be used for public-facing opaque identifiers when there is a real use case. Internal foreign keys should remain consistent.
- Foreign keys: explicit and indexed.
- Timestamps: UTC at persistence boundary; display in `Asia/Jakarta`. Laravel date casts should be used consistently.
- Date-only academic boundaries: `DATE`; timestamps: UTC `DATETIME`/Laravel timestamp convention with a documented timezone policy.
- Money is not in core LMS scope. If a later module requires money, use `DECIMAL`, never floating point.
- Scores use `DECIMAL(7,2)` or equivalent fixed precision; do not use floating-point storage for grade values.
- Boolean flags should have clear names and defaults.
- Controlled states use PHP backed enums and constrained string columns; avoid unexplained magic values.
- Use `deleted_at` only where soft deletion is appropriate. Do not cascade-delete grades, attempts, or academic history.
- Create indexes based on foreign keys and common filters. Validate with `EXPLAIN` after realistic data seeding.
- Use unique constraints for business invariants (for example one enrollment per student per academic year; one attendance row per student per meeting).
- JSON columns are allowed for snapshots or genuinely flexible payloads; do not put core relationships or frequently filtered academic fields inside JSON.

### 5.2 Entity relationship overview

```mermaid
erDiagram
    USERS ||--o| STUDENT_PROFILES : has
    USERS ||--o| TEACHER_PROFILES : has
    USERS ||--o| PARENT_PROFILES : has
    USERS ||--o{ ROLE_USER : assigned
    ROLES ||--o{ ROLE_USER : includes
    ROLES ||--o{ PERMISSION_ROLE : grants
    PERMISSIONS ||--o{ PERMISSION_ROLE : mapped

    ACADEMIC_YEARS ||--o{ SEMESTERS : contains
    PROGRAMS ||--o{ CONCENTRATIONS : offers
    PROGRAMS ||--o{ PROGRAM_HEAD_ASSIGNMENTS : overseen_by
    USERS ||--o{ PROGRAM_HEAD_ASSIGNMENTS : assigned
    ACADEMIC_YEARS ||--o{ CLASS_GROUPS : contains
    GRADE_LEVELS ||--o{ CLASS_GROUPS : defines
    CONCENTRATIONS ||--o{ CLASS_GROUPS : organizes
    USERS ||--o{ STUDENT_ENROLLMENTS : enrolls
    CLASS_GROUPS ||--o{ STUDENT_ENROLLMENTS : includes
    ACADEMIC_YEARS ||--o{ STUDENT_ENROLLMENTS : tracks
    SUBJECTS ||--o{ COURSE_OFFERINGS : taught_as
    CLASS_GROUPS ||--o{ COURSE_OFFERINGS : receives
    SEMESTERS ||--o{ COURSE_OFFERINGS : schedules
    COURSE_OFFERINGS ||--o{ COURSE_OFFERING_TEACHERS : taught_by
    USERS ||--o{ COURSE_OFFERING_TEACHERS : teaches
    COURSE_OFFERINGS ||--o{ COURSE_ENROLLMENTS : includes
    USERS ||--o{ COURSE_ENROLLMENTS : joins

    COURSE_OFFERINGS ||--o{ COURSE_SECTIONS : contains
    COURSE_SECTIONS ||--o{ LESSONS : contains
    LESSONS ||--o{ LESSON_RESOURCES : attaches
    USERS ||--o{ LESSON_PROGRESS : tracks
    LESSONS ||--o{ LESSON_PROGRESS : records

    COURSE_OFFERINGS ||--o{ ASSIGNMENTS : has
    ASSIGNMENTS ||--o{ ASSIGNMENT_SUBMISSIONS : receives
    USERS ||--o{ ASSIGNMENT_SUBMISSIONS : submits
    ASSIGNMENT_SUBMISSIONS ||--o{ SUBMISSION_FILES : includes

    COURSE_OFFERINGS ||--o{ QUIZZES : has
    QUESTION_BANKS ||--o{ QUESTIONS : contains
    QUESTIONS ||--o{ QUESTION_OPTIONS : offers
    QUIZZES ||--o{ QUIZ_QUESTIONS : includes
    QUESTIONS ||--o{ QUIZ_QUESTIONS : selected
    QUIZZES ||--o{ QUIZ_ATTEMPTS : receives
    USERS ||--o{ QUIZ_ATTEMPTS : takes
    QUIZ_ATTEMPTS ||--o{ QUIZ_ATTEMPT_QUESTION_SNAPSHOTS : snapshots
    QUESTIONS ||--o{ QUIZ_ATTEMPT_QUESTION_SNAPSHOTS : source_question
    QUIZ_ATTEMPT_QUESTION_SNAPSHOTS ||--o| QUIZ_ATTEMPT_ANSWERS : stores_answer

    COURSE_OFFERINGS ||--o{ GRADE_CATEGORIES : configures
    GRADE_CATEGORIES ||--o{ GRADE_ITEMS : groups
    GRADE_ITEMS ||--o{ GRADE_ENTRIES : records
    USERS ||--o{ GRADE_ENTRIES : receives

    COURSE_OFFERINGS ||--o{ COURSE_MEETINGS : schedules
    COURSE_MEETINGS ||--o{ ATTENDANCE_RECORDS : records
    USERS ||--o{ ATTENDANCE_RECORDS : attends

    USERS ||--o{ PARENT_STUDENT_LINKS : parent
    USERS ||--o{ PARENT_STUDENT_LINKS : linked_student
```

The diagram is a conceptual view. The actual migrations and foreign keys must follow the detailed tables below. Do not create a relationship solely because it appears in the conceptual diagram if the detailed schema does not define it.

### 5.3 Core table catalogue

The following is the baseline schema. Add supporting columns such as `created_at`, `updated_at`, indexes, and foreign keys as appropriate. Migrations must be reversible where practical.

#### 5.3.1 Identity and profiles

**`users`**

- `id` PK
- `username` unique, required
- `email` nullable, unique when present
- `password` required hash
- `is_active` boolean default true
- `must_change_password` boolean default false
- `email_verified_at` nullable
- `last_login_at` nullable
- `remember_token` nullable
- timestamps; optional `deleted_at` only for controlled account archival

**`student_profiles`**

- `id` PK; `user_id` FK users unique
- `student_number` unique required (school-issued identifier)
- `national_student_number` nullable unique (if provided by school)
- `birth_date` nullable; `gender` nullable only if school requires it
- `enrollment_date` nullable
- `profile_status` enum/string: active, graduated, transferred, inactive
- timestamps

**`teacher_profiles`**

- `id` PK; `user_id` FK users unique
- `employee_number` nullable unique
- `employment_status` controlled string
- `display_title` nullable
- timestamps

**`parent_profiles`**

- `id` PK; `user_id` FK users unique
- `phone_number` nullable
- `preferred_contact_channel` nullable controlled string
- timestamps

**`roles`**, **`permissions`**, **`role_user`**, **`permission_role`**

- stable unique keys (`roles.key`, `permissions.key`)
- `role_user`: unique (`user_id`, `role_id`), `assigned_by` nullable FK users, `assigned_at`
- `permission_role`: unique (`role_id`, `permission_id`)

**`parent_student_links`**

- `id` PK
- `parent_user_id` FK users
- `student_user_id` FK users
- `relationship_label` nullable (for example parent/guardian; avoid collecting unnecessary detail)
- `verification_status`: pending, approved, rejected, revoked
- `requested_at`, `verified_at` nullable, `verified_by` nullable FK users, `revoked_at` nullable
- `verification_note` nullable; do not store unnecessary sensitive documents in a public field
- unique (`parent_user_id`, `student_user_id`)
- index (`student_user_id`, `verification_status`) and (`parent_user_id`, `verification_status`)

Only approved and non-revoked links grant parent access. Approval and revocation must run through actions that write an audit event.

#### 5.3.2 School and academic structure

**`school_profiles`**

- `id` PK; enforce one active row in application logic or a singleton key
- `school_name`, `school_code` nullable, `logo_file_id` nullable FK file_assets (create after file table migration or defer constraint), `address` nullable, `phone` nullable, `email` nullable, `website` nullable
- timestamps

**`academic_years`**

- `id` PK
- `name` (e.g. display label), `starts_on`, `ends_on`
- `status`: draft, active, closed, archived
- `is_current` boolean guarded so only one is current
- unique (`name`); check `starts_on <= ends_on`

**`semesters`**

- `id` PK; `academic_year_id` FK
- `name`, `sequence` (1 or 2, but configurable if school later needs more periods)
- `starts_on`, `ends_on`, `status`
- unique (`academic_year_id`, `sequence`); check date order

**`programs`**

- `id` PK; unique `code`; `name`; `description` nullable; `is_active`

**`concentrations`**

- `id` PK; `program_id` FK programs; `code`; `name`; `description` nullable; `is_active`
- unique (`program_id`, `code`)

**`program_head_assignments`**

- `id` PK; `program_id` FK programs; `teacher_user_id` FK users; `assigned_by` FK users
- `starts_on`; `ends_on` nullable; `status`
- Application validation must prevent overlapping active assignments for the same program unless co-head access is explicitly approved. This table provides the data scope for the `program_head` role.

**`grade_levels`**

- `id` PK; `code` unique (e.g. X, XI, XII); `name`; `sort_order`; `is_active`

**`class_groups`**

- `id` PK
- `academic_year_id` FK; `grade_level_id` FK; `concentration_id` FK nullable
- `code`; `name`; `capacity` nullable; `status`
- unique (`academic_year_id`, `code`)
- index (`academic_year_id`, `grade_level_id`, `concentration_id`)

**`student_enrollments`**

- `id` PK; `student_user_id` FK users; `academic_year_id` FK; `class_group_id` FK
- `status`: active, transferred, completed, withdrawn
- `enrolled_on`, `ended_on` nullable
- unique (`student_user_id`, `academic_year_id`)
- The unique row represents the student's current/official class assignment in that academic year. Changes inside the year must create `student_enrollment_transfers` history before updating the current class group.

**`student_enrollment_transfers`**

- `id` PK; `student_enrollment_id` FK; `from_class_group_id` FK; `to_class_group_id` FK
- `effective_at`, `reason`, `approved_by` FK users
- timestamps

**`class_group_homeroom_assignments`**

- `id` PK; `class_group_id` FK; `teacher_user_id` FK users
- `starts_on`, `ends_on` nullable; `assigned_by` FK users
- index (`class_group_id`, `starts_on`, `ends_on`)

**`subjects`**

- `id` PK; unique `code`; `name`; `category` (general, vocational, practical, local, other); `description` nullable; `is_active`

**`course_offerings`**

- `id` PK; `academic_year_id` FK; `semester_id` FK; `class_group_id` FK; `subject_id` FK
- `code`; `title`; `description` nullable; `cover_file_id` nullable FK file_assets
- `status`: draft, published, archived, closed
- `published_at` nullable; `closed_at` nullable
- unique (`academic_year_id`, `semester_id`, `class_group_id`, `subject_id`, `code`)
- application validation must ensure semester belongs to the selected academic year and class group belongs to that academic year

**`course_offering_teachers`**

- `id` PK; `course_offering_id` FK; `teacher_user_id` FK users
- `is_primary` boolean; `assigned_by` FK users; `assigned_at`
- unique (`course_offering_id`, `teacher_user_id`)

**`course_enrollments`**

- `id` PK; `course_offering_id` FK; `student_user_id` FK users
- `enrollment_source`: academic_sync, manual_admin, transfer
- `status`: active, withdrawn, completed
- `enrolled_at`, `ended_at` nullable
- unique (`course_offering_id`, `student_user_id`)
- Create/update through an enrollment synchronization action, not by arbitrary client input.

#### 5.3.3 Course content and file resources

**`course_sections`**

- `id` PK; `course_offering_id` FK; `title`; `description` nullable; `sort_order`; `status`
- unique (`course_offering_id`, `sort_order`)

**`lessons`**

- `id` PK; `course_section_id` FK
- `title`; `slug` or internal identifier; `content_html` sanitized; `content_plain_text` optional; `sort_order`
- `status`: draft, published, archived
- `available_from` nullable; `available_until` nullable; `completion_mode`: manual, view, evidence (future/controlled)
- `published_at` nullable
- index (`course_section_id`, `status`, `sort_order`)

**`file_assets`**

- `id` PK; `uploaded_by` FK users
- `storage_disk`; `storage_path`; `original_filename`; `safe_filename`
- `mime_type`; `file_extension`; `file_size_bytes`; `sha256_checksum` nullable
- `visibility`: private, public; default private
- `scan_status`: pending, clean, rejected, not_required
- `status`: uploading, available, rejected, deleted
- timestamps; optional `deleted_at`
- never expose `storage_path` as a public URL

**`lesson_resources`**

- `id` PK; `lesson_id` FK
- `resource_type`: file, external_link, embed
- `file_asset_id` nullable FK file_assets
- `external_url` nullable; `label`; `sort_order`
- Validate exactly one valid resource target for each resource type. Embed providers must be allowlisted.

**`lesson_progress`**

- `id` PK; `lesson_id` FK; `student_user_id` FK users
- `status`: not_started, in_progress, completed
- `started_at`, `last_accessed_at`, `completed_at` nullable
- `progress_percent` nullable (only if the lesson supports measurable progress)
- unique (`lesson_id`, `student_user_id`)

#### 5.3.4 Assignments and submissions

**`assignments`**

- `id` PK; `course_offering_id` FK; `created_by` FK users
- `title`; `instructions_html` sanitized; `status`: draft, published, archived
- `opens_at`, `due_at` nullable; `allow_late_submission` boolean; `late_until` nullable
- `submission_type`: text, file, text_and_file
- `max_file_count`; `max_file_size_bytes`; `published_at` nullable
- `grade_item_id` nullable unique FK grade_items (migration ordering may require creating grade_items first or adding FK later)

**`assignment_submissions`**

- `id` PK; `assignment_id` FK; `student_user_id` FK users
- `attempt_number` integer default 1
- `status`: draft, submitted, late, returned, graded, withdrawn
- `text_response` nullable; `submitted_at` nullable; `created_at`, `updated_at`
- `is_current` boolean; unique (`assignment_id`, `student_user_id`, `attempt_number`)
- enforce only one current submission per student/assignment in application transaction

**`submission_files`**

- `id` PK; `submission_id` FK assignment_submissions; `file_asset_id` FK file_assets
- unique (`submission_id`, `file_asset_id`)

When a revision is allowed, create a new submission version/attempt and retain the previous one. Do not overwrite the previous evidence silently.

#### 5.3.5 Question banks and examinations

**`question_banks`**

- `id` PK; `owner_user_id` FK users; `subject_id` FK subjects nullable; `title`; `description`; `visibility`: private, shared_with_program, shared_with_school; `status`

**`questions`**

- `id` PK; `question_bank_id` FK; `created_by` FK users
- `question_type`: single_choice, multiple_response, true_false, short_answer, essay
- `prompt_html` sanitized; `explanation_html` sanitized nullable; `default_points` DECIMAL(7,2)
- `difficulty` nullable controlled value; `status`: draft, published, archived

**`question_options`**

- `id` PK; `question_id` FK; `option_key`; `option_body_html` sanitized; `is_correct` boolean; `sort_order`
- For short-answer matching, store acceptable answer rules in a private server-only structure with explicit normalization rules. Do not return answer keys to student response payloads.

**`quizzes`**

- `id` PK; `course_offering_id` FK; `created_by` FK users; `grade_item_id` nullable unique FK grade_items
- `title`; `instructions_html` sanitized; `status`: draft, published, archived
- `opens_at`, `closes_at`; `duration_minutes`; `max_attempts`
- `shuffle_questions`; `shuffle_options`; `pass_score` nullable
- `result_release_policy`: immediately_after_submit, after_manual_review, at_release_time, manual_release
- `results_release_at` nullable; `published_at` nullable
- `auto_submit_on_expiry` boolean default true

**`quiz_questions`**

- `id` PK; `quiz_id` FK; `question_id` FK; `points` DECIMAL(7,2); `sort_order`
- unique (`quiz_id`, `question_id`)

**`quiz_attempts`**

- `id` PK; `quiz_id` FK; `student_user_id` FK users
- `attempt_number`; `status`: in_progress, submitted, auto_submitted, under_review, graded, void
- `started_at`; `expires_at`; `submitted_at` nullable; `finalized_at` nullable
- `attempt_config_snapshot` JSON (duration, attempt policy, result policy, and non-secret configuration used at start)
- `last_saved_at` nullable; `final_score` DECIMAL(7,2) nullable (snapshot for attempt display; canonical grade is in grade_entries)
- `idempotency_key` unique nullable; `version` integer default 1
- unique (`quiz_id`, `student_user_id`, `attempt_number`)

**`quiz_attempt_question_snapshots`**

- `id` PK; `quiz_attempt_id` FK; `question_id` FK; `position`; `max_points` DECIMAL(7,2)
- `prompt_snapshot_json`; `options_snapshot_json` nullable; `scoring_key_snapshot_encrypted` nullable
- unique (`quiz_attempt_id`, `position`) and unique (`quiz_attempt_id`, `question_id`)
- Snapshot rows are immutable after attempt start. The scoring key snapshot must be encrypted at application level and accessed only by server-side scoring services.

**`quiz_attempt_answers`**

- `id` PK; `quiz_attempt_question_snapshot_id` FK unique
- `answer_json` JSON nullable; `saved_at`; `is_flagged` boolean default false
- `answer_json` stores submitted response only, never trusted score values.

Question security: student-facing queries must use an explicit serializer/DTO that excludes `is_correct`, private acceptable-answer rules, answer explanations when unreleased, and any secret scoring configuration. Do not serialize full Question or QuestionOption models directly to the student browser.

#### 5.3.6 Gradebook and assessment

**`grade_categories`**

- `id` PK; `course_offering_id` FK; `name`; `weight_percent` DECIMAL(5,2); `sort_order`; `is_required`; `status`
- Example categories may include formative, summative, practical, project, or school-defined categories; never hardcode the school formula.

**`grade_items`**

- `id` PK; `course_offering_id` FK; `grade_category_id` FK
- `title`; `assessment_type`: assignment, quiz, practical, manual
- `max_score` DECIMAL(7,2); `weight_within_category_percent` DECIMAL(5,2)
- `is_required`; `status`: draft, active, closed
- `published_at` nullable
- `assignment`/`quiz`/`practical_activity` rows reference this item by a nullable unique FK. The owning workflow creates it transactionally.

**`grade_entries`**

- `id` PK; `grade_item_id` FK; `student_user_id` FK users
- `raw_score` DECIMAL(7,2); `normalized_score` DECIMAL(7,2) nullable
- `feedback_text` nullable; `assessed_by` FK users; `assessed_at`
- `status`: draft, published, corrected, withheld
- `published_at` nullable; `correction_reason` nullable
- unique (`grade_item_id`, `student_user_id`)

**Grade calculation rules (baseline):**

1. Validate that category weights total exactly 100.00 before final-grade publication.
2. For each required category, validate that its active grade-item weights total exactly 100.00 before final calculation.
3. Normalize each score as `(raw_score / max_score) * 100`, applying the configured rounding rule at the final display/calculation boundary, not repeatedly at intermediate steps.
4. Category score is the weighted sum of its normalized item scores. If required items are missing, the category is incomplete; do not silently treat missing work as zero unless the school explicitly configures that policy.
5. Final score is the weighted sum of category scores using category weights.
6. The grading formula, missing-work policy, rounding scale, and grade scale must be configurable and versioned per course offering or academic context.
7. Any formula/configuration change after scores exist must be audited and should trigger a recalculation preview before saving.
8. A manual override must require an authorized actor, a reason, and an audit record.

The above is a configurable baseline, not a statement of the school's official grading policy. Obtain approval before production use.

#### 5.3.7 Attendance

**`course_meetings`**

- `id` PK; `course_offering_id` FK; `meeting_number`; `title` nullable
- `starts_at`; `ends_at`; `meeting_status`: scheduled, completed, cancelled
- unique (`course_offering_id`, `meeting_number`)

**`attendance_records`**

- `id` PK; `course_meeting_id` FK; `student_user_id` FK users
- `status`: present, late, sick, excused, absent
- `notes` nullable; `recorded_by` FK users; `recorded_at`; `corrected_by` nullable FK users; `correction_reason` nullable
- unique (`course_meeting_id`, `student_user_id`)
- enforce course enrollment eligibility in application logic and tests

#### 5.3.8 Vocational learning

**`practical_activities`**

- `id` PK; `course_offering_id` FK; `created_by` FK users; `grade_item_id` nullable unique FK grade_items
- `title`; `objectives_html`; `instructions_html`; `safety_notes_html` nullable
- `opens_at`, `due_at` nullable; `status`: draft, published, closed
- `rubric_id` nullable FK rubrics

**`practical_submissions`**

- `id` PK; `practical_activity_id` FK; `student_user_id` FK users
- `description` nullable; `status`; `submitted_at`; unique or versioned by activity/student according to the same revision rule as assignments

**`practical_submission_files`**

- `id` PK; `practical_submission_id` FK; `file_asset_id` FK file_assets

**`rubrics`**

- `id` PK; `course_offering_id` FK; `title`; `description` nullable; `status`

**`rubric_criteria`**

- `id` PK; `rubric_id` FK; `title`; `description` nullable; `max_points`; `sort_order`

**`rubric_scores`**

- `id` PK; `rubric_criterion_id` FK; `practical_submission_id` FK; `score`; `feedback` nullable; `assessed_by` FK users
- unique (`rubric_criterion_id`, `practical_submission_id`)

**`competencies`**

- `id` PK; `concentration_id` FK nullable; `code`; `name`; `description` nullable; `is_active`

**`course_competencies`**

- `id` PK; `course_offering_id` FK; `competency_id` FK; `learning_outcome` nullable
- unique (`course_offering_id`, `competency_id`)

Competency tracking must reference actual assessment evidence. Do not infer mastery solely from lesson views.

#### 5.3.9 Communication, notifications, settings, and audit

**`announcements`**

- `id` PK; `created_by` FK users; `title`; `body_html` sanitized
- `scope_type`: school, course, class_group, program
- `scope_id` nullable (validated against scope type)
- `status`: draft, published, archived; `published_at`; `expires_at` nullable

**`announcement_recipients`**

- `id` PK; `announcement_id` FK; `user_id` FK users; `read_at` nullable
- unique (`announcement_id`, `user_id`)
- For targeted announcements, materialize recipients at publish time or use a clearly tested scope resolver; do not let a stale scope silently change historical audience.

**`discussion_threads`**

- `id` PK; `course_offering_id` FK; `created_by` FK users; `title`; `status`: open, locked, archived

**`discussion_posts`**

- `id` PK; `thread_id` FK; `user_id` FK users; `body_html` sanitized; `parent_post_id` nullable FK discussion_posts; `status`

**`notifications`**

- Use Laravel's database notifications table or a documented compatible schema.
- Recipient is a user; notification payload must contain only safe identifiers and display data.
- Mark-read and listing operations must be scoped to authenticated recipient.

**`system_settings`**

- `id` PK; unique `key`; `value` JSON/text; `is_sensitive` boolean; timestamps
- Secrets should not be stored as ordinary settings. Use environment/secret manager instead.

**`audit_logs`**

- `id` PK; `actor_user_id` nullable FK users; `action`; `subject_type`; `subject_id` nullable
- `before_data` JSON nullable; `after_data` JSON nullable; `reason` nullable
- `ip_address` nullable; `user_agent` nullable; `occurred_at`
- append-only application behavior; no ordinary update/delete UI
- redact passwords, tokens, private answer keys, and unnecessary personal data before writing audit payloads
- index (`actor_user_id`, `occurred_at`), (`subject_type`, `subject_id`), and (`action`, `occurred_at`)

**`import_batches`** and **`import_rows`**

- record uploader, type, status, source filename metadata, row count, success count, failure count, and row-level validation messages
- imported records must be committed only after preview/validation and explicit confirmation
- never store passwords in import error reports

### 5.4 Migration creation order

The logical table catalogue above is grouped by feature, but migrations must respect foreign-key dependencies. Use this practical creation order (add a later migration to attach a foreign key when there is a genuine circular dependency):

1. `users`, `roles`, `permissions`, `role_user`, `permission_role`, and role-specific profile tables.
2. `file_assets` before any table that references school logos, course covers, or lesson resources; then `school_profiles`, `system_settings`, `audit_logs`, and import tables.
3. `academic_years`, `semesters`, `programs`, `concentrations`, `program_head_assignments`, `grade_levels`, `subjects`, `class_groups`, `student_enrollments`, `student_enrollment_transfers`, and `class_group_homeroom_assignments`.
4. `course_offerings`, `course_offering_teachers`, and `course_enrollments`.
5. `course_sections`, `lessons`, `lesson_resources`, and `lesson_progress`.
6. `grade_categories`, `grade_items`, and then source tables that reference grade items.
7. `assignments`, `assignment_submissions`, `submission_files`, question banks/questions/options, `quizzes`, `quiz_questions`, `quiz_attempts`, `quiz_attempt_question_snapshots`, and `quiz_attempt_answers`.
8. `course_meetings`, `attendance_records`, `rubrics`, `rubric_criteria`, practical activity/submission tables, `competencies`, and course-competency links.
9. Parent links, announcements/recipients, discussion tables, and notifications.

The migration order must be reflected by actual migration timestamps and verified by running all migrations from an empty database in CI.

### 5.5 Database relationship rules and lifecycle

- Foreign-key deletion behavior must be intentional. Use `RESTRICT` for academic history, grades, submissions, attempts, and audit dependencies.
- Use `CASCADE` only for true child records whose deletion is safe and never required for audit/history (for example, disposable draft child data may qualify after review).
- Deactivate users rather than deleting accounts that have academic records.
- Close/archive academic years and courses rather than removing them.
- Use transactions for student transfer, course enrollment sync, quiz finalization, grade change, parent-link approval/revocation, and imports.
- Use a dedicated service/action for every cross-table lifecycle transition.

### 5.6 Required indexes (baseline)

Add indexes for:

- all foreign-key columns;
- `users.username`, `users.email`, `student_profiles.student_number`, `teacher_profiles.employee_number`;
- `student_enrollments(student_user_id, academic_year_id)` and `(class_group_id, status)`;
- `course_offerings(academic_year_id, semester_id, class_group_id, status)`;
- `course_enrollments(student_user_id, status)` and `(course_offering_id, status)`;
- `lessons(course_section_id, status, sort_order)`;
- `assignments(course_offering_id, status, due_at)`;
- `assignment_submissions(assignment_id, student_user_id, status)`;
- `quizzes(course_offering_id, status, opens_at, closes_at)`;
- `quiz_attempts(quiz_id, student_user_id, status, expires_at)`;
- `grade_entries(grade_item_id, student_user_id, status)`;
- `attendance_records(course_meeting_id, student_user_id, status)`;
- `parent_student_links(parent_user_id, verification_status)` and `(student_user_id, verification_status)`;
- `notifications(notifiable_type, notifiable_id, read_at)` if Laravel database notifications are used.

Use `EXPLAIN` with realistic seeded data before adding compound indexes indiscriminately. Monitor slow queries in staging/production without exposing student content in logs.

---

## 6. Business Logic Specifications

### 6.1 Academic-year and enrollment lifecycle

**Create academic year:** validate date range, unique display name, and status. Only one year may be marked current. Changing the current year must be a controlled action with a confirmation summary.

**Student enrollment:** create one annual student enrollment per student and academic year. If a student changes class within the year, write a transfer history record and update the current class-group assignment transactionally. Do not delete the previous transfer record.

**Course enrollment synchronization:**

1. An admin creates/updates a course offering and assigns its class group.
2. The system verifies that course offering, semester, and class group refer to the same academic year.
3. The sync action finds active student enrollments in that class group for that academic year.
4. Eligible users receive a course enrollment with source `academic_sync`.
5. Users no longer eligible are marked withdrawn only according to a defined transfer/withdrawal policy; historical submissions/grades remain.
6. The action returns a reconciliation summary: enrolled, unchanged, withdrawn, skipped, and failed.
7. The operation is idempotent and safe to retry.

### 6.2 Course publication

- Course must have a valid subject, class group, semester, active academic year context, and at least one teacher.
- Course status must be draft before initial publication.
- Publish action validates roster synchronization and required course metadata.
- Publishing emits an after-commit event for notifications.
- Closing or archiving prevents new student activity but preserves historical records according to school policy.

### 6.3 Lesson progress

- A student must have active course enrollment and lesson availability.
- Marking a lesson complete uses a unique lesson/student record and is idempotent.
- If the lesson uses manual completion, only the student can mark it complete unless the teacher is authorized to correct it.
- If completion requires evidence, completion is granted only after the required evidence state is met.
- Progress percentages are informational and must not be treated as competency attainment.

### 6.4 Assignment submission state machine

```mermaid
stateDiagram-v2
    [*] --> Draft
    Draft --> Submitted: Student confirms submission
    Submitted --> Late: Submitted after due date when late is allowed
    Submitted --> Graded: Teacher grades
    Late --> Graded: Teacher grades
    Submitted --> Returned: Teacher requests revision
    Late --> Returned: Teacher requests revision
    Returned --> Submitted: Student resubmits within allowed window
    Graded --> [*]
```

Rules:

- Server validates that the assignment is published and within its opening/deadline policy.
- File uploads are first stored as pending/private assets; submission is confirmed only after all required files pass validation.
- Submission and submission-file rows are persisted in one transaction.
- A repeated submission request with the same idempotency key must not create a duplicate submission.
- The student sees a final confirmation only after persistence succeeds.
- Revisions create a new submission version/attempt; prior evidence remains retained.
- Teacher grading creates/updates the corresponding grade entry and writes an audit event.

### 6.5 Quiz and exam state machine

```mermaid
stateDiagram-v2
    [*] --> Scheduled
    Scheduled --> Available: Opens at
    Available --> InProgress: Eligible student starts
    InProgress --> Submitted: Student submits
    InProgress --> AutoSubmitted: Server expiry reached
    Submitted --> UnderReview: Manual items exist
    AutoSubmitted --> UnderReview: Manual items exist
    Submitted --> Graded: Auto-scored / no manual review
    AutoSubmitted --> Graded: Auto-scored / no manual review
    UnderReview --> Graded: Teacher completes review
    Graded --> Released: Result release policy allows
```

#### Attempt start

1. Authenticate student.
2. Authorize enrollment in the course offering.
3. Verify quiz is published, opens/closes within server-time window, and has attempts remaining.
4. Acquire a transaction/lock to prevent duplicate concurrent start requests.
5. Create one `quiz_attempts` row with incremented attempt number, `started_at` from server time, and `expires_at = min(started_at + duration, quiz.closes_at)`.
6. Generate a stable question order snapshot and option order snapshot if randomization is enabled.
7. Return only the attempt questions and safe option data; exclude answer keys.

#### Autosave answer

- Validate the attempt belongs to the authenticated student and has `in_progress` status.
- Validate the question is in the attempt snapshot.
- Validate answer payload against question type and option IDs.
- Store only answer content; do not accept score, correctness, or elapsed time from browser.
- Update `last_saved_at` using server time.
- Use transaction/optimistic version or equivalent to prevent stale requests overwriting newer data.
- Respond with confirmed save state only after DB commit.

#### Finalize attempt

- A student submit request and automatic expiry job must call the same finalization action.
- Acquire an atomic lock/transaction so only one finalization wins.
- Use server time to decide whether manual submission is still permitted.
- Score objective items using server-side answer keys.
- Mark essay/manual items for review.
- Persist attempt status and score snapshot.
- Create/update the canonical grade entry only after the grade policy says it is eligible.
- Emit result-release notification only when the result is actually released.
- A repeated submit/expiry job must return the already-finalized attempt rather than creating another result.

#### Exam resilience and integrity

- Use server-side timers; never trust client countdown for enforcement.
- Resume an in-progress attempt after refresh while `expires_at` has not passed.
- Show connection and save indicators.
- Retry failed autosaves with bounded backoff and safe idempotency; never claim a pending answer is saved.
- If the deadline passes while the user is offline, the server finalizes based on its stored answers.
- Do not implement invasive webcam/screen surveillance or claim that the app can fully prevent cheating.
- Do not expose answer keys, correct flags, explanations, or scoring internals before release.

### 6.6 Gradebook calculation

Use the grade calculation rules from PRD and Section 5.3.6. Implement a dedicated `GradeCalculator` service that accepts a versioned course assessment configuration and persisted grade entries.

The service must return:

- `is_complete`;
- validation messages for invalid/incomplete weights;
- category-level calculated scores;
- final score when valid;
- rounding metadata;
- configuration version/hash used for calculation.

Never calculate official grades only in the frontend. Save configuration changes and score changes with audit events. Provide a preview before changing a formula that affects existing students.

### 6.7 Attendance lifecycle

- Teacher opens a course meeting and records attendance for students currently enrolled in the course offering.
- The server verifies each student belongs to the course roster.
- Duplicate rows are blocked by unique constraints.
- Corrections require permission and a reason after the correction window.
- Parent/student views read only published/authorized attendance information.

### 6.8 Parent-student verification lifecycle

```mermaid
stateDiagram-v2
    [*] --> Pending: Link requested/created
    Pending --> Approved: Admin verifies relationship
    Pending --> Rejected: Admin rejects
    Approved --> Revoked: Admin revokes / access removed
    Rejected --> Pending: New request if school permits
```

- Parent link can be created by admin or through an invitation/request flow approved by the school.
- Parent cannot gain student access based only on entering a student number or guessing a URL.
- Admin approval records verifier and timestamp.
- Approved status is checked on every parent-data request, not cached indefinitely.
- Revocation immediately blocks subsequent requests and is audited.
- A parent can have multiple approved linked students; a student can have multiple approved guardians.
- Parent views use explicit read-only DTOs and do not expose private teacher notes or unreleased grades.

---

## 7. API and Route Specification

### 7.1 API strategy

- Main UI uses Laravel routes, Blade, and Livewire.
- A versioned REST API `/api/v1` is provided for future integration and selected asynchronous UI operations.
- API access uses Laravel Sanctum or an equivalently supported token mechanism only where external/session-independent clients require it.
- Do not create a second independent API business logic layer; controllers call the same domain actions/services as Livewire.
- All API responses use a stable envelope and appropriate HTTP status codes.

Suggested success envelope:

```json
{
  "data": {},
  "meta": {},
  "message": "Berhasil"
}
```

Suggested validation error envelope:

```json
{
  "message": "Data yang dikirim belum valid.",
  "errors": {
    "field_name": ["Pesan validasi."]
  }
}
```

Never expose stack traces, SQL errors, internal paths, secrets, or private model fields in API responses.

### 7.2 API endpoint baseline

| Method | Endpoint | Purpose | Authorization |
|---|---|---|---|
| GET | `/api/v1/me` | Current user summary | Authenticated |
| GET | `/api/v1/dashboard` | Role-scoped dashboard data | Authenticated + scoped |
| GET | `/api/v1/academic/years` | Academic years | Academic view |
| GET | `/api/v1/course-offerings` | Current user's course offerings | Scoped course view |
| GET | `/api/v1/course-offerings/{course}` | Course detail | Course policy |
| GET | `/api/v1/courses/{course}/lessons` | Lesson list | Course enrollment/teacher policy |
| GET | `/api/v1/lessons/{lesson}` | Lesson detail | Lesson policy |
| POST | `/api/v1/lessons/{lesson}/complete` | Mark lesson complete | Enrolled student |
| GET | `/api/v1/assignments` | Authorized assignment list | Scoped |
| POST | `/api/v1/assignments/{assignment}/submissions` | Submit assignment | Eligible student |
| GET | `/api/v1/assignments/{assignment}/submissions` | Teacher submission roster | Assigned teacher |
| POST | `/api/v1/quizzes/{quiz}/attempts` | Start an attempt | Eligible student |
| PUT | `/api/v1/quiz-attempts/{attempt}/answers/{question}` | Save an answer | Attempt owner |
| POST | `/api/v1/quiz-attempts/{attempt}/submit` | Finalize attempt | Attempt owner / expiry job |
| GET | `/api/v1/grades` | Current user's authorized grades | Scoped |
| GET | `/api/v1/attendance` | Current user's authorized attendance | Scoped |
| GET | `/api/v1/parent/children` | Linked students | Approved parent link |
| GET | `/api/v1/parent/children/{student}/summary` | Parent-visible child summary | Approved parent link |
| GET | `/api/v1/notifications` | Current user's notifications | Recipient only |
| PATCH | `/api/v1/notifications/{notification}/read` | Mark read | Recipient only |

### 7.3 HTTP semantics

- `200` success read/update;
- `201` created resource;
- `202` accepted background job;
- `204` successful no-content action;
- `401` unauthenticated;
- `403` authenticated but not authorized;
- `404` resource not found or intentionally concealed due to policy;
- `409` state conflict (already submitted, expired, duplicate action);
- `422` validation error;
- `429` rate limit;
- `500` generic internal error with correlation ID, no stack trace to client.

### 7.4 Pagination/filtering

- Use server-side pagination for user, class, course, submission, attendance, and report lists.
- Whitelist sortable columns; never pass raw user-controlled SQL/order expressions.
- Validate filter values and apply permissions before filters.
- Return pagination metadata with total/current page/per-page where meaningful.
- Export must apply exactly the same scope rules as the screen.

### 7.5 Upload API behavior

- Accept only configured file types and size limits.
- Validate extension, detected MIME type, and file content where practical; do not trust browser MIME headers.
- Generate safe server-side names; preserve original name only as display metadata.
- Store privately outside the public web root or on a private object-storage bucket.
- Mark file pending until validation/scanning completes; expose only `available` files.
- Download route must authorize relationship to the lesson/submission/resource.
- Apply quotas and rate limits to upload endpoints.

---

## 8. UI/UX and Frontend Specification

### 8.1 Design direction

**Primary: Academic Formal.** Use a professional school-oriented interface with a restrained palette, strong information hierarchy, clean tables, readable typography, consistent spacing, and clear status patterns.

**Supporting visual accents:** restrained EdTech vector illustrations may appear in login/onboarding, empty states, learning callouts, and selected student-facing areas. They must not overpower data-heavy admin, gradebook, attendance, or examination pages.

### 8.2 Design tokens

Create centralized CSS/Tailwind tokens. Suggested starting values (adjust after visual prototype and contrast verification):

| Token | Starting value | Usage |
|---|---|---|
| `color-brand-900` | `#17324D` | Primary navy / headings / navigation |
| `color-brand-700` | `#24527A` | Primary actions / links |
| `color-accent-600` | `#168A83` | Controlled accent / progress |
| `color-surface` | `#FFFFFF` | Main cards and panels |
| `color-background` | `#F4F6F9` | App background |
| `color-border` | `#DCE3EA` | Dividers and control borders |
| `color-text` | `#1E293B` | Main text |
| `color-muted` | `#64748B` | Secondary text |
| `color-success` | `#15803D` | Success states |
| `color-warning` | `#B45309` | Warning/late states |
| `color-danger` | `#B91C1C` | Errors/destructive states |

These are initial tokens, not a substitute for contrast testing. Ensure text and interactive controls meet the project's accessibility target.

### 8.3 Typography and iconography

- Use a highly readable sans-serif family (for example Inter or a system sans-serif fallback).
- Use consistent semantic text scales for page title, section heading, body, helper text, labels, and table values.
- Use one icon family consistently (Lucide is an acceptable option).
- Never use emoji as a substitute for essential navigation icons.
- Use a consistent icon size and stroke weight.

### 8.4 Layout standards

- Application shell: role-aware sidebar, top bar, breadcrumb/page title, notification entry, profile menu, and main content.
- Desktop sidebar may be fixed/collapsible; mobile uses a drawer.
- Tables: search, filters, sort, pagination, row actions, empty/loading/error states, and responsive treatment.
- Forms: logical grouping, inline validation, unsaved-change guard when needed, and clear save/cancel actions.
- Destructive actions: confirmation dialog and specific impact summary.
- Dashboard: actionable information, not decorative charts. Each chart has a text summary or accessible table equivalent.
- Learning pages: lesson navigation, clear reading width, attachment list, progress state, and next/previous lesson actions.
- Exam pages: distraction-reduced view, visible timer, question navigation, save state, submit confirmation, and accessibility support.

### 8.5 Required reusable components

- `AppShell`, `Sidebar`, `Topbar`, `Breadcrumbs`, `PageHeader`;
- `Button`, `IconButton`, `Input`, `Textarea`, `Select`, `DatePicker`, `FileUploader`;
- `DataTable`, `Pagination`, `FilterBar`, `SearchInput`, `BulkActionBar`;
- `StatusBadge`, `Alert`, `Toast`, `EmptyState`, `Skeleton`, `ConfirmDialog`;
- `StatCard`, `ProgressBar`, `ChartPanel`, `Timeline`, `Avatar`;
- `CourseCard`, `LessonNavigation`, `ResourceList`, `SubmissionStatus`, `GradeSummary`;
- `ExamTimer`, `QuestionNavigator`, `AnswerControl`, `SaveIndicator`;
- `ParentChildSwitcher`, `AttendanceSummary`, `AnnouncementCard`.

Components must support keyboard use and have consistent variants. Do not duplicate slightly different versions across roles.

### 8.6 Role-based page inventory

#### Shared

- Login, forgot/reset password, profile, notifications, help/empty/error states.

#### Admin

- Dashboard;
- school profile and settings;
- academic year/semester CRUD;
- program/concentration CRUD;
- grade level/class group CRUD;
- subject CRUD;
- teacher/student/parent account management;
- student enrollment and transfer;
- teacher assignment;
- course offering and roster;
- parent-link approval;
- announcements;
- reports and audit log (permission-limited).

#### Teacher

- dashboard;
- assigned course list and course workspace;
- course sections/lessons editor and preview;
- assignments list/editor/submission roster/submission review;
- question bank/question editor/quiz editor;
- exam monitoring and manual review;
- gradebook/category settings/grade release;
- course meetings and attendance;
- practical activities/rubrics;
- announcements/discussion.

#### Student

- dashboard;
- course list/course workspace;
- lesson detail/resource view/progress;
- assignment list/detail/submission history;
- exam list/exam attempt/result review;
- grade summary;
- attendance history;
- announcements and notifications.

#### Parent

- dashboard;
- linked child selector;
- child learning summary;
- published grades;
- attendance summary;
- assignment status/due work;
- school announcements and notifications.

#### School leaders

- dashboard scoped to authorized school/program/class data;
- course/activity monitoring;
- aggregate attendance and grade summaries;
- reports and export.

### 8.7 Frontend behavior rules

- Use Livewire for server-driven UI interactions and Blade for layout/templates.
- Use small JavaScript modules only when needed for browser-native interactions (for example, a timer display, upload progress, or accessible focus management). Server remains authoritative.
- Do not load Alpine separately if the selected Livewire setup already initializes its required Alpine instance.
- Livewire public properties are untrusted input; validate and authorize every action.
- Avoid returning full Eloquent models containing hidden/private attributes to the browser.
- Prevent duplicate submissions with disabled/pending UI and server-side idempotency.
- Always provide loading, success, and error feedback.

---

## 9. File Storage and Content Security

### 9.1 Storage design

- Default all student submissions, exam-related assets, private lesson files, and administrative documents to private storage.
- Public storage is allowed only for approved non-sensitive school assets (for example public logo or a deliberately public banner).
- Store metadata in `file_assets`; store bytes on local private storage in development and private disk/object storage in production.
- Use generated random filenames. Never use user-supplied paths.
- Configure upload maximum size and allowed types centrally.
- Support file deletion/retention through a controlled service that checks references before deletion.

### 9.2 Content sanitization

- Rich text must be sanitized using a maintained allowlist sanitizer.
- Remove scripts, event handlers, unsafe URLs, unsafe embedded content, and unsupported tags/attributes.
- External embeds must use an allowlist of provider domains and safe embed configuration.
- Avoid rendering unsanitized student/teacher HTML directly.

### 9.3 File upload validation

1. Validate authenticated user and permission.
2. Validate size and extension allowlist.
3. Detect MIME type server-side.
4. Generate safe storage path.
5. Store to private temporary location.
6. Perform configured malware/file scanning when infrastructure is available.
7. Mark `available` only when accepted.
8. Associate the file with the target resource after the resource transaction passes.
9. Log outcome without leaking file content.

---

## 10. Security Requirements and Threat Controls

### 10.1 Security baseline

- Follow secure defaults in Laravel and avoid disabling CSRF, escaping, session protections, or password hashing.
- Enforce authentication and policy authorization on every protected endpoint and Livewire action.
- Use parameterized ORM/query-builder operations; avoid raw SQL concatenation.
- Validate request input on the server and use allowlists for sort/filter/enum values.
- Escape output by default; sanitize the subset of rich text that is intentionally rendered as HTML.
- Apply rate limiting to login, password reset, uploads, exam start/submit, and other abuse-sensitive endpoints.
- Use HTTPS in production.
- Keep dependencies patched and run dependency security audits in CI.
- Restrict database user privileges; application user must not have administrative DB privileges.
- Keep backups encrypted at rest where supported and restrict access.
- Do not expose debug mode, detailed errors, internal storage paths, or stack traces in production.

### 10.2 Threat/control matrix

| Threat | Required control | Verification |
|---|---|---|
| IDOR / horizontal privilege escalation | Resource policies, scoped queries, opaque external IDs where useful | Attempt to access another student's/course/parent record |
| Privilege escalation | Server-side permission checks and controlled role assignment | Attempt direct role/permission mutation |
| SQL injection | ORM/parameterized queries and sort/filter allowlists | Security test and code review |
| XSS | Blade escaping, rich-text sanitization, CSP where practical | Stored/reflected XSS test payloads |
| CSRF | Framework CSRF protection for state-changing web requests | Cross-origin request tests |
| Session theft/fixation | Secure cookies, session regeneration, expiry, HTTPS | Session security review |
| Brute-force login | Throttling, generic errors, optional MFA for privileged roles | Repeated failed-login test |
| Insecure file access | Private storage and per-resource authorization | Try downloading with unrelated account/guest |
| Malicious upload | MIME/content validation, random names, size limits, optional scanning | Upload invalid/mismatched file cases |
| Exam answer leakage | DTO allowlist and separate scoring logic | Inspect student API/Livewire payloads |
| Exam time manipulation | Server-generated expiration and finalization | Change local clock/devtools and verify result |
| Duplicate actions | Transactions, unique constraints, idempotency keys | Replay requests concurrently |
| Sensitive log exposure | Redaction and log access control | Inspect logs after test flows |
| Backup compromise | Encryption, restricted destination, access review | Restore drill and access review |
| Dependency compromise | Lockfiles, audit, update review | CI dependency audit |

### 10.3 Sensitive data rules

- Do not log passwords, password reset tokens, session IDs, access tokens, question answer keys, or full private submission content.
- Do not include raw student personal data in exception messages, analytics tools, or third-party error reporting unless explicitly approved and minimized.
- Limit parent views to approved fields.
- Use a dedicated DTO/resource for parent output, student output, teacher output, and admin output where privacy differs.
- Use audit payload allowlists; do not serialize full models into before/after snapshots.

### 10.4 Security headers and browser policy

Configure appropriate production headers where compatible with Livewire and required assets:

- Content-Security-Policy (start in report-only, then enforce after testing);
- Strict-Transport-Security on HTTPS domains;
- X-Content-Type-Options: nosniff;
- Referrer-Policy with a restrictive value;
- frame restrictions / `frame-ancestors` policy;
- suitable Permissions-Policy.

Do not copy a strict CSP blindly; verify Livewire/Vite asset behavior and approved embed requirements first.

### 10.5 Security incident handling

- Maintain a documented contact/escalation path for suspected exposure or account compromise.
- Provide a process to disable affected accounts/tokens, preserve relevant audit/log evidence, rotate secrets, restore from known-good backups if needed, and notify school leadership according to approved policy.
- Do not delete relevant audit data during incident investigation.

---

## 11. Performance, Reliability, and Scalability

### 11.1 Performance controls

- Eager-load relationships to avoid N+1 queries.
- Paginate large lists.
- Use query scopes for repeated permission filters.
- Index high-volume filters and foreign keys.
- Cache safe, non-user-specific reference data (programs, subjects, current academic settings) with explicit invalidation.
- Avoid caching private student views across users unless cache keys include all access dimensions and invalidation is proven.
- Run exports, large reports, reminders, and file processing in queues.
- Use streaming/chunked exports for large records.
- Keep dashboard queries aggregated and bounded by date/academic scope.
- Set reasonable database and HTTP timeouts.

### 11.2 Reliability controls

- Use database transactions for multi-table operations.
- Use idempotency and unique constraints for repeated browser/network requests.
- Queue retry policy must use bounded retries and failure visibility; poison jobs must not retry forever.
- Maintain failed-job monitoring and a documented retry process.
- Store uploads before linking them to domain records, and clean abandoned temporary uploads with a scheduled job.
- The system must show clear pending/error states for interrupted network operations.

### 11.3 Capacity planning

Do not guess final server size. Collect:

- total active students;
- total teachers/admins/parents;
- expected concurrent users in normal learning;
- peak concurrent exam starts and autosaves;
- average and maximum upload size;
- expected storage growth per semester/year;
- report/export frequency.

Run load tests against expected peak patterns, especially simultaneous quiz starts, frequent autosaves, and result release. Size web workers, PHP-FPM, queue workers, Redis, database resources, and storage based on measurement.

### 11.4 Target service levels (initial planning values)

- RPO target: at most 24 hours for ordinary daily backup baseline; improve for critical periods if school requires it.
- RTO target: within 8 hours for a documented baseline recovery scenario.
- Availability target: agree with school and hosting provider before production; do not promise an SLA without monitoring and operational support.
- Critical exam periods may require a more frequent backup/checkpoint strategy and pre-event load validation.

These are planning targets and must be approved by the school/operator.

---

## 12. Background Jobs and Scheduler

Use Laravel Queue and Scheduler for:

| Job / schedule | Purpose | Safety rule |
|---|---|---|
| `SendNotificationJob` | Deliver in-app/email notifications | Idempotent recipient-event pair |
| `SendAssignmentReminderJob` | Remind students about approaching deadlines | Re-check assignment status and user eligibility at execution time |
| `FinalizeExpiredQuizAttemptsJob` | Finalize expired attempts | Lock and call shared finalization action; safe to repeat |
| `GenerateReportExportJob` | Generate CSV/XLSX/PDF exports | Re-authorize requester and scope at job start |
| `ProcessUploadedFileJob` | Scan/validate/process uploaded file | Keep private until approved |
| `SyncCourseEnrollmentsJob` | Sync roster changes | Idempotent and transactionally reconciled |
| `CleanTemporaryUploadsJob` | Remove abandoned upload temp files | Never delete a file still referenced by a live record |
| `AggregateDashboardMetricsJob` (optional) | Precompute heavy aggregates | Cache key includes academic scope and invalidation |
| `BackupVerificationJob` (if integrated) | Verify backup artifact metadata | Report failure to operator; never claim success without verification |

Run Laravel scheduler through the server cron/system scheduler using the documented Laravel schedule entry. Queue workers must run under a process manager (for example Supervisor or systemd) and be restarted safely during deployment.

---

## 13. Reporting and Export Specification

### 13.1 Core reports

- student roster by academic year/class group;
- teacher teaching assignments;
- course roster;
- lesson completion/progress;
- assignment submission status;
- quiz attempt and result summary;
- course gradebook;
- attendance by course/class/student;
- parent-linked student summary (parent view only);
- program-level learning summary;
- audit activity for authorized operators.

### 13.2 Export formats

- CSV/XLSX for tables and raw operational data;
- PDF for formal school-facing summaries where layout is required.
- Export format and columns must be documented per report.
- Export must respect current filters and permission scope.
- Export files are private, have expiration/cleanup policy, and are downloadable only by the requester/authorized staff.
- Long exports run in a queue and notify the requester when ready.

---

## 14. Testing and Quality Assurance Strategy

### 14.1 Test layers

1. **Unit tests:** grade calculator, enrollment reconciliation, exam scoring, date/window rules, validators, and state transition logic.
2. **Feature tests:** authentication, CRUD, workflows, file authorization, parent portal, course access, announcements, notifications.
3. **Authorization tests:** positive and negative tests for every role and scope.
4. **Integration tests:** database transactions, queue dispatch, notification creation, file storage, import/export, scheduler jobs.
5. **UI/browser tests:** critical journeys for admin, teacher, student, and parent at desktop/mobile viewport sizes.
6. **Security tests:** IDOR, XSS, CSRF behavior, injection, rate limiting, upload restrictions, hidden answer-key exposure, session behavior.
7. **Performance/load tests:** course roster, dashboard, concurrent autosave, exam submission, reporting, file uploads.
8. **Accessibility review:** keyboard navigation, focus, labels, contrast, screen reader semantics, responsive behavior.
9. **Backup/restore test:** restore a backup into an isolated environment and verify record/file consistency.

### 14.2 Mandatory test scenarios

**Authentication and access**
- inactive user cannot sign in;
- forced password change is enforced;
- teacher cannot open a course not assigned to them;
- student cannot view another student's grade/submission/attendance;
- parent cannot access unlinked, pending, rejected, or revoked student;
- program head cannot access an unrelated program's student details;
- school admin cannot access Super Admin-only system secrets if separated by permission.

**Academic data**
- invalid semester/year mismatch is rejected;
- duplicate student enrollment for same academic year is rejected;
- class transfer creates transfer history;
- course roster synchronization is idempotent;
- archived course preserves historical scores/submissions.

**Learning and files**
- draft lesson is invisible to student;
- private file is inaccessible to guest/unrelated user;
- sanitized lesson content strips unsafe markup;
- repeated completion request does not duplicate progress.

**Assignments**
- student can submit within allowed window;
- late policy is applied by server time;
- duplicate submit request does not duplicate submission;
- teacher outside course cannot grade;
- revision preserves prior submission evidence.

**Exams**
- only eligible student can start;
- max attempt count is enforced under concurrent requests;
- browser clock manipulation cannot extend time;
- answer payload cannot set score/correctness;
- answer key is absent from student payload;
- autosaved answer survives refresh;
- expired attempt is finalized once;
- result release policy is enforced.

**Grades and attendance**
- invalid weight sum prevents final grade calculation;
- missing required score is not silently converted to zero unless policy says so;
- published grade change is audited;
- duplicate attendance is blocked;
- late correction requires reason and permission.

**Parent portal**
- parent sees only approved linked students;
- multiple linked children can be selected safely;
- parent cannot submit an assignment or change student profile;
- revocation immediately removes access.

### 14.3 Definition of test completion

- Every P0 requirement has at least one positive acceptance test and relevant negative authorization test.
- All migrations run from an empty database and can seed development data.
- Test suite passes in CI before merge.
- No failing or skipped critical security test is accepted without documented approval.
- Manual UAT checklist is completed by representative school users in staging.

### 14.4 Development seed data

Create clearly fictional demo data for development only:

- one sample school profile;
- one current and one archived academic year;
- sample semesters;
- sample programs/concentrations (editable, not hardcoded domain constants);
- grade levels X/XI/XII;
- class groups;
- fictional Admin, Teacher, Student, Homeroom Teacher, Program Head, Principal, and Parent accounts;
- course offerings, lessons, assignments, quizzes, attendance, grades, announcements, and parent links.

Use obvious development-only credentials documented in a local setup file or printed once by the seeder. Never seed production with shared default passwords. Never use real student names or data in fixtures/screenshots.

---

## 15. Deployment and System Administration

### 15.1 Recommended production topology

```mermaid
flowchart TB
    B[Browser] --> TLS[DNS + TLS]
    TLS --> NG[Nginx]
    NG --> PHP[PHP-FPM / Laravel Web]
    PHP --> DB[(MySQL 8.4 LTS)]
    PHP --> REDIS[(Redis)]
    PHP --> PRIVATE[Private File Storage]
    REDIS --> WORKER[Queue Workers]
    WORKER --> DB
    WORKER --> PRIVATE
    WORKER --> MAIL[Email Provider - optional]
    CRON[Scheduler / Cron] --> PHP
    DB --> BACKUP[Encrypted Off-server Backup]
    PRIVATE --> BACKUP
```

A single VPS can host web, queue, database, and Redis at early scale, but database and Redis should be isolated or moved to managed services when capacity/availability requirements justify it. Do not expose MySQL or Redis publicly.

### 15.2 Server requirements

- Supported Linux distribution maintained by the hosting provider.
- Nginx or another supported web server configured to serve only `public/`.
- PHP-FPM with required extensions and production OPcache settings.
- MySQL 8.4 LTS using InnoDB, restricted network access, and least-privilege application user.
- Redis for production cache/queue where feasible.
- Queue worker process manager (Supervisor/systemd).
- Scheduler cron entry.
- TLS certificate and automatic renewal monitoring.
- Sufficient private storage and backup capacity.
- Monitoring for CPU, memory, disk, DB connections, queue depth, HTTP errors, and TLS expiry.

### 15.3 Deployment procedure

1. Prepare production environment and secrets outside source control.
2. Provision database, private storage, cache/queue, email (if enabled), and backup destination.
3. Deploy reviewed code artifact from the approved branch/tag.
4. Install locked Composer and frontend dependencies using production-safe commands.
5. Build frontend assets.
6. Run database migrations in a controlled maintenance/deployment step after a verified backup.
7. Run config/route/view cache commands appropriate to the application.
8. Set correct file permissions; do not make the whole project writable.
9. Restart queue workers gracefully.
10. Run health checks and smoke tests.
11. Verify login, role dashboards, course access, file upload/download, notifications, and scheduler/queue status.
12. Monitor logs and metrics after release; document rollback steps.

### 15.4 Backup and recovery

Baseline backup plan (final retention requires school approval):

- daily database backup;
- regular private file-storage backup;
- encrypted off-server copy;
- restricted backup credentials;
- backup integrity check;
- restore drill at least monthly during pilot/early operation, then frequency approved by operator;
- document recovery order: database, private storage, application version/config, queue/scheduler, smoke test.

A backup is not considered successful merely because a command exited. Verify artifact creation, size/checksum, retention destination, and periodic restore.

### 15.5 Monitoring and logs

Monitor:

- web request errors and latency;
- database connections, slow queries, and disk utilization;
- queue depth, failed jobs, and worker heartbeat;
- scheduler heartbeat;
- file storage capacity and upload failures;
- backup completion and restore test status;
- TLS certificate expiry;
- suspicious login/permission-denied spikes.

Logs must be structured where practical, timestamped, access-controlled, rotated, and redacted. Set retention based on school policy and operational needs. Avoid recording private lesson/student file contents.

### 15.6 Environments

- **Local:** developer machine, fictional seed data, debug enabled, local mail driver.
- **Test/CI:** isolated database and storage; no production credentials.
- **Staging:** production-like configuration with synthetic or anonymized data; UAT and load/security testing.
- **Production:** debug disabled, HTTPS, least privilege, monitored queues, verified backups, restricted operations.

Never copy production personal data into local or staging environments without explicit authorization, minimization, and protection.

---

## 16. CI/CD and Repository Standards

### 16.1 Pull request checks

- Composer dependency validation and audit;
- PHP formatting/linting/static analysis as configured;
- migration boot test from empty database;
- unit and feature test suite;
- frontend build;
- frontend lint/type checks if JavaScript/TypeScript is added;
- secret scanning;
- review of migration impact and permission changes.

### 16.2 Branch and commit guidance

Suggested branches:

- `main`: production-ready;
- `develop`: integrated development (optional for solo project);
- `feature/<module>-<short-description>`;
- `fix/<issue>-<short-description>`.

Use descriptive commits. Keep migrations and tests with the feature they support. Do not commit `.env`, uploaded student files, generated exports, database dumps, build artifacts that are not part of the chosen deployment strategy, or private keys.

### 16.3 Documentation to maintain

At minimum:

- `README.md`: setup and run instructions;
- `PRD.md`: product requirements;
- `SPEC.md`: this technical contract;
- `docs/ERD.md` or equivalent: updated database diagram;
- `docs/ROLE-PERMISSION-MATRIX.md`: action-level authorization map;
- `docs/OPERATIONS.md`: deployment, queue, scheduler, backup, recovery;
- `docs/TEST-PLAN.md`: test scenarios and UAT status;
- `.env.example`: safe non-secret defaults.

---

## 17. Implementation Roadmap and Technical Exit Criteria

### Phase 0 — Foundation

Build scaffold, environment, design tokens, shared UI components, authentication, role/permission schema, policies, school profile, audit service, CI, and base test suite.

Exit criteria:
- fresh install works;
- migrations and seeders run;
- login and logout work;
- role-based dashboards render;
- unauthorized route/action tests pass;
- design system documented.

### Phase 1 — Academic core

Build academic years, semesters, programs/concentrations, grade levels, class groups, subjects, student/teacher profiles, student enrollment and transfer history, teacher assignments, course offerings, and course enrollment synchronization.

Exit criteria:
- admin configures a complete academic context;
- roster synchronization is idempotent;
- transfers preserve history;
- teacher/student scope tests pass.

### Phase 2 — Learning delivery

Build course workspace, sections, lessons, resources, private file storage, progress, announcements, and student course navigation.

Exit criteria:
- teacher publishes a lesson;
- enrolled student can access it;
- non-enrolled student cannot access it;
- private file tests pass.

### Phase 3 — Assignment and examination

Build assignments/submissions/revisions, question banks, quizzes, attempts, autosave, timer/finalization, scoring, manual review, grade categories/items/entries, and release policy.

Exit criteria:
- assignment submission lifecycle works end-to-end;
- exam state machine and concurrency tests pass;
- answer keys are not exposed;
- grade calculation and audit tests pass.

### Phase 4 — Attendance and parent portal

Build course meetings, attendance, parent accounts/links/approval, parent read-only dashboard, notifications, and initial reports.

Exit criteria:
- attendance and parent access scope tests pass;
- link revocation is immediate;
- parent output excludes prohibited fields.

### Phase 5 — Vocational modules and advanced reporting

Build practical activities, rubrics, competencies, project workflows, PKL/Teaching Factory as approved, analytics, and export jobs.

Exit criteria:
- practical evidence and assessment are linked to the correct course/student;
- no duplicated grade source of truth;
- export scope tests pass.

### Phase 6 — Production hardening

Security review, accessibility review, load testing, observability, backup/restore drill, UAT, operational runbook, final production deployment.

Exit criteria:
- all P0 PRD criteria pass;
- no unresolved critical/high security findings;
- backup restore succeeds;
- school approves production readiness.

---

## 18. Acceptance Mapping

Every PRD requirement ID must map to an implementation artifact and test. Maintain a requirement traceability table such as:

| PRD ID | Domain module | Main implementation | Required test |
|---|---|---|---|
| IAM-001..011 | Identity | Auth pages, user actions, policies | Login/account/role feature tests |
| ACA-001..012 | Academic | Academic models/actions/pages | Date, enrollment, transfer tests |
| CRS-001..008 | Teaching/Learning | Course offering and enrollment actions | Roster and scope tests |
| LRN-001..009 | Learning/Files | Lesson/resource/progress actions | Publish, progress, private-file tests |
| ASN-001..011 | Assignment | Submission workflow | Deadline, revision, idempotency tests |
| EXM-001..013 | Examination | Question bank and attempt engine | Timer, autosave, scoring, exposure tests |
| GRD-001..010 | Assessment | Grade calculator and gradebook | Weight, release, audit tests |
| ATT-001..008 | Attendance | Meeting and record workflow | Eligibility, uniqueness, correction tests |
| VOC-001..009 | Vocational | Practical and competency workflows | Evidence, rubric, grade integration tests |
| COM-001..008 | Communication | Announcement and notification services | Audience, scope, duplicate-delivery tests |
| PAR-001..009 | Parent Portal | Relationship workflow and DTOs | Approved/revoked link isolation tests |
| RPT-001..010 | Reporting | Dashboards and report queries | Aggregation and export-scope tests |
| SYS-001..007 | System/Audit | Settings, audit, operations | Audit, archival, restore tests |

Update this map when requirements are split or changed. A requirement must not be marked complete based only on a visible UI control.

---

## 19. Antigravity Implementation Instructions (Mandatory)

Use the following instructions as the operating contract for any coding agent implementing this project.

### 19.1 Before coding

1. Read `PRD.md` and this complete `SPEC.md` before creating or modifying code.
2. Inspect the existing repository, framework version, PHP version, installed packages, current migrations, and existing UI. Do not overwrite or remove existing project work without a clear reason.
3. If the repository is empty, initialize the agreed Laravel 13 stack. If it already contains a compatible Laravel project, adapt it carefully rather than rebuilding unnecessarily.
4. Check actual installed toolchain compatibility. Do not assume package versions from memory; verify official package documentation and lockfile compatibility.
5. Produce a concise implementation plan with phases, files/modules, migrations, and tests. Start with Phase 0 and complete a working slice before moving on.
6. Keep a task checklist and update it as work is completed. Do not claim a feature is done until it is implemented and tested.

### 19.2 During implementation

- Follow the PRD and SPEC as the source of truth.
- Use clean, modular Laravel conventions and the domain boundaries in this document.
- Implement database migrations, constraints, factories, and tests with each domain feature.
- Use real persisted data and real workflows. Do not use hardcoded dashboard numbers, fake submit buttons, placeholder success messages, or in-memory-only state as final functionality.
- Use fictional seed data only in local/test environments.
- Build the shared Academic Formal design system before creating many pages.
- Use restrained EdTech vector illustrations only in the specific supporting areas defined by the PRD.
- Implement server-side authorization before exposing data in the UI.
- Use policies and scoped queries; never rely on hidden menu items alone.
- Keep student/parent views privacy-specific; do not return raw models with sensitive fields.
- Use transactions and unique constraints for enrollment sync, exam attempts, submissions, grade changes, and parent links.
- Use server time for exam and deadline enforcement.
- Protect uploads with validation and private storage.
- Add loading, empty, error, success, and validation states.
- Make layouts responsive and test mobile behavior.
- Do not install unnecessary or incompatible packages.
- Do not add AI grading, public self-registration, multi-tenancy, or unrelated modules unless explicitly approved.
- Do not invent official school grading rules, curriculum structures, or data retention periods.

### 19.3 After each feature

1. Run relevant tests.
2. Run the full test suite at phase boundaries.
3. Run migrations against a fresh test database.
4. Review authorization and data leakage cases.
5. Review desktop and mobile UI states.
6. Check logs for warnings/errors.
7. Update the PRD traceability table and technical documentation if behavior changed.
8. Report exactly what is implemented, what tests ran, what passed/failed, and any unresolved issue.

### 19.4 Completion rules

The agent must never:

- claim a feature is complete when it is only a mockup;
- claim a test passed if it was not run;
- hide failing tests or suppress errors to make a page appear successful;
- hardcode production credentials or default administrator passwords;
- expose student records or files publicly for convenience;
- bypass authorization to make a workflow work;
- delete historical academic data to simplify a migration;
- replace a documented workflow with a different one without recording and approving the change.

### 19.5 First implementation task

Start with Phase 0 only:

- inspect repository and environment;
- initialize/verify Laravel 13, Livewire 4, Tailwind CSS 4, MySQL connection;
- establish directory/module conventions;
- create base migrations for users/roles/permissions and school profile/settings;
- create policies and role-aware application shell;
- implement login/logout/forced password change;
- create Academic Formal design tokens and core reusable components;
- create fictional development seeders;
- add tests for authentication, role dashboard access, and denied unauthorized routes;
- document local setup in README.md.

Do not build all remaining modules in one unreviewed generation. Finish Phase 0, verify it, then proceed to Phase 1.

---

## 20. Official Technical References

Re-check these references during implementation because framework and package documentation can change:

- Laravel 13 release and support policy: https://laravel.com/docs/13.x/releases
- Laravel deployment requirements: https://laravel.com/docs/13.x/deployment
- Livewire 4 installation: https://livewire.laravel.com/docs/4.x/installation
- Livewire 4 quickstart: https://livewire.laravel.com/docs/4.x/quickstart
- MySQL 8.4 release model: https://dev.mysql.com/doc/refman/8.4/en/mysql-releases.html
- MySQL 8.4 reference manual: https://dev.mysql.com/doc/refman/8.4/en/
- Tailwind CSS documentation: https://tailwindcss.com/docs
- WCAG 2.2: https://www.w3.org/TR/WCAG22/

---

## Appendix A — Initial State Enumerations

Use PHP backed enums or equivalent typed constants. Keep stored values stable; translate display labels through localization files.

| Entity | Allowed values |
|---|---|
| User status | active, inactive, suspended |
| Academic year | draft, active, closed, archived |
| Semester | planned, active, closed, archived |
| Student enrollment | active, transferred, completed, withdrawn |
| Course offering | draft, published, archived, closed |
| Lesson | draft, published, archived |
| Assignment | draft, published, archived |
| Assignment submission | draft, submitted, late, returned, graded, withdrawn |
| Quiz | draft, published, archived |
| Quiz attempt | in_progress, submitted, auto_submitted, under_review, graded, void |
| Grade category | draft, active, closed |
| Grade item | draft, active, closed |
| Grade entry | draft, published, corrected, withheld |
| Attendance | present, late, sick, excused, absent |
| Parent link | pending, approved, rejected, revoked |
| File scan | pending, clean, rejected, not_required |
| File status | uploading, available, rejected, deleted |

## Appendix B — Required Seed Accounts (Development Only)

Create fictional accounts for each role so the team can verify dashboards and access boundaries. The seeder may print development credentials once to the local console or document them in a git-ignored local file. Do not use shared demo credentials in production and do not use real personal details.

Suggested development username patterns:

- `dev.superadmin`
- `dev.admin`
- `dev.principal`
- `dev.curriculum`
- `dev.programhead`
- `dev.teacher`
- `dev.homeroom`
- `dev.student`
- `dev.parent`

The seed data must include at least two students in different class groups and at least one parent linked to only one of them, so negative parent-access tests can be demonstrated.

## Appendix C — Change Control

Any change to a confirmed product decision, academic lifecycle, grade formula, authorization rule, parent visibility, exam timing, database ownership, or deployment architecture must:

1. identify the affected PRD requirement(s) and SPEC section(s);
2. state the reason and impact;
3. update both documents if the change affects product behavior and technical design;
4. add/update migrations and tests as needed;
5. receive school/product owner approval before production release.
