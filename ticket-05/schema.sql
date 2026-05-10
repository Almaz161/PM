    -- Билет № 5 — Магазин одежды
    -- Схема базы данных (MySQL/MariaDB).
    -- Выполнить:  mysql -u root -p < schema.sql

    CREATE DATABASE IF NOT EXISTS ticket_05
        CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    USE ticket_05;

    SET FOREIGN_KEY_CHECKS = 0;
    DROP TABLE IF EXISTS OrderItems;
    DROP TABLE IF EXISTS Orders;
    DROP TABLE IF EXISTS Clothes;
    DROP TABLE IF EXISTS Users;
    DROP TABLE IF EXISTS Categories;
    SET FOREIGN_KEY_CHECKS = 1;

    -- Категории / жанры
    CREATE TABLE Categories (
        CategoryId     INT AUTO_INCREMENT PRIMARY KEY,
        Name           VARCHAR(120) NOT NULL UNIQUE,
        IsDeleted      TINYINT(1)   NOT NULL DEFAULT 0 CHECK (IsDeleted IN (0, 1))
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    -- Пользователи: администраторы и покупатели
    CREATE TABLE Users (
        UserId       INT AUTO_INCREMENT PRIMARY KEY,
        Login        VARCHAR(60)  NOT NULL UNIQUE,
        PasswordHash VARCHAR(255) NOT NULL,
        FullName     VARCHAR(120) NOT NULL,
        Email        VARCHAR(120) NULL UNIQUE,
        Role         ENUM('admin','customer') NOT NULL,
        IsDeleted    TINYINT(1)   NOT NULL DEFAULT 0 CHECK (IsDeleted IN (0, 1))
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    -- Одежда
    CREATE TABLE Clothes (
        ClothesId      INT AUTO_INCREMENT PRIMARY KEY,
        Name           VARCHAR(200)   NOT NULL,
        Description    TEXT           NULL,
        Price          DECIMAL(10, 2) NOT NULL CHECK (Price >= 0),
        StockQuantity  INT            NOT NULL DEFAULT 0 CHECK (StockQuantity >= 0),
        CategoryId     INT            NOT NULL,
        Size VARCHAR(255) NULL,
Color VARCHAR(255) NULL,
IsDeleted      TINYINT(1)     NOT NULL DEFAULT 0 CHECK (IsDeleted IN (0, 1)),
        CONSTRAINT fk_clothes_categories
            FOREIGN KEY (CategoryId) REFERENCES Categories(CategoryId)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    -- Заказы покупателей
    CREATE TABLE Orders (
        OrderId   INT AUTO_INCREMENT PRIMARY KEY,
        UserId    INT          NOT NULL,
        OrderDate DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
        Status    ENUM('Новый','В обработке','Отправлен','Завершен')
                  NOT NULL DEFAULT 'Новый',
        IsDeleted TINYINT(1)   NOT NULL DEFAULT 0 CHECK (IsDeleted IN (0, 1)),
        CONSTRAINT fk_orders_users FOREIGN KEY (UserId) REFERENCES Users(UserId)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    -- Состав заказа
    CREATE TABLE OrderItems (
        OrderItemId INT AUTO_INCREMENT PRIMARY KEY,
        OrderId     INT            NOT NULL,
        ClothesId   INT            NOT NULL,
        Quantity    INT            NOT NULL CHECK (Quantity > 0),
        UnitPrice   DECIMAL(10, 2) NOT NULL CHECK (UnitPrice >= 0),
        IsDeleted   TINYINT(1)     NOT NULL DEFAULT 0 CHECK (IsDeleted IN (0, 1)),
        CONSTRAINT fk_oi_orders   FOREIGN KEY (OrderId)         REFERENCES Orders(OrderId),
        CONSTRAINT fk_oi_products FOREIGN KEY (ClothesId) REFERENCES Clothes(ClothesId)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE INDEX idx_clothes_name      ON Clothes(Name);
    CREATE INDEX idx_clothes_category  ON Clothes(CategoryId);
    CREATE INDEX idx_orders_user                              ON Orders(UserId);
    CREATE INDEX idx_orderitems_order                         ON OrderItems(OrderId);
