CREATE DATABASE IF NOT EXISTS radovi;
USE radovi;

CREATE TABLE IF NOT EXISTS diplomski_radovi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    naziv_rada VARCHAR(500),
    tekst_rada LONGTEXT,
    link_rada VARCHAR(500),
    oib_tvrtke CHAR(11)
);