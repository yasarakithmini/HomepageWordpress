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
define( 'AUTH_KEY',          '@j_aN_*1Av)#ABKpH?E.[+%,-`#tBg/{6K[]t k~QEpm=RWj5Tw?a#N|!*qxkOA6' );
define( 'SECURE_AUTH_KEY',   '_}!ZX{#4CgaW I9V/e>2ztag:UrzT;DA%>T6*I(SoT~<d,mc1N IFXXrSLp)*JT{' );
define( 'LOGGED_IN_KEY',     '4i{,7i7(Cs:hkW+0Sr$yF#y0U^ 2F%_uH0s]o,-mZfDp.fFqP[9S0O^d{ew:!6!$' );
define( 'NONCE_KEY',         '4_9Wh4JH~nN5>}PO1Ayzk{q1LlUK}QbrN;zQt,P~Dk6P>Jw$>9xGqb2JXMNmI/@)' );
define( 'AUTH_SALT',         'Px/rV{U&{/Ui[c!k(G-&El!eeZ_+O E+s$i-T PkoUCaju>d-6m}TihMw4=7?NEJ' );
define( 'SECURE_AUTH_SALT',  'E7F,<J&3s8Jy1<:f`Vi~c:_&PiZD_.(I?KuEtL8]5(oQs_Ja4(GMu4R3Hi6cbYt~' );
define( 'LOGGED_IN_SALT',    'XdHg>6~c !{vM]<)-)r$T;(hP#6qNgz:@icm?7aszu8{llD42dIMx[zI1klReVWJ' );
define( 'NONCE_SALT',        'j{d/8`Sv*rcfu#k5IU8@]{/)BUv^<>W pR=RpM|}_r:/iG$GGm[n=t3{4ndfOsmI' );
define( 'WP_CACHE_KEY_SALT', '0CNnj ,8W=%d^(n?gmi<r#nBQ18zyzz>!%=K^RX.xOtM5,3kb{ne~Or`&XzEYz0a' );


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
