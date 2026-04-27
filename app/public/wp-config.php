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
define( 'AUTH_KEY',          'nsI45{#fF81K/3_~LSV(59lnbo;QzBXB+fcnJTCMYcX)@;ima&F6Dyj0hKZhfHx7' );
define( 'SECURE_AUTH_KEY',   '2)v6(n7X]t>wV[@mjpwoHN}90A(!eA&#!9U1,ay?^>sAOewS|9;q;+-g`Gsgu&oH' );
define( 'LOGGED_IN_KEY',     '$9.<P[}c+4H*H{|U<AB%?U?6#18k<BhQ]%:XfN/J~d1,?7M,PG.*{;)XoSg:YtBH' );
define( 'NONCE_KEY',         '`KwU$>`U+viR)T|)qA,81d804oV|7Siqt|^:@aDc|42l!G$avRS.7gF3#kPSrnwt' );
define( 'AUTH_SALT',         'c]t@R?Q{S&Sg8R7LyodRu6@1l{*P9%AWy7HK+EVzZ WQROiUzBuwqd(=o|Nv~Pj9' );
define( 'SECURE_AUTH_SALT',  '@JyPK_tq~hfL:36XXU3*Z7>!lyl]S;F>Z6E_bjv,iEtI!*Z^F[X_t3c*@K}EyrP$' );
define( 'LOGGED_IN_SALT',    'GF-9XA^^%Z6%NodFv}3!)7BS7z5L9((z*[f*_dq*=BYO<?/IF%EzOArn._4nv6)E' );
define( 'NONCE_SALT',        'I~eD:{FSMS(_F3lyzJ42DHCU4RI4b&IOM(cR#I?sfN?j-.4WgcA|.<18,4Vyn02*' );
define( 'WP_CACHE_KEY_SALT', 'rxbHN1@4=*,}.K$1y <i-I!j,x`H$V^wi-Kf{63*aFm(PQit:qNoi:qCvEy]K$Q<' );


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
