-- database: :memory:
SET
  NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS bddocente CHARACTER
SET
  utf8mb4 COLLATE utf8mb4_general_ci;

USE bddocente;

CREATE TABLE IF NOT EXISTS
  usuarios (
    usu VARCHAR(30) PRIMARY KEY,
    pass CHAR(64) NOT NULL
  );

ALTER TABLE usuarios MODIFY pass CHAR(64) NOT NULL;

UPDATE usuarios
SET
  pass = SHA2 ('', 256)
WHERE
  usu = '';

UPDATE usuarios
SET
  pass = SHA2 ('', 256)
WHERE
  usu = '';

SELECT
  usu,
  LENGTH(pass),
  pass = SHA2 ('', 256) AS clave_ok
FROM
  usuarios;

CREATE TABLE IF NOT EXISTS
  docente (
    dni CHAR(8) PRIMARY KEY,
    nombres VARCHAR(60) NOT NULL,
    apellidos VARCHAR(60) NOT NULL,
    especialidad VARCHAR(60) NOT NULL,
    sueldo DECIMAL(8, 2) NOT NULL,
    anio_ingreso INT NOT NULL,
    foto VARCHAR(100) DEFAULT NULL
  );

INSERT IGNORE INTO docente
VALUES
  (
    '70123456',
    'Carlos',
    'Mamani Quispe',
    'Programación Web',
    3500.00,
    2019,
    'carlos.jpg'
  ),
  (
    '70234567',
    'Lucía',
    'Flores Huamán',
    'Base de Datos',
    3800.00,
    2017,
    'lucia.jpg'
  ),
  (
    '70345678',
    'Jorge',
    'Ramos Condori',
    'Ingeniería de Software',
    4200.00,
    2015,
    'jorge.jpg'
  );
