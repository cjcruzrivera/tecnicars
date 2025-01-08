-- phpMyAdmin SQL Dump
-- version 4.9.5
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Versión del servidor: 10.3.27-MariaDB-cll-lve
-- Versión de PHP: 7.3.6
SET
    SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

SET
    AUTOCOMMIT = 0;

START TRANSACTION;

SET
    time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */
;

/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */
;

/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */
;

/*!40101 SET NAMES utf8mb4 */
;

--
-- Base de datos: `ventas_tecnicars`
--
-- CREATE DATABASE ventas_tecnicars;
-- --------------------------------------------------------
--
-- Estructura de tabla para la tabla `usuarios`
--
DROP TABLE IF EXISTS `usuarios`;

CREATE TABLE `usuarios` (
    `id` int(10) NOT NULL,
    `username` varchar(50) NOT NULL,
    `password` varchar(50) NOT NULL,
    `fullname` varchar(70) NOT NULL,
    `role` varchar(50) NOT NULL,
    `status` BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE = MyISAM DEFAULT CHARSET = latin1;

-- Indices de la tabla `usuarios`
--
ALTER TABLE
    `usuarios`
ADD
    PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE
    `usuarios`
MODIFY
    `id` int(10) NOT NULL AUTO_INCREMENT,
    AUTO_INCREMENT = 0;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */
;

/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */
;

/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */
;

INSERT INTO
    `usuarios` (`username`, `password`, `fullname`)
VALUES
    (
        'admin',
        '25d55ad283aa400af464c76d713c07ad',
        'Camilo Cruz'
    ),
    (
        'operario',
        '25d55ad283aa400af464c76d713c07ad',
        'Usuario Operario'
    );

-- ------------------------------------------------------
DROP TABLE IF EXISTS `servicios`;

CREATE TABLE `servicios` (
    `id` int(10) NOT NULL,
    `nombre` varchar(50) NOT NULL,
    `descripcion` varchar(50) NOT NULL,
    `status` BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE = MyISAM DEFAULT CHARSET = latin1;

-- Indices de la tabla `servicios`
--
ALTER TABLE
    `servicios`
ADD
    PRIMARY KEY (`id`);

ALTER TABLE
    `servicios`
MODIFY
    `id` int(10) NOT NULL AUTO_INCREMENT,
    AUTO_INCREMENT = 0;

COMMIT;

-- --------------------------------------------------------

DROP TABLE IF EXISTS `ventas`;

-- placa, servicio, fecha, precio, hora_entrada, hora_salida_provista, hora_entrega, estado

CREATE TABLE `ventas` (
    `id` int(10) NOT NULL,
    `placa` varchar(50) NOT NULL,
    `servicio` int(10) NOT NULL,
    `precio` int(50) NOT NULL,
    `hora_entrada` datetime NOT NULL,
    `hora_salida_prevista` datetime NOT NULL,
    `hora_entrega` datetime,
    `estado` varchar(50) NOT NULL,
    `operario` int(10) NOT NULL,
    `fecha_creacion` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = MyISAM DEFAULT CHARSET = latin1;

-- Indices de la tabla `ventas`
--
ALTER TABLE
    `ventas`
ADD
    PRIMARY KEY (`id`);

ALTER TABLE
    `ventas`
MODIFY
    `id` int(10) NOT NULL AUTO_INCREMENT,
    AUTO_INCREMENT = 0;

COMMIT;

-- fk to servicios

ALTER TABLE
    `ventas`
ADD
    FOREIGN KEY (`servicio`) REFERENCES `servicios` (`id`);

-- fk to usuarios

ALTER TABLE
    `ventas`
ADD
    FOREIGN KEY (`operario`) REFERENCES `usuarios` (`id`);


COMMIT;

-- --------------------------------------------------------