-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 12-08-2025 a las 23:38:24
-- Versión del servidor: 10.11.10-MariaDB
-- Versión de PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `u100747224_sistema`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumnos`
--

CREATE TABLE `alumnos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `matricula` varchar(20) DEFAULT NULL,
  `contraseña` varchar(255) DEFAULT NULL,
  `grupo_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alumnos`
--

INSERT INTO `alumnos` (`id`, `nombre`, `matricula`, `contraseña`, `grupo_id`) VALUES
(1, 'Juan Pérez', 'A001', '12345', 1),
(2, 'María López', 'A002', '12345', 2),
(3, 'Carlos Ruiz', 'A003', '12345', 3),
(4, 'Ana Torres', 'A004', '12345', 4),
(5, 'Isabel', '202400261', '123', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `grupos`
--

CREATE TABLE `grupos` (
  `id` int(11) NOT NULL,
  `nombre_grupo` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `grupos`
--

INSERT INTO `grupos` (`id`, `nombre_grupo`) VALUES
(1, '23AM'),
(2, '23BM'),
(3, '66AM'),
(4, '26 AM'),
(20, '45AM');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `horarios`
--

CREATE TABLE `horarios` (
  `id` int(11) NOT NULL,
  `maestro_id` int(11) DEFAULT NULL,
  `dia` varchar(20) DEFAULT NULL,
  `hora` time DEFAULT NULL,
  `aula` varchar(20) DEFAULT NULL,
  `grupo` varchar(20) DEFAULT NULL,
  `materia_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `horarios`
--

INSERT INTO `horarios` (`id`, `maestro_id`, `dia`, `hora`, `aula`, `grupo`, `materia_id`) VALUES
(139, NULL, 'Lunes', '07:00:00', 'TRANS', NULL, 4),
(314, 12, 'Lunes', '08:00:00', 'TRNS', '23BM', 10),
(315, 12, 'Lunes', '09:00:00', 'TRNS', '23BM', 10),
(316, 12, 'Martes', '07:00:00', 'TRNS', '23BM', 10),
(317, 12, 'Martes', '08:00:00', 'TRNS', '23BM', 10),
(318, 12, 'Miércoles', '08:00:00', 'L15', '', 10),
(319, 12, 'Miércoles', '09:00:00', 'L15', '', 10),
(339, 14, 'Miércoles', '11:00:00', 'A4', '23AM', 12),
(340, 14, 'Miércoles', '12:00:00', 'A4', '23AM', 12),
(341, 14, 'Miércoles', '13:00:00', 'A4', '23BM', 12),
(342, 14, 'Jueves', '11:00:00', 'A4', '23AM', 12),
(343, 14, 'Jueves', '12:00:00', 'A4', '23BM', 12),
(344, 14, 'Jueves', '13:00:00', 'A4', '23BM', 12),
(345, 14, 'Viernes', '12:00:00', 'A4', '23AM', 12),
(346, 14, 'Viernes', '13:00:00', 'A4', '23BM', 12),
(347, 15, 'Lunes', '08:00:00', '', '23AM', 5),
(348, 15, 'Lunes', '09:00:00', '', '23AM', 5),
(349, 15, 'Lunes', '11:00:00', 'L15', '23BM', 11),
(350, 15, 'Lunes', '12:00:00', 'L15', '23AM', 11),
(351, 15, 'Lunes', '13:00:00', 'L15', '23AM', 11),
(352, 15, 'Martes', '09:00:00', 'L15', '23AM', 11),
(353, 15, 'Martes', '10:00:00', 'L15', '23AM', 11),
(354, 15, 'Martes', '11:00:00', 'L15', '23BM', 11),
(355, 15, 'Miércoles', '08:00:00', 'A4', '23AM', 5),
(356, 15, 'Miércoles', '09:00:00', 'A4', '23AM', 5),
(357, 15, 'Jueves', '11:00:00', '', '', 19),
(358, 15, 'Jueves', '12:00:00', '', '', 19),
(359, 15, 'Jueves', '13:00:00', 'L15', '23AM', 5),
(360, 15, 'Viernes', '08:00:00', 'A4', '23BM', 11),
(361, 15, 'Viernes', '09:00:00', 'A4', '23BM', 11),
(362, 15, 'Viernes', '10:00:00', 'L15', '23AM', 5),
(363, 15, 'Viernes', '11:00:00', 'L15', '23AM', 5),
(364, 16, 'Lunes', '13:00:00', 'TIBM', '69AV', 20),
(365, 16, 'Lunes', '14:00:00', 'TIBM', '69AV', 20),
(366, 16, 'Martes', '09:00:00', '', '', 21),
(367, 16, 'Martes', '10:00:00', '', '', 21),
(368, 16, 'Martes', '11:00:00', '', '', 22),
(369, 16, 'Miércoles', '09:00:00', '', '', 22),
(370, 16, 'Miércoles', '10:00:00', '', '', 23),
(371, 16, 'Miércoles', '11:00:00', '', '', 23),
(372, 16, 'Miércoles', '12:00:00', 'TIBM', '69AV', 20),
(373, 16, 'Miércoles', '13:00:00', 'TIBM', '69AV', 20),
(374, 16, 'Jueves', '13:00:00', 'TIBM', '69AV', 20),
(375, 13, 'Lunes', '07:00:00', 'A4', '26AM', 1),
(376, 13, 'Lunes', '08:00:00', 'A4', '26AM', 1),
(377, 13, 'Lunes', '09:00:00', 'A4', '26BM', 1),
(378, 13, 'Lunes', '10:00:00', 'A4', '26BM', 1),
(379, 13, 'Lunes', '12:00:00', 'A6', '23BM', 3),
(380, 13, 'Martes', '07:00:00', 'A4', '26AM', 1),
(381, 13, 'Martes', '08:00:00', 'A4', '26BM', 1),
(382, 13, 'Miércoles', '07:00:00', 'TRNS', '26AM', 1),
(383, 13, 'Miércoles', '08:00:00', 'TRNS', '26BM', 1),
(384, 13, 'Miércoles', '09:00:00', 'TRNS', '26BM', 1),
(385, 13, 'Miércoles', '11:00:00', 'L15', '23BM', 18),
(386, 13, 'Miércoles', '12:00:00', 'TRNS', '23AM', 3),
(387, 13, 'Jueves', '07:00:00', 'TRNS', '23BM', 3),
(388, 13, 'Jueves', '08:00:00', 'TRNS', '23BM', 3),
(389, 13, 'Jueves', '09:00:00', 'TRNS', '23AM', 3),
(390, 13, 'Jueves', '10:00:00', 'TRNS', '23AM', 3),
(391, 13, 'Viernes', '07:00:00', 'L15', '23AM', 3),
(392, 13, 'Viernes', '08:00:00', 'L15', '23AM', 3),
(393, 13, 'Viernes', '09:00:00', 'TRNS', '26AM', 1),
(497, 11, 'Lunes', '07:00:00', 'MAC', '24AM', 17),
(498, 11, 'Lunes', '09:00:00', 'A12', '66AM', 17),
(499, 11, 'Martes', '09:00:00', 'A14', '66AM', 17),
(500, 11, 'Martes', '10:00:00', 'A14', '66AM', 17),
(501, 11, 'Miércoles', '10:00:00', 'A12', '66AM', 17),
(502, 11, 'Miércoles', '11:00:00', 'A12', '66AM', 17),
(503, 11, 'Viernes', '10:00:00', 'A12', '66AM', 17),
(504, 11, 'Viernes', '11:00:00', 'A12', '66AM', 17),
(505, 10, 'Lunes', '07:00:00', 'MAC', '24AM', 4),
(506, 10, 'Lunes', '10:00:00', 'A6', '23BM', 13),
(507, 10, 'Lunes', '11:00:00', 'A6', '23AM', 14),
(508, 10, 'Lunes', '13:00:00', 'A6', '23BM', 6),
(509, 10, 'Martes', '09:00:00', 'TRNS', '23BM', 5),
(510, 10, 'Martes', '10:00:00', 'TRNS', '23BM', 5),
(511, 10, 'Martes', '11:00:00', 'TRNS', '23AM', 15),
(512, 10, 'Martes', '12:00:00', 'L15', '23BM', 6),
(513, 10, 'Martes', '13:00:00', 'L15', '23BM', 4),
(514, 10, 'Miércoles', '07:00:00', 'A4', '23BM', 4),
(515, 10, 'Miércoles', '10:00:00', 'L15', '23BM', 5),
(516, 10, 'Jueves', '09:00:00', 'A4', '23BM', 6),
(517, 10, 'Jueves', '10:00:00', 'A4', '23BM', 5),
(518, 10, 'Jueves', '11:00:00', 'A4', '23BM', 5),
(519, 10, 'Jueves', '12:00:00', 'L15', '23AM', 14),
(520, 10, 'Viernes', '07:00:00', 'A4', '23BM', 5),
(521, 10, 'Viernes', '10:00:00', 'TRNS', '23BM', 6),
(522, 10, 'Viernes', '11:00:00', 'TRNS', '23BM', 4),
(523, 10, 'Viernes', '12:00:00', 'TRNS', '23BM', 4),
(524, 10, 'Viernes', '13:00:00', 'L15', '23AM', 14);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `horarios_grupos`
--

CREATE TABLE `horarios_grupos` (
  `id` int(11) NOT NULL,
  `grupo_id` int(11) NOT NULL,
  `maestro_id` int(11) DEFAULT NULL,
  `dia` varchar(20) NOT NULL,
  `hora` time NOT NULL,
  `aula` varchar(20) NOT NULL,
  `materia_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `horarios_grupos`
--

INSERT INTO `horarios_grupos` (`id`, `grupo_id`, `maestro_id`, `dia`, `hora`, `aula`, `materia_id`) VALUES
(397, 2, 10, 'Lunes', '07:00:00', 'TRANS', 4),
(398, 2, 12, 'Lunes', '08:00:00', 'TRNS', 10),
(399, 2, 12, 'Lunes', '09:00:00', 'TRNS', 10),
(400, 2, 10, 'Lunes', '10:00:00', 'A6', 5),
(401, 2, 15, 'Lunes', '11:00:00', 'L15', 11),
(402, 2, 13, 'Lunes', '12:00:00', 'A6', 3),
(403, 2, 10, 'Lunes', '13:00:00', 'A6', 6),
(404, 2, 12, 'Martes', '07:00:00', 'TRNS', 10),
(405, 2, 12, 'Martes', '08:00:00', 'TRNS', 10),
(406, 2, 10, 'Martes', '09:00:00', 'TRNS', 5),
(407, 2, 10, 'Martes', '10:00:00', 'TRNS', 5),
(408, 2, 15, 'Martes', '11:00:00', 'L15', 11),
(409, 2, 10, 'Martes', '12:00:00', 'L15', 6),
(410, 2, 10, 'Martes', '13:00:00', 'L15', 4),
(411, 2, 10, 'Miércoles', '07:00:00', 'A4', 4),
(412, 2, 12, 'Miércoles', '08:00:00', 'L15', 10),
(413, 2, 12, 'Miércoles', '09:00:00', 'L15', 10),
(414, 2, 10, 'Miércoles', '10:00:00', 'L15', 5),
(415, 2, 13, 'Miércoles', '11:00:00', 'L15', 3),
(416, 2, 13, 'Miércoles', '12:00:00', 'L15', 3),
(417, 2, 14, 'Miércoles', '13:00:00', 'A4', 12),
(418, 2, 13, 'Jueves', '07:00:00', 'TRNS', 3),
(419, 2, 13, 'Jueves', '08:00:00', 'TRNS', 3),
(420, 2, 10, 'Jueves', '09:00:00', 'A4', 6),
(421, 2, 10, 'Jueves', '10:00:00', 'A4', 5),
(422, 2, 10, 'Jueves', '11:00:00', 'A4', 5),
(423, 2, 14, 'Jueves', '12:00:00', 'A4', 12),
(424, 2, 14, 'Jueves', '13:00:00', 'A4', 12),
(425, 2, 10, 'Viernes', '07:00:00', 'A4', 5),
(426, 2, 15, 'Viernes', '08:00:00', 'A4', 11),
(427, 2, 15, 'Viernes', '09:00:00', 'A4', 11),
(428, 2, 10, 'Viernes', '10:00:00', 'TRNS', 6),
(429, 2, 10, 'Viernes', '11:00:00', 'TRNS', 4),
(430, 2, 10, 'Viernes', '12:00:00', 'TRNS', 4),
(431, 2, 14, 'Viernes', '13:00:00', 'A4', 12),
(452, 1, 10, 'Lunes', '07:00:00', 'TRANS', 4),
(453, 1, 12, 'Lunes', '08:00:00', 'TRNS', 10),
(454, 1, 10, 'Lunes', '09:00:00', 'A12', 16);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `maestros`
--

CREATE TABLE `maestros` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `usuario` varchar(50) DEFAULT NULL,
  `contrasena` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `maestros`
--

INSERT INTO `maestros` (`id`, `nombre`, `usuario`, `contrasena`) VALUES
(10, 'RUIZ HERNANDEZ RICARDO ARMANDO', 'ricardo', '123'),
(11, 'POOT MEDINA JOSE AZAEL', 'azael', '123'),
(12, 'RODRIGUEZ SANTIAGO JUAN MANUEL', 'manuel', '123'),
(13, 'BERNAL GOMEZ FATIMA', 'fatima', '123'),
(14, 'ANDRADE MEX AMARAINI NOEMI', 'amaraini', '123'),
(15, 'ZAVALA AMEZCUA EVA MIRELLE', 'eva', '123'),
(16, 'CORAL GONGORA JOSE ADRIAN', 'jose', '123');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `materias`
--

CREATE TABLE `materias` (
  `id` int(11) NOT NULL,
  `materia` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `materias`
--

INSERT INTO `materias` (`id`, `materia`) VALUES
(1, 'INGLES VI'),
(2, ' INGLES VI  '),
(3, 'INGLES III'),
(4, 'BASE DE DATOS'),
(5, 'PROGRAMACION ORIENTADA A OBJETOS'),
(6, 'PROYECTO INTEGRADOR 1'),
(7, 'MATEMATICAS PARA INGENIERIA II'),
(8, 'MATEMATICAS PARA INGERNIERIA II'),
(10, 'TOPICOS DE CALIDAD PARA EL DISEñO DE SOFTWARE'),
(11, 'CALCULO INTEGRAL'),
(12, 'DESARROLLO DEL PENSAMIENTO Y TOMA DE DECISIONES'),
(13, 'PROGRAMACION ORIENTADA  A OBJETOS'),
(14, 'PROYECTO INTEGRADOR I'),
(15, 'PROYECTO INTEGRADO I'),
(16, 'MATEMÁTICAS PATRA LA INGENIERIA II'),
(17, 'MATEMÁTICAS PARA LA INGENIERIA II'),
(18, 'INGLÉS II'),
(19, 'TUTORÍA'),
(20, 'APLICACIÓN DEL PROCESAMIENTO DE SEÑALES'),
(21, 'TUTORÍA IX'),
(22, 'ESTANCIAS I Y II'),
(23, 'ESTADÍAS');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `matricula` (`matricula`),
  ADD KEY `grupo_id` (`grupo_id`);

--
-- Indices de la tabla `grupos`
--
ALTER TABLE `grupos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `horarios`
--
ALTER TABLE `horarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `maestro_id` (`maestro_id`),
  ADD KEY `fk_materia` (`materia_id`);

--
-- Indices de la tabla `horarios_grupos`
--
ALTER TABLE `horarios_grupos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `grupo_id` (`grupo_id`);

--
-- Indices de la tabla `maestros`
--
ALTER TABLE `maestros`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `materias`
--
ALTER TABLE `materias`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `grupos`
--
ALTER TABLE `grupos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de la tabla `horarios`
--
ALTER TABLE `horarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=525;

--
-- AUTO_INCREMENT de la tabla `horarios_grupos`
--
ALTER TABLE `horarios_grupos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=455;

--
-- AUTO_INCREMENT de la tabla `maestros`
--
ALTER TABLE `maestros`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `materias`
--
ALTER TABLE `materias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `alumnos`
--
ALTER TABLE `alumnos`
  ADD CONSTRAINT `alumnos_ibfk_1` FOREIGN KEY (`grupo_id`) REFERENCES `grupos` (`id`);

--
-- Filtros para la tabla `horarios`
--
ALTER TABLE `horarios`
  ADD CONSTRAINT `fk_materia` FOREIGN KEY (`materia_id`) REFERENCES `materias` (`id`),
  ADD CONSTRAINT `horarios_ibfk_1` FOREIGN KEY (`maestro_id`) REFERENCES `maestros` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `horarios_grupos`
--
ALTER TABLE `horarios_grupos`
  ADD CONSTRAINT `horarios_grupos_ibfk_1` FOREIGN KEY (`grupo_id`) REFERENCES `grupos` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
