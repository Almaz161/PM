-- Билет № 8 — Цветочный магазин
-- Тестовые данные. Выполнить:  mysql -u root -p ticket_08 < seed.sql
USE ticket_08;

-- Категории
INSERT INTO Categories (Name) VALUES
    ('Розы'),
    ('Букеты'),
    ('Комнатные');

-- Пользователи (1 admin + 2 покупателя). Пароль для всех: pass123
-- Хэш SHA-256('pass123') = 9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c
INSERT INTO Users (Login, PasswordHash, FullName, Email, Role) VALUES
    ('admin',    '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Администратор', 'admin@example.com',   'admin'),
    ('ivanov',   '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Иванов Иван',    'ivanov@example.com',  'customer'),
    ('petrova',  '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Петрова Анна',   'petrova@example.com', 'customer');

-- Цветы
INSERT INTO Flowers (Name, Description, Price, StockQuantity, CategoryId, ShelfLife) VALUES
    ('Роза красная (1 шт.)', 'Длина стебля 60 см', 250.0, 200, 1, 7),
    ('Букет ''Весна''', 'Микс из тюльпанов и роз', 2900.0, 20, 2, 5),
    ('Орхидея в горшке', 'Фаленопсис, 2 цветоноса', 1800.0, 15, 3, 60);

-- Заказы (UserId 2 = ivanov, 3 = petrova)
INSERT INTO Orders (UserId, OrderDate, Status) VALUES
    (2, '2025-01-15 10:00:00', 'Завершен'),
    (2, '2025-02-10 14:30:00', 'Отправлен'),
    (3, '2025-03-05 09:15:00', 'Новый');

-- Позиции заказов
INSERT INTO OrderItems (OrderId, FlowerId, Quantity, UnitPrice) VALUES
    (1, 1, 1, 250.0),
    (1, 2, 2, 2900.0),
    (2, 3, 1, 1800.0),
    (3, 1, 1, 250.0),
    (3, 3, 2, 1800.0);
