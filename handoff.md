# Project Handoff

## Member 1 status and remaining work

- Current branch: `dev-member1-Espina`. Latest staging fetched is `f505c84`, which includes the merged Member 1, Member 2, and Member 3 PRs.
- The local Member 1 branch is being synced with that staging commit. The Members module has now been added locally; the staging sync and module changes are staged but not committed or pushed yet.
- Members has list/search/status filters, add, details, edit, and Officer-only delete. Members with attendance records cannot be deleted; the UI tells the user to mark them inactive instead. Admin can view member records but cannot manage them.
- Events and Attendance are kept in their own route/view areas. Bookings, Booking Requests, and Required Resources now have routes and screens under Event Management. Officers can submit and update bookings and resource requests; Admins can approve or reject both with remarks. Member 1's dashboard retains live booking/request/attendance data and includes event totals.
- Officer manages events, bookings, members, and attendance. Admin can view these areas but cannot create, edit, or delete those records; Admin actions are limited to reviewing booking requests and required-resource requests. Profile management remains available to both roles.
- Sidebar navigation has four main areas: Dashboard, Event Management, Attendance, and Account. Members is nested under Attendance; Account contains My Profile and Log Out.
- Local SQLite migrations for Members, Attendance, Bookings, Booking Requests, and Required Resources have all been run.

## Latest local integration and verification

- Fetched and integrated the latest `origin/staging` snapshot containing PRs #4 (Member 1), #5 (Member 2), and #6 (Member 3). Kept the latest staging versions of shared files and preserved the Member 1 video script in this handoff.
- Resolved conflicts in `DatabaseSeeder`, dashboard, layout, Events routes, and web routes. Events, Attendance, and Members routes are registered, and the Bookings placeholder remains available.
- Verified with `php artisan route:list --name=members`, `php artisan view:cache`, `php artisan view:clear`, PHP lint for the new Members files, `npm run build`, and `git diff --check`. The automated test suite was not run.

## Commands for review and PR

Run these from the Member 1 project directory:

```bash
git status
git diff --check
git commit -m "Add members module and sync latest staging"
git push origin dev-member1-Espina
```

The staging sync and Members module are resolved and staged but not committed. Committing concludes the merge; pushing `dev-member1-Espina` publishes the updated local copy. The Member 2 and Member 3 source branches were not changed.

## Laravel Boost

- Laravel Boost 2.11.1 is installed from `composer.lock`.
- Boost was installed with guidelines, skills, and MCP configuration for Codex and Claude Code.
- The Codex MCP entry is in the local, git-ignored `.codex/config.toml`; it starts `php artisan boost:mcp` from this project with `APP_ENV=local` and `APP_DEBUG=true`.
- All web `DELETE` requests except profile deletion pass through `EnsureOfficerCanDeleteRecords`, which authorizes with the `delete-records` gate for Officers.
- If a new machine or session does not show Laravel Boost tools, trust and reopen this project. On a new machine, run `composer install` and `php artisan boost:install --guidelines --skills --mcp` to create its local agent configuration.

## ERD tables, entities, relationships, and flow

The two supplied ERD screenshots show six tables. The list below transcribes their names, fields, and crow’s-foot relationships. It documents the design in the screenshots; it does not claim every table is implemented in the current Laravel schema.

### Tables and entities

| Table | Entity / purpose | Fields shown |
| --- | --- | --- |
| `USERS` | System login accounts, with Admin and Officer roles | `id` (PK), `name`, `email` (unique), `password`, `role`, `created_at`, `updated_at` |
| `BOOKINGS` | Event or venue booking submitted by an Officer | `id` (PK), `user_id` (FK → `USERS.id`), `event_name`, `description`, `venue`, `event_date`, `start_time`, `end_time`, `max_participants`, `status`, `created_at`, `updated_at` |
| `REQUESTS` | Review/request record associated with a booking and reviewed by an Admin | `id` (PK), `booking_id` (FK → `BOOKINGS.id`), `reviewed_by` (FK → `USERS.id`), `status`, `remarks`, `reviewed_at`, `created_at`, `updated_at` |
| `REQUIRED_RESOURCES` | Resource or equipment needed for a booking | `id` (PK), `booking_id` (FK → `BOOKINGS.id`), `resource_name`, `quantity`, `remarks`, `created_at`, `updated_at` |
| `MEMBERS` | Directory records for organization members; no login account | `id` (PK), `student_id` (unique), `first_name`, `last_name`, `course`, `year_level`, `contact_number`, `email`, `status`, `created_at`, `updated_at` |
| `ATTENDEES` | Attendance entry connecting a member, booking, and recording Officer | `id` (PK), `booking_id` (FK → `BOOKINGS.id`), `member_id` (FK → `MEMBERS.id`), `recorded_by` (FK → `USERS.id`), `role`, `status`, `attendance_date`, `morning_time_in`, `lunch_time_out`, `afternoon_time_in`, `afternoon_time_out`, `created_at`, `updated_at` |

### Relationships and cardinality

The crow’s-foot end means “many”; a circle means that side can be zero. The double-bar end means exactly one for the related row.

| Parent / actor | Relationship | Child / record | Meaning |
| --- | --- | --- | --- |
| `USERS` (Officer) | 1 to 0..many | `BOOKINGS` | One user can book zero or many bookings; every booking is made by exactly one user (`BOOKINGS.user_id`). |
| `BOOKINGS` | 1 to 0..many | `REQUESTS` | A booking can have zero or many request/review records; each request belongs to exactly one booking (`REQUESTS.booking_id`). |
| `USERS` (Admin) | 1 to 0..many | `REQUESTS` | An Admin can review zero or many requests; each request records one reviewer (`REQUESTS.reviewed_by`). |
| `BOOKINGS` | 1 to 0..many | `REQUIRED_RESOURCES` | A booking can need zero or many resource rows; each resource row belongs to exactly one booking (`REQUIRED_RESOURCES.booking_id`). |
| `BOOKINGS` | 1 to 0..many | `ATTENDEES` | A booking can have zero or many attendee rows; each attendee row belongs to exactly one booking (`ATTENDEES.booking_id`). |
| `MEMBERS` | 1 to 0..many | `ATTENDEES` | A member can have zero or many attendance rows; each attendee row refers to exactly one member (`ATTENDEES.member_id`). |
| `USERS` (Officer) | 1 to 0..many | `ATTENDEES` | An Officer can record zero or many attendance rows; each attendee row has one recording Officer (`ATTENDEES.recorded_by`). |

### End-to-end flow

1. An Officer signs in as a `USERS` account and submits a `BOOKINGS` row. The booking stores the submitter in `user_id` and its event details, schedule, capacity, and status.
2. An Admin reviews the booking through a `REQUESTS` row. That row points to its booking and the reviewing Admin, and stores the decision status, remarks, and review time. The ERD lists request statuses as Pending, Approved, or Rejected.
3. A booking can list what it needs in `REQUIRED_RESOURCES`, such as microphones or speakers, with a quantity and remarks per resource.
4. Members attend the booking. Each attendance is an `ATTENDEES` row that links one booking to one `MEMBERS` record, stores the participant role (Teacher or Student), attendance status/date and time fields, and identifies the Officer who recorded it.

In short: **Officer submits booking → Admin reviews request → booking lists required resources → members attend → Officer records attendance.**

### Difference from the current Laravel project

- Current Laravel tables/models include `users`, `events`, `members`, and `attendances`. The current app represents the ERD’s event-like activity with `events`, and its attendance table points to `events` and `members`.
- `bookings`, `requests`, and `required_resources` now have migrations, models, routes, and screens. Resource requests are reviewed individually by Admin; Officers can update or cancel pending requests and edits resubmit them for approval.
- The current `attendances` schema uses `event_id`, `member_id`, `recorded_by`, `role`, `attendance_status`, and `attendance_date`, with a unique event/member pair. The ERD names the equivalent table `attendees` and uses `booking_id` and `status`.
- The ERD and current app use Admin/Officer account roles and Teacher/Student attendance participant roles.

## Member 1 video presentation script

Estimated speaking time: about 2–3 minutes, including pauses and screen changes.

### Part 1 — Introduction (about 20 seconds)

[Show the login page. Pause for 2 seconds.]

Hello, my name is Erick Paul O. Espina, and I am Member 1. I’ll show my work on the Members module, Admin and Officer roles, the dashboard, Officer-only record deletion, and Laravel Boost.

[Pause for 2 seconds.]

### Part 2 — Members module (about 40 seconds)

[Open Members. Show the list and filters.]

The Members module lets us search by name, student ID, or email, and filter by Active or Inactive status. The list also shows each member’s course, year, and attendance count.

[Open Add Member, then show a member’s details and the Edit page.]

We can add and update a member’s student ID, name, course, year level, contact number, email, and status. A student ID must be unique. The details page also shows recent attendance.

[Pause for 2 seconds.]

### Part 3 — Admin and Officer roles (about 25 seconds)

[Sign in as Admin and point to the role shown in the header.]

Admin and Officer use the same login page. After signing in, the user’s role appears in the header. New users who register are given the Officer role by default.

[Pause while changing accounts. Sign in as Officer and point to the role.]

Officer manages event, booking, member, and attendance records. Admin reviews booking and required-resource requests.

[Pause for 2 seconds.]

### Part 4 — Dashboard (about 30 seconds)

[Open the dashboard. Pause for 2 seconds, then point to the cards.]

The dashboard shows the total members, events, and bookings, the attendance rate, and the number of pending requests. These numbers come from the database.

The attendance rate is the number of records marked Present divided by all attendance records. The chart groups Present records by month for the last six months.

[Pause for 3 seconds to let viewers see the dashboard.]

### Part 5 — Officer-only deletion (about 30 seconds)

[Open a member’s details page while signed in as Officer.]

Here, Officer can see the Delete Member option. The app checks the user’s role before deleting. Only an Officer passes the `delete-records` check. If a member has attendance records, the app blocks deletion and asks us to mark that member inactive instead.

[Switch to Admin and show the same page.]

The Admin account does not get the delete option, and the server also blocks Admin from sending a delete request. Profile deletion is handled separately.

[Pause for 2 seconds.]

### Part 6 — Laravel Boost and close (about 20 seconds)

[Briefly show the project dependencies or Boost setup.]

Laravel Boost is a tool for developers. It gives coding assistants guidance and tools while we work on the Laravel app. Admin and Officer do not use it inside the system.

[Pause for 2 seconds.]

Those are my Member 1 tasks: member records, roles, the dashboard, delete protection, and Laravel Boost setup.
