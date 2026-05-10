<?php
// Аутентификация и сессии.

function startSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function hashPassword(string $pwd): string {
    return hash('sha256', $pwd);
}

function currentUser(): ?array {
    startSession();
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    return fetchOne(
        'SELECT * FROM Users WHERE UserId = ? AND IsDeleted = 0',
        [(int)$_SESSION['user_id']]
    );
}

function requireRole(string $role): array {
    $u = currentUser();
    if (!$u) {
        header('Location: index.php');
        exit;
    }
    if ($u['Role'] !== $role) {
        http_response_code(403);
        echo 'Недостаточно прав.';
        exit;
    }
    return $u;
}

function tryLogin(string $login, string $pwd): ?array {
    $u = fetchOne(
        'SELECT * FROM Users WHERE Login = ? AND IsDeleted = 0',
        [$login]
    );
    if (!$u) return null;
    return $u['PasswordHash'] === hashPassword($pwd) ? $u : null;
}

function registerCustomer(string $login, string $pwd, string $fullName, ?string $email): array|string {
    if ($login === '' || $pwd === '' || $fullName === '') {
        return 'Поля логин, пароль и ФИО обязательны.';
    }
    try {
        execSql(
            'INSERT INTO Users (Login, PasswordHash, FullName, Email, Role) '
            . "VALUES (?, ?, ?, ?, 'customer')",
            [$login, hashPassword($pwd), $fullName, $email !== '' ? $email : null]
        );
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            return 'Пользователь с таким логином или email уже существует.';
        }
        throw $e;
    }
    $u = fetchOne('SELECT * FROM Users WHERE Login = ?', [$login]);
    startSession();
    $_SESSION['user_id'] = (int)$u['UserId'];
    return $u;
}

function logout(): void {
    startSession();
    $_SESSION = [];
    session_destroy();
}
