-- Билет № 5 — Магазин одежды
-- Тестовые данные. Выполнить:  mysql -u root -p ticket_05 < seed.sql
USE ticket_05;

-- Категории
INSERT INTO Categories (Name) VALUES
    ('Верхняя одежда'),
    ('Обувь'),
    ('Аксессуары');

-- Пользователи (1 admin + 2 покупателя). Пароль для всех: pass123
-- Хэш SHA-256('pass123') = 9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c
INSERT INTO Users (Login, PasswordHash, FullName, Email, Role) VALUES
    ('admin',    '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Администратор', 'admin@example.com',   'admin'),
    ('ivanov',   '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Иванов Иван',    'ivanov@example.com',  'customer'),
    ('petrova',  '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Петрова Анна',   'petrova@example.com', 'customer');

-- Одежда
INSERT INTO Clothes (Name, Description, Price, StockQuantity, CategoryId, Size, Color) VALUES
    ('Куртка зимняя', 'Тёплая зимняя куртка', 8990.0, 15, 1, 'L', 'Чёрный'),
    ('Кроссовки Sport', 'Беговые кроссовки', 4500.0, 25, 2, '42', 'Белый'),
    ('Шапка вязаная', 'Шерстяная шапка', 690.0, 50, 3, 'M', 'Серый');

-- Заказы (UserId 2 = ivanov, 3 = petrova)
INSERT INTO Orders (UserId, OrderDate, Status) VALUES
    (2, '2025-01-15 10:00:00', 'Завершен'),
    (2, '2025-02-10 14:30:00', 'Отправлен'),
    (3, '2025-03-05 09:15:00', 'Новый');

-- Позиции заказов
INSERT INTO OrderItems (OrderId, ClothesId, Quantity, UnitPrice) VALUES
    (1, 1, 1, 8990.0),
    (1, 2, 2, 4500.0),
    (2, 3, 1, 690.0),
    (3, 1, 1, 8990.0),
    (3, 3, 2, 690.0);
