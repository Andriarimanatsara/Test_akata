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
 * * ABSPATH
 *
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wordpress_test_akata' );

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

define( 'WP_DEBUG', true );
define( 'SCRIPT_DEBUG', true );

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
define( 'AUTH_KEY',         'bYL04^CO:]bxDxs@TU6{Z0pGw]ljG$=@NE43[MPaO?w(9I._dTu5jmmB|?W,G>48' );
define( 'SECURE_AUTH_KEY',  'I2_7Hi,guV)%Y!Uu[P]Aw{X-qe.oTRADyJc?qtKztRCAh=P(AR#B@)@|d&%bNkM]' );
define( 'LOGGED_IN_KEY',    '9Fjg;/wy=[oA7Q/Hu/xEgm+l$B,x(eHh~;Nfaw>vc72@L]][a7jjZ*j4P&y $H!;' );
define( 'NONCE_KEY',        '2K8o!jRmgu9K=B4Bx ]%EuUnG[PN_FzQH[<| _Be>~J|E9E2s,Bb&@ou2tV]cSVQ' );
define( 'AUTH_SALT',        'MxEtXNkN>0^mZ$Gg3/CM#4G.?Ju~<e*h_eIQ3=$N2#_z/+zs{MHk*K |3doc|iEo' );
define( 'SECURE_AUTH_SALT', 'sX~vznc_])$cW3dTg^zGL|g5eLgCA&RIxahO.tO yP5]x0r(V],Z,FAew)v!J_/_' );
define( 'LOGGED_IN_SALT',   'YUJ|A2$GzU a.Wa_lXn8Brfz9)EgdS|*L>]o,mg|zP?$S3m@w*aR!yO=TW*6zJT^' );
define( 'NONCE_SALT',       'gJxHKB0?]R,z0]+hiy--=EI0{j/9q<E}}]qKtlF,n<prbKA+`@nPrw)2aW*1eLD ' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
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
