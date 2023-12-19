<?php
/**
 * Основные параметры WordPress.
 *
 * Скрипт для создания wp-config.php использует этот файл в процессе установки.
 * Необязательно использовать веб-интерфейс, можно скопировать файл в "wp-config.php"
 * и заполнить значения вручную.
 *
 * Этот файл содержит следующие параметры:
 *
 * * Настройки базы данных
 * * Секретные ключи
 * * Префикс таблиц базы данных
 * * ABSPATH
 *
 * @link https://ru.wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Параметры базы данных: Эту информацию можно получить у вашего хостинг-провайдера ** //
/** Имя базы данных для WordPress */
define( 'DB_NAME', 'smarttoys' );

/** Имя пользователя базы данных */
define( 'DB_USER', 'myuser' );

/** Пароль к базе данных */
define( 'DB_PASSWORD', 'mypass' );

/** Имя сервера базы данных */
define( 'DB_HOST', 'localhost' );

/** Кодировка базы данных для создания таблиц. */
define( 'DB_CHARSET', 'utf8mb4' );

/** Схема сопоставления. Не меняйте, если не уверены. */
define( 'DB_COLLATE', '' );

/**#@+
 * Уникальные ключи и соли для аутентификации.
 *
 * Смените значение каждой константы на уникальную фразу. Можно сгенерировать их с помощью
 * {@link https://api.wordpress.org/secret-key/1.1/salt/ сервиса ключей на WordPress.org}.
 *
 * Можно изменить их, чтобы сделать существующие файлы cookies недействительными.
 * Пользователям потребуется авторизоваться снова.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         ']gX4nY{W5I,_d(/PrjUm+&2(.HH9_!Q{t^a^iFTx{^wuI%M;L$pT7xSN6FwvwL;_' );
define( 'SECURE_AUTH_KEY',  'F(lMY9_QZ&b0-az#?q1rzII`zJ}{El;04XMg0N6,E7Ff% &*jBXBc9sp@{Gw,= r' );
define( 'LOGGED_IN_KEY',    'Slh]4^v5kU--+<K;wDPoa1OW%w15lkS+pPpmy_yp||}t3So 2k?c#(Xp^NeDvhq,' );
define( 'NONCE_KEY',        '$KJUrBlNsw1~_{o(:N.XYdg^IcrhL{<`!Wt7bDHGqXM5T6U2S F9VT v:`DQ$5%=' );
define( 'AUTH_SALT',        'PKA]8H<<)}~FxrmwEWa>fc)/S0?c r{jUt>onba(?K/l6yQhZKJN.8&7K0eUs_11' );
define( 'SECURE_AUTH_SALT', '3cK/THO2*;u0t7+eZS~aL-L<y6y(1g*-i=c_BJ*@W#]]G9.i1,rquXISg` q9iZg' );
define( 'LOGGED_IN_SALT',   ']{<bG#oJqiPwn4~t9P#adsbAqvUr#}iM7ZMMw%~&LSO`<_Oz%(<S%go;L=Wg&@&d' );
define( 'NONCE_SALT',       '95eyNp>.To;t9a1CNiNO*4%t?ji$)Rlw!*J~l0&vY[PmnFb=oBPbz-iHDDH+5Xw!' );

/**#@-*/

/**
 * Префикс таблиц в базе данных WordPress.
 *
 * Можно установить несколько сайтов в одну базу данных, если использовать
 * разные префиксы. Пожалуйста, указывайте только цифры, буквы и знак подчеркивания.
 */
$table_prefix = 'wp_';

/**
 * Для разработчиков: Режим отладки WordPress.
 *
 * Измените это значение на true, чтобы включить отображение уведомлений при разработке.
 * Разработчикам плагинов и тем настоятельно рекомендуется использовать WP_DEBUG
 * в своём рабочем окружении.
 *
 * Информацию о других отладочных константах можно найти в документации.
 *
 * @link https://ru.wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );

/* Произвольные значения добавляйте между этой строкой и надписью "дальше не редактируем". */



/* Это всё, дальше не редактируем. Успехов! */

/** Абсолютный путь к директории WordPress. */
if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}

/** Инициализирует переменные WordPress и подключает файлы. */
require_once ABSPATH . 'wp-settings.php';
