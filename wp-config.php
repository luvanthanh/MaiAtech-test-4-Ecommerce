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
define( 'DB_NAME', 'e_commerce' );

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
define( 'AUTH_KEY',         'kR)i{8w=3g&5+Sz1Q+?DiB.@&|k?b98$HxSE$$O]Avq;nN`U?3K)IB lRuT%q^00' );
define( 'SECURE_AUTH_KEY',  'bmhCF/tW?;n[AfOQ/!j!b4~i=#FIN4`:$ E$K;rIg%&T,OIs!~>z)J4& }3^TD6>' );
define( 'LOGGED_IN_KEY',    'Ss^RC2}e0I*)dw3~W&LW$03,(wdx9}7QqfY1YqiyJmd5JQU/JA.]B-+K0 OT@Akv' );
define( 'NONCE_KEY',        ': hJ4|ApD(da;,tJ?qHeo<4GJE)3bsO26L|lirE05iW_cj4h9P}dUvL.eMrX(fmd' );
define( 'AUTH_SALT',        ',!hA1w`MIJF&XcbcfB?&bFl;jTc2rpwCCG?$17fF|Y_`Pq]e@xO_!Jh,n(.r3 P$' );
define( 'SECURE_AUTH_SALT', '#i^a2hY(LR YGmbQD]Mk@Im_xnt~D7>zj|?Ygu$P?!vj^ZR<H1zjH|.?4]mb$6XN' );
define( 'LOGGED_IN_SALT',   'EZK}#Z:1_2 $=OI8#y2~^Z/8[d@.I_6{6T9>[Eek03{s%G(/;+V6o(p#55sCdBcm' );
define( 'NONCE_SALT',       'E^6o7RfI-dGdwG.y7-4$aLstRMt^W3b7fC)s{3m6|`-QWmF2Knl63agBB$WF9Hu ' );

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
