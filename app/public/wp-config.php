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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',          'Aq~yESP>Mmcg*<n$et9a>Yj0L7GxZrP] ^RV/6c[)_W%/tA!_GAevQqF$Z}z0?#E' );
define( 'SECURE_AUTH_KEY',   'O5lK}tA1S`Po|w$dERGfFA?i&#|EmbBOk09{Y0#TH!fxl#B>0v=!~~UukFM-_egI' );
define( 'LOGGED_IN_KEY',     '396 sLTc8vG$53R^}70E0ay+4$.xuzu:bd/=)yFx[>uyO! 5B0#Gr9uNj+b0CM$i' );
define( 'NONCE_KEY',         'r_!fn$Av}x.iD{!1*-u8y4I+7n>K_6%Q8!k!cT)%Z--R#uX8IOP-<V`Q/@q@fC26' );
define( 'AUTH_SALT',         'N~uR*/A0;!$Ag<kaT>ZFpkR<NqAn~9([Q @k&&THuSu{WE43:d%yNca$ee>/lamh' );
define( 'SECURE_AUTH_SALT',  ' <oDl+n?}~p|>8&~xt=@O&tdPLQKQV5Z`]}7@=6X`b-)@BW];6QC^)6p! VD$_y4' );
define( 'LOGGED_IN_SALT',    'nfG(^q~@)zx^SeY9j%xuGp? /=wi.Y?n&]ss^; t&)42e4Nu(#K$urTX2W9A9/I%' );
define( 'NONCE_SALT',        'u_!kJqbw%5|&>}u9^|EC?tXJa/4$[ N78H^@7n]VCx88R&xAj)o<7}[-x_2cu3xp' );
define( 'WP_CACHE_KEY_SALT', 'eJ1BO#5%X>OxSQX[fEPX_lkh)W{ywgT1p^NFd,{}q}fwvu@[{u!=|YlYs/eQHt-7' );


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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
