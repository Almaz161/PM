-- Билет № 12 — Магазин спортивных товаров
-- Тестовые данные. Выполнить:  mysql -u root -p ticket_12 < seed.sql
USE ticket_12;

-- Категории
INSERT INTO Categories (Name) VALUES
    ('Фитнес'),
    ('Туризм'),
    ('Командные виды');

-- Пользователи (1 admin + 2 покупателя). Пароль для всех: pass123
-- Хэш SHA-256('pass123') = 9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c
INSERT INTO Users (Login, PasswordHash, FullName, Email, Role) VALUES
    ('admin',    '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Администратор', 'admin@example.com',   'admin'),
    ('ivanov',   '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Иванов Иван',    'ivanov@example.com',  'customer'),
    ('petrova',  '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Петрова Анна',   'petrova@example.com', 'customer');

-- Спорттовары
INSERT INTO SportsProducts (Name, Description, Price, StockQuantity, CategoryId, Brand) VALUES
    ('Гантели разборные 20кг', 'Пара гантелей с дисками', 4500.0, 15, 1, 'Atemi'),
    ('Палатка 4-местная', 'Двухслойная палатка', 8990.0, 8, 2, 'Tramp'),
    ('Мяч футбольный', 'Размер 5, для тренировок', 1290.0, 30, 3, 'Adidas');

-- Заказы (UserId 2 = ivanov, 3 = petrova)
INSERT INTO Orders (UserId, OrderDate, Status) VALUES
    (2, '2025-01-15 10:00:00', 'Завершен'),
    (2, '2025-02-10 14:30:00', 'Отправлен'),
    (3, '2025-03-05 09:15:00', 'Новый');

-- Позиции заказов
INSERT INTO OrderItems (OrderId, SportsProductId, Quantity, UnitPrice) VALUES
    (1, 1, 1, 4500.0),
    (1, 2, 2, 8990.0),
    (2, 3, 1, 1290.0),
    (3, 1, 1, 4500.0),
    (3, 3, 2, 1290.0);
