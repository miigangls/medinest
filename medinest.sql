-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 31-01-2021 a las 16:22:40
-- Versión del servidor: 8.0.23
-- Versión de PHP: 7.4.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `medinestdb`
--
CREATE DATABASE IF NOT EXISTS `medinestdb` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `medinestdb`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('administrador','secretaria','doctor') NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Miguel Angel', 'admin@medinest.com', '$2y$10$PhkpmzE3.E3YUQLqZ6D9du/fTD91dNBKU9JEDePGY3gMve7PBr/Na', 'administrador', '2021-01-02 10:00:00'),
(2, 'Paola Andrade', 'secretaria@medinest.com', '$2y$10$PhkpmzE3.E3YUQLqZ6D9du/fTD91dNBKU9JEDePGY3gMve7PBr/Na', 'secretaria', '2021-01-09 11:00:00'),
(3, 'Laura Jiménez', 'laura.jimenez@medinest.com', '$2y$10$PhkpmzE3.E3YUQLqZ6D9du/fTD91dNBKU9JEDePGY3gMve7PBr/Na', 'doctor', '2021-01-09 11:10:00'),
(4, 'Andrés Cárdenas', 'andres.cardenas@medinest.com', '$2y$10$PhkpmzE3.E3YUQLqZ6D9du/fTD91dNBKU9JEDePGY3gMve7PBr/Na', 'doctor', '2021-01-09 11:12:00'),
(5, 'Valentina Ríos', 'valentina.rios@medinest.com', '$2y$10$PhkpmzE3.E3YUQLqZ6D9du/fTD91dNBKU9JEDePGY3gMve7PBr/Na', 'doctor', '2021-01-09 11:14:00'),
(6, 'Sebastián Molina', 'sebastian.molina@medinest.com', '$2y$10$PhkpmzE3.E3YUQLqZ6D9du/fTD91dNBKU9JEDePGY3gMve7PBr/Na', 'doctor', '2021-01-09 11:16:00'),
(7, 'Carolina Peña', 'carolina.pena@medinest.com', '$2y$10$PhkpmzE3.E3YUQLqZ6D9du/fTD91dNBKU9JEDePGY3gMve7PBr/Na', 'doctor', '2021-01-09 11:18:00'),
(8, 'Felipe Gutiérrez', 'felipe.gutierrez@medinest.com', '$2y$10$PhkpmzE3.E3YUQLqZ6D9du/fTD91dNBKU9JEDePGY3gMve7PBr/Na', 'doctor', '2021-01-09 11:20:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consultorios`
--

DROP TABLE IF EXISTS `consultorios`;
CREATE TABLE `consultorios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `consultorios`
--

INSERT INTO `consultorios` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Medicina General', 'Atención primaria, diagnóstico general y remisión a especialistas.', '2021-01-02 10:30:00'),
(2, 'Cardiología', 'Salud del corazón: electrocardiogramas, hipertensión y chequeos cardiovasculares.', '2021-01-02 10:30:00'),
(3, 'Pediatría', 'Cuidado integral de la salud de bebés, niños y adolescentes.', '2021-01-02 10:30:00'),
(4, 'Dermatología', 'Diagnóstico y tratamiento de enfermedades de la piel, cabello y uñas.', '2021-01-02 10:30:00'),
(5, 'Odontología', 'Salud bucal: limpiezas, ortodoncia, endodoncia y estética dental.', '2021-01-02 10:30:00'),
(6, 'Oftalmología', 'Salud visual: exámenes de la vista, cataratas y cirugía refractiva.', '2021-01-02 10:30:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `doctors`
--

DROP TABLE IF EXISTS `doctors`;
CREATE TABLE `doctors` (
  `id` int NOT NULL AUTO_INCREMENT,
  `consultorio_id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `bio` text,
  `work_start` time NOT NULL DEFAULT '08:00:00',
  `work_end` time NOT NULL DEFAULT '17:00:00',
  `slot_minutes` int NOT NULL DEFAULT 30,
  `status` enum('activo','inactivo') NOT NULL DEFAULT 'activo',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `consultorio_id` (`consultorio_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `doctors_ibfk_1` FOREIGN KEY (`consultorio_id`) REFERENCES `consultorios` (`id`),
  CONSTRAINT `doctors_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `doctors`
--

INSERT INTO `doctors` (`id`, `consultorio_id`, `user_id`, `name`, `email`, `phone`, `bio`, `work_start`, `work_end`, `slot_minutes`, `status`, `created_at`) VALUES
(1, 1, 3, 'Dra. Laura Jiménez', 'laura.jimenez@medinest.com', '3104567890', 'Médica general con 12 años de experiencia en atención primaria y medicina preventiva.', '08:00:00', '16:00:00', 30, 'activo', '2021-01-09 11:10:00'),
(2, 2, 4, 'Dr. Andrés Cárdenas', 'andres.cardenas@medinest.com', '3112345567', 'Cardiólogo intervencionista, especialista en hipertensión y rehabilitación cardiaca.', '07:00:00', '15:00:00', 45, 'activo', '2021-01-09 11:12:00'),
(3, 3, 5, 'Dra. Valentina Ríos', 'valentina.rios@medinest.com', '3129876543', 'Pediatra enfocada en neonatología y control de crecimiento y desarrollo.', '08:00:00', '17:00:00', 30, 'activo', '2021-01-09 11:14:00'),
(4, 4, 6, 'Dr. Sebastián Molina', 'sebastian.molina@medinest.com', '3137654321', 'Dermatólogo clínico y estético, tratamiento de acné, psoriasis y alergias cutáneas.', '09:00:00', '17:00:00', 20, 'activo', '2021-01-09 11:16:00'),
(5, 5, 7, 'Dra. Carolina Peña', 'carolina.pena@medinest.com', '3141122334', 'Odontóloga general y ortodoncista, diseño de sonrisa y rehabilitación oral.', '08:00:00', '18:00:00', 45, 'activo', '2021-01-09 11:18:00'),
(6, 6, 8, 'Dr. Felipe Gutiérrez', 'felipe.gutierrez@medinest.com', '3156677889', 'Oftalmólogo con experiencia en cirugía de cataratas y corrección visual láser.', '08:00:00', '16:00:00', 30, 'activo', '2021-01-09 11:20:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `patients`
--

DROP TABLE IF EXISTS `patients`;
CREATE TABLE `patients` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `document` varchar(30) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `patients`
--

INSERT INTO `patients` (`id`, `name`, `email`, `phone`, `document`, `birth_date`, `created_at`) VALUES
(1, 'Camila Torres', 'camila.torres@gmail.com', '3001112233', '1020304050', '1992-03-14', '2021-01-05 09:00:00'),
(2, 'Julián Ramírez', 'julian.ramirez@hotmail.com', '3002223344', '1020304051', '1985-11-02', '2021-01-07 10:30:00'),
(3, 'Mariana López', 'mariana.lopez@gmail.com', '3003334455', '1020304052', '1998-06-21', '2021-01-13 14:15:00'),
(4, 'Santiago Herrera', 'santiago.herrera@outlook.com', '3004445566', '1020304053', '1979-01-30', '2021-01-15 11:00:00'),
(5, 'Isabella Castro', 'isabella.castro@gmail.com', '3005556677', '1020304054', '2015-09-08', '2021-01-11 16:45:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `appointments`
--

DROP TABLE IF EXISTS `appointments`;
CREATE TABLE `appointments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `doctor_id` int NOT NULL,
  `patient_id` int NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `status` enum('pendiente','confirmada','completada','cancelada') NOT NULL DEFAULT 'pendiente',
  `notes` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `doctor_id` (`doctor_id`),
  KEY `patient_id` (`patient_id`),
  CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`),
  CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `appointments`
--

INSERT INTO `appointments` (`id`, `code`, `doctor_id`, `patient_id`, `date`, `time`, `reason`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'CITA-2021-0001', 1, 1, '2021-01-06', '08:00:00', 'Chequeo general anual', 'completada', 'Paciente en buen estado general. Se ordenan exámenes de rutina.', '2021-01-05 09:05:00', '2021-01-06 09:10:00'),
(2, 'CITA-2021-0002', 2, 2, '2021-01-08', '07:45:00', 'Control de hipertensión', 'completada', 'Presión controlada. Continuar medicación actual.', '2021-01-07 10:35:00', '2021-01-08 08:40:00'),
(3, 'CITA-2021-0003', 3, 5, '2021-01-12', '10:30:00', 'Control de crecimiento y desarrollo', 'completada', 'Desarrollo acorde a la edad. Próximo control en 6 meses.', '2021-01-11 17:20:00', '2021-01-12 11:15:00'),
(4, 'CITA-2021-0004', 4, 3, '2021-01-14', '09:20:00', 'Manchas en la piel del rostro', 'completada', 'Dermatitis leve. Se formula crema tópica por 4 semanas.', '2021-01-13 14:20:00', '2021-01-14 10:00:00'),
(5, 'CITA-2021-0005', 5, 4, '2021-01-16', '14:30:00', 'Limpieza dental y valoración', 'completada', 'Limpieza realizada. Se programa ortodoncia.', '2021-01-15 11:05:00', '2021-01-16 15:30:00'),
(6, 'CITA-2021-0006', 6, 1, '2021-01-19', '11:00:00', 'Examen de la vista', 'completada', 'Miopía leve. Fórmula para gafas entregada.', '2021-01-16 10:00:00', '2021-01-19 11:45:00'),
(7, 'CITA-2021-0007', 2, 4, '2021-01-22', '08:30:00', 'Electrocardiograma de control', 'cancelada', 'El paciente canceló por viaje. Reprogramar.', '2021-01-18 15:20:00', '2021-01-21 09:00:00'),
(8, 'CITA-2021-0008', 1, 3, '2021-01-26', '09:30:00', 'Dolor de garganta persistente', 'completada', 'Faringitis viral. Manejo sintomático.', '2021-01-23 08:45:00', '2021-01-26 10:10:00'),
(9, 'CITA-2021-0009', 3, 5, '2021-01-28', '14:00:00', 'Vacunación esquema regular', 'completada', 'Vacuna aplicada sin novedad.', '2021-01-25 12:00:00', '2021-01-28 14:40:00'),
(10, 'CITA-2021-0010', 5, 2, '2021-02-02', '16:15:00', 'Dolor en muela del juicio', 'confirmada', NULL, '2021-01-29 17:10:00', '2021-01-30 09:00:00'),
(11, 'CITA-2021-0011', 1, 1, '2021-02-04', '10:00:00', 'Entrega de resultados de laboratorio', 'confirmada', NULL, '2021-01-30 10:15:00', '2021-01-30 11:00:00'),
(12, 'CITA-2021-0012', 6, 3, '2021-02-06', '09:00:00', 'Control post cirugía láser', 'pendiente', NULL, '2021-01-31 13:25:00', '2021-01-31 13:25:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inicio`
--

DROP TABLE IF EXISTS `inicio`;
CREATE TABLE `inicio` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(150) NOT NULL,
  `subtitulo` varchar(255) DEFAULT NULL,
  `descripcion` text,
  `telefono` varchar(50) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `horario` varchar(120) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `inicio`
--

INSERT INTO `inicio` (`id`, `titulo`, `subtitulo`, `descripcion`, `telefono`, `email`, `direccion`, `horario`) VALUES
(1, 'Tu salud, a un clic de distancia', 'Agenda tu cita médica en línea con los mejores especialistas.', 'En MediNest encuentras consultorios de medicina general y especialidades con agenda en línea: elige tu médico, la fecha y la hora que prefieras, y recibe tu confirmación al instante.', '+57 601 555 0134', 'contacto@medinest.com', 'Cra 15 # 93-47, Bogotá D.C.', 'Lun - Vie: 7:00 am - 6:00 pm');

--
-- AUTO_INCREMENT para las tablas volcadas
--
ALTER TABLE `users` AUTO_INCREMENT = 9;
ALTER TABLE `consultorios` AUTO_INCREMENT = 7;
ALTER TABLE `doctors` AUTO_INCREMENT = 7;
ALTER TABLE `patients` AUTO_INCREMENT = 6;
ALTER TABLE `appointments` AUTO_INCREMENT = 13;
ALTER TABLE `inicio` AUTO_INCREMENT = 2;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
