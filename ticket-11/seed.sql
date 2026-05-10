-- Билет № 11 — Магазин игрушек
-- Тестовые данные. Выполнить:  mysql -u root -p ticket_11 < seed.sql
USE ticket_11;

-- Категории
INSERT INTO Categories (Name) VALUES
    ('Конструкторы'),
    ('Куклы'),
    ('Развивающие');

-- Пользователи (1 admin + 2 покупателя). Пароль для всех: pass123
-- Хэш SHA-256('pass123') = 9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c
INSERT INTO Users (Login, PasswordHash, FullName, Email, Role) VALUES
    ('admin',    '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Администратор', 'admin@example.com',   'admin'),
    ('ivanov',   '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Иванов Иван',    'ivanov@example.com',  'customer'),
    ('petrova',  '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Петрова Анна',   'petrova@example.com', 'customer');

-- Игрушки
INSERT INTO Toys (Name, Description, Price, StockQuantity, CategoryId, AgeRestriction) VALUES
    ('Конструктор ''Город''', '500 деталей, инструкция', 1990.0, 20, 1, '6+'),
    ('Кукла ''Маша''', 'Кукла с аксессуарами', 850.0, 35, 2, '3+'),
    ('Пирамидка ''Радуга''', 'Деревянная пирамидка', 450.0, 50, 3, '1+');

-- Заказы (UserId 2 = ivanov, 3 = petrova)
INSERT INTO Orders (UserId, OrderDate, Status) VALUES
    (2, '2025-01-15 10:00:00', 'Завершен'),
    (2, '2025-02-10 14:30:00', 'Отправлен'),
    (3, '2025-03-05 09:15:00', 'Новый');

-- Позиции заказов
INSERT INTO OrderItems (OrderId, ToyId, Quantity, UnitPrice) VALUES
    (1, 1, 1, 1990.0),
    (1, 2, 2, 850.0),
    (2, 3, 1, 450.0),
    (3, 1, 1, 1990.0),
    (3, 3, 2, 450.0);
