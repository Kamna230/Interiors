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
define( 'DB_NAME', 'interior' );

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
define( 'AUTH_KEY',         '7S[**E;kv7E9Cx}Bgi$Z~9oHywq@yU$9D][J/lY8_AEr_wrfc5HXKc)!0hskc,/+' );
define( 'SECURE_AUTH_KEY',  'haR_R>!OQgylGi7@e)X7.wcv;xnyea{`yHMlFI6^#`{LSL`4avLn>p2CA$Q-yk@D' );
define( 'LOGGED_IN_KEY',    'v99VN#8Y`&p=!u*)<S#>d~~yj8==)lh b0[@EbrGdVj6+0M6V4.-y0LLLXlCl/=B' );
define( 'NONCE_KEY',        'W35OCH38%]L0kW2T+0,CeL|Wkes{{3`3ru@8,D;y/J ]2kEuq$pbH>bC}>Kh$un=' );
define( 'AUTH_SALT',        '5%/riDwhB_75&H|1;2VD/Ld%CYw%]RyDojw!?iH6c6Nm!p-Y56o#I~]@`^&_e$S9' );
define( 'SECURE_AUTH_SALT', 'Dz,`Y3jCuEhs`z]-_u&1{wkY=}c>_|l3w W)%7l{Lf[aUO1HK z.F>Juh~/UpcB8' );
define( 'LOGGED_IN_SALT',   '{Ym?RQH0Bb.rAv!uxoqf^wg%Dpvw7=YREmfk9#A)Mhh%~>|FE#_Mz?C~&Vt?p^En' );
define( 'NONCE_SALT',       'NF2!/D@Dss{1e&w*cA:7xNg2L)0ERaJw5%_XWKj|SwgV&pNdMW^q04;fW1($LQ+&' );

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
