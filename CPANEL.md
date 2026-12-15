# Installing on cPanel

1. **PHP version:** cPanel › Select PHP Version (or MultiPHP Manager) → PHP 8.1 or newer (8.2/8.3 recommended).
   Extensions needed: pdo_mysql, gd, fileinfo (usually on by default).
2. **Database:** cPanel › MySQL Database Wizard → create a database and a user, give the user ALL PRIVILEGES. Note the three values.
3. **Upload:** File Manager → `public_html` (or the domain's folder) → Upload `fdglm-cpanel.zip` → Extract. Make sure "Show Hidden Files" is on so `.htaccess` is there.
4. **Install:** open the domain in a browser. The setup page opens by itself. Enter the database details and choose the admin email and password → Install website.
5. **SSL:** cPanel › SSL/TLS Status → Run AutoSSL. The site forces https.

Done. Admin is at `/admin`. Photos and videos are saved in `public/uploads`.
Upload limits come from `.user.ini` (200 MB). If your host caps them lower, raise them in cPanel › MultiPHP INI Editor
(`upload_max_filesize`, `post_max_size`), then check Admin › Gallery › Storage check.

To reinstall from scratch, delete `config.php` and empty the database.
