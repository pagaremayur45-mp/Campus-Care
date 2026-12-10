# Campus Care – Premium Purple

A PHP + MySQL student grievance management portal using HTML, CSS, JavaScript and Bootstrap.

## Included modules
- Student registration/login and role-based sessions (Student, Admin, Staff)
- Student grievance submission, optional anonymous display, file attachment (JPG/PNG/PDF, 5 MB)
- Complaint IDs, priority, category suggestion, tracking timeline
- Admin assignment to department and staff; staff progress/status updates
- In-app notifications, resolution notes and student feedback
- Dashboard counts, department management and staff account creation
- Simple FAQ helper chatbot (rule-based; no external AI API required)
- Premium Purple responsive UI

## Setup (XAMPP)
1. Copy the `campus_care_premium_purple` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in XAMPP.
3. Open `http://localhost/phpmyadmin`.
4. Import `database.sql` (it creates the `campus_care` database and demo accounts).
5. Check `config.php`. Default XAMPP MySQL settings are host `localhost`, user `root`, blank password.
6. Open `http://localhost/campus_care_premium_purple/`.

## Demo logins
All demo accounts use password: `password`
- Admin: `admin@campus.com`
- Staff: `staff@campus.com`
- Student: `student@campus.com`

Change demo passwords before any real deployment. Do not expose this demo setup publicly.

## Important notes
- Email delivery is not configured; notifications are in-app. For email, configure SMTP using a trusted mail library and your own credentials.
- Category suggestions and the help assistant are keyword/rule-based, not an external generative AI integration.
- QR-based submission and live push notifications are not included in this starter build.
- For production, add rate limiting, email verification, password reset, audit logging, stronger upload scanning, privacy review, backups, HTTPS, and institution-specific authorization policies.
- Ensure the `uploads` directory is writable by Apache. Uploaded files are stored under `uploads/`.
