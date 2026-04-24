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
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          'EbPyuU::M6?X:H3>D&t+Rw5,1pWU_NX3g@DDdim;XD/q!;654|}mK!`92FS$A=3R' );
define( 'SECURE_AUTH_KEY',   'se#u?tUR3zAO@e6399L2#.jdp+Xk3U<L[bz9wxCO 44G`@DEwYPrMR*{X/Xur~ Y' );
define( 'LOGGED_IN_KEY',     '.6.6#x{ww.LtQgk_uxxQU7CCKB9By(45P<mg8lc@F{Uq1FOZOQ{/dHW{|A21k6+K' );
define( 'NONCE_KEY',         'F^Y4qbX[InF6!V#p<x*8v@q1Su:,,Jerg$+6up@O#~pd5V _/mjHfa1|y`XPz6.n' );
define( 'AUTH_SALT',         'n*s)9!`@_b%;:a/9X^fL!@ma~t~#V`9dNq}UKKC{/^@1doan5H6GsiC9`oGb$uxD' );
define( 'SECURE_AUTH_SALT',  'v3Yx=O(`#h3*^!,hx[L~zf/R<Oo>$ZVhp?}|CUgXVuLvO@<-+$$3Q:MzVe4F#z05' );
define( 'LOGGED_IN_SALT',    'At<|@=B^zMAhLkm|DJ> ;b;.@-8ruOR34.wAjQJFd1bU5 IIRgV&!c>TIXhAi]}P' );
define( 'NONCE_SALT',        'hC`K /<doJTZM5=d#~M/KILie)Q_@t}?(/.:m<#&5.#XDfpAj-[|b$-,NsLlGfFu' );
define( 'WP_CACHE_KEY_SALT', 'kf^SGP2O&W-y?}ghmRdUY44|X-(,%Qx3zcpKICX$9-[iLd`uqp;>WWC^Iu94q},!' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
define('WPFC_CLEAR_CACHE_AFTER_THEME_UPDATE', true);
define('WP_MEMORY_LIMIT', '768M');
define('WP_MAX_MEMORY_LIMIT', '768M');

define('WPFC_CLEAR_CACHE_AFTER_PLUGIN_UPDATE', true);
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
