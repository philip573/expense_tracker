<?php
function get_db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;

    $host = getenv('DB_HOST') ?: 'localhost';
    $db   = getenv('DB_NAME') ?: 'expense_db';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') ?: '';
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $opts = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $pdo = new PDO($dsn, $user, $pass, $opts);
        return $pdo;
    } catch (PDOException $e) {
        error_log('DB connect error: '.$e->getMessage());
        http_response_code(500);
        exit('Database connection error.');
    }
}

/**
 * Return a small emoji for a given category.
 */
function get_category_emoji(string $category): string {
    $map = [
        'Food' => '🍔',
        'Transport' => '🚌',
        'Bills' => '💡',
        'Entertainment' => '🎬',
        'Shopping' => '🛍️',
        'Health' => '💊',
        'Education' => '🎓',
        'Other' => '🔖',
    ];
    // Normalize loosely
    $key = trim($category);
    foreach ($map as $k => $v) {
        if (strcasecmp($k, $key) === 0 || stripos($key, $k) !== false) return $v;
    }
    return '📌';
}

?>