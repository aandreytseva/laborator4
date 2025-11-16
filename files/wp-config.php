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
define( 'DB_USER', 'wpuser' );

/** Database password */
define( 'DB_PASSWORD', 'wppassword' );

/** Database hostname */
define( 'DB_HOST', 'mariadb_lab4' );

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
define( 'AUTH_KEY',         'qa^6m*t^EAhv%b{zlmEZ6D_YMiI33loH#L|MB[-JSvB|E.AT@IH#<NU~fw7Qg{zW' );
define( 'SECURE_AUTH_KEY',  'bGgxxfqTKP4MF/I>zi@S+VcSfI!D:L$L{`MO]O^<OTxl*I~.typ-,nHE%E|>og{@' );
define( 'LOGGED_IN_KEY',    'Gs]hr+},i}p_n@ QoA,fo~8nU3PZHG,9_nbJ-ro0<#aO#Eg%pfW{x?)O20p|cFm ' );
define( 'NONCE_KEY',        'l5JsFG9}(Gmc+ ul}`2J-SEV$.3 {+>e|t~hw~yT7{/wD;{pgZ/V&nY()V/LezVz' );
define( 'AUTH_SALT',        'Gp^V,Wfow^7NY!(~Dp]Bs]x5~.+GFhD8[%V:!@8:0cBeeyPtA=3*E-%eBqqbx1w#' );
define( 'SECURE_AUTH_SALT', '.O9aNmt_!}h}N )%s</=LdO$gjUqKLdnTjS92zO<URF=|B7Il)bWs_of3*(2:@Vk' );
define( 'LOGGED_IN_SALT',   'zuCu(a!QU^D?lb`?_2ed7Mrn9.!>q5t0NA+Y?(i1g#)SEd=~|_s #P}kwGgn[;<,' );
define( 'NONCE_SALT',       'MFNb W`xImTO5Jd-tw-E)-%+#7}^vHic-r)TG-m~WO|{,4 GHPe,CO[ czr7<Y G' );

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
