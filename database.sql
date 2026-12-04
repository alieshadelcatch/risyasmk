CREATE DATABASE IF NOT EXISTS bangun_nusa_bangsa
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE bangun_nusa_bangsa;

CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS articles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    slug VARCHAR(190) NOT NULL UNIQUE,
    category VARCHAR(80) NOT NULL DEFAULT 'Kabar Sekolah',
    excerpt VARCHAR(500) NULL,
    body LONGTEXT NOT NULL,
    cover_image VARCHAR(255) NULL,
    status ENUM('draft', 'published') NOT NULL DEFAULT 'draft',
    published_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_articles_status_published (status, published_at)
) ENGINE=InnoDB;

INSERT INTO admins (username, password_hash)
VALUES ('admin', '$2y$10$4XytcVOdeIyegcDLQBRuduFTc3WPkJMC99orBxwX2RJJQa/yC9Ik.')
ON DUPLICATE KEY UPDATE username = VALUES(username);
