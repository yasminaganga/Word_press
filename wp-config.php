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
define( 'AUTH_KEY',         '[1N5k5#+jNHVbIMQPaR?|Q<Sj&sJYc+s/e(bY3NhJm@2|6najF*.K)~/s4pf`!kP' );
define( 'SECURE_AUTH_KEY',  '-[],QMtQ H#Fv(Mkr(]gvA(n&t}0`fY6sQo9*_ @-0ZVDZOM=T~VL%1q{u,Yu:$G' );
define( 'LOGGED_IN_KEY',    'y+tGc>:fEarG2&q}p4fD[zeQXm+_)Ew/sSm3<fvFm0n;Lo,UTnHSk$F<nRZMc?tP' );
define( 'NONCE_KEY',        'Sx/t4_#^I0gv.#g >,$E/g2C=}wRt%YM4qJ;2=i!p>kC|GbyG@2RaDA*M$aS}su,' );
define( 'AUTH_SALT',        'Kemt6|Ox[ZiC|Gm((byGh>M*-%P~hIa ]N_F;xd|,YjBDV4n])8i4{&69e[tXPz}' );
define( 'SECURE_AUTH_SALT', 'Q&VN5l8Njmz=2`Y,9t%BP<c1cjDmJ!4C+$0R^8vxAE9y2ptF6U7$( jvBw4k;<FI' );
define( 'LOGGED_IN_SALT',   '}Nn7n<0||sfhl}t*_r4|(F[<|@S3k1YXG`@E-LAqAF#<S9Na/ P+vatL#N4yLqVA' );
define( 'NONCE_SALT',       '2HDg]anI/V>=950#6(?4KnT=wae+NmnNO*fVl[%t(;[:x>Q,|9Ha]iF};=9)X x(' );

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
