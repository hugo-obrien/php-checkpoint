-- Хранимые процедуры книжного магазина.
-- Один блок между @PROC и @END = один CREATE PROCEDURE.
-- Скрипт apply.php выполняет каждый блок отдельным запросом.

-- @PROC spAddItemToCatalog
DROP PROCEDURE IF EXISTS spAddItemToCatalog;
CREATE PROCEDURE spAddItemToCatalog(IN p_title VARCHAR(255), IN p_author VARCHAR(255), IN p_price DECIMAL(10,2), IN p_pubyear SMALLINT UNSIGNED)
BEGIN
    INSERT INTO catalog (title, author, price, pubyear)
    VALUES (p_title, p_author, p_price, p_pubyear);
    SELECT LAST_INSERT_ID() AS new_id;
END
-- @END

-- @PROC spGetCatalog
DROP PROCEDURE IF EXISTS spGetCatalog;
CREATE PROCEDURE spGetCatalog()
BEGIN
    SELECT id, title, author, price, pubyear
    FROM catalog
    ORDER BY id;
END
-- @END

-- @PROC spGetItemsForBasket
DROP PROCEDURE IF EXISTS spGetItemsForBasket;
CREATE PROCEDURE spGetItemsForBasket(IN p_ids TEXT)
BEGIN
    SELECT id, title, author, price, pubyear
    FROM catalog
    WHERE FIND_IN_SET(id, p_ids) > 0
    ORDER BY FIND_IN_SET(id, p_ids);
END
-- @END

-- @PROC spSaveOrder
DROP PROCEDURE IF EXISTS spSaveOrder;
CREATE PROCEDURE spSaveOrder(IN p_order_id VARCHAR(64), IN p_customer VARCHAR(255), IN p_email VARCHAR(255), IN p_phone VARCHAR(64), IN p_address VARCHAR(500))
BEGIN
    INSERT INTO orders (order_id, customer, email, phone, address)
    VALUES (p_order_id, p_customer, p_email, p_phone, p_address);
    SELECT LAST_INSERT_ID() AS new_id;
END
-- @END

-- @PROC spSaveOrderedItems
DROP PROCEDURE IF EXISTS spSaveOrderedItems;
CREATE PROCEDURE spSaveOrderedItems(IN p_order_id INT UNSIGNED, IN p_item_id INT UNSIGNED, IN p_quantity INT UNSIGNED)
BEGIN
    INSERT INTO ordered_items (order_id, item_id, quantity)
    VALUES (p_order_id, p_item_id, p_quantity);
END
-- @END

-- @PROC spGetOrders
DROP PROCEDURE IF EXISTS spGetOrders;
CREATE PROCEDURE spGetOrders()
BEGIN
    SELECT id, order_id, customer, email, phone, address, created
    FROM orders
    ORDER BY id DESC;
END
-- @END

-- @PROC spGetOrderedItems
DROP PROCEDURE IF EXISTS spGetOrderedItems;
CREATE PROCEDURE spGetOrderedItems(IN p_order_id INT UNSIGNED)
BEGIN
    SELECT oi.item_id, oi.quantity, c.title, c.author, c.price, c.pubyear
    FROM ordered_items oi
    INNER JOIN catalog c ON c.id = oi.item_id
    WHERE oi.order_id = p_order_id
    ORDER BY oi.id;
END
-- @END

-- @PROC spSaveAdmin
DROP PROCEDURE IF EXISTS spSaveAdmin;
CREATE PROCEDURE spSaveAdmin(IN p_login VARCHAR(64), IN p_password VARCHAR(255), IN p_email VARCHAR(255))
BEGIN
    INSERT INTO admins (login, password, email)
    VALUES (p_login, p_password, p_email);
    SELECT LAST_INSERT_ID() AS new_id;
END
-- @END

-- @PROC spGetAdmin
DROP PROCEDURE IF EXISTS spGetAdmin;
CREATE PROCEDURE spGetAdmin(IN p_login VARCHAR(64))
BEGIN
    SELECT id, login, password, email, created
    FROM admins
    WHERE login = p_login
    LIMIT 1;
END
-- @END
