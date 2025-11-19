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
define( 'DB_NAME', 'Abdualziz' );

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
define( 'AUTH_KEY',         'yG_&L|*MeVdEj;}wzn+=_~G)+iH)VO&j(=`;l-#xU{?wT|,4,[;LZWEply029%WX' );
define( 'SECURE_AUTH_KEY',  '5_U/o?d-y>gSm^zEx+SEbL4y1Lh#lH^og,:2Suemz{(DJtCsq;ZFc`,!k|s):!>q' );
define( 'LOGGED_IN_KEY',    ';$^KS5A[/<>M=OB88cG5{:wz,28ts4+Ua%E-*tBEHRJ@ev$qU=$#2&K%-=QxNT_N' );
define( 'NONCE_KEY',        'BE6EmK)T`&][eaPcML3(Kis3-cS*TAxK;HzN:}G-u])P*+/djQiE&~3FzJ.ymY%G' );
define( 'AUTH_SALT',        ']-J!tHkr/)yx*BVkvI607GWE~wj|9nMOy3E.T88.q7JA/8S6iyH;qZQ&Vev*sbkF' );
define( 'SECURE_AUTH_SALT', '^9MgsQXVAyDRi&_qq,B``$YG{20><4UHDa22TJ ofrsCtlLuA$.8P4*.Akt3iI#X' );
define( 'LOGGED_IN_SALT',   ']+CvHhN{qz>-d_/mvXqo)-g<}]9C* 3X,F/||iDs/HMja:!bO<qJg-x(/D7,Oo,D' );
define( 'NONCE_SALT',       'oD/O2By?T1[:amDjb9:jRD$raFWLx]cO-#A21AUA)[,fQM4?)9Ry)RVF-cKE;_#!' );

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
