CREATE DATABASE shopping;

USE shopping;

CREATE TABLE products(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(50),
price INT
);

INSERT INTO products(name,price)
VALUES
('Laptop',50000),
('Mobile',15000),
('Headphones',2000);