NATIONAL ONLINE EXAMINATION MANAGEMENT SYSTEM
Starter project: PHP 8+ / MySQL / XAMPP

INSTALL ON WINDOWS / XAMPP
1. Extract the NationalExam folder into C:\xampp\htdocs\
   If you are placing it inside your existing Damule-Web-ICT folder, remember:
   GitHub Pages cannot execute PHP. Run this PHP app locally in XAMPP or on a PHP-enabled web host.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open http://localhost/NationalExam/install.php
4. Click Install database.
5. Sign in at http://localhost/NationalExam/login.php
   Email: admin@nationalexam.local
   Temporary password: ChangeMe123!
6. Delete install.php after installation and change the temporary password before using real data.

IMPORTANT
- This is a functional starter/MVP, not a certified national-scale examination platform.
- Do not use real candidate records or conduct high-stakes exams until professional security review, penetration testing, load testing, backups, monitoring, privacy/legal review, and operational procedures are completed.
- The current student exam page supports multiple-choice questions and one attempt per student per exam.
- Exam timer is displayed as guidance but server-side timed auto-submission, proctoring, randomization, and advanced identity checks are not included yet.
- Default XAMPP database credentials are root with an empty password. Set a strong database password on any hosted/production server and update config/database.php.
- Use HTTPS, strong passwords, least-privilege accounts, and regular encrypted backups on a real server.
