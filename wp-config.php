<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wordpress_sp_form1' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'n:L/t`iluiT~E?9Z:`P6 18?6e-2f7k6jQLqO>mubSXOY[RL}3{~)J>EN0b@v:ud' );
define( 'SECURE_AUTH_KEY',  '-Mxz?$ ^|+ZS&nqQ)x{Y&o,hgBM@@4@iSq*k7c:J#Fh$T:?Q/yd^3+ZB8grzlWl[' );
define( 'LOGGED_IN_KEY',    'M(q)q/c(X1Je|?Mt&S73e%gskg=7_K|:LDE7^7Dr}SgY~6)Ne;/gKi}+%IHV@ZH[' );
define( 'NONCE_KEY',        'H`C47)H4U181xtt3A n[WZ:GLWS+E8XRo02Xd3(>3HC]6$]r@jvX;N@<r3qydSb|' );
define( 'AUTH_SALT',        'nOkz!5{$sYvR(2r{0>FAyLBAxdHQu.S)uLn)*:9{<GV4d%EZ`HSu|nr-Jo?lBLT<' );
define( 'SECURE_AUTH_SALT', 'k3~7;[.xHNOg:Y#_Il;kQ7M(N+^HssFZQM]9tW+~oVw:~dwJ$?&Ayv&)cw(tR$Rp' );
define( 'LOGGED_IN_SALT',   '<%BtZ{%-+sYbgFE2^8[lPT%3OBPEq%KalRC8M9~r*2`>T!%m$2Uz.?Dr-=M&_gk;' );
define( 'NONCE_SALT',       ':m9d/a;su@qLTt853H1b4.rn@a#`M^zn)MsvGm=xRVkWpMZ4x:m2|SC:dBy3xQ}v' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
