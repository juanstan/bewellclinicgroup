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
define( 'DB_NAME', 'psiquia9_WPtwn' );

/** Database username */
define( 'DB_USER', 'psiquia9_WPtwn' );

/** Database password */
define( 'DB_PASSWORD', 'bOS4srZTS7o6OunVlw6i' );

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
define( 'AUTH_KEY',          'M?Yyh-Av?}0r!{h/BiwGkOxGF-.kR!W7JrXwfeZhP/18E$p-,/:#LQY%k2N4X$l?' );
define( 'SECURE_AUTH_KEY',   '|7G`R@jI+V!fu}d0Zscs3&=M?reO8l},Puwj.(JJ_wB#9zdZqSB&26E5qrt=BeIl' );
define( 'LOGGED_IN_KEY',     'hj%} _~#EiTp=3ufh<6uv[D&-}oRfCgF)Dpr.!ZQ.YQwTN_=[C7F5Pe,KczBi!fV' );
define( 'NONCE_KEY',         'Y{{8?:so]1<E;CYGp0k/%)>cS:Fm?1x!>v<EnjW6UE4p>UkZs{:w|]ol2=O&T|eW' );
define( 'AUTH_SALT',         'I DtL_L7Ckl&^uAM2h)x1ax+xP1$ftA4Wa:hXz[f?jZ}vFxVy^ZwLn/ e5X@|{^c' );
define( 'SECURE_AUTH_SALT',  '9)Iv_ t:u/KBzN3L8}zR[O[D62dO#e_>HR,XNlu6A{>:RWBrK$p(&%Lc(qIb[^^n' );
define( 'LOGGED_IN_SALT',    'j^I>LC,jDp+/@E[_:pxot)Z`h)BN[tzeD,w=ZXWJAm-lOlOK#y,n]wAk?c2qi;+h' );
define( 'NONCE_SALT',        'b`/Q1PLF>&O?*|U4,orUl!EpfX>:2>mR?F k_4+6TVC&3JVe^wD!#LSY&&tdWP)T' );
define( 'WP_CACHE_KEY_SALT', 'gf9IzGii1oz)~1G+^j-t0ax&MuDd] qQ`Fr!2Q5O5dR+#*mlgd5+ Tc^Vy{}o-AU' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'jbs_';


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

define( 'AUTOSAVE_INTERVAL', 300 );
define( 'WP_POST_REVISIONS', 20 );
define( 'EMPTY_TRASH_DAYS', 7 );
define( 'WP_AUTO_UPDATE_CORE', true );
define( 'WP_CRON_LOCK_TIMEOUT', 120 );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
// Settings modified by hosting provider
define('DISALLOW_FILE_EDIT', true);
define('WP_REDIS_DATABASE', 0);
define('WP_REDIS_DISABLED', 0);
define('WP_REDIS_GRACEFUL', 1);
define('WP_REDIS_MAXTTL', 86400);
define('WP_REDIS_PASSWORD', ['psiquia9','3qwkurJmpokwb7Eqn']);
define('WP_REDIS_PATH', '/var/lib/redis/redis.sock');
define('WP_REDIS_PREFIX', 'psiquia9__huGaG__');
define('WP_REDIS_SCHEME', 'unix');
define('WP_REDIS_SELECTIVE_FLUSH', 1);
define('WP_REDIS_USERNAME', 'psiquia9');
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
