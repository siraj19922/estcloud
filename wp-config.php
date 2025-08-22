<?php
define( 'WP_CACHE', true );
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
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */

set_time_limit(120); 


define( 'DB_NAME', 'wp_x6lt5' );

/** Database username */
define( 'DB_USER', 'wp_5b8ut' );

/** Database password */
define( 'DB_PASSWORD', 'X^yOj7Cse775~!Yl' );

/** Database hostname */
define( 'DB_HOST', 'localhost:3306' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define('AUTH_KEY', '-5B*14D_)dZCv3oe|2a5UVN)_!W6y6B*ZsCQ0v&2L7D@c5&&;#zh39NUp08-Q[RV');
define('SECURE_AUTH_KEY', '9v43n:7M%n5S7pEaHLy0A7pv7z-@-91_o_(E10FGnHBI2Mh)NF@TlF/Bnd%z81Z/');
define('LOGGED_IN_KEY', '5g7#7CPWf9|b6H9C+4)0WD/vM19+y@5+xF8iS+V0eL7le8gxWi+2F!0|eGG|Sq_O');
define('NONCE_KEY', 'y)D9Vy893ep51hI~~0_FZJEWb;NRs*~iMk1Y0d!e4Dw5/|9&1+XaB&H1Z7HQISvd');
define('AUTH_SALT', 'a_-KvR1;xz1nR%&c:Y4hHXWWb+T+#8WEMs79GcijB&ON_b(4S3|Iwk(|cotw6~z4');
define('SECURE_AUTH_SALT', '03rkGqkXgMOT2!X&NndApq#F@&lL79hrf[l7kt4k024J4bg6s1voMNlZL1@@LTif');
define('LOGGED_IN_SALT', '@Y@*_P5Q6cyWJQu:6+7bN6_v4K|J;4/l9B8R3*GKY|Q;[M|@zT)b1x+Z80VH6%s6');
define('NONCE_SALT', ';!5Z1705m8Rk)ADIB!1A&A(GuM@~5Sl[+05Tr#HLw@61k:1VO(;56Bfky_J4_TQ7');


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'ls0kl_';


/* Add any custom values between this line and the "stop editing" line. */

define('WP_ALLOW_MULTISITE', true);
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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}



define( 'DISABLE_WP_CRON', true );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
