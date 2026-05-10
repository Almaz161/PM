<?php
// Общие шаблонные функции и CSRF-токен.

function h($s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrfToken(): string {
    startSession();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrfCheck(): void {
    startSession();
    $token = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
        http_response_code(400);
        echo 'Неверный CSRF-токен. Обновите страницу и попробуйте снова.';
        exit;
    }
}

function flash(string $msg, string $kind = 'info'): void {
    startSession();
    $_SESSION['flash'][] = ['kind' => $kind, 'msg' => $msg];
}

function popFlashes(): array {
    startSession();
    $f = $_SESSION['flash'] ?? [];
    $_SESSION['flash'] = [];
    return $f;
}

function layoutStart(string $title, ?array $user = null): void {
    ?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title><?= h($title) ?> — Билет № 13 (Магазин канцелярских товаров)</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
               max-width: 980px; margin: 24px auto; padding: 0 16px; color: #222; }
        a { color: #0a66c2; }
        nav { background: #f4f6f8; padding: 10px 16px; border-radius: 8px; margin-bottom: 18px;
              display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        nav .spacer { flex: 1; }
        nav .btn { padding: 4px 10px; border-radius: 6px; background: #fff; border: 1px solid #d8dde2; }
        h1 { margin-top: 0.4em; }
        h2 { margin-top: 1.4em; }
        table { border-collapse: collapse; width: 100%; margin: 8px 0 16px; }
        th, td { border: 1px solid #d8dde2; padding: 6px 10px; text-align: left; }
        th { background: #f4f6f8; }
        .flash { padding: 8px 12px; border-radius: 6px; margin: 8px 0; }
        .flash.info { background: #eef4ff; border: 1px solid #b6cbff; }
        .flash.error { background: #ffecec; border: 1px solid #ffb6b6; }
        .flash.ok { background: #e8f7ec; border: 1px solid #8fd5a3; }
        form.inline { display: inline-block; margin: 0; }
        button, input[type=submit] { padding: 5px 12px; border-radius: 6px;
            border: 1px solid #aab2bb; background: #fff; cursor: pointer; }
        button:hover { background: #f4f6f8; }
        input[type=text], input[type=password], input[type=number], textarea, select {
            padding: 5px 8px; border-radius: 6px; border: 1px solid #aab2bb; box-sizing: border-box; }
        label { display: block; margin: 6px 0 2px; color: #555; font-size: 0.9em; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 16px; max-width: 720px; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 999px; background: #f4f6f8; font-size: 0.85em; }
        .deleted { color: #aaa; font-style: italic; }
    </style>
</head>
<body>
<nav>
    <strong>Билет №&nbsp;13</strong>
    <span class="badge">Магазин канцелярских товаров</span>
    <?php if ($user): ?>
        <a href="<?= $user['Role'] === 'admin' ? 'admin.php' : 'customer.php' ?>">Главная</a>
        <span class="spacer"></span>
        <span><?= h($user['FullName']) ?> (<?= h($user['Role']) ?>)</span>
        <a class="btn" href="index.php?action=logout">Выйти</a>
    <?php else: ?>
        <span class="spacer"></span>
        <a class="btn" href="index.php">Вход</a>
    <?php endif; ?>
</nav>
<?php foreach (popFlashes() as $f): ?>
    <div class="flash <?= h($f['kind']) ?>"><?= h($f['msg']) ?></div>
<?php endforeach; ?>
<?php
}

function layoutEnd(): void {
    echo "\n</body>\n</html>\n";
}
