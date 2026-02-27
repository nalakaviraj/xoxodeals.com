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
define( 'DB_NAME', 'u304432141_KEjYr' );

/** Database username */
define( 'DB_USER', 'u304432141_tFAfL' );

/** Database password */
define( 'DB_PASSWORD', 'vkEeM7D97Z' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          '{|Zan>ih1NE;M^aF7N.di/sJ-!9NUEhnY/0I9PHMS9Y]3shH;Vg/V6s|mO32&ZT6' );
define( 'SECURE_AUTH_KEY',   'glsCteM{:-Al0h;glQMFvm/y>@WO2@<7ZYiOtQsQ3=Sv<mJjnoHt9D}l#~^d!.$#' );
define( 'LOGGED_IN_KEY',     '?jcXSTdKlsD=M4AUM A+$ta],@.<8MFC-:Jl{0~v,a/{Ot;t~ajCJ?=`C~-3l)R#' );
define( 'NONCE_KEY',         'jd:(Y={uP4F]nn7{3y0tT>g!jq4MYw_&ZpfD6K/!`Ybf5#-f5{N.N1%IEtd`S:$f' );
define( 'AUTH_SALT',         'TOaz(6h%cnJzPb{~0FS!9M X 0FRWplNJO0b/Uz[nF6ZlMBt_by:&/I5GcFzO4-d' );
define( 'SECURE_AUTH_SALT',  'q{a7z;<:BdG4z(7U$Gqb8/s%:N&;YJ3y|6#J[;DwtV)l!b/B/R!iHYg+-8%l4XC|' );
define( 'LOGGED_IN_SALT',    '%%t8{8ZxD@A=Z0#xFONC.M?I<=?Do[JG!^F*itBT:N*1[}z[Kc99vwo#DFYai,3>' );
define( 'NONCE_SALT',        'ULg7jIy#s{*|l?}b,*Y;+s)[Q3AmFQ{)+fzmY_e^v)b7JPtPSSj]qGB2(5%Kc,N<' );
define( 'WP_CACHE_KEY_SALT', '%2_r,d9fP3W$0dLS?KTE}d!I(cu$(?<|SZb7YE{6D|^g@EJIJ; {PD6EMPjNO&PT' );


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

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', '3da0d72427f8c2e578a9281eaf23466c' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
