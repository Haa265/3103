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
define( 'DB_NAME', '3103' );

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
define( 'AUTH_KEY',         'uV{Rrv(N8ohx&`|Ex5.l5+*@m{w%;RO@Ya=z?dzTvQ{}6gYqD^EkKc^$RS{?kzQ+' );
define( 'SECURE_AUTH_KEY',  'H]}]l48P1asD*odcX[-3bo0RW%?t-z7rvc$@1uQC%Pn>&~V(Dil8 [6pZ9g~`FRj' );
define( 'LOGGED_IN_KEY',    'O,i@9@zmV*.&u1W~#z{MRlr?6v_ _[lpzKA>vlBxpkz&U94IypwJ;L4IDfw.=Lh8' );
define( 'NONCE_KEY',        'qv&yP^<e2I8a-,R{HT#oD>=f7Gprf XaRd.]l31?vPl%v5d9!1)/o.p>Hra>w/HJ' );
define( 'AUTH_SALT',        'Ll*Cs|99+Udes!K-u0n4v8a#pXR?{2l0@d0!_J%l0(Cr|B>yi^>q)!yDjEk@V[|h' );
define( 'SECURE_AUTH_SALT', 'FB_?G4>7fy+>yUsRd%*> BH&qSAJ8hA04-5tz&EC&9kq_+p,u<5R{[BZ8 98l(Zl' );
define( 'LOGGED_IN_SALT',   'km,%!JhT_Wu.2GLsEmr1#JAA?r(N;ZF;i_+LDxGN0@YLx_uRv`m(9l|~r2^vwrY[' );
define( 'NONCE_SALT',       '%?Xv|}9Sh^>k%}wDk[Q_UCeJWhTavNpLg4Jx(:=^qKp-&ICf,7Ml !nlAtrcn(m%' );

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
