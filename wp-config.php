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
define( 'DB_NAME', 'astral-foundation' );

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
define( 'AUTH_KEY',         'w*YdxRar;2Vw#uq[i)%8IyIa<ZM:N!jfF;z*C[2{U|H6-<1DY$5VIhne0US!qUeB' );
define( 'SECURE_AUTH_KEY',  'P/5 @?(i-;qnU)D5^qy3;&Gcq/fpn9G!@BCx{u6rN]z,LN:UGUrgo =T~D*#/x^ ' );
define( 'LOGGED_IN_KEY',    'HqTUHB_:)i/h(m~jCW?AL,~#X 1-cYcJc<rG)t*l=G6k&EgI!,p =E72xk)rBXbH' );
define( 'NONCE_KEY',        'tJVR b>;wM|zp3OwR}M0?Tue4>m`j-3qq4HpN`U*sCL/[O?|qpus;{<!^(n/8A0`' );
define( 'AUTH_SALT',        '(3bvl?Ko2|TE7~z7frk@{I!}Z=^uxURt,f).9Qilq{4a1-9|0>jmBGN*)0TSo{V>' );
define( 'SECURE_AUTH_SALT', 'aDK* x@<O7jcK!x;)O/}J!EC[7*<Ai7t{NO{JaW<uSd-WiY.%wY^Jy}9K>wX ~5)' );
define( 'LOGGED_IN_SALT',   'Za ojs6yNzN]U_n-jYK wC~R~6=#eE/&8@i.Dw.M@-`GG:paYFxAmw&zg~:{mHo8' );
define( 'NONCE_SALT',       '2-~H>5Zf2Us6t$d8gM t76!c0@vK ui$r(o]w)V.&0|`*XCqITzTE-[r.D%,-DD&' );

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
