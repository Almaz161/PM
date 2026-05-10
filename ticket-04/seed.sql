-- Билет № 4 — Аптека
-- Тестовые данные. Выполнить:  mysql -u root -p ticket_04 < seed.sql
USE ticket_04;

-- Категории
INSERT INTO Categories (Name) VALUES
    ('Жаропонижающие'),
    ('Антибиотики'),
    ('Витамины');

-- Пользователи (1 admin + 2 покупателя). Пароль для всех: pass123
-- Хэш SHA-256('pass123') = 9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c
INSERT INTO Users (Login, PasswordHash, FullName, Email, Role) VALUES
    ('admin',    '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Администратор', 'admin@example.com',   'admin'),
    ('ivanov',   '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Иванов Иван',    'ivanov@example.com',  'customer'),
    ('petrova',  '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Петрова Анна',   'petrova@example.com', 'customer');

-- Лекарства
INSERT INTO Medicines (Name, Description, Price, StockQuantity, CategoryId, ExpirationDate) VALUES
    ('Парацетамол 500мг', 'Жаропонижающее, 10 таблеток', 75.0, 100, 1, '2027-06-30'),
    ('Амоксициллин 250мг', 'Антибиотик широкого спектра', 240.0, 50, 2, '2026-12-31'),
    ('Витамин C 500мг', 'Шипучие таблетки, 20 шт.', 320.0, 80, 3, '2027-09-15');

-- Заказы (UserId 2 = ivanov, 3 = petrova)
INSERT INTO Orders (UserId, OrderDate, Status) VALUES
    (2, '2025-01-15 10:00:00', 'Завершен'),
    (2, '2025-02-10 14:30:00', 'Отправлен'),
    (3, '2025-03-05 09:15:00', 'Новый');

-- Позиции заказов
INSERT INTO OrderItems (OrderId, MedicineId, Quantity, UnitPrice) VALUES
    (1, 1, 1, 75.0),
    (1, 2, 2, 240.0),
    (2, 3, 1, 320.0),
    (3, 1, 1, 75.0),
    (3, 3, 2, 320.0);
