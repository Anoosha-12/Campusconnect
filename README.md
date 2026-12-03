# CampusConnect – Student & IT Support System
A PHP/MySQL university help desk where students submit and track support requests, search a knowledge base and ask a support assistant. Admins manage tickets, statuses and FAQs.

## Features
Role-based login (student/admin) · Ticket submission and replies · Status tracking (Pending → In Progress → Resolved) · Searchable FAQs · Support assistant · Admin dashboard with statistics

## Requirements
PHP 8.0+ (PDO MySQL, optional cURL), MySQL/MariaDB, Apache (XAMPP/MAMP).

## Installation
1. Copy the `CampusConnect` folder into `htdocs` (XAMPP) or your web root.
2. Import the database: `mysql -u root -p < database/campusconnect.sql` (or phpMyAdmin → Import).
3. Edit `config/database.php`, or set `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`. If the folder is not `/CampusConnect`, set `CC_BASE_URL`.
4. Open `http://localhost/CampusConnect`.
5. Admin login: `admin@campus.local` / `Admin@12345`. **Change it immediately.**

## Optional AI summaries
Set the `ANTHROPIC_API_KEY` environment variable (never commit it). The assistant then writes a short answer grounded only in matching FAQs. Without a key it returns the best-matching FAQs.

## Database structure
- `users` (id, name, email, password hash, role)
- `tickets` (id, user_id → users, subject, category, priority, description, status, timestamps)
- `ticket_responses` (id, ticket_id → tickets, user_id → users, message, created_at)
- `faqs` (id, question, answer, category)

## Security notes
PDO prepared statements · `password_hash`/`password_verify` · session ID regeneration at login · CSRF tokens on all forms · output escaping · role checks on every protected page.

## Test checklist
Register → log in → create ticket → admin replies and changes status → student sees update → admin adds/edits/deletes FAQ → ask the assistant "reset password".

## Ideas to extend
Email notifications, file attachments, pagination, ticket assignment, automatic categorisation.
