-- Билет № 2 — Интернет-магазин
-- Тестовые данные. Выполнить:  mysql -u root -p ticket_02 < seed.sql
USE ticket_02;

-- Категории
INSERT INTO Categories (Name) VALUES
    ('Электроника'),
    ('Одежда'),
    ('Книги');

-- Пользователи (1 admin + 2 покупателя). Пароль для всех: pass123
-- Хэш SHA-256('pass123') = 9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c
INSERT INTO Users (Login, PasswordHash, FullName, Email, Role) VALUES
    ('admin',    '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Администратор', 'admin@example.com',   'admin'),
    ('ivanov',   '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Иванов Иван',    'ivanov@example.com',  'customer'),
    ('petrova',  '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Петрова Анна',   'petrova@example.com', 'customer');

-- Товары
INSERT INTO Products (Name, Description, Price, StockQuantity, CategoryId) VALUES
    ('Смартфон Phoenix 5', 'Современный смартфон с OLED-экраном', 25990.0, 12, 1),
    ('Футболка Classic', 'Хлопковая футболка унисекс', 890.0, 40, 2),
    ('Книга ''Чистый код''', 'Книга по программированию', 1450.0, 25, 3);

-- Заказы (UserId 2 = ivanov, 3 = petrova)
INSERT INTO Orders (UserId, OrderDate, Status) VALUES
    (2, '2025-01-15 10:00:00', 'Завершен'),
    (2, '2025-02-10 14:30:00', 'Отправлен'),
    (3, '2025-03-05 09:15:00', 'Новый');

-- Позиции заказов
INSERT INTO OrderItems (OrderId, ProductId, Quantity, UnitPrice) VALUES
    (1, 1, 1, 25990.0),
    (1, 2, 2, 890.0),
    (2, 3, 1, 1450.0),
    (3, 1, 1, 25990.0),
    (3, 3, 2, 1450.0);
