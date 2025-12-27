<?php
define( 'WP_CACHE', true );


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

 * * ABSPATH

 *

 * @link https://wordpress.org/documentation/article/editing-wp-config-php/

 *

 * @package WordPress

 */


// ** Database settings - You can get this info from your web host ** //

/** The name of the database for WordPress */

define( 'DB_NAME', 'scottjwilsoncom_wp836379' );


/** Database username */

define( 'DB_USER', 'scottjwilsoncom_wp836379' );


/** Database password */

define( 'DB_PASSWORD', 'rEKSiigl48bB' );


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

define( 'AUTH_KEY',         'M[Q&?Y%^ ^4[1.o&v/d|<!_/g/)M5#n>sn](p8+$n^>!C-@K4p>G;Zk/{H-^}.-G' );

define( 'SECURE_AUTH_KEY',  '1+r&%?WJ*Pa6ju7HSYeAQ-(uw)5YECq[Xv>xawl5`D_l#0,m7YuEUsD$HbYMzW/1' );

define( 'LOGGED_IN_KEY',    'i78!0Z6fSl7[[*=uYXm)TTfcC:DYLjz}znDd`?6rlMxASumrV2XBHk]XyFo({MaS' );

define( 'NONCE_KEY',        'ZyKB&4vRxY`v`.YJ& hK>8-L)yV{$c<RFtUVn-p.)*+XrcWvzeDmF0H+GA6Fys M' );

define( 'AUTH_SALT',        'y_+m(pi5({hh%c?(Y0U54FW:/^eX:7U8/a+3n[EK6xi#@!sLx]lrd@1$Bg&Qr3pO' );

define( 'SECURE_AUTH_SALT', 'cW#$ITeiG|<7}Hf+ZA>@EYchG~8ZO/&u.tn ?&q;M]/sk]|TX.3sj>jkSXiGx{K3' );

define( 'LOGGED_IN_SALT',   '!s6w)m=|RJyQ/?)crIr]+.M1.SDOR-;j/+AUMQ%7*s.:u nxa<yXA9>lCJ/Tr#P9' );

define( 'NONCE_SALT',       '3;o.+HWq]_,q[Eh;C+M?5*5/8sT(Tc5laf/FL,<5F!lI-^)3FW5eAaXgyJ1*9~zU' );


/**#@-*/


/**

 * WordPress database table prefix.

 *

 * You can have multiple installations in one database if you give each

 * a unique prefix. Only numbers, letters, and underscores please!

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

 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/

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

