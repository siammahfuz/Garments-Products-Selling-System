AURELIA ATELIER — CPANEL DEPLOYMENT PACKAGE
===========================================

Contents of this folder:
  garments-store-cpanel.zip   - Complete Laravel application (includes compiled
                                assets and PHP vendor libraries; excludes node_modules
                                and .env)
  garments_store.sql          - Database schema + demo data for phpMyAdmin import
  .env.cpanel.example         - Production .env template (fill in your cPanel values)
  cpanel-setup.sh             - Optional SSH setup helper
  htaccess-public-html-root   - Optional .htaccess if you cannot change Document Root

QUICK STEPS (no SSH required)
-----------------------------
1. cPanel -> MySQL Databases:
   Create a database (e.g. cpaneluser_store) and a user with ALL PRIVILEGES.
   Note the database name, username, and password.

2. cPanel -> phpMyAdmin:
   Select your new database -> Import -> Choose File -> garments_store.sql -> Go.
   (This imports all tables plus sample catalog, admin user, settings.)

3. cPanel -> File Manager:
   Upload garments-store-cpanel.zip into your home directory (or public_html),
   right-click -> Extract. You will get a folder named "garments-store".

4. Rename .env.cpanel.example to .env inside the extracted folder, then edit it:
   APP_URL=https://yourdomain.com
   (APP_KEY is pre-filled; for maximum security run "php artisan key:generate"
    in cPanel Terminal after upload, or ask your hosting provider)
   DB_DATABASE=your cPanel database name
   DB_USERNAME=your cPanel database user
   DB_PASSWORD=your cPanel database password
   MAIL_* = your real cPanel email account settings

5. cPanel -> Domains / Subdomains / Addon Domains:
   Set Document Root to: garments-store/public
   (or /home/YOURUSER/garments-store/public)

6. Ensure writable permissions (File Manager -> Change Permissions):
   storage/ and bootstrap/cache/ and public/uploads/ -> 775

7. Visit https://yourdomain.com/admin/login
   Demo login: admin@aurelia-atelier.local / Admin@123
   CHANGE THIS PASSWORD and all demo merchant/payment settings immediately.

Full illustrated instructions: see CPANEL_DEPLOYMENT_GUIDE.md in the project root.
