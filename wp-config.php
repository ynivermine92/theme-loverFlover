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
define( 'DB_NAME', 'modist' );

/** Database username */
define( 'DB_USER', 'ynivermine92' );

/** Database password */
define( 'DB_PASSWORD', 'Mp64Iok6X' );

/** Database hostname */
define('DB_HOST', 'localhost');

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');
define('WP_HOME', 'https://modist.marsho.uno'); 
define('WP_SITEURL', 'https://modist.marsho.uno');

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
define( 'AUTH_KEY',         'p[ PjP*y&]RzT19PI0kOtt>1imyM<U^b^lM,nPQ.}ar?$eQ`:?&X?85~5HdB&vkO' );
define( 'SECURE_AUTH_KEY',  'uuu]F}1<ekb=GmWcK7Bn/>L<;6n[9_9/RD[qW}Xj|2D6zmY`eO?OX9Q/6KK,2+%e' );
define( 'LOGGED_IN_KEY',    '],sL6.Yq|=t)d |t7*3 f+bkfMc|c/~AWhbud6Vxgo3;O``E%FlSMnRJKc/@W$r5' );
define( 'NONCE_KEY',        'Q.OMqt`B}o@9AP228WSRi{M^G/ VQlsUNDX0Ct~_cxr*LE{r$_<q|X)*MAJ)x<0D' );
define( 'AUTH_SALT',        'Y+TXOw[/upiI8y(T)D=[;V9P8TRV0Fd.!@09rCpI2s=d, mJ#D{gJ.Bj~[hu^W{_' );
define( 'SECURE_AUTH_SALT', 'HR].MB|% [X6LDOM7Uu(frL>zon=Q<R BfjGOKW{wvizlEV~vhN)f7>F,TQ(J}$1' );
define( 'LOGGED_IN_SALT',   'J#<$pow}KAHXo;R6^L&SOT1U34{P{|Qsxy0&YYMA!5BkJ5|?@mvs`NL`.8*3*PIK' );
define( 'NONCE_SALT',       'R=IWE$8GpJc>F?p?klX$xNn3gCh<x+<k[~;p)OnECw.9Gg!d^FZt~z$wi%P61[~-' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'mo_';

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
define('WP_DEBUG', true);
define('WP_DEBUG_DISPLAY', false);
define('WP_DEBUG_LOG', true);
/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
