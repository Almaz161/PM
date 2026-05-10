<?php
// Подключение к БД через PDO + общие функции выборки.

function db(): PDO {
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }
    $cfgFile = __DIR__ . '/../config.php';
    if (!file_exists($cfgFile)) {
        $cfgFile = __DIR__ . '/../config.php.example';
    }
    $cfg = require $cfgFile;
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        $cfg['db_host'], $cfg['db_port'], $cfg['db_name']
    );
    try {
        $pdo = new PDO(
            $dsn, $cfg['db_user'], $cfg['db_pass'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    } catch (PDOException $e) {
        http_response_code(500);
        echo '<h1>Ошибка подключения к БД</h1><pre>'
            . htmlspecialchars($e->getMessage()) . '</pre>';
        echo '<p>Проверьте параметры в <code>config.php</code> и что вы '
            . 'выполнили <code>schema.sql</code> и <code>seed.sql</code>.</p>';
        exit;
    }
    return $pdo;
}

function fetchOne(string $sql, array $params = []): ?array {
    $st = db()->prepare($sql);
    $st->execute($params);
    $row = $st->fetch();
    return $row === false ? null : $row;
}

function fetchAll(string $sql, array $params = []): array {
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st->fetchAll();
}

function execSql(string $sql, array $params = []): int {
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st->rowCount();
}
