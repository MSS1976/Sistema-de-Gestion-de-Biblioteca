-- Crear base de datos y tablas
CREATE DATABASE IF NOT EXISTS biblioteca;
USE biblioteca;

CREATE TABLE IF NOT EXISTS socios (
  id_socio INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL,
  apellido VARCHAR(50) NOT NULL,
  dni VARCHAR(15) NOT NULL UNIQUE,
  email VARCHAR(80) NOT NULL,
  estado BOOLEAN DEFAULT TRUE
);

CREATE TABLE IF NOT EXISTS autores (
  id_autor INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(60) NOT NULL,
  nacionalidad VARCHAR(40)
);

CREATE TABLE IF NOT EXISTS libros (
  id_libro INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(100) NOT NULL,
  anio_publicacion YEAR,
  id_autor INT,
  disponible BOOLEAN DEFAULT TRUE,
  FOREIGN KEY (id_autor) REFERENCES autores(id_autor)
);

CREATE TABLE IF NOT EXISTS prestamos (
  id_prestamo INT AUTO_INCREMENT PRIMARY KEY,
  id_socio INT,
  id_libro INT,
  fecha_prestamo DATE,
  fecha_devolucion DATE,
  devuelto BOOLEAN DEFAULT FALSE,
  FOREIGN KEY (id_socio) REFERENCES socios(id_socio),
  FOREIGN KEY (id_libro) REFERENCES libros(id_libro)
);
