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
define( 'DB_NAME', 'limodir' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',          '>@@HBpVsKsNAsvbIwuGJ.B2H0x~y6z3$%@&}?;m=QEq;4M:gKR^C{:bqody;Xs|h' );
define( 'SECURE_AUTH_KEY',   '`NhcQ#/GN-mz-hi=fsY][j(;-]z.L+ r<t9$y4Tk:0D`C_{_D;ax$?a=tc%j1^H%' );
define( 'LOGGED_IN_KEY',     'NKsI8_xq?A{Vt=/mnw8GjP:&,!PFly4=$uHZL5>#3ZwSz>-b|P*vax~b`h2%tM`r' );
define( 'NONCE_KEY',         '8!!AGK9co3Dk+Y$s?m#1WYZ&6B,T`,95&J(42a HME.{Pv^I^@lOsu!&Panz0eaF' );
define( 'AUTH_SALT',         ']nvcMwC&sGNcOpww!cy9PBp!Qs{UWem@Anp!.%%)#.vm1E?/bO`5a,,!#b0I:ltd' );
define( 'SECURE_AUTH_SALT',  'ZtL8RoLZb]QH7W6%0S<* [lb_4#lbWMIg@>%hR=6SrGouB KW[<)|*m;xY5C@{sJ' );
define( 'LOGGED_IN_SALT',    'i t=ewEj2EIt:ye]wMExeX:EI!M(/8u|lL9x$H/WKRcL$$[,6uj&Mj6u/e#WWk{=' );
define( 'NONCE_SALT',        'iraA+ws^TyOtR}v;mafOUD<l+U,GbM9TQfi5go]kCN<qn7,?WAofDMcJAIh+iVCf' );
define( 'WP_CACHE_KEY_SALT', ']6sWK;H @atosi!:sa5uWop.25-~;j,3W4N5qp/:uA@+.%2D>9C1>ZC`$d&ZDYwT' );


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

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
