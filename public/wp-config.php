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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'wordpress' );

/** Database password */
define( 'DB_PASSWORD', 'lMdXFYajaw75!' );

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
define( 'AUTH_KEY',          '3bgizun@%2 ![p&BB= rwn@-aq.F>F!vK+Efse!{Ii9k>*&42n~<c{p1L{d9MH|M' );
define( 'SECURE_AUTH_KEY',   'UazD6(p%p1I3Hr^K7EM.7BXrkS^5R7<HIn&/IYTlP50Hrzc<IaIN8Y[Z6}={@@Q|' );
define( 'LOGGED_IN_KEY',     'N0(c7AyMo<f]oY!a4=aNr?3!R$}7bpE_`gW(YI}&b;NtTB.]XTTJEDzWQ;vi,^0j' );
define( 'NONCE_KEY',         'uKEXqf7-/ia]FtUv|Ej8{1=2,a^iWm)c:.*+&R-^sy1d9S+zQ~`ojpCVgKy%iT!B' );
define( 'AUTH_SALT',         'jK``z6n|&{$4s4XsFs=x0A$&9`e9oZx}ED_:wX@6dX`HHO]vQ+~.#x>2=`=AA87c' );
define( 'SECURE_AUTH_SALT',  'b*5r><|o)_!`iqzmT3$%T?h![Tq2Y>Ec?&8nQa}ST;BX8#%_zETnl-!?%?H$xHrq' );
define( 'LOGGED_IN_SALT',    'UISN<0a5`Y%wqELxTK%=(nWB5}@nM}j{}]tWo&UKj_(}no[ytW7X]CDI 46(<zAb' );
define( 'NONCE_SALT',        'ON]ndZa7Yt&PqCY+t|hJf#@2r3swSh;!7U^DBj7g,?(i&Y%n-nW(K5~VNsE*Y8_s' );
define( 'WP_CACHE_KEY_SALT', '+ga)%@! _jDy,?NJo-yfumAeQ,P!Y@Cf/Cr..!+F@XrF8xhyF3y!hK&Yg.?VoU U' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */

define('FS_METHOD', 'direct');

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

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
