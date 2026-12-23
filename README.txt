TELLU — PHP + MySQL community request board
===========================================

WHAT'S INCLUDED
- Responsive TELLU homepage
- Category tiles: Food, Money, Vehicle, House, Movie, Jobs, Education, Services, Other
- Requirement text box, contact number field and Post button
- Recent posts displayed as cards, with requirement and contact number separately
- MySQL database schema
- Basic server-side validation and prepared SQL statements

REQUIREMENTS
- PHP 7.4+ (PHP 8.1+ recommended)
- MySQL 5.7+ or MariaDB
- PHP PDO MySQL extension enabled

INSTALL ON SHARED HOSTING
1. Create a MySQL database and database user in your hosting control panel.
2. Open phpMyAdmin and import database.sql.
3. Edit config.php with your database host, database name, username and password.
4. Upload the contents of this ZIP into your website's public_html folder.
5. Visit your domain.

LOCAL TESTING
1. Install XAMPP or another PHP/MySQL environment.
2. Put the tellu_website folder in htdocs.
3. Start Apache and MySQL.
4. Import database.sql using phpMyAdmin.
5. Update config.php if your local MySQL credentials differ.
6. Visit http://localhost/tellu_website/

IMPORTANT PRIVACY NOTE
Phone numbers are displayed publicly on the website, as requested. The post form asks users to confirm this before posting. Before launching publicly, add a moderation/reporting process, rate limiting, HTTPS, spam protection and a privacy policy. Consider showing masked phone numbers or requiring a click-to-reveal action if public exposure is not essential.

ADMIN / MODERATION
This starter version has no admin login or post deletion screen. You can manage records directly in phpMyAdmin. Do not expose database credentials or phpMyAdmin publicly.
