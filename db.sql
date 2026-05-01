CREATE DATABASE deposito4k;
USE deposito4k;

CREATE TABLE tvs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    marca VARCHAR(50),
    modelo VARCHAR(50),
    tela_boaa TINYINT(1),
    placa_principal TINYINT(1),
    fonte TINYINT(1),
    tcon TINYINT(1),
    leds TINYINT(1),
    observacoes TEXT,
    data_entrada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE tvs ADD deposito ENUM('MANOEL JULIAO','SOBRAL') NOT NULL DEFAULT 'MANOEL JULIAO';
