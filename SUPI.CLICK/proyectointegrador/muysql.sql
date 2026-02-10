--base de datos
--sistema

CREATE TABLE grupos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre_grupo VARCHAR(100) NOT NULL
);
INSERT INTO grupos (nombre_grupo) VALUES
('23AM'),
('23BM'),
('66AM'),
('26 AM'),
('45am');

CREATE TABLE maestros (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(255) NOT NULL,
  usuario VARCHAR(50),
  contrasena VARCHAR(255)
);
INSERT INTO maestros (id, nombre, usuario, contrasena) VALUES
(10, 'RUIZ HERNANDEZ RICARDO ARMANDO', 'ricardo', '123'),
(11, 'POOT MEDINA JOSE AZAEL', 'azael', '123'),
(12, 'RODRIGUEZ SANTIAGO JUAN MANUEL', 'manuel', '123'),
(13, 'BERNAL GOMEZ FATIMA', 'fatima', '123'),
(14, 'ANDRADE MEX AMARAINI NOEMI', 'amaraini', '123'),
(15, 'ZAVALA AMEZCUA EVA MIRELLE', 'eva', '123');


CREATE TABLE materias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  materia VARCHAR(255) NOT NULL
);
INSERT INTO materias (id, materia) VALUES
(1, 'INGLES VI'),
(2, 'INGLES VI'),
(3, 'INGLES III'),
(4, 'BASE DE DATOS'),
(5, 'PROGRAMACION ORIENTADA A OBJETOS'),
(6, 'PROYECTO INTEGRADOR 1'),
(7, 'MATEMATICAS PARA INGENIERIA II'),
(8, 'MATEMATICAS PARA INGENIERIA II'),
(10, 'TOPICOS DE CALIDAD PARA EL DISEÑO DE SOFTWARE'),
(11, 'CALCULO INTEGRAL'),
(12, 'DESARROLLO DEL PENSAMIENTO Y TOMA DE DECISIONES');

CREATE TABLE horarios_grupos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  grupo_id INT NOT NULL,
  dia ENUM('Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes') NOT NULL,
  hora TIME NOT NULL,
  aula VARCHAR(50),
  maestro_id INT,
  materia_id INT,
  FOREIGN KEY (grupo_id) REFERENCES grupos(id) ON DELETE CASCADE,
  FOREIGN KEY (maestro_id) REFERENCES maestros(id) ON DELETE SET NULL,
  FOREIGN KEY (materia_id) REFERENCES materias(id) ON DELETE SET NULL,
  UNIQUE KEY (grupo_id, dia, hora) -- para evitar horarios duplicados
);
INSERT INTO horarios_grupos (grupo_id, maestro_id, dia, hora, aula, materia_id) VALUES
(1, 10, 'Lunes', '07:00:00', 'TRANS', 4),
(2, 10, 'Lunes', '07:00:00', 'TRANS', 4),
(2, 12, 'Lunes', '08:00:00', 'TRNS', 10),
(2, 12, 'Lunes', '09:00:00', 'TRNS', 10),
(2, 10, 'Lunes', '10:00:00', 'A6', 5),
(2, 15, 'Lunes', '11:00:00', 'L15', 11),
(2, 13, 'Lunes', '12:00:00', 'A6', 3),
(2, 10, 'Lunes', '13:00:00', 'A6', 6),
(2, 12, 'Martes', '07:00:00', 'TRNS', 10),
(2, 12, 'Martes', '08:00:00', 'TRNS', 10),
(2, 10, 'Martes', '09:00:00', 'TRNS', 5),
(2, 10, 'Martes', '10:00:00', 'TRNS', 5),
(2, 15, 'Martes', '11:00:00', 'L15', 11),
(2, 10, 'Martes', '12:00:00', 'L15', 6),
(2, 10, 'Martes', '13:00:00', 'L15', 4),
(2, 10, 'Miércoles', '07:00:00', 'A4', 4),
(2, 12, 'Miércoles', '08:00:00', 'L15', 10),
(2, 12, 'Miércoles', '09:00:00', 'L15', 10),
(2, 10, 'Miércoles', '10:00:00', 'L15', 5),
(2, 13, 'Miércoles', '11:00:00', 'L15', 3),
(2, 13, 'Miércoles', '12:00:00', 'L15', 3),
(2, 14, 'Miércoles', '13:00:00', 'A4', 12),
(2, 13, 'Jueves', '07:00:00', 'TRNS', 3),
(2, 13, 'Jueves', '08:00:00', 'TRNS', 3),
(2, 10, 'Jueves', '09:00:00', 'A4', 6);

CREATE TABLE alumno (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(255) NOT NULL,
  matricula VARCHAR(50) NOT NULL UNIQUE,
  contraseña VARCHAR(255) NOT NULL,
  grupo_id INT NOT NULL,
  FOREIGN KEY (grupo_id) REFERENCES grupos(id)
);
INSERT INTO alumnos (nombre, matricula, contraseña, grupo_id) VALUES
('Juan Pérez', 'A001', '12345', 1),
('María López', 'A002', '12345', 2),
('Carlos Ruiz', 'A003', '12345', 3),
('Ana Torres', 'A004', '12345', 4),
('Isabel', '202400261', '123', 2);

CREATE TABLE grupos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  maestro_id INT NULL,
  dia ENUM('Lunes','Martes','Miércoles','Jueves','Viernes') NOT NULL,
  hora TIME NOT NULL,
  aula VARCHAR(50) NOT NULL,
  grupo VARCHAR(50) NOT NULL,
  materia_id INT NOT NULL,
  FOREIGN KEY (maestro_id) REFERENCES maestros(id),
  FOREIGN KEY (materia_id) REFERENCES materias(id)
  -- Si tienes tabla grupos y quieres relación:
  -- , FOREIGN KEY (grupo) REFERENCES grupos(id)
);
INSERT INTO grupos (id, nombre_grupo) VALUES
(1, '23AM'),
(2, '23BM'),
(3, '66AM'),
(4, '26 AM'),
(5, '45am');
CREATE TABLE horarios(
    id INT AUTO_INCREMENT PRIMARY KEY,
    maestro_id INT NULL,
    dia VARCHAR(20) NOT NULL,
    hora TIME NOT NULL,
    aula VARCHAR(50),
    grupo VARCHAR(50),
    materia_id INT,
    FOREIGN KEY (maestro_id) REFERENCES maestros(id),
    FOREIGN KEY (materia_id) REFERENCES materias(id)
);

INSERT INTO horarios (id, maestro_id, dia, hora, aula, grupo, materia_id) VALUES
(139, NULL, 'Lunes', '07:00:00', 'TRANS', NULL, 4),
(145, 10, 'Lunes', '07:00:00', 'TRANS', '23BM', 4),
(146, 12, 'Martes', '07:00:00', 'TRNS', '23BM', 10),
(147, 12, 'Martes', '08:00:00', 'TRNS', '23BM', 10),
(148, 15, 'Lunes', '11:00:00', 'L15', '23BM', 11),
(152, 14, 'Miércoles', '13:00:00', 'A4', '23BM', 12),
(153, 14, 'Jueves', '12:00:00', 'A4', '23BM', 12),
(154, 14, 'Jueves', '13:00:00', 'A4', '23BM', 12),
(155, 14, 'Viernes', '13:00:00', 'A4', '23BM', 12);



--base de datos de iniciosesion de administracion 

CREATE DATABASE iniciosesion;
use iniciosesion;
CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(100) NOT NULL UNIQUE,
  contrasena VARCHAR(255) NOT NULL
);
INSERT INTO usuarios (usuario, contrasena) VALUES
('isabel', '123'), -- No recomendado guardar en texto plano, solo ejemplo
('benny', '123'),
('benny', '123 ');
