CREATE DATABASE IF NOT EXISTS oaip_data_output CHARACTER SET utf8mb4;
USE oaip_data_output;
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    city VARCHAR(100) NOT NULL
);
INSERT INTO users (name, city) VALUES
('Анна', 'Казань'),
('Иван', 'Москва'),
('Мария', 'Самара');
