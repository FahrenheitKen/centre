<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', "centre" );

/** Database username */
define( 'DB_USER', "root" );

/** Database password */
define( 'DB_PASSWORD', "" );

/** Database hostname */
define( 'DB_HOST', "localhost" );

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
define( 'AUTH_KEY',         '*=/$(K?!Ra`:0X_(C}w`&BO!*DprcWdA@LdpK8c)~mh)s=p:1R/z^V~ZpE|uN<-p' );
define( 'SECURE_AUTH_KEY',  'Z9z~Ggk;oYZPvX@7%}`v8D%{kYvaM5BEsI;;tGHh7%Ixtf7gzUjwEyWQ!EF^E+fo' );
define( 'LOGGED_IN_KEY',    'cdCgB5jplWQD}Us=26[2W0lF`]t>A2rDUP*?8t,Bq.|hu!BoK@BigS^TN<s+UaI:' );
define( 'NONCE_KEY',        'O?3;H?Bm;*MEJxT?@dga&9RwW0Dlm%1Kbo6.M|$s)/EFkC&}xo@d`4@j8o#Okgxe' );
define( 'AUTH_SALT',        'bLfZ9#.<s0KFs,4]6TbW s3DA>n-W7zlt00MJK6wBw0!yjutI_Z0Hn)I{stG7DN ' );
define( 'SECURE_AUTH_SALT', ' N+Lb`m,Im#+rw]6PIMRHiz8Pyx~|OLSf~Y2&J?(dk,Zbm3DgfCShi(U8pLO1jv%' );
define( 'LOGGED_IN_SALT',   'G6k&??b:B8:P-S/NhLO%>6CTq<c +WU78AY:-;EP|XxiByxFiwg@Scr=>C#E0<%_' );
define( 'NONCE_SALT',       'J5;Ax,CL=qU_3T1G`mdJ5ku-uu@nDhdqJ?tz|o;jU@u+,/?Yip&lLM|I^.:(S[jW' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
 */

define( 'WP_DEBUG', false );
define( 'WP_DEBUG_DISPLAY', false );
define( 'WP_DEBUG_LOG', false );
define( 'SCRIPT_DEBUG', false );
define( 'WP_MEMORY_LIMIT', '256M' );


/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname(__FILE__) . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
