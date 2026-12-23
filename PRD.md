# Product Requirements Document (PRD)

## SMK Mutuharjo Learning

| Metadata | Value |
|---|---|
| Product | SMK Mutuharjo Learning |
| Document | Product Requirements Document |
| Version | 1.0.0 |
| Status | Baseline for implementation |
| Product type | Single-school web-based Learning Management System (LMS) |
| Primary language | Bahasa Indonesia |
| Timezone | Asia/Jakarta (WIB) |
| Primary design direction | Academic Formal |
| Supporting visual language | Restrained EdTech vector illustrations for onboarding, empty states, and selected learning moments |
| Primary audience | School administrators, school leaders, teachers, students, parents/guardians |
| Technical reference | See `SPEC.md` |

> **Instruction for implementation:** This PRD defines what the product must do and why. `SPEC.md` defines how it must be built. When a detail is not explicitly specified, follow the conventions and decision rules in `SPEC.md`; do not invent a new workflow that conflicts with either document. Record material ambiguities as an implementation question rather than silently changing the product.

---

## 1. Executive Summary

SMK Mutuharjo Learning is a centralized digital learning and academic activity platform for one vocational high school (SMK). It connects school administration, academic structure, teachers, students, parents/guardians, learning content, assignments, quizzes/examinations, attendance, competency-oriented practical learning, grades, announcements, and academic reporting.

The product is not intended to be a public course marketplace or a multi-tenant SaaS platform. It is a private school platform in which one school controls its academic year, semesters, programs/concentrations, class groups, subjects, teaching assignments, course offerings, and user accounts.

The system must support the characteristics of vocational education: theoretical instruction, practical activities, projects, competency evidence, and (in a later phase) PKL/internship records. It must remain straightforward for general users and efficient for teachers and administrators who manage many students and classes.

### 1.1 Product vision

Make school learning activities easier to organize, deliver, monitor, assess, and report through one secure, consistent, and accessible digital platform.

### 1.2 Product mission

1. Provide each user with a role-appropriate workspace.
2. Make academic relationships explicit and reusable instead of duplicating school data.
3. Give teachers reliable tools to publish learning content, assess students, and provide feedback.
4. Give students a clear view of their learning responsibilities and progress.
5. Give parents/guardians a safe, read-only view of their linked child's relevant progress.
6. Give school leaders accurate, permission-filtered academic summaries.
7. Protect student information, grades, submitted work, and school records.

### 1.3 Product principles

- **Academic data first:** no course, class, score, or attendance record exists outside a valid academic context.
- **Least privilege:** every role receives only the access required for its duties.
- **One authoritative record:** avoid duplicate sources of truth.
- **Teacher-friendly:** common workflows require minimal navigation and clear feedback.
- **Student clarity:** due dates, statuses, feedback, and next actions must be obvious.
- **Parent transparency with privacy:** parents can only view students whose relationship has been verified and approved.
- **Vocational relevance:** practical work and competency evidence are first-class learning concepts.
- **Auditability:** important administrative and assessment changes can be traced.
- **Progressive delivery:** implement a stable core before advanced modules.

---

## 2. Background and Problem Statement

School learning information is often distributed across messaging groups, paper records, spreadsheets, file storage, and separate classroom tools. This makes it difficult to maintain consistent class membership, track submissions, summarize scores, and communicate progress to families.

SMK Mutuharjo Learning addresses these problems by establishing one controlled platform for:

- academic structure and user assignment;
- course delivery and learning resources;
- assignments, quizzes, examinations, and practical activities;
- attendance, grades, and competency progress;
- announcements and notifications;
- parent/guardian monitoring;
- academic dashboards and reports.

The platform must not assume a single curriculum structure is permanently fixed. Academic years, semesters, programs, concentrations, class groups, subjects, assessment categories, and grading rules must be configurable by authorized school administrators.

---

## 3. Goals, Non-Goals, and Success Measures

### 3.1 Product goals

| ID | Goal | Expected outcome |
|---|---|---|
| G-01 | Centralize school learning operations | Core academic and learning records are available from one platform. |
| G-02 | Reduce repetitive administration | Reusable academic data and bulk import reduce repeated manual entry. |
| G-03 | Improve learning delivery | Teachers can organize lessons and resources by course and class. |
| G-04 | Improve assessment workflow | Assignment and examination submissions can be assessed and reported reliably. |
| G-05 | Make student progress visible | Students can see learning status, scores, attendance, and feedback. |
| G-06 | Include parents/guardians safely | Approved guardians can view permitted information about linked students. |
| G-07 | Support vocational learning | Practical activities and competency assessment can be recorded. |
| G-08 | Support school monitoring | Leaders can view accurate summaries within their scope. |
| G-09 | Protect school data | Authorization, auditing, secure file access, backup, and testing are required. |

### 3.2 Non-goals for the initial release

The following are not required for the first production release unless explicitly approved as a scope change:

- multi-school tenancy or public self-registration for unrelated schools;
- public course sales, payments, subscriptions, or marketplace functions;
- native Android/iOS applications (the web application must be responsive);
- live video conferencing or built-in video streaming infrastructure;
- biometric attendance or hardware attendance-device integration;
- automatic school-wide student promotion without administrator approval;
- automated cheating detection, webcam surveillance, or claims of fully preventing cheating;
- complete student information system replacement for finance, payroll, admissions, or inventory;
- direct integration with national education systems unless separately specified and authorized;
- AI grading or AI-generated student assessment in the initial release.

### 3.3 Success measures

Initial targets are operational targets to be validated during pilot use, not claims of current performance.

| Metric | Initial target | Measurement |
|---|---:|---|
| Critical user journeys pass | 100% | Automated and manual acceptance test suite |
| Unauthorized access to protected records | 0 successful cases | Authorization and security tests |
| Course enrollment accuracy | 100% of approved class-to-course mappings | Reconciliation report |
| Assignment submission persistence | No lost submission after confirmed success | Submission test and audit trail |
| Exam answer persistence | Autosaved answers recover after refresh/reconnect within allowed attempt time | Exam resilience tests |
| Published score traceability | 100% of score changes have actor and timestamp | Audit-log verification |
| Parent relationship enforcement | 100% of parent views limited to verified linked students | Access-control tests |
| Backup restoration | Successful restore in a documented drill | Restore drill record |
| Usability | At least 80% of pilot users complete assigned basic tasks without facilitator intervention | Pilot usability test |
| Page responsiveness | Meet agreed performance budget on representative school devices/network | Performance test |

### 3.4 Performance targets to validate

- Common authenticated pages should aim for a server response time under 1 second at the 95th percentile under the agreed baseline load, excluding large file transfer and report-generation jobs.
- Large tables must use server-side pagination, filters, and sorting.
- Reports and exports that may take significant time should run as background jobs and notify the user when ready.
- Load-test targets must be finalized after the school supplies an estimated active-user count and peak concurrent exam/learning usage.

---

## 4. Users, Roles, and Access Model

### 4.1 User personas

| Persona | Needs | Main frustration to avoid |
|---|---|---|
| Super Admin / Technical Operator | Configure platform, manage access, maintain availability | Needing code changes for routine school settings |
| School Admin / Academic Operator | Maintain users, academic structure, and assignments | Duplicate or inconsistent student/class records |
| Principal | Review high-level school learning indicators | Seeing data outside the current academic context |
| Vice Principal for Curriculum | Monitor academic structure, schedules, and teaching coverage | Incomplete or stale academic summaries |
| Head of Program/Department | Monitor one program/concentration | Seeing unrelated program data or missing program context |
| Teacher | Manage assigned courses, content, attendance, assignments, assessment, and feedback | Repeated steps and unclear submission status |
| Homeroom Teacher | Monitor assigned class students and coordinate follow-up | Needing to open each subject individually for basic monitoring |
| Student | Find classes, materials, tasks, schedules, exams, grades, and feedback | Missing deadlines or unclear learning status |
| Parent/Guardian | Monitor verified linked child's progress and school notices | Accessing confusing information or another student's records |

### 4.2 Roles

The system supports multiple roles per user account. A teacher may also be a homeroom teacher; an administrator may also hold a school-leadership role. Role assignments do not automatically grant access to all records: domain scope and resource ownership must also be checked.

| Role key | Display name | Primary authority |
|---|---|---|
| `super_admin` | Super Admin | Technical/system-wide configuration and all school data |
| `school_admin` | Admin Sekolah | School users, academic setup, course coordination, and operational data |
| `principal` | Kepala Sekolah | Read-only school-wide dashboard and authorized reports |
| `vice_principal_curriculum` | Wakasek Kurikulum | Read-only/limited management of academic planning and monitoring |
| `program_head` | Kepala Program Keahlian | Read-only monitoring within assigned program/concentration |
| `teacher` | Guru | Assigned course activities, teaching, attendance, assessment |
| `homeroom_teacher` | Wali Kelas | Monitoring students in assigned class groups and permitted class administration |
| `student` | Siswa | Own learning, own submissions, own grades, own attendance and profile |
| `parent` | Orang Tua/Wali | Read-only access to verified linked students' permitted information |

### 4.3 Access policy rules

1. Authentication proves identity; authorization separately proves permission to perform an action on a particular resource.
2. Every protected action must be authorized on the server, even when its menu or button is hidden in the UI.
3. Teacher access is limited to active assignments and course offerings they teach, including explicitly granted co-teaching access.
4. Program-head access is limited to the program/concentration scope assigned to that person.
5. Homeroom-teacher access is limited to the active or historically assigned class group, according to the screen's purpose.
6. Student access is limited to their own profile, current/historical enrollment as appropriate, course enrollments, submissions, attempts, scores, and attendance.
7. Parent access is read-only and limited to verified and approved parent-student links. Parents cannot submit work, change student data, or edit grades.
8. School leaders may view summaries within their authorized school scope; sensitive student details should be shown only where needed.
9. Super Admin is the only technical role with unrestricted system configuration. Routine school administration should use `school_admin` rather than `super_admin`.
10. All permission denials must fail closed and should not reveal whether an unrelated user's private record exists.

### 4.4 High-level permission matrix

Legend: **M** = manage, **W** = write/operate within scope, **R** = read, **O** = own records only, **L** = linked student only, **—** = no access. Exact action-level permissions are defined in `SPEC.md` and implemented through policies.

| Resource | Super Admin | School Admin | Principal | Curriculum VP | Program Head | Teacher | Homeroom Teacher | Student | Parent |
|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|
| System settings | M | R | — | — | — | — | — | — | — |
| User accounts | M | M | R summary | R summary | R scope | R assigned | R class scope | O | O profile |
| Academic structure | M | M | R | W/M limited | R scope | R assigned | R class | R own context | R limited context |
| Course setup | M | M | R | R | R scope | W assigned | R class | R enrolled | R limited |
| Learning content | M | M | R | R | R scope | W assigned | R class | R enrolled | R published summary only |
| Assignments | M | M | R summary | R summary | R scope | W assigned | R class summary | O | R status summary |
| Quiz/exam setup | M | M | R summary | R summary | R scope | W assigned | R summary | O attempt | R released result summary |
| Grades | M/audited | M/audited | R aggregate/detail per policy | R scope | R scope | W assigned/audited | R class | O | L read-only |
| Attendance | M/audited | M | R aggregate | R aggregate | R scope | W assigned | W/R assigned class | O | L read-only |
| Reports | M | M | R school | R academic | R program | R assigned | R assigned class | O | L limited |
| Parent-student links | M | M | R limited | — | — | — | R relationship status | R own link status | O request / R own links |

---

## 5. Product Scope and Functional Requirements

Priority definitions:

- **P0 — Must have:** required for a safe and usable initial production release.
- **P1 — Should have:** important follow-on capability; build after the P0 workflow is stable.
- **P2 — Later:** valuable advanced capability that must not block initial release.

### 5.1 Identity, authentication, and account management

**Objective:** provide secure accounts and role-appropriate access.

| ID | Requirement | Priority |
|---|---|---|
| IAM-001 | Users can sign in using an assigned username or email and password. | P0 |
| IAM-002 | The system supports logout and secure session expiration. | P0 |
| IAM-003 | The system stores passwords using a supported adaptive password hash; plaintext passwords are never stored or logged. | P0 |
| IAM-004 | Administrators can create, edit, deactivate, and reactivate accounts. | P0 |
| IAM-005 | Administrators can assign multiple roles where appropriate. | P0 |
| IAM-006 | Users can view and update permitted profile fields. Sensitive identity fields are administrator-controlled. | P0 |
| IAM-007 | First login with an issued temporary credential requires a password change. | P0 |
| IAM-008 | Users can request password reset using a verified channel configured by the school. | P0 |
| IAM-009 | Administrators can bulk-import students and teachers from a validated CSV/XLSX template. | P1 |
| IAM-010 | The system records last login and relevant authentication events without recording secrets. | P1 |
| IAM-011 | A user can be locked or deactivated without deleting historical academic records. | P0 |

**Acceptance criteria:**

- An inactive account cannot authenticate.
- A user cannot access a role dashboard or route without the corresponding permission.
- A student cannot retrieve another student's record by changing a URL or request identifier.
- Bulk import displays row-level errors and does not silently import invalid rows.
- Password reset tokens expire and are single-use.

### 5.2 School profile and academic configuration

**Objective:** model the school and its academic calendar without hardcoding a single year or class structure.

| ID | Requirement | Priority |
|---|---|---|
| ACA-001 | Authorized administrators can configure school name, logo, contact details, and general identity. | P0 |
| ACA-002 | Administrators can create academic years with start/end dates and an active status. | P0 |
| ACA-003 | Each academic year can contain configurable semesters/periods. | P0 |
| ACA-004 | Administrators can define programs of expertise and concentrations. | P0 |
| ACA-005 | Administrators can define grade levels and class groups/rombel. | P0 |
| ACA-006 | Administrators can assign students to a class group for an academic year. | P0 |
| ACA-007 | Student class history is retained after a promotion or transfer. | P0 |
| ACA-008 | Administrators can define subjects and categorize them (general, vocational, practical, local/other). | P0 |
| ACA-009 | Administrators can assign teachers to course offerings for a semester and class group. | P0 |
| ACA-010 | Administrators can define a timetable and academic calendar. | P1 |
| ACA-011 | Administrators can configure grading schemes and grade scales. | P0 |
| ACA-012 | Academic records from closed periods become read-only except for specifically authorized corrections. | P0 |

**Acceptance criteria:**

- A student may have only one active class-group enrollment for the same academic year unless an approved transfer history is recorded.
- Course offerings must reference an active/valid academic year, semester, subject, and class group.
- The system must preserve the old class enrollment and course work when a student moves to a new class group.
- A closed semester cannot be edited by ordinary teacher workflows.

### 5.3 Course and learning-space management

**Objective:** provide a digital classroom for each subject offering.

| ID | Requirement | Priority |
|---|---|---|
| CRS-001 | Administrators can create a course offering linked to a subject, class group, academic year, and semester. | P0 |
| CRS-002 | A course offering can have one or more assigned teachers. | P0 |
| CRS-003 | Students are enrolled from the matching class-group enrollment through a controlled enrollment-sync process. | P0 |
| CRS-004 | Teachers can edit the course title, description, cover, and learning instructions within their assignment. | P0 |
| CRS-005 | Course status supports draft, published, archived, and closed states. | P0 |
| CRS-006 | Students can see only published course offerings in which they are enrolled and which are available to them. | P0 |
| CRS-007 | Teachers can view a roster and course activity summary. | P0 |
| CRS-008 | Course sections can be arranged by topic, unit, week, or module. | P0 |

**Acceptance criteria:**

- Publishing a course does not grant access to users outside its enrollment list.
- Archiving a course preserves historical learning records.
- A teacher not assigned to a course cannot edit its content by direct URL or crafted request.

### 5.4 Learning content and resources

**Objective:** enable structured lesson delivery in different formats.

| ID | Requirement | Priority |
|---|---|---|
| LRN-001 | Teachers can create, edit, reorder, publish, unpublish, and archive lessons within assigned courses. | P0 |
| LRN-002 | Lessons support rich text content with safe sanitization. | P0 |
| LRN-003 | Lessons can contain private uploaded resources such as PDF, office documents, images, and other allowlisted file types. | P0 |
| LRN-004 | Lessons can contain approved external links and embedded media from allowlisted providers. | P1 |
| LRN-005 | Teachers can set an availability window for a lesson. | P1 |
| LRN-006 | Students can mark a lesson complete and the system records progress. | P0 |
| LRN-007 | Teachers can configure whether completion is manual or requires defined learning evidence. | P1 |
| LRN-008 | The system displays lesson progress at course and student levels. | P0 |
| LRN-009 | File downloads are authorized through a private-file delivery route. | P0 |

**Acceptance criteria:**

- Draft or unpublished lesson content is not visible to students.
- A private resource cannot be downloaded by an unauthenticated or unauthorized visitor.
- Progress updates are idempotent and do not create duplicate completion records.
- A lesson marked complete remains associated with the correct course and user even if lesson order changes.

### 5.5 Assignment management

**Objective:** manage work distribution, student submissions, evaluation, and feedback.

| ID | Requirement | Priority |
|---|---|---|
| ASN-001 | Teachers can create assignments within assigned course offerings. | P0 |
| ASN-002 | Assignments support title, instructions, attachments, opening time, due time, and late-submission policy. | P0 |
| ASN-003 | Assignments support individual submissions in the initial release. | P0 |
| ASN-004 | Students can submit text and/or approved file attachments. | P0 |
| ASN-005 | The system records submission status, submission time, and revision history. | P0 |
| ASN-006 | Teachers can view, filter, and download authorized submissions. | P0 |
| ASN-007 | Teachers can score submissions and provide written feedback. | P0 |
| ASN-008 | Teachers can request a revision and define a resubmission deadline. | P1 |
| ASN-009 | The system notifies students about new assignments, due dates, and released feedback. | P1 |
| ASN-010 | Teachers can export a submission roster. | P1 |
| ASN-011 | Group submissions with managed group membership are supported in a later phase. | P2 |

**Acceptance criteria:**

- A submission is associated with exactly one eligible student and assignment in the initial individual workflow.
- A student cannot replace a submission after the deadline unless the assignment policy or teacher explicitly permits it.
- The UI clearly distinguishes draft, submitted, late, returned for revision, graded, and missing states.
- A teacher can only grade submissions for an assignment in a course they are assigned to.

### 5.6 Quiz and examination management

**Objective:** deliver online formative quizzes and scheduled assessments with reliable answer persistence.

| ID | Requirement | Priority |
|---|---|---|
| EXM-001 | Teachers can create question banks scoped to authorized subjects/courses. | P0 |
| EXM-002 | The initial question types include single choice, multiple response, true/false, short answer, and essay. | P0 |
| EXM-003 | Teachers can assemble quizzes/exams from bank questions or create questions directly. | P0 |
| EXM-004 | Quiz settings include availability window, duration, attempt limit, pass threshold, and result-release policy. | P0 |
| EXM-005 | The system supports random question and option ordering where enabled. | P1 |
| EXM-006 | Students can start an attempt only when eligible and within the exam window. | P0 |
| EXM-007 | Answers are autosaved to the server and can be recovered after a page refresh or brief connection interruption within the valid attempt period. | P0 |
| EXM-008 | Server time is authoritative for attempt start, deadline, and submission. | P0 |
| EXM-009 | Objective questions can be scored automatically; essay answers can be scored manually. | P0 |
| EXM-010 | An attempt is automatically submitted when its server-side deadline expires. | P0 |
| EXM-011 | Teachers can review attempts and release results according to quiz settings. | P0 |
| EXM-012 | The system records attempt events needed for support and audit, without claiming to prevent all cheating. | P1 |
| EXM-013 | Students can review results and explanations only when the teacher has released them. | P0 |

**Acceptance criteria:**

- The browser cannot extend an attempt by changing its local clock.
- A student cannot retrieve answer keys or hidden scoring fields from frontend responses.
- Duplicate start/submit requests do not create duplicate valid attempts or duplicate grades.
- Autosave acknowledgments are shown only after the server confirms persistence.
- If connectivity is interrupted, the interface clearly shows saved/pending status and retries safely.
- A timeout results in a deterministic server-side finalization.

### 5.7 Gradebook and assessment

**Objective:** provide consistent score aggregation and a traceable record of teacher evaluation.

| ID | Requirement | Priority |
|---|---|---|
| GRD-001 | Each course offering can define its own assessment categories and weights. | P0 |
| GRD-002 | Grade items can represent assignments, quizzes, practical activities, or manual assessments. | P0 |
| GRD-003 | Teachers can enter or update scores only within assigned course scope. | P0 |
| GRD-004 | The system supports a configurable final-score formula based on category and item weights. | P0 |
| GRD-005 | A category or final score is not calculated as a valid final result if required weights are incomplete or invalid. | P0 |
| GRD-006 | Teachers can provide feedback and optionally attach competency notes. | P0 |
| GRD-007 | Published grades are visible to students and approved parents according to release policy. | P0 |
| GRD-008 | All grade changes record the previous value, new value, actor, timestamp, and reason where required. | P0 |
| GRD-009 | Authorized users can export grade reports. | P1 |
| GRD-010 | The system supports configurable grade scales and school-approved labels. | P0 |

**Acceptance criteria:**

- The exact score formula and rounding rule are displayed in course assessment settings.
- A teacher cannot silently modify a published grade; the change is audited.
- Students cannot see unreleased grades.
- Parent views cannot edit grades or access teacher-only feedback notes.

### 5.8 Attendance

**Objective:** record attendance for learning sessions and make attendance histories visible to authorized users.

| ID | Requirement | Priority |
|---|---|---|
| ATT-001 | Teachers can create or use scheduled course meetings. | P0 |
| ATT-002 | Teachers can record present, late, sick, excused, and absent statuses. | P0 |
| ATT-003 | Attendance records are unique per meeting and student. | P0 |
| ATT-004 | Teachers can edit attendance within a configurable correction window or with a reason after that window. | P0 |
| ATT-005 | Students can view their own attendance history. | P0 |
| ATT-006 | Approved parents can view linked student's attendance summaries. | P0 |
| ATT-007 | Homeroom teachers can view attendance summaries for their assigned class group. | P0 |
| ATT-008 | Authorized users can export attendance reports. | P1 |

**Acceptance criteria:**

- An attendance record cannot be created for a student not enrolled in the relevant course/class context.
- A duplicate record for the same student and meeting is prevented.
- Corrections after the allowed period require an explicit reason and are audited.

### 5.9 Vocational learning and competency

**Objective:** support practical learning, projects, and competency evidence that are meaningful for SMK.

| ID | Requirement | Priority |
|---|---|---|
| VOC-001 | Teachers can create practical activities linked to a course offering. | P0 |
| VOC-002 | Practical activities support objectives, instructions, tools/materials list (descriptive only), safety notes, steps, and submission requirements. | P0 |
| VOC-003 | Students can submit practical reports and approved evidence files. | P0 |
| VOC-004 | Teachers can assess practical work with configurable rubrics. | P0 |
| VOC-005 | The system can associate course work with competency elements/indicators. | P1 |
| VOC-006 | Students can see their competency progress when released. | P1 |
| VOC-007 | Project-based learning can support team membership and team submissions. | P2 |
| VOC-008 | PKL/internship placements, journals, supervisor feedback, and final assessments are supported in a later phase. | P2 |
| VOC-009 | Teaching Factory activity records can be added in a later phase. | P2 |

**Acceptance criteria:**

- A practical assessment uses the same controlled grading and audit principles as other score sources.
- Rubric criteria and scores are traceable to the assessor.
- Evidence files are private and accessible only to authorized course participants and assessors.

### 5.10 Announcements, discussion, and notifications

**Objective:** centralize learning-related communication without exposing private student information.

| ID | Requirement | Priority |
|---|---|---|
| COM-001 | Authorized school staff can publish school-wide announcements. | P0 |
| COM-002 | Teachers can publish announcements to assigned course participants. | P0 |
| COM-003 | Notifications are generated for relevant events such as assignment publication, due reminders, exam availability, result release, and approved parent-link changes. | P1 |
| COM-004 | Users can view, mark read, and filter in-app notifications. | P0 |
| COM-005 | Notifications link only to resources the recipient is authorized to open. | P0 |
| COM-006 | Course discussion threads and replies are supported. | P1 |
| COM-007 | Moderation tools are available to authorized teachers/admins. | P1 |
| COM-008 | Email notifications may be enabled if a verified school mail service is configured. | P2 |

**Acceptance criteria:**

- A notification never grants access to a resource by itself.
- A parent notification contains no unnecessary sensitive detail and links only to the parent's approved child view.
- Users can distinguish unread and read notifications.

### 5.11 Parent/guardian portal

**Objective:** allow parents/guardians to monitor relevant school progress in a privacy-preserving way.

| ID | Requirement | Priority |
|---|---|---|
| PAR-001 | Parent accounts can be created by an administrator or through an approved invitation process. | P0 |
| PAR-002 | A parent-student relationship must be verified and approved before academic information is available. | P0 |
| PAR-003 | A parent may be linked to more than one student where the school approves the relationship. | P0 |
| PAR-004 | A student may have more than one approved parent/guardian link. | P0 |
| PAR-005 | Parents can view linked students' published course list, due/overdue assignment status, released grades, attendance summary, and school announcements. | P0 |
| PAR-006 | Parents cannot edit student profile, submit student work, start student exams, alter attendance, or change scores. | P0 |
| PAR-007 | Administrators can approve, reject, suspend, or revoke a parent-student link with an audit record. | P0 |
| PAR-008 | Parents can switch between linked students without crossing data contexts. | P0 |
| PAR-009 | Parents can view only information explicitly designated as parent-visible. | P0 |

**Acceptance criteria:**

- An unapproved relationship returns no student academic data.
- Changing a student identifier in the URL never exposes another student's data.
- Revoking a relationship removes access immediately for subsequent requests.
- Parent dashboards are read-only.

### 5.12 Dashboards and reporting

**Objective:** give each user an actionable summary based on authorized data.

| ID | Requirement | Priority |
|---|---|---|
| RPT-001 | Each role receives a dashboard with relevant navigation and summary cards. | P0 |
| RPT-002 | Student dashboard shows current courses, upcoming deadlines, recent feedback, attendance summary, and learning progress. | P0 |
| RPT-003 | Teacher dashboard shows assigned courses, ungraded submissions, upcoming sessions, and course activity. | P0 |
| RPT-004 | Admin dashboard shows users, active academic context, courses, and high-level activity. | P0 |
| RPT-005 | Principal/curriculum dashboards show school-wide academic summaries within their permission. | P1 |
| RPT-006 | Program-head dashboard is scoped to assigned programs/concentrations. | P1 |
| RPT-007 | Homeroom dashboard shows assigned class-group attendance and learning follow-up summaries. | P1 |
| RPT-008 | Parent dashboard shows linked-child information only. | P0 |
| RPT-009 | Reports support filtering by academic year, semester, program, class group, subject, and date where relevant. | P1 |
| RPT-010 | Large exports are generated in background jobs. | P1 |

**Acceptance criteria:**

- Dashboard counts are derived from the same authoritative records as detail pages.
- Every report respects the viewer's scope, not merely the filter values sent by the browser.
- Empty states explain what is missing and provide an authorized next action where possible.

### 5.13 System administration and audit

| ID | Requirement | Priority |
|---|---|---|
| SYS-001 | Admin can configure school identity, active academic year/semester, timezone, and system preferences. | P0 |
| SYS-002 | Important actions are written to an audit log. | P0 |
| SYS-003 | System health, queue failures, and scheduled task failures can be monitored by operators. | P1 |
| SYS-004 | Database and private files are backed up using documented procedures. | P0 |
| SYS-005 | A restore procedure is documented and tested before production. | P0 |
| SYS-006 | Administrative operations that affect many users require confirmation and a summary of impact. | P0 |
| SYS-007 | Destructive operations use archival/soft-delete patterns where academic history must remain. | P0 |

---

## 6. Primary End-to-End User Journeys

### 6.1 School setup journey

1. Super Admin configures school profile and system settings.
2. School Admin creates the academic year and semesters.
3. School Admin creates programs, concentrations, grade levels, subjects, and class groups.
4. School Admin creates/imports teacher and student accounts.
5. School Admin assigns students to class groups and appoints homeroom teachers.
6. School Admin creates course offerings and assigns teachers.
7. The system synchronizes eligible students into the corresponding course offerings.
8. Admin verifies course rosters before courses become available.

**Outcome:** the academic structure is ready for learning delivery.

### 6.2 Teacher publishes a lesson

1. Teacher signs in and sees assigned course offerings.
2. Teacher selects a course and a section.
3. Teacher creates lesson content and attaches resources.
4. Teacher previews the student view.
5. Teacher saves as draft or publishes immediately/schedules availability.
6. Enrolled students can access the lesson when its availability rules permit.
7. Student progress is recorded and visible to the teacher.

**Outcome:** the lesson is delivered only to eligible students.

### 6.3 Student completes an assignment

1. Student opens the course and assignment.
2. Student reviews instructions, attachments, and deadline.
3. Student enters text and/or uploads required file(s).
4. Student reviews the submission summary.
5. Student confirms submission.
6. The server validates eligibility and stores the submission transactionally.
7. The student sees a confirmed status and timestamp.
8. Teacher reviews, scores, and provides feedback.
9. Student sees the released score and feedback.

**Outcome:** the full submission and assessment lifecycle is traceable.

### 6.4 Student takes an online examination

1. Student opens an available exam.
2. The system checks enrollment, schedule, attempt limit, and prior active attempt.
3. Student starts; the server creates an attempt and authoritative expiry time.
4. The UI presents one question or a defined set of questions.
5. Answers autosave to the server and show saved/pending state.
6. Student submits or the server auto-submits at expiry.
7. The server scores objective items and marks manual items for review.
8. Teacher reviews manual items when needed.
9. Results become visible only according to the configured release policy.

**Outcome:** attempts and scores cannot be controlled by client-side time or score values.

### 6.5 Parent monitors a student

1. Parent signs in.
2. Parent opens a pending relationship invitation or requests a link through the approved process.
3. School Admin verifies and approves the parent-student relationship.
4. Parent sees only approved linked students.
5. Parent selects a student and views released progress, attendance, due work, and school announcements.
6. Parent cannot edit any student academic record.

**Outcome:** parent visibility is useful but appropriately restricted.

### 6.6 Teacher records a practical assessment

1. Teacher opens an assigned vocational course.
2. Teacher creates a practical activity with objectives, task instructions, evidence requirements, and rubric.
3. Students submit practical reports/evidence.
4. Teacher scores the evidence against rubric criteria.
5. The result is stored in the gradebook and optionally linked to competency indicators.
6. Student sees released feedback and progress.

**Outcome:** practical learning is recorded using a consistent assessment process.

---

## 7. Information Architecture and Navigation

Navigation labels are in Bahasa Indonesia. Menu visibility is role-dependent and must match server-side authorization.

### 7.1 Public/authentication area

- Login
- Lupa password
- Reset password
- Kebijakan privasi
- Bantuan/login support (contact information configured by school)

No public self-registration is enabled by default.

### 7.2 Super Admin

- Dashboard Sistem
- Identitas Sekolah
- Pengguna dan Role
- Hak Akses
- Pengaturan Sistem
- Integrasi
- Audit Log
- Status Queue dan Scheduler
- Backup/Restore guidance (operation may be server-only)

### 7.3 Admin Sekolah

- Dashboard
- Manajemen Akademik
  - Tahun Ajaran
  - Semester
  - Program Keahlian
  - Konsentrasi Keahlian
  - Tingkat Kelas
  - Rombongan Belajar
  - Mata Pelajaran
  - Jadwal dan Kalender
- Manajemen Pengguna
  - Guru
  - Siswa
  - Orang Tua/Wali
  - Import Data
- Penugasan Guru
- Course/Pembelajaran
- Persetujuan Relasi Orang Tua
- Pengumuman Sekolah
- Laporan
- Profil Saya

### 7.4 Kepala Sekolah / Wakasek Kurikulum

- Dashboard Akademik
- Statistik Pembelajaran
- Monitoring Guru dan Course (read-only/authorized actions)
- Rekap Kehadiran
- Rekap Penilaian
- Laporan Akademik
- Profil Saya

### 7.5 Kepala Program Keahlian

- Dashboard Program
- Kelas dalam Program
- Mata Pelajaran/Program
- Monitoring Pembelajaran
- Rekap Kompetensi
- Laporan Program
- Profil Saya

### 7.6 Guru

- Dashboard Guru
- Kelas dan Course Saya
- Materi Pembelajaran
- Tugas
- Kuis dan Ujian
- Penilaian/Gradebook
- Praktik dan Kompetensi
- Presensi
- Pengumuman
- Profil Saya

### 7.7 Wali Kelas

- Dashboard Wali Kelas
- Siswa Binaan
- Rekap Kehadiran
- Ringkasan Progres Belajar
- Pengumuman Kelas (if permitted)
- Profil Saya

### 7.8 Siswa

- Beranda
- Pembelajaran Saya
- Jadwal Pelajaran
- Materi
- Tugas
- Kuis dan Ujian
- Nilai Saya
- Progres Belajar
- Presensi Saya
- Pengumuman
- Notifikasi
- Profil Saya

### 7.9 Orang Tua/Wali

- Beranda Orang Tua
- Anak Terhubung
- Ringkasan Pembelajaran
- Tugas dan Tenggat
- Nilai yang Dipublikasikan
- Kehadiran
- Pengumuman Sekolah
- Notifikasi
- Profil Saya

---

## 8. UX, Visual Design, and Content Guidelines

### 8.1 Primary visual direction: Academic Formal

The platform must feel trustworthy, organized, calm, and appropriate for a school environment. It must not look like a playful children's game, a public course marketplace, or a generic corporate CRM.

Design characteristics:

- clean page hierarchy and consistent spacing;
- restrained academic palette led by deep blue/navy, supported by neutral surfaces and one controlled accent color;
- clear typography with strong readability for long learning content and dense administrative tables;
- moderate corner radius, subtle borders, and restrained shadows;
- consistent status colors for draft, published, overdue, submitted, graded, and archived states;
- clear data tables with filtering, search, sorting, pagination, and bulk actions;
- responsive sidebar/drawer navigation;
- visible focus states and keyboard-accessible controls.

The earlier EdTech Illustration Style preference is retained only as a **supporting visual accent**: use restrained vector illustrations for onboarding, login support, empty states, and selected learning callouts. Do not decorate every dashboard card or administrative table with illustrations. Academic Formal remains the dominant visual system.

### 8.2 Design system requirements

- Create design tokens for color, typography, spacing, border, elevation, radius, and breakpoints.
- Build reusable components: buttons, inputs, selects, textareas, tables, badges, alerts, dialogs, dropdowns, tabs, breadcrumbs, pagination, cards, empty states, skeletons, file uploaders, date/time selectors, and charts.
- Forms must have labels, validation messages, helper text, and clear required/optional states.
- Confirmation dialogs are required for consequential actions such as publishing exams, closing a semester, revoking a parent link, and bulk changes.
- Status must never be conveyed only by color; include text or icons and accessible labels.
- Use realistic Bahasa Indonesia labels and dates; avoid lorem ipsum in implementation previews.

### 8.3 Responsive behavior

- Desktop: full navigation sidebar and multi-column dashboard layouts.
- Tablet: collapsible navigation and responsive cards/tables.
- Mobile: drawer navigation, single-column content, touch-friendly controls, and horizontally scrollable or card-transformed data views where appropriate.
- Learning content, exams, forms, and file upload must remain usable on mobile.
- Avoid horizontal overflow on ordinary content pages.

### 8.4 Accessibility

Target WCAG 2.2 AA practices where feasible:

- semantic heading and landmark structure;
- keyboard navigation and visible focus;
- labels and error association for form controls;
- sufficient text/background contrast;
- descriptive link and button labels;
- accessible status and validation feedback;
- charts accompanied by text summaries or tables;
- no interaction that depends only on hover.

### 8.5 UX writing

Use concise, polite Bahasa Indonesia. Avoid technical error messages on user-facing screens. Every empty state should explain why it is empty and what the user can do next. Every mutation should provide a success or failure confirmation. For exams, use precise labels such as “Tersimpan”, “Menyimpan…”, “Belum tersimpan”, and “Waktu tersisa”.

---

## 9. Notifications and Communication Rules

### 9.1 Notification event catalogue

| Event | Recipient(s) | Channel | Default timing |
|---|---|---|---|
| New course published | Enrolled students | In-app | Immediately after publish |
| New lesson published | Enrolled students | In-app | Immediately after publish |
| Assignment published | Enrolled students | In-app | Immediately after publish |
| Assignment due reminder | Students with incomplete work | In-app | Configurable schedule |
| Submission received | Assigned teacher | In-app | Immediately after confirmed submission |
| Submission graded/returned | Student | In-app | After grade/feedback release |
| Exam opens soon | Eligible students | In-app | Configurable reminder |
| Exam result released | Student; parent only if permitted | In-app | After release |
| Attendance updated | Student; parent summary if configured | In-app | According to school policy |
| School announcement | Target audience | In-app | At publication |
| Parent link approved/revoked | Parent and relevant admin; student notice per policy | In-app | Immediately |

### 9.2 Notification rules

- Notification delivery must be idempotent for the same event-recipient pair.
- Notifications are not authorization tokens.
- Email is optional and requires configured, verified delivery infrastructure.
- No sensitive score or private submission content should be placed in an unprotected email subject/body.
- Users can mark notifications as read; notification history is retained according to school policy.

---

## 10. Data Governance, Privacy, and Retention

1. Collect only data needed for school learning operations.
2. Restrict access to student identity, parent/guardian information, grades, attendance, and submitted work.
3. Parent access requires a verified relationship and can be revoked.
4. Avoid exposing student lists or records in public URLs, search indexes, or public file storage.
5. Keep historical academic records when accounts are deactivated or students move class groups.
6. Define retention and archival periods with school leadership before production; do not invent a legal retention duration.
7. Provide an administrative process for correcting inaccurate records with an audit trail.
8. Do not use student data for advertising or unrelated profiling.
9. Test that exports and downloads enforce the same permissions as on-screen views.
10. Production logs must not contain passwords, password-reset tokens, full exam answer keys, or unnecessary personal data.

---

## 11. Assumptions, Dependencies, and Open Decisions

### 11.1 Confirmed product decisions

| Decision | Confirmed value |
|---|---|
| Product name | SMK Mutuharjo Learning |
| Target deployment | One SMK |
| Build approach | Custom coding from scratch |
| Product complexity | Advanced |
| Primary design | Academic Formal |
| Parent account | Included |
| Language | Bahasa Indonesia |
| Timezone | Asia/Jakarta |
| Architecture direction | Modular Monolith |
| Preferred stack | Laravel 13, Livewire 4, Tailwind CSS 4, MySQL 8.4 LTS |

### 11.2 Working assumptions to verify with the school

- The school will appoint at least one Super Admin/technical operator and one or more School Admins.
- The school will provide authoritative student, teacher, program, subject, class, and academic-year data.
- Every student will have a unique school identifier (for example NIS/NISN where applicable); the implementation must not assume the two identifiers are interchangeable.
- Every parent-student link will be verified by an authorized school operator.
- The school will define official score formulas, grade scales, attendance policies, and data-retention rules.
- The school will provide a production domain, hosting, email service (if used), and backup destination.
- The number of users and peak concurrent exam participants will be provided before capacity sizing.

### 11.3 Open decisions before production

| ID | Decision required | Owner | Default until decided |
|---|---|---|---|
| OD-01 | Official school logo, color identity, and typography | School leadership | Use neutral Academic Formal tokens and replaceable logo placeholder |
| OD-02 | Official grading formulas and grade scale | Curriculum team | Configurable; do not hardcode a formula |
| OD-03 | Rules for late assignment submissions | Curriculum/teachers | Per-assignment configurable |
| OD-04 | Attendance correction window and parent visibility | School leadership | Teacher correction with audit; parent sees approved summary |
| OD-05 | Parent verification method | Admin/school leadership | Admin approval after checking school-provided evidence |
| OD-06 | File size/type limits and storage capacity | Technical operator | Conservative allowlist and configurable limits |
| OD-07 | Peak concurrency and hosting size | Technical operator | Perform load testing before sizing final server |
| OD-08 | Backup retention and recovery objectives | School leadership/technical operator | Daily database backup plus tested off-server copy; formalize retention |
| OD-09 | Whether timetable/automatic attendance reminders are required in release 1 | Curriculum team | Timetable P1; no automatic attendance marking |
| OD-10 | Scope/timing of PKL and Teaching Factory modules | School leadership | P2 after core LMS is stable |

---

## 12. Release Plan and Delivery Milestones

### Release 0 — Discovery and foundation

Deliverables:
- approved PRD and SPEC;
- project scaffold and environment configuration;
- design tokens and base component library;
- authentication, session management, role and permission foundation;
- school profile and audit foundation;
- CI checks and initial automated tests.

Exit criteria: a user can securely sign in, see the correct shell/dashboard for their role, and cannot access a restricted route.

### Release 1 — Academic core

Deliverables:
- academic years and semesters;
- programs/concentrations, grade levels, class groups, subjects;
- user profiles and account import;
- student enrollment history and teacher assignments;
- course offerings, course teachers, and course enrollments;
- administrative roster views and validations.

Exit criteria: the school can configure one full academic context and verify student/teacher/course mappings.

### Release 2 — Learning delivery

Deliverables:
- course pages and sections;
- lessons, rich text, file resources;
- lesson progress;
- announcements;
- student learning dashboard.

Exit criteria: an assigned teacher can publish content and only eligible students can access it.

### Release 3 — Assignments, exams, and grades

Deliverables:
- assignment workflow and private file submissions;
- question bank and quiz/exam engine;
- server-side timer and autosave;
- manual/automatic scoring;
- gradebook, grade release, and audit history.

Exit criteria: students can submit work and complete exams reliably; teachers can grade; students see only released results.

### Release 4 — Attendance, parents, and reports

Deliverables:
- course meetings and attendance;
- parent accounts and verified parent-student links;
- read-only parent portal;
- role-specific dashboards;
- core academic exports and reports;
- notification workflows.

Exit criteria: attendance and grade records are correctly scoped for student, parent, teacher, homeroom, and school leadership views.

### Release 5 — Vocational and advanced operations

Deliverables:
- practical activities and rubrics;
- competency indicators and evidence;
- project/group workflows;
- PKL and Teaching Factory modules as approved;
- enhanced analytics and integrations.

Exit criteria: vocational activities are recorded and assessed without duplicating gradebook or identity data.

### Release 6 — Production readiness

Deliverables:
- security review and remediation;
- load/performance tests;
- accessibility review;
- backup/restore drill;
- operational runbook;
- staging user acceptance test;
- production deployment checklist.

Exit criteria: all P0 acceptance criteria pass and the school signs off on pilot readiness.

---

## 13. Definition of Done

A feature is not done merely because its screen exists. A feature is complete only when:

1. its requirement ID is implemented;
2. authorized users can complete the documented workflow;
3. unauthorized users are blocked server-side;
4. validation and failure states are implemented;
5. loading, empty, success, and error states exist;
6. responsive behavior is usable on desktop and mobile;
7. database constraints and transaction requirements are implemented;
8. audit logging exists for sensitive changes;
9. automated tests cover normal, boundary, and denial cases;
10. developer-facing documentation is updated;
11. no secrets or private student records are committed to source control or exposed in public storage;
12. the feature passes manual acceptance testing in staging.

---

## 14. Risks and Mitigations

| Risk | Impact | Mitigation |
|---|---|---|
| Incorrect or incomplete school source data | Wrong class/course access and reporting | Data templates, validation, import preview, reconciliation, and admin sign-off |
| Unclear grading policy | Inconsistent results | Make formulas configurable and require curriculum approval before grade release |
| Excessive scope before core is stable | Delayed delivery and fragile code | Enforce release phases and P0/P1/P2 priorities |
| Unauthorized access to student records | Privacy and trust impact | Server-side policies, scoped queries, negative tests, and audit trails |
| Exam traffic spike | Slow or failed exams | Load testing, queue separation, database indexes, autosave strategy, and capacity planning |
| Large uploaded files | Storage and performance issues | Allowlist, size limits, private storage, quotas, and background processing |
| Parent relationship errors | Exposure of student information | Verified approval workflow and immediate revocation |
| Unreviewed automatic score formulas | Incorrect academic reporting | Explicit configuration, preview, test cases, and change audit |
| Unreliable backup | Data loss | Off-server backups and scheduled restore drills |
| Visual inconsistency | Poor usability | Shared design system and page review checklist |

---

## 15. Glossary

| Term | Meaning |
|---|---|
| LMS | Learning Management System; platform to organize learning activities |
| Program Keahlian | Program area in vocational education |
| Konsentrasi Keahlian | More specific concentration within a program, based on the school's structure |
| Rombel / Class Group | Official group of students in a grade/program for an academic year |
| Course Offering | A subject delivered to a specific class group in a specific academic period |
| Course Enrollment | A student's participation record in a course offering |
| Lesson | A learning unit/material within a course section |
| Assignment | Work that students submit for review/assessment |
| Quiz/Exam | Time/availability-controlled assessment with attempts and answers |
| Grade Item | A score-bearing assessment item in the course gradebook |
| Gradebook | Aggregated assessment records for a course offering |
| Competency Evidence | Evidence that a student has demonstrated a practical/vocational skill |
| PKL | Praktik Kerja Lapangan / internship placement and activity |
| Parent/Guardian Link | Approved relationship allowing a parent/guardian to view permitted student information |
| Audit Log | Immutable or append-oriented history of sensitive system actions |

---

## 16. References

This PRD is a product specification. Technical package and platform decisions are maintained in `SPEC.md` and must be rechecked against official documentation at implementation time.

- Laravel documentation: https://laravel.com/docs
- Livewire documentation: https://livewire.laravel.com/docs
- MySQL documentation: https://dev.mysql.com/doc/
- WCAG 2.2: https://www.w3.org/TR/WCAG22/
