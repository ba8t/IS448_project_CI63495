-- IS 448 Final Project Database Schema & Seed Data
-- Student Campus ID: CI63495
-- Restaurant: Retriever Grill

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS Product_CI63495;
DROP TABLE IF EXISTS Category_CI63495;
DROP TABLE IF EXISTS Contact_CI63495;
DROP TABLE IF EXISTS SiteTheme_CI63495;
DROP TABLE IF EXISTS AdminUser_CI63495;

SET FOREIGN_KEY_CHECKS = 1;

-- 1. Admin Users Table
CREATE TABLE AdminUser_CI63495 (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Categories Table
CREATE TABLE Category_CI63495 (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    description TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Products Table (linked to Category_CI63495)
CREATE TABLE Product_CI63495 (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image_path VARCHAR(255) DEFAULT 'images/placeholder_CI63495.svg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_product_category_CI63495
        FOREIGN KEY (category_id)
        REFERENCES Category_CI63495(category_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Contact Form Submissions Table
CREATE TABLE Contact_CI63495 (
    contact_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL,
    message TEXT NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Site Theme Colors Table
CREATE TABLE SiteTheme_CI63495 (
    theme_id INT PRIMARY KEY,
    h1_color VARCHAR(7) NOT NULL DEFAULT '#0a6814',
    h2_color VARCHAR(7) NOT NULL DEFAULT '#0a6814',
    h3_color VARCHAR(7) NOT NULL DEFAULT '#222222',
    p_color VARCHAR(7) NOT NULL DEFAULT '#444444',
    header_color VARCHAR(7) NOT NULL DEFAULT '#ffffff',
    body_color VARCHAR(7) NOT NULL DEFAULT '#f5f5f5',
    footer_color VARCHAR(7) NOT NULL DEFAULT '#0a6814'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- SEED DATA
-- ==========================================

-- Demo admin account (automatically upgraded to a bcrypt hash on first visit to admin_login_CI63495.php)
INSERT INTO AdminUser_CI63495 (username, password_hash) VALUES
('admin', 'NEEDS_INIT');

-- Default site theme row
INSERT INTO SiteTheme_CI63495
    (theme_id, h1_color, h2_color, h3_color, p_color, header_color, body_color, footer_color)
VALUES
    (1, '#0a6814', '#0a6814', '#222222', '#444444', '#ffffff', '#f5f5f5', '#0a6814');

-- Sample categories
INSERT INTO Category_CI63495 (category_name, description) VALUES
('Burgers', 'Freshly grilled beef and veggie burgers served on toasted brioche buns.'),
('Sides & Snacks', 'Crispy fries, onion rings, and shareable starters.'),
('Drinks', 'Cold sodas, fresh lemonade, and hand-spun milkshakes.'),
('Desserts', 'Warm cookies, brownies, and sweet treats made daily.');

-- Sample products
INSERT INTO Product_CI63495 (category_id, name, description, price, image_path) VALUES
(1, 'Classic Cheeseburger', 'Quarter-pound grilled beef patty topped with melted cheddar cheese, crisp lettuce, ripe tomato, pickles, and house grill sauce on a toasted bun.', 10.99, 'images/classic_burger.jpg'),
(1, 'Special Veggie Burger', 'House-made black bean and roasted mushroom patty topped with melted cheddar, sliced red onion, avocado spread, and leafy greens.', 11.49, 'images/veggie_burger.jpg'),
(1, 'Smoky BBQ Bacon Burger', 'Flame-grilled beef patty layered with crispy bacon, smoky barbecue sauce, cheddar cheese, and crunchy fried onion straws.', 13.25, 'images/bbq_burger.jpg'),
(2, 'Seasoned French Fries', 'Golden hand-cut fries tossed in sea salt and house herb seasoning. Served hot with ketchup or ranch.', 4.50, 'images/fries.jpg'),
(2, 'Crispy Onion Rings', 'Thick-cut sweet onions dipped in seasoned batter and fried until golden brown.', 5.25, 'images/onion_rings.jpg'),
(3, 'Fresh Mint Lemonade', 'Cold-pressed lemonade lightly sweetened and served over ice with fresh mint leaves.', 3.75, 'images/lemonade.jpg'),
(3, 'Vanilla Bean Milkshake', 'Creamy hand-spun vanilla ice cream shake topped with whipped cream.', 5.50, 'images/milkshake.jpg'),
(4, 'Warm Chocolate Brownie', 'Rich fudgy chocolate brownie served warm with a dusting of powdered sugar.', 4.95, 'images/brownie.jpg');

-- Sample customer inquiry
INSERT INTO Contact_CI63495 (name, email, message) VALUES
('Alex Morgan', 'alex.morgan@example.com', 'Hi! Do you offer gluten-free buns for your burgers?');