<?php
/**
 * Style Trends Studio – Database Configuration
 * Reads from environment variables so credentials stay out of code.
 * Set these in Render → Environment tab (or .env for local).
 */

define('DB_HOST',    getenv('DB_HOST')  ?: 'localhost');
define('DB_USER',    getenv('DB_USER')  ?: 'root');
define('DB_PASS',    getenv('DB_PASS')  ?: '');
define('DB_NAME',    getenv('DB_NAME')  ?: 'style_trend_studio');
define('DB_CHARSET', 'utf8mb4');

define('OWNER_EMAIL', getenv('OWNER_EMAIL') ?: 'styletrendsstudio@gmail.com');
define('OWNER_PHONE', getenv('OWNER_PHONE') ?: '9709864233');
define('OWNER_NAME',  'Style Trends Studio');
define('SITE_URL',    getenv('SITE_URL')    ?: 'http://localhost');

/**
 * Returns a persistent MySQLi connection.
 */
function getDB(): mysqli|false {
    static $conn = null;
    if ($conn !== null) return $conn;

    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        error_log('[STS DB] Connection failed: ' . $conn->connect_error);
        return false;
    }
    $conn->set_charset(DB_CHARSET);
    return $conn;
}
