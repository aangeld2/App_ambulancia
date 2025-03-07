-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 14-10-2024 a las 00:27:56
-- Versión del servidor: 8.0.36
-- Versión de PHP: 8.2.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `ambulance_service`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ambulances`
--

CREATE TABLE `ambulances` (
  `id` int NOT NULL,
  `ambulance_name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `status` enum('available','in service','busy') COLLATE utf8mb4_general_ci NOT NULL,
  `auxiliary_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ambulances`
--

INSERT INTO `ambulances` (`id`, `ambulance_name`, `latitude`, `longitude`, `status`, `auxiliary_id`) VALUES
(1, 'Ambulancia 1', 22.75300000, -102.51500000, 'available', 9),
(2, 'Ambulancia 2', 22.76300000, -102.52500000, 'in service', NULL),
(3, 'Ambulancia 3', 22.77300000, -102.53500000, 'available', NULL),
(4, 'Ambulancia 4', 22.72319300, -102.48588800, 'busy', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `assignments`
--

CREATE TABLE `assignments` (
  `id` int NOT NULL,
  `ambulance_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `incident_lat` decimal(10,8) NOT NULL,
  `incident_lng` decimal(11,8) NOT NULL,
  `incident_description` text COLLATE utf8mb4_general_ci NOT NULL,
  `caller_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `ambulance_lat` decimal(10,8) NOT NULL,
  `ambulance_lng` decimal(11,8) NOT NULL,
  `incident_time` datetime NOT NULL,
  `ambulance_id` int DEFAULT NULL,
  `auxiliary_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `assignments`
--

INSERT INTO `assignments` (`id`, `ambulance_name`, `incident_lat`, `incident_lng`, `incident_description`, `caller_name`, `created_at`, `ambulance_lat`, `ambulance_lng`, `incident_time`, `ambulance_id`, `auxiliary_id`) VALUES
(9, 'Ambulancia 1', 22.73771520, -102.49175040, 'fak', 'aaaaa', '2024-10-13 22:26:50', 22.75300000, -102.51500000, '2024-10-13 22:26:46', 1, 9);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `incident_reports`
--

CREATE TABLE `incident_reports` (
  `id` int NOT NULL,
  `caller_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `incident_description` text COLLATE utf8mb4_general_ci NOT NULL,
  `incident_time` datetime NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `ambulance_auxiliary_contacted` tinyint(1) DEFAULT '0',
  `communication_details` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `incident_reports`
--

INSERT INTO `incident_reports` (`id`, `caller_name`, `incident_description`, `incident_time`, `latitude`, `longitude`, `ambulance_auxiliary_contacted`, `communication_details`) VALUES
(5, 'angeL1', 'fasdfasdfasd', '2024-10-07 02:57:31', 19.43262960, -99.13317850, 1, NULL),
(6, 'D', 'FADFASDSF', '2024-10-07 03:03:13', 22.35111480, 78.66774280, 1, NULL),
(7, 'angel', 'FDASFDAFD', '2024-10-07 05:18:14', 35.00007400, 104.99992700, 0, NULL),
(8, 'D', 'dfsdaSD', '2024-10-12 17:36:08', 22.76976940, -102.57377710, 0, NULL),
(9, 'aaaaa', 'fak', '2024-10-13 01:12:10', 22.73771520, -102.49175040, 0, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `radio_instructions`
--

CREATE TABLE `radio_instructions` (
  `id` int NOT NULL,
  `incident_id` int NOT NULL,
  `instructions` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `radio_instructions`
--

INSERT INTO `radio_instructions` (`id`, `incident_id`, `instructions`, `created_at`) VALUES
(1, 6, 'FADSF', '2024-10-07 03:58:13'),
(2, 6, 'DFASF', '2024-10-07 04:01:51'),
(3, 6, '', '2024-10-07 04:02:22'),
(4, 5, '', '2024-10-07 04:02:25'),
(5, 5, '', '2024-10-07 05:27:26');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `user_type` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `user_type`) VALUES
(4, 'usuario_prueba', '$2y$10$dWrG6ylJsjr0mmuzLWwSMOp.fXSJDH7R7St5qiYEZDtB4XWBTQFQS', 1),
(5, 'operario', '$2y$10$Dtd1Wrk6/K2.w6uUwehy0ORtnMskXTYSe97mWs0SaOQyxRgrfyUtK', 2),
(6, 'logistica', '$2y$10$CmCOZcUsFEBSF17oKmPIZuNb4mOM5/bcC70l9DxdEWENmbC2vJ02W', 3),
(7, 'radio', '$2y$10$eu5u3p7ny2whuhvHas.DjOch.8DGuXhMjJuWpYt8lsqerw.SxRLHO', 4),
(8, 'asistente', '$2y$10$xZ9bJp7f5gkfqXIBkQehIeTHqQMWnLo9PJXSAdQ4GbxFMWODMHX0a', 1),
(9, 'auxiliar1', '$2y$10$Nu5HcufBaoTK4WMivSO4XORFd1VD1ZphGADZRkXGIyC/5hLbBISDa', 5),
(10, 'auxiliar3', '$2y$10$qzyO7E8JQ7v0p7DNQwIGiODwD7/KgJ7FhIstNfNi.SqfmuKemAOEm', 5);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `ambulances`
--
ALTER TABLE `ambulances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `auxiliary_id` (`auxiliary_id`);

--
-- Indices de la tabla `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ambulance_id` (`ambulance_id`),
  ADD KEY `auxiliary_id` (`auxiliary_id`);

--
-- Indices de la tabla `incident_reports`
--
ALTER TABLE `incident_reports`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `radio_instructions`
--
ALTER TABLE `radio_instructions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `incident_id` (`incident_id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `ambulances`
--
ALTER TABLE `ambulances`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `assignments`
--
ALTER TABLE `assignments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `incident_reports`
--
ALTER TABLE `incident_reports`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `radio_instructions`
--
ALTER TABLE `radio_instructions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `ambulances`
--
ALTER TABLE `ambulances`
  ADD CONSTRAINT `ambulances_ibfk_1` FOREIGN KEY (`auxiliary_id`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `assignments`
--
ALTER TABLE `assignments`
  ADD CONSTRAINT `assignments_ibfk_1` FOREIGN KEY (`ambulance_id`) REFERENCES `ambulances` (`id`),
  ADD CONSTRAINT `assignments_ibfk_2` FOREIGN KEY (`auxiliary_id`) REFERENCES `ambulances` (`auxiliary_id`),
  ADD CONSTRAINT `assignments_ibfk_3` FOREIGN KEY (`auxiliary_id`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `radio_instructions`
--
ALTER TABLE `radio_instructions`
  ADD CONSTRAINT `radio_instructions_ibfk_1` FOREIGN KEY (`incident_id`) REFERENCES `incident_reports` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
