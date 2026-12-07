CREATE DATABASE IF NOT EXISTS marina_directory
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE marina_directory;

CREATE TABLE marinas (
    id INT NOT NULL PRIMARY KEY,
    name VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE boats (
    id INT NOT NULL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    marina_id INT NOT NULL,
    CONSTRAINT fk_boats_marina FOREIGN KEY (marina_id) REFERENCES marinas (id)
) ENGINE=InnoDB;