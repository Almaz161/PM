-- Билет № 6 — Сервис доставки еды
-- Тестовые данные. Выполнить:  mysql -u root -p ticket_06 < seed.sql
USE ticket_06;

-- Категории
INSERT INTO Categories (Name) VALUES
    ('Пицца'),
    ('Бургеры'),
    ('Напитки');

-- Пользователи (1 admin + 2 покупателя). Пароль для всех: pass123
-- Хэш SHA-256('pass123') = 9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c
INSERT INTO Users (Login, PasswordHash, FullName, Email, Role) VALUES
    ('admin',    '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Администратор', 'admin@example.com',   'admin'),
    ('ivanov',   '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Иванов Иван',    'ivanov@example.com',  'customer'),
    ('petrova',  '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Петрова Анна',   'petrova@example.com', 'customer');

-- Блюда
INSERT INTO Dishes (Name, Description, Price, StockQuantity, CategoryId, Weight) VALUES
    ('Пицца ''Маргарита''', 'Тесто, моцарелла, томаты', 590.0, 30, 1, 450),
    ('Бургер Классический', 'Котлета, сыр, овощи', 350.0, 40, 2, 320),
    ('Кола 0.5л', 'Газированный напиток', 120.0, 100, 3, 500);

-- Заказы (UserId 2 = ivanov, 3 = petrova)
INSERT INTO Orders (UserId, OrderDate, Status) VALUES
    (2, '2025-01-15 10:00:00', 'Завершен'),
    (2, '2025-02-10 14:30:00', 'Отправлен'),
    (3, '2025-03-05 09:15:00', 'Новый');

-- Позиции заказов
INSERT INTO OrderItems (OrderId, DishId, Quantity, UnitPrice) VALUES
    (1, 1, 1, 590.0),
    (1, 2, 2, 350.0),
    (2, 3, 1, 120.0),
    (3, 1, 1, 590.0),
    (3, 3, 2, 120.0);
