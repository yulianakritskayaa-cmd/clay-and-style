<?php
define( 'DB_NAME', 'siteyl' );
define( 'DB_USER', 'root' );
define( 'DB_PASSWORD', '' );
define( 'DB_HOST', 'MySQL-8.4' );

define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

define( 'AUTH_KEY',         'вставь_сюда_любой_набор_букв_1' );
define( 'SECURE_AUTH_KEY',  'вставь_сюда_любой_набор_букв_2' );
define( 'LOGGED_IN_KEY',    'вставь_сюда_любой_набор_букв_3' );
define( 'NONCE_KEY',        'вставь_сюда_любой_набор_букв_4' );
define( 'AUTH_SALT',        'вставь_сюда_любой_набор_букв_5' );
define( 'SECURE_AUTH_SALT', 'вставь_сюда_любой_набор_букв_6' );
define( 'LOGGED_IN_SALT',   'вставь_сюда_любой_набор_букв_7' );
define( 'NONCE_SALT',       'вставь_сюда_любой_набор_букв_8' );

$table_prefix = 'wp_';

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';