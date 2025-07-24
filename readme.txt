=== Soheil Theme ===

Contributors: am7979
Requires at least: 5.9
Tested up to: 6.2
Stable tag: 0.0.1
Version: 0.0.1
Requires PHP: 5.6
License: GNU General Public License v3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

How to use:
1) Move wp-error to WP_CONTENT_DIR and add these to .htaccess file in wp-content folder:

<Files maintenance.php>
  <IfModule !mod_authz_core.c>
    Allow from all
  </IfModule>
  <IfModule mod_authz_core.c>
    Require all granted
  </IfModule>
</Files>

<Files db-error.php>
  <IfModule !mod_authz_core.c>
    Allow from all
  </IfModule>
  <IfModule mod_authz_core.c>
    Require all granted
  </IfModule>
</Files>

<Files php-error.php>
  <IfModule !mod_authz_core.c>
    Allow from all
  </IfModule>
  <IfModule mod_authz_core.c>
    Require all granted
  </IfModule>
</Files>
