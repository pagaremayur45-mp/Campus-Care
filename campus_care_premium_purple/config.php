
<?php

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'campus_care');
define('DB_USER', 'root');
define('DB_PASS', '');

define('APP_NAME', 'Campus Care');
define('BASE_URL', '');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {

    $pdo = new PDO(
        'mysql:host='.DB_HOST.
        ';port='.DB_PORT.
        ';dbname='.DB_NAME.
        ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $e) {

    http_response_code(500);
    exit('Database connection failed: '.$e->getMessage());

}
