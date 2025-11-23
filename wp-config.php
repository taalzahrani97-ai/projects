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
define( 'DB_NAME', 'talal' );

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
define( 'AUTH_KEY',         '`@_6eP|P}Ll~@Q;(z+D5YQ~.FiZ_{dG{&fFN!IT-xZ75[Nlv$l(1 J]IemN0?gr,' );
define( 'SECURE_AUTH_KEY',  ',`PE>b#Y-t@7hzA2o[;1$s1XjDx>a>JB[ gTu6{}iq[=069fejvThLrp7%vz0w,N' );
define( 'LOGGED_IN_KEY',    'UOgJ|y,QN&&,3Qb!t)Snzsu_|+q(>YYbg)%/29AHq>%_e7ll%mQxD/>!}<8JNI`$' );
define( 'NONCE_KEY',        'lDsSSR*[`DTk;Cx*mOG~LRJe2>#$>G_1MybdhN#KW`@7#9V0[PUqFkm4ie#,E;(}' );
define( 'AUTH_SALT',        'LhQ3JoIqKoYB&@stdLT[2BS8m6C- jSU=+H2lL6C$F8lyUkS.~ }g>?yOep/4dS:' );
define( 'SECURE_AUTH_SALT', '2Ks8I=E?bMkj|.g~5ec|-Ch~;Ow)_~p`[vf5;L8Vy%bH`@1h,ZcX!.+ehV8DHoIM' );
define( 'LOGGED_IN_SALT',   'V7!b%mJ9Oq>)nFKopc5zn_v$&mMKycdEvV&ph[=@zvO0tU@_2_!m%Ru<1p&BAuD,' );
define( 'NONCE_SALT',       'lWMDDj}C{4Of)]l/YaFY)#rjezZlW3gS};#~2aVH5SM1a$,M }[89/A#S?jhivk4' );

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
