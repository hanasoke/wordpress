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
define( 'DB_NAME', 'wordpress' );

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
define( 'AUTH_KEY',         'RUG:+ra`j* iz{J}Hlz<Kr1N?{m?4S_l7(?oNlJ/(*nJ6|m*TLxj8V))3*g7U4V!' );
define( 'SECURE_AUTH_KEY',  'NO)Iyf~aAzzw&P0Lf>r8}80tspPm??bXaU]>FNmRfPs<U+Cy!w0RhjRF[l>CevBh' );
define( 'LOGGED_IN_KEY',    'J`2>xkj|7$whu#pST+hp(B%ju+kbwf+eh_u-4_;C`K`%lk,8d5 0or|;Sk&yB)7#' );
define( 'NONCE_KEY',        '$fH}sv9?`g,$hiPeh=ilhX=QdQG=c-CIByKS(jEC3&8]d){{b-HZD4j:I(dVHAb?' );
define( 'AUTH_SALT',        '* pKMM>9vj0|l,r&-boPk^tj}_&>`7*!-~^TJk]r>Ey8m3aN)K5)Q}H)d|;EvDEF' );
define( 'SECURE_AUTH_SALT', 'UTrj4>InQ*)L1Rg4.@q$gy_j0(<Dx&x]c<VkR6~QV6P81cP6FLij*WUCL>gjd8BH' );
define( 'LOGGED_IN_SALT',   'j[.9C#qpGH^m_,lJm;?~pmj0[y-0HSYR`FN$g18w7ik;v.euPOhDUB![eM3(<z:e' );
define( 'NONCE_SALT',       'Q}[`dmp1$2aRl0x(E|X0I~+=_fMg)cd<Rk-%&%w};q~JvXFF_>>V>XLA41y+}n=R' );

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
