# QuicKita

A web platform for short local jobs: post a gig, apply, hire, mark it done, confirm payment, and
report problems to an admin.

![Employer dashboard with demo data](docs/employer-dashboard.webp)

## My role
Primary contributor.

## Stack
React (compiled in the browser), Tailwind CSS, PHP, MySQL.

## Run locally
1. Put the folder in your web server's root as `quickkita` (XAMPP or AMPPS, with PHP and MySQL).
2. Create a database named `quickkita_db` and import `db.sql`.
3. Set your database password in `core/config.php`.
4. Open `http://localhost/quickkita/`.

To make an admin account, sign up, then set that user's `role` to `3` in the database.

## Status
Student project, not ready for real users:
- Uploading an ID verifies the account straight away; nobody reviews it.
- The employer rating shown on gigs is placeholder text.
