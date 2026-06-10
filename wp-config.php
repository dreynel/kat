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
define('WP_CACHE', true);
define( 'WPCACHEHOME', 'D:\xampp\htdocs\kat\wp-content\plugins\wp-super-cache/' );
define( 'DB_NAME', 'kat' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '007622' );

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
define( 'AUTH_KEY',         '}u;xoQonx7S,#1%Y[idh=dkxKi>~h8uPcH.SuXhyiqo5Rdt~|2=x PRI4MZhKB?1' );
define( 'SECURE_AUTH_KEY',  'N[5a&P)mBB3bH2d@U0[[q-V4&y<mgX-D@o?@&RbNg}p&cO[9Z*/)^!Qp`lJ@HNJ{' );
define( 'LOGGED_IN_KEY',    'v?!qB2pL3(wQJKc,Uhb)UnLm/$s/D/CYQ?5iJmN?R_higB,Tq,y?f[c^-^=Fa+cf' );
define( 'NONCE_KEY',        'x0Rz:j(9N)eq7.L]k=js[!9>svKyD>(2iTtGZv,gt*W),fHVd_=Iee((]frvBK{j' );
define( 'AUTH_SALT',        '_9CT2+Uuj3&avra+yIeEp3J_&lCYs !Ov_qMM!u!A%ju2nam|%0;jMA<@;?Dk=x(' );
define( 'SECURE_AUTH_SALT', 'fT<B3vN>6fGZ4S$n r@i}#cud~YKO1aQoY}#m0JZj&mTUO6gL[j8j2[{mEGAg;cs' );
define( 'LOGGED_IN_SALT',   'H&A5nIfvQ N8?I/K)9gd0#kV`wb0Q3ocToc*-ACEnpOQg>:]=gu+kFE:_^ !tp[n' );
define( 'NONCE_SALT',       '8;wp*R1[#Ge&m&A?:9gG.|ydGd(}f T{b3DaXK+czP3~>1V&[JDwF$Vp#|2~00MW' );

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
