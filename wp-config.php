<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'belleza_db' );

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
define( 'AUTH_KEY',         'F06`bNFE:6jdk{B1kKuzc1$[Xsuwk+@z/D)lLq#a--9Yn<Qre*9Nm4;^ Jhz62gv' );
define( 'SECURE_AUTH_KEY',  'ZLa?#ty!I/GSbN)W%(d#>sV6%#!gXW,A~s_9$5 zH+i#3mX-0h+rvZg5AFl$Utub' );
define( 'LOGGED_IN_KEY',    '.-HaH=xV85@zm=W6a(.!*=&b=uy_GnR2<E02}HXP9%..8!X[4;q>Du<n~=q@l&f7' );
define( 'NONCE_KEY',        '+0W4&i 808Mt67?tn/C0s*uP,OXKr-Oj)$;X7/dsFB:<SMNZZ)PB?]d+8;=uq@^b' );
define( 'AUTH_SALT',        'J~e<fZ;2D%iS=Y:Ga]!I`={@^eKvr.i<UyKz-!oMO$]@c88%UO(0<5.*Iy!.YQy/' );
define( 'SECURE_AUTH_SALT', '7nz~G,*xE6s|V%ipHmYMx}gOE]5<jkoPMG~Ax#wVROAtLpF-/07V,<oo7vpTs-cs' );
define( 'LOGGED_IN_SALT',   'p;qb~!/AkG .R_o.-64_}Y@_#VS3FSrm>|RZ~0-ZojR[o<OnrG~,=_S[JU(=+H?O' );
define( 'NONCE_SALT',       'vDk~e52|(yLc/Ekt-jCG=drz7qM180=`C6;SdmPt9sjP5A6|puZ*?|~6$j7O=PU-' );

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
