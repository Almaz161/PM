<?php
require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/helpers.php';

$user = requireRole('customer');

const PRODUCTS_TABLE = 'Clothes';
const PRODUCTS_PK    = 'ClothesId';
const PRODUCTS_LABEL = 'товар';
const CATEGORY_TABLE = 'Categories';
const CATEGORY_PK    = 'CategoryId';

if (empty($_SESSION['cart'])) {
    $_SESSION['cart'] = []; // product_id => qty
}
$cart = &$_SESSION['cart'];

$action = $_GET['action'] ?? $_POST['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfCheck();
    if ($action === 'cart_add') {
        $pid = (int)($_POST['id'] ?? 0);
        $qty = max(1, (int)($_POST['qty'] ?? 1));
        $cart[$pid] = ($cart[$pid] ?? 0) + $qty;
        flash('Добавлено в корзину.', 'ok');
        header('Location: customer.php?tab=cart'); exit;
    }
    if ($action === 'cart_remove') {
        $pid = (int)($_POST['id'] ?? 0);
        unset($cart[$pid]);
        header('Location: customer.php?tab=cart'); exit;
    }
    if ($action === 'cart_clear') {
        $cart = [];
        header('Location: customer.php?tab=cart'); exit;
    }
    if ($action === 'checkout') {
        if (!$cart) { flash('Корзина пуста.', 'error'); header('Location: customer.php?tab=cart'); exit; }
        try {
            db()->beginTransaction();
            execSql('INSERT INTO Orders (UserId, Status) VALUES (?, ?)', [(int)$user['UserId'], 'Новый']);
            $orderId = (int)db()->lastInsertId();
            foreach ($cart as $pid => $qty) {
                $p = fetchOne(
                    'SELECT Price, StockQuantity FROM ' . PRODUCTS_TABLE
                    . ' WHERE ' . PRODUCTS_PK . ' = ? AND IsDeleted = 0',
                    [(int)$pid]
                );
                if (!$p) { throw new RuntimeException('Товар не найден.'); }
                if ((int)$p['StockQuantity'] < (int)$qty) {
                    throw new RuntimeException('Недостаточно остатка.');
                }
                execSql(
                    "INSERT INTO OrderItems (OrderId, " . PRODUCTS_PK . ", Quantity, UnitPrice) "
                    . "VALUES (?, ?, ?, ?)",
                    [$orderId, (int)$pid, (int)$qty, (float)$p['Price']]
                );
                execSql(
                    "UPDATE " . PRODUCTS_TABLE . " SET StockQuantity = StockQuantity - ? "
                    . "WHERE " . PRODUCTS_PK . " = ?",
                    [(int)$qty, (int)$pid]
                );
            }
            db()->commit();
            $cart = [];
            flash("Заказ #$orderId оформлен.", 'ok');
            header('Location: customer.php?tab=history'); exit;
        } catch (Throwable $e) {
            if (db()->inTransaction()) db()->rollBack();
            flash('Ошибка оформления: ' . $e->getMessage(), 'error');
            header('Location: customer.php?tab=cart'); exit;
        }
    }
}

$tab = $_GET['tab'] ?? 'catalog';

layoutStart('Покупатель', $user);
?>
<h1>Магазин: Магазин одежды</h1>

<nav style="margin-bottom: 16px;">
    <a class="btn" href="?tab=catalog">Каталог</a>
    <a class="btn" href="?tab=search">Поиск</a>
    <a class="btn" href="?tab=cart">Корзина (<?= array_sum($cart) ?>)</a>
    <a class="btn" href="?tab=history">Мои заказы</a>
</nav>

<?php
$cats = fetchAll("SELECT * FROM " . CATEGORY_TABLE . " WHERE IsDeleted = 0 ORDER BY Name");

function renderProductCard(array $p): void {
    ?>
    <div style="border:1px solid #d8dde2; border-radius:8px; padding:12px; margin: 8px 0;">
        <strong><?= h($p['Name']) ?></strong> — <?= h($p['Price']) ?> руб.
        <span class="badge"><?= h($p['CategoryName']) ?></span>
        <p><?= h($p['Description'] ?? '') ?></p>
        <?php if (!empty($p["Size"])): ?><p><strong>размер:</strong> <?= h($p["Size"]) ?></p><?php endif; ?><?php if (!empty($p["Color"])): ?><p><strong>цвет:</strong> <?= h($p["Color"]) ?></p><?php endif; ?>
        <p><small>Остаток: <?= (int)$p['StockQuantity'] ?> шт.</small></p>
        <?php if ((int)$p['StockQuantity'] > 0): ?>
            <form method="post" class="inline">
                <input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
                <input type="hidden" name="action" value="cart_add">
                <input type="hidden" name="id" value="<?= (int)$p[PRODUCTS_PK] ?>">
                Кол-во: <input type="number" name="qty" min="1" max="<?= (int)$p['StockQuantity'] ?>" value="1" style="width:70px;">
                <button>В корзину</button>
            </form>
            <a href="?tab=details&id=<?= (int)$p[PRODUCTS_PK] ?>">Подробнее</a>
        <?php else: ?>
            <em>Нет в наличии</em>
        <?php endif; ?>
    </div>
    <?php
}

if ($tab === 'catalog') {
    $rows = fetchAll(
        "SELECT p.*, c.Name AS CategoryName FROM " . PRODUCTS_TABLE . " p "
        . "JOIN " . CATEGORY_TABLE . " c ON c." . CATEGORY_PK . " = p." . CATEGORY_PK . " "
        . "WHERE p.IsDeleted = 0 AND c.IsDeleted = 0 ORDER BY c.Name, p.Name"
    );
    foreach ($rows as $p) renderProductCard($p);

} elseif ($tab === 'search') {
    $q   = trim((string)($_GET['q'] ?? ''));
    $cid = (int)($_GET[CATEGORY_PK] ?? 0);
    ?>
    <form method="get">
        <input type="hidden" name="tab" value="search">
        <label>По названию <input type="text" name="q" value="<?= h($q) ?>"></label>
        <label>По категории
            <select name="<?= h(CATEGORY_PK) ?>">
                <option value="0">— любая —</option>
                <?php foreach ($cats as $c): ?>
                    <option value="<?= (int)$c[CATEGORY_PK] ?>"<?= ((int)$c[CATEGORY_PK] === $cid) ? ' selected' : '' ?>><?= h($c['Name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button>Искать</button>
    </form>
    <?php
    $sql = "SELECT p.*, c.Name AS CategoryName FROM " . PRODUCTS_TABLE . " p "
        . "JOIN " . CATEGORY_TABLE . " c ON c." . CATEGORY_PK . " = p." . CATEGORY_PK . " "
        . "WHERE p.IsDeleted = 0 AND c.IsDeleted = 0";
    $params = [];
    if ($q !== '') { $sql .= " AND p.Name LIKE ?"; $params[] = "%$q%"; }
    if ($cid > 0) { $sql .= " AND p." . CATEGORY_PK . " = ?"; $params[] = $cid; }
    $sql .= ' ORDER BY p.Name';
    if ($q !== '' || $cid > 0) {
        $rows = fetchAll($sql, $params);
        if (!$rows) { echo '<p>Ничего не найдено.</p>'; }
        foreach ($rows as $p) renderProductCard($p);
    }

} elseif ($tab === 'details') {
    $id = (int)($_GET['id'] ?? 0);
    $p = fetchOne(
        "SELECT p.*, c.Name AS CategoryName FROM " . PRODUCTS_TABLE . " p "
        . "JOIN " . CATEGORY_TABLE . " c ON c." . CATEGORY_PK . " = p." . CATEGORY_PK . " "
        . "WHERE p." . PRODUCTS_PK . " = ? AND p.IsDeleted = 0",
        [$id]
    );
    if (!$p) { echo '<p>Не найдено.</p>'; }
    else renderProductCard($p);

} elseif ($tab === 'cart') { ?>
    <h2>Корзина</h2>
    <?php if (!$cart): ?>
        <p>Корзина пуста.</p>
    <?php else: ?>
        <table>
            <thead><tr><th>Название</th><th>Цена</th><th>Кол-во</th><th>Сумма</th><th></th></tr></thead>
            <tbody>
            <?php $total = 0; ?>
            <?php foreach ($cart as $pid => $qty):
                $p = fetchOne("SELECT Name, Price FROM " . PRODUCTS_TABLE . " WHERE " . PRODUCTS_PK . " = ?", [(int)$pid]);
                if (!$p) continue;
                $sub = (float)$p['Price'] * (int)$qty; $total += $sub; ?>
                <tr>
                    <td><?= h($p['Name']) ?></td>
                    <td><?= h($p['Price']) ?></td>
                    <td><?= (int)$qty ?></td>
                    <td><?= number_format($sub, 2, '.', ' ') ?></td>
                    <td>
                        <form method="post" class="inline">
                            <input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
                            <input type="hidden" name="action" value="cart_remove">
                            <input type="hidden" name="id" value="<?= (int)$pid ?>">
                            <button>Убрать</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
            <tr><td colspan="3"><strong>Итого:</strong></td><td colspan="2"><strong><?= number_format($total, 2, '.', ' ') ?></strong></td></tr>
            </tfoot>
        </table>
        <form method="post" class="inline">
            <input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
            <input type="hidden" name="action" value="checkout">
            <button>Оформить заказ</button>
        </form>
        <form method="post" class="inline" onsubmit="return confirm('Очистить корзину?')">
            <input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
            <input type="hidden" name="action" value="cart_clear">
            <button>Очистить</button>
        </form>
    <?php endif; ?>

<?php } elseif ($tab === 'history') {
    $orders = fetchAll(
        "SELECT o.*, "
        . " (SELECT COALESCE(SUM(oi.Quantity * oi.UnitPrice), 0) "
        . "  FROM OrderItems oi WHERE oi.OrderId = o.OrderId AND oi.IsDeleted = 0) AS Total "
        . "FROM Orders o WHERE o.UserId = ? AND o.IsDeleted = 0 ORDER BY o.OrderDate DESC",
        [(int)$user['UserId']]
    ); ?>
    <h2>Мои заказы</h2>
    <?php if (!$orders): ?><p>Заказов нет.</p><?php endif; ?>
    <?php foreach ($orders as $o):
        $items = fetchAll(
            "SELECT oi.*, p.Name FROM OrderItems oi "
            . "JOIN " . PRODUCTS_TABLE . " p ON p." . PRODUCTS_PK . " = oi." . PRODUCTS_PK . " "
            . "WHERE oi.OrderId = ? AND oi.IsDeleted = 0",
            [$o['OrderId']]
        ); ?>
        <div style="border:1px solid #d8dde2; border-radius:8px; padding:12px; margin: 8px 0;">
            <strong>Заказ #<?= (int)$o['OrderId'] ?></strong> от <?= h($o['OrderDate']) ?>
            — статус «<span class="badge"><?= h($o['Status']) ?></span>»,
            сумма <strong><?= number_format((float)$o['Total'], 2, '.', ' ') ?></strong>
            <ul>
                <?php foreach ($items as $it): ?>
                    <li><?= h($it['Name']) ?> × <?= (int)$it['Quantity'] ?>
                        = <?= number_format($it['Quantity'] * $it['UnitPrice'], 2, '.', ' ') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endforeach;
} ?>

<?php
layoutEnd();
