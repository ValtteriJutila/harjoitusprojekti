CREATE DATABASE IF NOT EXISTS treenipaivakirja
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE treenipaivakirja;

CREATE TABLE IF NOT EXISTS harjoitukset (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nimi VARCHAR(100) NOT NULL,
    paivamaara DATE NOT NULL,
    kesto INT NOT NULL,
    kommentti TEXT
);
