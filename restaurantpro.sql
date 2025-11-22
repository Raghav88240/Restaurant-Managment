
CREATE DATABASE IF NOT EXISTS restaurantpro;
USE restaurantpro;
CREATE TABLE IF NOT EXISTS categories (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100));
CREATE TABLE IF NOT EXISTS menu_items (id INT AUTO_INCREMENT PRIMARY KEY, category_id INT, name VARCHAR(200), description TEXT, price DECIMAL(10,2) DEFAULT 0, image VARCHAR(255), status ENUM('available','unavailable') DEFAULT 'available', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS tables (id INT AUTO_INCREMENT PRIMARY KEY, table_name VARCHAR(100));
CREATE TABLE IF NOT EXISTS orders (id INT AUTO_INCREMENT PRIMARY KEY, table_id INT, total_amount DECIMAL(10,2), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS order_items (id INT AUTO_INCREMENT PRIMARY KEY, order_id INT, menu_id INT, quantity INT, price DECIMAL(10,2));
INSERT INTO categories (name) VALUES ('Pizza'),('Burgers'),('Drinks'),('Desserts'),('Indian');
INSERT INTO menu_items (category_id,name,description,price,image) VALUES (1,'Margherita Pizza','Classic cheese pizza',199,'assets/images/pizza1.jpg'),(1,'Paneer Pizza','Paneer cheese delight',249,'assets/images/pizza1.jpg'),(2,'Cheese Burger','Soft bun + cheese patty',149,'assets/images/burger.jpg'),(2,'Double Patty Burger','Double delight',199,'assets/images/burger.jpg'),(3,'Coca Cola','Chilled Coke 500ml',40,'assets/images/coke.jpg'),(5,'Masala Dosa','South Indian crispy dosa',120,'assets/images/dosa.jpg');
INSERT INTO tables (table_name) VALUES ('Table 1'),('Table 2'),('Table 3');
