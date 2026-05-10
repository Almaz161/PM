-- Билет № 7 — Магазин электроники
-- Тестовые данные. Выполнить:  mysql -u root -p ticket_07 < seed.sql
USE ticket_07;

-- Категории
INSERT INTO Categories (Name) VALUES
    ('Смартфоны'),
    ('Ноутбуки'),
    ('ТВ');

-- Пользователи (1 admin + 2 покупателя). Пароль для всех: pass123
-- Хэш SHA-256('pass123') = 9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c
INSERT INTO Users (Login, PasswordHash, FullName, Email, Role) VALUES
    ('admin',    '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Администратор', 'admin@example.com',   'admin'),
    ('ivanov',   '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Иванов Иван',    'ivanov@example.com',  'customer'),
    ('petrova',  '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Петрова Анна',   'petrova@example.com', 'customer');

-- Товары
INSERT INTO Products (Name, Description, Price, StockQuantity, CategoryId, Warranty) VALUES
    ('Смартфон Aurora 12', '6.5" AMOLED, 128GB', 32990.0, 10, 1, '2 года'),
    ('Ноутбук UltraBook X', '15.6" Intel i7, 16GB RAM', 79990.0, 5, 2, '1 год'),
    ('Телевизор Vision 55"', '4K Smart TV', 45990.0, 8, 3, '3 года');

-- Заказы (UserId 2 = ivanov, 3 = petrova)
INSERT INTO Orders (UserId, OrderDate, Status) VALUES
    (2, '2025-01-15 10:00:00', 'Завершен'),
    (2, '2025-02-10 14:30:00', 'Отправлен'),
    (3, '2025-03-05 09:15:00', 'Новый');

-- Позиции заказов
INSERT INTO OrderItems (OrderId, ProductId, Quantity, UnitPrice) VALUES
    (1, 1, 1, 32990.0),
    (1, 2, 2, 79990.0),
    (2, 3, 1, 45990.0),
    (3, 1, 1, 32990.0),
    (3, 3, 2, 45990.0);
