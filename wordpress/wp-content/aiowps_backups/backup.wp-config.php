<?php
if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
    $_SERVER['HTTPS'] = 'on';
}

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
define( 'DB_NAME', 'u973144603_HU66K' );

/** Database username */
define( 'DB_USER', 'u973144603_y3pEF' );

/** Database password */
define( 'DB_PASSWORD', 'Cyl5oBQcOT' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          'jbtWyv%D?-|X7RyBxoF&I0BY*0D<|hqtZ@ k)yamy*v$%2r/}hK.pPJ?v4&u#?L ' );
define( 'SECURE_AUTH_KEY',   'pvLZ7X5Au(gc(n&m%C$H,2w-M,kmMhgx/99Ru(8y:=}.6_:5Xl!WVJ#^#3XmsPl5' );
define( 'LOGGED_IN_KEY',     'k$DOcSuKiMcHpm(oHl,JjB,{t@v__tbns-wV6=P2H :JTPG*irC5GM  &QiI&RL%' );
define( 'NONCE_KEY',         'Z7@MUN;<qMK^]})_l;udfZ#E*K6y4Dze9Zrs>,?$9&B^&KGF}V.`]:~CbUI1oTD(' );
define( 'AUTH_SALT',         'Rn[ab4%Fot`K61JC36JHn g={Hy/ ~{oT|ac40RVLHQLnbpb`qVXk2C36J8^1N<`' );
define( 'SECURE_AUTH_SALT',  'W3*/CX|fn`N0(O)Dfw)r+Kq$[0~x^pG>1KenbiO@*t7<0T%{2pbBpNHS^tu0`:l4' );
define( 'LOGGED_IN_SALT',    '>A{/jR^;k8zRaGH8yDpdY6HQ+M{vw[#;N_yPFUys Sq?,+y|gCu++k4?RrB$C-s}' );
define( 'NONCE_SALT',        'gn]BeQ}n;U9:[wLbA]7]6KTBxXiZGkw`vjq~x-90]8A6h{wvNjm*r*N*|vU$3TbF' );
define( 'WP_CACHE_KEY_SALT', ',{,Y4fNPk/C.=jhPpQD~sg$_1-R$@vNx6XGb,Zya[CSq?7>%DjD%P_LDz%v`R#q&' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'nhnjs_';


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

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', 'd2f57f5803d25601210fc24b5ed293d7' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
define( 'WP_DEBUG_LOG', false );
define( 'WP_DEBUG_DISPLAY', false );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
//Disable File Edits
if (!defined('DISALLOW_FILE_EDIT')) { define('DISALLOW_FILE_EDIT', true); }