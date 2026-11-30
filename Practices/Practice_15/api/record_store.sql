-- record_store.sql
-- ---------------------------------------------------------------
-- Database for the "Creating an API" lecture.
-- Import with phpMyAdmin (Import tab) or from Terminal:
--     /Applications/XAMPP/xamppfiles/bin/mysql -u root < record_store.sql
--
-- Safe to run on a machine that already has record_store: nothing is
-- dropped. If the table exists, the sample rows are NOT added again
-- (see the note above the INSERT).

CREATE DATABASE IF NOT EXISTS record_store
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE record_store;

-- To start completely fresh, remove the two dashes on the next line.
-- DROP TABLE IF EXISTS records;

CREATE TABLE IF NOT EXISTS records (
    -- AUTO_INCREMENT: MySQL picks the next id itself. That is the value
    -- PDO's lastInsertId() returns after a POST in records.php.
    id    INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    title VARCHAR(100)  NOT NULL,
    -- DECIMAL is the right type for money (no rounding surprises).
    -- Side effect worth noticing in the JSON: PHP returns DECIMAL values
    -- as strings, so the API sends "price":"19.99" rather than 19.99.
    price DECIMAL(8,2)  NOT NULL,
    PRIMARY KEY (id)
);

-- Sample data. Only inserted when the table is empty, so importing this
-- file twice does not create duplicate rows.
INSERT INTO records (title, price)
SELECT * FROM (
    SELECT 'Kind of Blue'            AS title, 19.99 AS price UNION ALL
    SELECT 'Rumours',                          17.50          UNION ALL
    SELECT 'Abbey Road',                       24.00          UNION ALL
    SELECT 'Thriller',                         15.99          UNION ALL
    SELECT 'Blue',                             21.25
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM records);
