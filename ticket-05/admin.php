<?php
require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/helpers.php';

$user = requireRole('admin');
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Имена объектов из конфигурации билета
const PRODUCTS_TABLE = 'Clothes';
const PRODUCTS_PK    = 'ClothesId';
const PRODUCTS_LABEL = 'товар';
const CATEGORY_TABLE = 'Categories';
const CATEGORY_PK    = 'CategoryId';

const ORDER_STATUSES = ['Новый','В обработке','Отправлен','Завершен'];

function adminUrl(array $params = []): string {
    $params = array_filter($params, fn($v) => $v !== null);
    return 'admin.php' . ($params ? '?' . http_build_query($params) : '');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfCheck();
    try {
        switch ($action) {

            case 'product_add': {
                $v_Size = isset($_POST['Size']) && $_POST['Size'] !== '' ? trim((string)$_POST['Size']) : null;
$v_Color = isset($_POST['Color']) && $_POST['Color'] !== '' ? trim((string)$_POST['Color']) : null;

                execSql(
                    "INSERT INTO " . PRODUCTS_TABLE . " (" . 'Name, Description, Price, StockQuantity, CategoryId, Size, Color' . ") "
                    . "VALUES (" . '?, ?, ?, ?, ?, ?, ?' . ")",
                    array_merge(
                        [
                            trim((string)($_POST['Name'] ?? '')),
                            trim((string)($_POST['Description'] ?? '')) !== '' ? trim((string)$_POST['Description']) : null,
                            (float)($_POST['Price'] ?? 0),
                            (int)($_POST['StockQuantity'] ?? 0),
                            (int)($_POST[CATEGORY_PK] ?? 0),
                        ],
                        [$v_Size, $v_Color]
                    )
                );
                flash(ucfirst(PRODUCTS_LABEL) . ' добавлен.', 'ok');
                header('Location: ' . adminUrl(['tab' => 'products']));
                exit;
            }

            case 'product_edit': {
                $id = (int)($_POST['id'] ?? 0);
                $v_Size = isset($_POST['Size']) && $_POST['Size'] !== '' ? trim((string)$_POST['Size']) : null;
$v_Color = isset($_POST['Color']) && $_POST['Color'] !== '' ? trim((string)$_POST['Color']) : null;

                execSql(
                    "UPDATE " . PRODUCTS_TABLE . " SET Name = ?, Description = ?, "
                    . "Price = ?, StockQuantity = ?, " . CATEGORY_PK . " = ?, Size = ?, Color = ? WHERE " . PRODUCTS_PK . " = ?",
                    [
                        trim((string)($_POST['Name'] ?? '')),
                        trim((string)($_POST['Description'] ?? '')) !== '' ? trim((string)$_POST['Description']) : null,
                        (float)($_POST['Price'] ?? 0),
                        (int)($_POST['StockQuantity'] ?? 0),
                        (int)($_POST[CATEGORY_PK] ?? 0), $v_Size, $v_Color,
                        $id,
                    ]
                );
                flash(ucfirst(PRODUCTS_LABEL) . ' обновлён.', 'ok');
                header('Location: ' . adminUrl(['tab' => 'products']));
                exit;
            }

            case 'product_delete': {
                $id = (int)($_POST['id'] ?? 0);
                execSql("UPDATE " . PRODUCTS_TABLE . " SET IsDeleted = 1 WHERE " . PRODUCTS_PK . " = ?", [$id]);
                flash(ucfirst(PRODUCTS_LABEL) . ' удалён логически.', 'ok');
                header('Location: ' . adminUrl(['tab' => 'products'])); exit;
            }

            case 'product_restore': {
                $id = (int)($_POST['id'] ?? 0);
                execSql("UPDATE " . PRODUCTS_TABLE . " SET IsDeleted = 0 WHERE " . PRODUCTS_PK . " = ?", [$id]);
                flash(ucfirst(PRODUCTS_LABEL) . ' восстановлен.', 'ok');
                header('Location: ' . adminUrl(['tab' => 'products'])); exit;
            }

            case 'category_add': {
                $name = trim((string)($_POST['Name'] ?? ''));
                if ($name === '') { flash('Название обязательно.', 'error'); }
                else {
                    execSql("INSERT INTO " . CATEGORY_TABLE . " (Name) VALUES (?)", [$name]);
                    flash('Категория добавлена.', 'ok');
                }
                header('Location: ' . adminUrl(['tab' => 'categories'])); exit;
            }

            case 'category_edit': {
                $id = (int)($_POST['id'] ?? 0);
                $name = trim((string)($_POST['Name'] ?? ''));
                execSql("UPDATE " . CATEGORY_TABLE . " SET Name = ? WHERE " . CATEGORY_PK . " = ?", [$name, $id]);
                flash('Категория обновлена.', 'ok');
                header('Location: ' . adminUrl(['tab' => 'categories'])); exit;
            }

            case 'category_delete': {
                $id = (int)($_POST['id'] ?? 0);
                execSql("UPDATE " . CATEGORY_TABLE . " SET IsDeleted = 1 WHERE " . CATEGORY_PK . " = ?", [$id]);
                flash('Категория удалена логически.', 'ok');
                header('Location: ' . adminUrl(['tab' => 'categories'])); exit;
            }

            case 'category_restore': {
                $id = (int)($_POST['id'] ?? 0);
                execSql("UPDATE " . CATEGORY_TABLE . " SET IsDeleted = 0 WHERE " . CATEGORY_PK . " = ?", [$id]);
                flash('Категория восстановлена.', 'ok');
                header('Location: ' . adminUrl(['tab' => 'categories'])); exit;
            }

            case 'order_status': {
                $id = (int)($_POST['id'] ?? 0);
                $st = (string)($_POST['Status'] ?? '');
                if (!in_array($st, ORDER_STATUSES, true)) {
                    flash('Неизвестный статус.', 'error');
                } else {
                    execSql('UPDATE Orders SET Status = ? WHERE OrderId = ?', [$st, $id]);
                    flash('Статус заказа обновлён.', 'ok');
                }
                header('Location: ' . adminUrl(['tab' => 'orders'])); exit;
            }
        }
    } catch (PDOException $e) {
        flash('Ошибка БД: ' . $e->getMessage(), 'error');
        header('Location: ' . adminUrl());
        exit;
    }
}

$tab = $_GET['tab'] ?? 'products';
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : null;

layoutStart('Администратор', $user);
?>
<h1>Панель администратора</h1>

<nav style="margin-bottom: 16px;">
    <a class="btn" href="?tab=products"><?= h(ucfirst(PRODUCTS_LABEL) . 'ы / товары') ?></a>
    <a class="btn" href="?tab=categories">Категории</a>
    <a class="btn" href="?tab=users">Пользователи</a>
    <a class="btn" href="?tab=orders">Заказы</a>
    <a class="btn" href="?tab=stats">Статистика</a>
</nav>

<?php
$cats = fetchAll("SELECT * FROM " . CATEGORY_TABLE . " ORDER BY Name");
$catsActive = array_filter($cats, fn($c) => !$c['IsDeleted']);

if ($tab === 'products') {
    $rows = fetchAll(
        "SELECT p.*, c.Name AS CategoryName FROM " . PRODUCTS_TABLE . " p "
        . "JOIN " . CATEGORY_TABLE . " c ON c." . CATEGORY_PK . " = p." . CATEGORY_PK . " "
        . "ORDER BY p.IsDeleted, p.Name"
    );
    $editRow = null;
    if ($editId) {
        foreach ($rows as $r) if ((int)$r[PRODUCTS_PK] === $editId) { $editRow = $r; break; }
    }
    ?>
    <h2>Список</h2>
    <table>
        <thead>
        <tr>
            <th>ID</th><th>Название</th><th>Цена</th><th>Остаток</th><th>Категория</th><th>размер</th><th>цвет</th><th>Действия</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $p): ?>
            <tr<?= $p['IsDeleted'] ? ' class="deleted"' : '' ?>>
                <td><?= (int)$p[PRODUCTS_PK] ?></td>
                <td><?= h($p['Name']) ?></td>
                <td><?= h($p['Price']) ?></td>
                <td><?= (int)$p['StockQuantity'] ?></td>
                <td><?= h($p['CategoryName']) ?></td>
                <td><?= h($p['Size'] ?? '—') ?></td><td><?= h($p['Color'] ?? '—') ?></td>
                <td>
                    <a href="?tab=products&edit=<?= (int)$p[PRODUCTS_PK] ?>">Изменить</a>
                    <?php if (!$p['IsDeleted']): ?>
                        <form method="post" class="inline" onsubmit="return confirm('Удалить?')">
                            <input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
                            <input type="hidden" name="action" value="product_delete">
                            <input type="hidden" name="id" value="<?= (int)$p[PRODUCTS_PK] ?>">
                            <button>Удалить</button>
                        </form>
                    <?php else: ?>
                        <form method="post" class="inline">
                            <input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
                            <input type="hidden" name="action" value="product_restore">
                            <input type="hidden" name="id" value="<?= (int)$p[PRODUCTS_PK] ?>">
                            <button>Восстановить</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <?php if ($editRow): $p = $editRow; ?>
        <h2>Редактирование #<?= (int)$p[PRODUCTS_PK] ?></h2>
        <form method="post">
            <input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
            <input type="hidden" name="action" value="product_edit">
            <input type="hidden" name="id" value="<?= (int)$p[PRODUCTS_PK] ?>">
            <div class="grid">
                <label>Название <input type="text" name="Name" required value="<?= h($p['Name']) ?>"></label>
                <label>Цена <input type="number" step="0.01" name="Price" required value="<?= h($p['Price']) ?>"></label>
                <label>Остаток <input type="number" name="StockQuantity" required value="<?= (int)$p['StockQuantity'] ?>"></label>
                <label>Категория
                    <select name="<?= h(CATEGORY_PK) ?>" required>
                        <?php foreach ($catsActive as $c): ?>
                            <option value="<?= (int)$c[CATEGORY_PK] ?>"<?= ((int)$c[CATEGORY_PK] === (int)$p[CATEGORY_PK]) ? ' selected' : '' ?>><?= h($c['Name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
        <label>размер <input type="text" name="Size" value="<?= h($p['Size'] ?? '') ?>"></label>
        <label>цвет <input type="text" name="Color" value="<?= h($p['Color'] ?? '') ?>"></label>
            </div>
            <label>Описание <textarea name="Description" rows="3" style="width: 100%;"><?= h($p['Description'] ?? '') ?></textarea></label>
            <p><button>Сохранить</button> <a href="?tab=products">Отмена</a></p>
        </form>
    <?php else: ?>
        <h2>Добавить новый</h2>
        <form method="post">
            <input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
            <input type="hidden" name="action" value="product_add">
            <div class="grid">
                <label>Название <input type="text" name="Name" required></label>
                <label>Цена <input type="number" step="0.01" name="Price" required></label>
                <label>Остаток <input type="number" name="StockQuantity" value="0" required></label>
                <label>Категория
                    <select name="<?= h(CATEGORY_PK) ?>" required>
                        <?php foreach ($catsActive as $c): ?>
                            <option value="<?= (int)$c[CATEGORY_PK] ?>"><?= h($c['Name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
    <label>размер <input type="text" name="Size"></label>
    <label>цвет <input type="text" name="Color"></label>
            </div>
            <label>Описание <textarea name="Description" rows="3" style="width: 100%;"></textarea></label>
            <p><button>Добавить</button></p>
        </form>
    <?php endif; ?>

<?php } elseif ($tab === 'categories') { ?>
    <h2>Категории</h2>
    <table>
        <thead><tr><th>ID</th><th>Название</th><th>Состояние</th><th>Действия</th></tr></thead>
        <tbody>
        <?php foreach ($cats as $c): ?>
            <tr<?= $c['IsDeleted'] ? ' class="deleted"' : '' ?>>
                <td><?= (int)$c[CATEGORY_PK] ?></td>
                <td>
                    <form method="post" class="inline">
                        <input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
                        <input type="hidden" name="action" value="category_edit">
                        <input type="hidden" name="id" value="<?= (int)$c[CATEGORY_PK] ?>">
                        <input type="text" name="Name" value="<?= h($c['Name']) ?>">
                        <button>Сохранить</button>
                    </form>
                </td>
                <td><?= $c['IsDeleted'] ? 'удалена' : 'активна' ?></td>
                <td>
                    <?php if (!$c['IsDeleted']): ?>
                        <form method="post" class="inline" onsubmit="return confirm('Удалить?')">
                            <input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
                            <input type="hidden" name="action" value="category_delete">
                            <input type="hidden" name="id" value="<?= (int)$c[CATEGORY_PK] ?>">
                            <button>Удалить</button>
                        </form>
                    <?php else: ?>
                        <form method="post" class="inline">
                            <input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
                            <input type="hidden" name="action" value="category_restore">
                            <input type="hidden" name="id" value="<?= (int)$c[CATEGORY_PK] ?>">
                            <button>Восстановить</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <h2>Добавить категорию</h2>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
        <input type="hidden" name="action" value="category_add">
        <input type="text" name="Name" required>
        <button>Добавить</button>
    </form>

<?php } elseif ($tab === 'users') { ?>
    <h2>Пользователи</h2>
    <?php $users = fetchAll('SELECT * FROM Users ORDER BY Role, Login'); ?>
    <table>
        <thead><tr><th>ID</th><th>Логин</th><th>ФИО</th><th>Email</th><th>Роль</th><th>Состояние</th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr<?= $u['IsDeleted'] ? ' class="deleted"' : '' ?>>
                <td><?= (int)$u['UserId'] ?></td>
                <td><?= h($u['Login']) ?></td>
                <td><?= h($u['FullName']) ?></td>
                <td><?= h($u['Email'] ?? '') ?></td>
                <td><?= h($u['Role']) ?></td>
                <td><?= $u['IsDeleted'] ? 'удалён' : 'активен' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

<?php } elseif ($tab === 'orders') { ?>
    <h2>Все заказы</h2>
    <?php
    $orders = fetchAll(
        "SELECT o.*, u.Login AS UserLogin, u.FullName AS UserName, "
        . "(SELECT COALESCE(SUM(oi.Quantity * oi.UnitPrice), 0) "
        . " FROM OrderItems oi WHERE oi.OrderId = o.OrderId AND oi.IsDeleted = 0) AS Total "
        . "FROM Orders o JOIN Users u ON u.UserId = o.UserId "
        . "WHERE o.IsDeleted = 0 ORDER BY o.OrderDate DESC"
    );
    ?>
    <table>
        <thead><tr><th>#</th><th>Покупатель</th><th>Дата</th><th>Сумма</th><th>Статус</th><th>Состав</th></tr></thead>
        <tbody>
        <?php foreach ($orders as $o): ?>
            <?php $items = fetchAll(
                "SELECT oi.*, p.Name FROM OrderItems oi "
                . "JOIN " . PRODUCTS_TABLE . " p ON p." . PRODUCTS_PK . " = oi." . PRODUCTS_PK . " "
                . "WHERE oi.OrderId = ? AND oi.IsDeleted = 0",
                [$o['OrderId']]
            ); ?>
            <tr>
                <td><?= (int)$o['OrderId'] ?></td>
                <td><?= h($o['UserName']) ?> (<?= h($o['UserLogin']) ?>)</td>
                <td><?= h($o['OrderDate']) ?></td>
                <td><?= number_format((float)$o['Total'], 2, '.', ' ') ?></td>
                <td>
                    <form method="post" class="inline">
                        <input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
                        <input type="hidden" name="action" value="order_status">
                        <input type="hidden" name="id" value="<?= (int)$o['OrderId'] ?>">
                        <select name="Status">
                            <?php foreach (ORDER_STATUSES as $st): ?>
                                <option value="<?= h($st) ?>"<?= $st === $o['Status'] ? ' selected' : '' ?>><?= h($st) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button>OK</button>
                    </form>
                </td>
                <td>
                    <ul>
                    <?php foreach ($items as $it): ?>
                        <li><?= h($it['Name']) ?> × <?= (int)$it['Quantity'] ?> = <?= number_format($it['Quantity'] * $it['UnitPrice'], 2, '.', ' ') ?></li>
                    <?php endforeach; ?>
                    </ul>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

<?php } elseif ($tab === 'stats') { ?>
    <h2>Статистика</h2>
    <?php
    $cnt = (int)(fetchOne('SELECT COUNT(*) AS c FROM Orders WHERE IsDeleted = 0')['c'] ?? 0);
    $sum = (float)(fetchOne(
        'SELECT COALESCE(SUM(Quantity*UnitPrice), 0) AS s FROM OrderItems WHERE IsDeleted = 0'
    )['s'] ?? 0);
    $popular = fetchAll(
        "SELECT p.Name, SUM(oi.Quantity) AS Sold "
        . "FROM OrderItems oi JOIN " . PRODUCTS_TABLE . " p ON p." . PRODUCTS_PK . " = oi." . PRODUCTS_PK . " "
        . "WHERE oi.IsDeleted = 0 GROUP BY p.Name ORDER BY Sold DESC LIMIT 5"
    );
    ?>
    <p><strong>Всего заказов:</strong> <?= $cnt ?></p>
    <p><strong>Общая сумма продаж:</strong> <?= number_format($sum, 2, '.', ' ') ?></p>
    <h3>Популярные одежда</h3>
    <table>
        <thead><tr><th>Название</th><th>Продано (шт.)</th></tr></thead>
        <tbody>
        <?php foreach ($popular as $p): ?>
            <tr><td><?= h($p['Name']) ?></td><td><?= (int)$p['Sold'] ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php } ?>

<?php
layoutEnd();
