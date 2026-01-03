CREATE DATABASE IF NOT EXISTS mvc_blog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mvc_blog;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT
);

CREATE TABLE posts (
   id INT AUTO_INCREMENT PRIMARY KEY,
   title VARCHAR(255) NOT NULL,
   description TEXT,
   content TEXT NOT NULL,
   image VARCHAR(255),
   views INT DEFAULT 0,
   created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE post_category (
   post_id INT,
   category_id INT,
   PRIMARY KEY (post_id, category_id),
   FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
   FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);



