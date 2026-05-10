<?php
require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/helpers.php';

startSession();

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$error = null;

if ($action === 'logout') {
    logout();
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'login') {
    csrfCheck();
    $u = tryLogin(trim($_POST['login'] ?? ''), $_POST['password'] ?? '');
    if (!$u) {
        $error = 'Неверный логин или пароль.';
    } else {
        $_SESSION['user_id'] = (int)$u['UserId'];
        header('Location: ' . ($u['Role'] === 'admin' ? 'admin.php' : 'customer.php'));
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'register') {
    csrfCheck();
    $res = registerCustomer(
        trim($_POST['login'] ?? ''),
        $_POST['password'] ?? '',
        trim($_POST['full_name'] ?? ''),
        trim($_POST['email'] ?? '')
    );
    if (is_string($res)) {
        $error = $res;
    } else {
        header('Location: customer.php');
        exit;
    }
}

$user = currentUser();
if ($user) {
    header('Location: ' . ($user['Role'] === 'admin' ? 'admin.php' : 'customer.php'));
    exit;
}

layoutStart('Вход');
?>
<h1>Вход в систему</h1>
<?php if ($error): ?><div class="flash error"><?= h($error) ?></div><?php endif; ?>

<h2>Войти</h2>
<form method="post">
    <input type="hidden" name="action" value="login">
    <input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
    <label>Логин <input type="text" name="login" required></label>
    <label>Пароль <input type="password" name="password" required></label>
    <p><button type="submit">Войти</button></p>
</form>

<h2>Регистрация (для покупателя)</h2>
<form method="post">
    <input type="hidden" name="action" value="register">
    <input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
    <div class="grid">
        <label>Логин <input type="text" name="login" required></label>
        <label>Пароль <input type="password" name="password" required></label>
        <label>ФИО <input type="text" name="full_name" required></label>
        <label>Email <input type="text" name="email"></label>
    </div>
    <p><button type="submit">Зарегистрироваться</button></p>
</form>

<p><small>Тестовые учётки (пароль <code>pass123</code>): <code>admin</code>,
<code>ivanov</code>, <code>petrova</code>.</small></p>
<?php
layoutEnd();
