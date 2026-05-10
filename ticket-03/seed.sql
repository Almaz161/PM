-- Билет № 3 — Книжный магазин
-- Тестовые данные. Выполнить:  mysql -u root -p ticket_03 < seed.sql
USE ticket_03;

-- Категории
INSERT INTO Genres (Name) VALUES
    ('Художественная литература'),
    ('Программирование'),
    ('Детская');

-- Пользователи (1 admin + 2 покупателя). Пароль для всех: pass123
-- Хэш SHA-256('pass123') = 9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c
INSERT INTO Users (Login, PasswordHash, FullName, Email, Role) VALUES
    ('admin',    '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Администратор', 'admin@example.com',   'admin'),
    ('ivanov',   '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Иванов Иван',    'ivanov@example.com',  'customer'),
    ('petrova',  '9b8769a4a742959a2d0298c36fb70623f2dfacda8436237df08d8dfd5b37374c', 'Петрова Анна',   'petrova@example.com', 'customer');

-- Книги
INSERT INTO Books (Name, Description, Price, StockQuantity, GenreId) VALUES
    ('Война и мир', 'Роман Л.Н. Толстого', 1200.0, 15, 1),
    ('Изучаем Python', 'Учебник Марка Лутца', 2400.0, 20, 2),
    ('Сказки Пушкина', 'Сборник сказок А.С. Пушкина', 650.0, 30, 3);

-- Заказы (UserId 2 = ivanov, 3 = petrova)
INSERT INTO Orders (UserId, OrderDate, Status) VALUES
    (2, '2025-01-15 10:00:00', 'Завершен'),
    (2, '2025-02-10 14:30:00', 'Отправлен'),
    (3, '2025-03-05 09:15:00', 'Новый');

-- Позиции заказов
INSERT INTO OrderItems (OrderId, BookId, Quantity, UnitPrice) VALUES
    (1, 1, 1, 1200.0),
    (1, 2, 2, 2400.0),
    (2, 3, 1, 650.0),
    (3, 1, 1, 1200.0),
    (3, 3, 2, 650.0);
