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
define( 'DB_NAME', 'nguyendai' );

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
define( 'AUTH_KEY',         '`L<VQGH^QQ&d8JH9?I/9r3)PEog%Uu4>3BD1IQ%AH3]XH+1p?{ERYF5~AES,40yy' );
define( 'SECURE_AUTH_KEY',  '<7`,*W*]BZY7-K)W7OjJRC+Z+EUt{JC6%?#7kK:`L7L#Bf%3+)j2UZmo7DlZ|NA]' );
define( 'LOGGED_IN_KEY',    'v]<.Aqx`}5=Z.uNS+L]Sdt?,7&[B0+>2l`IQYX;Ylw;v[*~*qbG3ltKb<GK$P>Zy' );
define( 'NONCE_KEY',        'Mj)r)5C!]v0x=LrxL[3lDK7{908LE`yFP-!WaPZ5[*:(iK^H$ 8C;_ hU:gW&]`p' );
define( 'AUTH_SALT',        '}*A*8])+wp$Jyn|dz2SD#@_(CddajpNcBAJxAkGE=wJgwXxiWf(|2u=!YA]yolxN' );
define( 'SECURE_AUTH_SALT', '`mLsw/}brFc?=|/%QQDgh2&8ULjx5:TG*6n/MF}SenPWqh8a%#f4-o[}g34[:1ml' );
define( 'LOGGED_IN_SALT',   '2cG}$MFN0FpS^[ng}/|~$QI]i^AV^V70#cLK0ykukV3=(Bbs5s/&idI(Xg|t-%/c' );
define( 'NONCE_SALT',       'B<@aFH;nuN>yA*x4$pr`ESo0^+HWP9pN]y>=#%Hx;Vq{;Pe{Z|yL<~(hI[i?M3(V' );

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
define('WP_ALLOW_MULTISITE', true);
define( 'MULTISITE', true );
define( 'SUBDOMAIN_INSTALL', false );
define( 'DOMAIN_CURRENT_SITE', 'localhost' );
define( 'PATH_CURRENT_SITE', '/nguyendai/' );
define( 'SITE_ID_CURRENT_SITE', 1 );
define( 'BLOG_ID_CURRENT_SITE', 1 );
/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
