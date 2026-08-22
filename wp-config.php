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
define( 'AUTH_KEY',          '#{^3}DV%U`hA2]L=v<9t<nM=MVDYZX$W),QbNR,[Ubc*{_kN.J93Z1U `>a!RdW!' );
define( 'SECURE_AUTH_KEY',   '>o42autioZp) (j|rMyeB8W`6bgB^_$?Ipzwq_3+%@,iu(djki{;>jgR3.k~fLGj' );
define( 'LOGGED_IN_KEY',     'Jb~~sV}FyJ-$K<|,ovd{;Ln[?VJD WTY>Q^xr0vDPLZ0($d#WV@2p?l=1/5bR`Pq' );
define( 'NONCE_KEY',         'E.6_ZJe~@Oj~)wxxFjirM,:}nCE[=.cJ@k/yh!JKH=1^QANiJOD,A)+C2J$:lm@e' );
define( 'AUTH_SALT',         'XhYQ_X=!C(5Z,=:g0J7VY.C7z66XI[!gS=,(N^jX:6J2$g1*=0f4DwX$zVqUm2=[' );
define( 'SECURE_AUTH_SALT',  'avy;gz!`7pXDrpTrWJ]4^Jq9R]{48} 7Uuplmrq^jdLzl)MbcL,h]5uB{{}k#nr$' );
define( 'LOGGED_IN_SALT',    '-o8l3rfjwBy*mZVX-xSmK~yWs+k;%cYM4>^#Jmj1I?)$)?:yRzBKh7)nJKV2yHK+' );
define( 'NONCE_SALT',        ']6nbClaGew M7&62 {,O53f^z&j}3)Y`[4d9<ZAyc{eQivcOPdbR7IkH~C%]0gS(' );
define( 'WP_CACHE_KEY_SALT', '>@ezl2c9P$PfWA9UkhCjel3//Cr^IRqWL0 ?qMtjNn{jW3@lzvOilX|M48Y4`~GX' );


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
