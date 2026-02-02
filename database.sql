-- Lutova Caffe Shop - Database
-- Ekzekuto ne phpMyAdmin

CREATE DATABASE IF NOT EXISTS lutova_coffeeshop;
USE lutova_coffeeshop;

DROP TABLE IF EXISTS contact_submissions;
DROP TABLE IF EXISTS blogs;
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS menu_items;
DROP TABLE IF EXISTS site_content;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  full_name VARCHAR(100) NOT NULL,
  role_type VARCHAR(10) NOT NULL DEFAULT 'user',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE site_content (
  id INT AUTO_INCREMENT PRIMARY KEY,
  page_key VARCHAR(50) NOT NULL,
  section_key VARCHAR(50) NOT NULL,
  content TEXT,
  updated_by INT NULL,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uk_section (page_key, section_key)
);

CREATE TABLE menu_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description VARCHAR(255) NULL,
  price DECIMAL(10,2) NOT NULL,
  old_price DECIMAL(10,2) NULL,
  image VARCHAR(255) NULL,
  created_by INT NULL,
  updated_by INT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  old_price DECIMAL(10,2) NULL,
  image VARCHAR(255) NULL,
  created_by INT NULL,
  updated_by INT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100) NOT NULL,
  review_text TEXT NOT NULL,
  image VARCHAR(255) NULL,
  stars INT DEFAULT 5,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE blogs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  excerpt VARCHAR(500) NULL,
  content TEXT NULL,
  image VARCHAR(255) NULL,
  author VARCHAR(100) NULL,
  created_by INT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE contact_submissions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(50) NULL,
  message TEXT NULL,
  read_status TINYINT DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (username, email, password, full_name, role_type) VALUES
('admin', 'admin@lutovacaffe.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin');

INSERT INTO site_content (page_key, section_key, content) VALUES
('home', 'title', 'Online Coffeshop Website'),
('home', 'subtitle', 'Lutova Caffe Shop provides you with the best coffe with cheap prices in town.'),
('about', 'heading', 'What makes our coffe special?'),
('about', 'content1', 'A cup of Chance Brew is special because it feels like a tiny adventure in your day. You did not plan for it, yet its smell, warmth, and flavor hit in just the right way. Maybe you tried a new cafe or picked it up on a whim, but that unexpected moment turns Chance Brew from just another drink into a comforting little surprise that makes the day feel lighter'),
('about', 'content2', 'And what makes it even better is how it lingers with you afterward. Chance Brew becomes a little snapshot of calm you can return to in your mind - a reminder that good moments do not always need planning. Sometimes the best part of your day is the one you stumble into, cup in hand.');

INSERT INTO menu_items (name, description, price, old_price, image) VALUES
('Espresso', 'Fresh and Tasty', 8.99, 14.99, 'espresso.jpg'),
('Ice Coffee', 'Fresh and Tasty', 10.99, 15.99, 'ice coffe.jpg'),
('Macchiato', 'Fresh and Tasty', 13.99, 19.99, 'macciato.jpg'),
('Americano', 'Tasty and rich', 15.99, 20.99, 'americano.jpg'),
('Orange Coffee', 'Tasty and rich', 15.99, 20.99, 'orange coffee.jpg');

INSERT INTO products (name, price, old_price, image) VALUES
('Fresh Coffee', 6.99, 14.99, 'product1.jpg'),
('Fresh Coffee', 15.99, 20.99, 'product2.jpg'),
('Fresh Coffee', 15.99, 20.99, 'product3.jpg');

INSERT INTO reviews (customer_name, review_text, image, stars) VALUES
('Erion Klinaku', 'Where every sip feels like a small pause from the world.', 'person1.jpg', 4),
('Erjona Behluli', 'Coffee that warms your hands, and moments that warm your heart', 'person2.jpg', 5);

INSERT INTO blogs (title, excerpt, author, image) VALUES
('Tasty and rich in flavor', 'Amazing pick me up treat', 'admin', 'coffe1.jpg'),
('Tasty and rich in flavor', 'Amazing pick me up treat', 'admin', 'coffee3.jpg'),
('Tasty and rich in flavor', 'Amazing pick me up treat', 'admin', 'coffee2.jpg');
