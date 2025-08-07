-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 07-08-2025 a las 15:58:01
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `trabajo`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carritos`
--

CREATE TABLE `carritos` (
  `id_carritos` int(11) NOT NULL,
  `id_usuarios` int(11) NOT NULL,
  `id_productos` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoria`
--

CREATE TABLE `categoria` (
  `camisetas` int(1) NOT NULL COMMENT 'camisetas',
  `gorras` int(2) NOT NULL COMMENT 'gorras'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `categoria`
--

INSERT INTO `categoria` (`camisetas`, `gorras`) VALUES
(0, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comentarios`
--

CREATE TABLE `comentarios` (
  `id_comentarios` int(11) NOT NULL,
  `comentario` varchar(256) NOT NULL,
  `id_usuarios` int(11) NOT NULL,
  `id_productos` int(11) NOT NULL,
  `fecha` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `comentarios`
--

INSERT INTO `comentarios` (`id_comentarios`, `comentario`, `id_usuarios`, `id_productos`, `fecha`) VALUES
(2, 'Camiseton', 8, 1, '2025-08-06'),
(3, 'Muy fachera', 8, 4, '2025-08-06'),
(4, 'Aguante los celtics', 7, 1, '2025-08-06'),
(5, 'Jordan es mejor', 9, 6, '2025-08-06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comprobante`
--

CREATE TABLE `comprobante` (
  `id_comprobantes` int(11) NOT NULL,
  `id_usuarios` int(11) NOT NULL,
  `monto` int(11) NOT NULL,
  `fecha` int(11) NOT NULL,
  `numero_de_operacion` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `favoritos`
--

CREATE TABLE `favoritos` (
  `id_favoritos` int(11) NOT NULL,
  `id_usuarios` int(11) NOT NULL,
  `id_productos` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `localidades`
--

CREATE TABLE `localidades` (
  `id_localidades` int(11) NOT NULL,
  `calle` varchar(64) NOT NULL,
  `piso` int(11) NOT NULL,
  `departamento` varchar(32) NOT NULL,
  `codigo_postal` int(11) NOT NULL,
  `zona` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `medios de pago`
--

CREATE TABLE `medios de pago` (
  `id_mediodepago` int(11) NOT NULL,
  `nombre_del_mediodepago` varchar(64) NOT NULL,
  `banco` varchar(64) NOT NULL,
  `id_banco` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `medios de pago`
--

INSERT INTO `medios de pago` (`id_mediodepago`, `nombre_del_mediodepago`, `banco`, `id_banco`) VALUES
(1, 'tarjeta debito', 'galicia', 0),
(2, 'tarjeta de crédito', 'frances', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_productos` int(11) NOT NULL,
  `id_usuarios` int(11) NOT NULL,
  `id_comprobantes` int(11) NOT NULL,
  `tipo_de_producto` varchar(64) NOT NULL,
  `id_favoritos` int(11) NOT NULL,
  `id_carritos` int(11) NOT NULL,
  `precio` smallint(12) NOT NULL,
  `detalle` varchar(64) NOT NULL,
  `foto_url` varchar(512) NOT NULL,
  `categoria` int(11) NOT NULL,
  `talle` int(11) NOT NULL,
  `color` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_productos`, `id_usuarios`, `id_comprobantes`, `tipo_de_producto`, `id_favoritos`, `id_carritos`, `precio`, `detalle`, `foto_url`, `categoria`, `talle`, `color`) VALUES
(1, 0, 0, 'Camiseta de los Angeles Lakers', 0, 0, 12000, 'Camiseta de basket personalizable de Los Angeles Lakers', 'img/los-angeles-lakers-nike-icon-swingman-jersey-custom-mens_ss4_p-11916415+u-1aqdnyx6ahug2jume5kq+v-464389f097174aa78cbeaf310bb5392d.jpg', 1, 1, 1),
(2, 0, 0, 'Camiseta de Miami Heat', 0, 0, 13000, 'Camiseta Basket numero 22 de Jimmy Butler de Miami Heat', 'img/miami-heat-nike-city-edition-swingman-jersey-jimmy-butler-mens_ss4_p-13300365+u-z5a4rpkoek755m69t6h5+v-6cbbb1b6ae484ac399e46bb207184136.jpg', 1, 1, 2),
(3, 0, 0, 'Camiseta Boston Celtics', 0, 0, 11500, 'Camiseta basket numero 0 de Jayson Tatum de Boston Celtics', 'img/boston-celtics-nike-icon-swingman-jersey-jayson-tatum-mens_ss4_p-11904831+u-rls9h59nafc4cayapi5+v-c1f71d1980544afb84393cfc87107d9e.jpg', 1, 2, 0),
(4, 0, 0, 'Gorra Lakers', 0, 0, 3500, 'Gorra Lakers ajustable ', 'https://az1.hatstoremedia.com/hatstore/images/190530992750_1/0/0/0/la-lakers-59fifty-black-fitted-new-era.jpg', 2, 2, 1),
(5, 0, 0, 'Gorra de Boston Celtics', 0, 0, 3500, 'Gorra de Boston Celtics ajustable ', 'https://tse1.mm.bing.net/th/id/OIP.kgy4LJayiSDcJUrv3JqWowHaHa?r=0&cb=thfvnext&rs=1&pid=ImgDetMain&o=7&rm=3', 2, 2, 0),
(6, 0, 0, 'Camiseta cavalliers', 0, 0, 15000, 'Camiseta cleveland cavalliers', 'https://http2.mlstatic.com/D_NQ_NP_936281-MLA48801153425_012022-V.jpg', 1, 0, 2),
(7, 0, 0, 'Camiseta de OKC', 0, 0, 20000, 'Camiseta de Oklahoma City Thunder de Shai Gilgeous-Alexander', 'https://tse2.mm.bing.net/th/id/OIP.jPR8Cnc92NiDh8meMN7xFgAAAA?r=0&cb=thfvnext&rs=1&pid=ImgDetMain&o=7&rm=3', 1, 0, 0),
(8, 0, 0, 'Camiseta de Golden State Warriors', 0, 0, 25000, 'Camiseta de GSW de Stephen Curry', 'https://images-na.ssl-images-amazon.com/images/I/51he4lOXFjL._AC_UL1001_.jpg', 1, 0, 0),
(9, 0, 0, 'Gorra de Denver Nuggets', 0, 0, 6000, 'Gorra de Denver Nuggets 2022', 'https://tse1.mm.bing.net/th/id/OIP.Sn1OiKpjePeyLoExl8J5PgHaHa?r=0&cb=thfvnext&rs=1&pid=ImgDetMain&o=7&rm=3', 2, 0, 0),
(10, 0, 0, 'Gorra de Milwaukee Bucks', 0, 0, 6200, 'Gorra de Milwaukee Bucks New Era', 'https://tse3.mm.bing.net/th/id/OIP.geR88aI-SZRlm--XJnzOUAHaHa?r=0&cb=thfvnext&rs=1&pid=ImgDetMain&o=7&rm=3', 2, 0, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `puntuacion`
--

CREATE TABLE `puntuacion` (
  `id_puntuacion` int(11) NOT NULL,
  `id_usuarios` int(11) NOT NULL,
  `id_productos` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(32) NOT NULL,
  `apellido` varchar(32) NOT NULL,
  `usuario` varchar(64) NOT NULL,
  `clave` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `nombre`, `apellido`, `usuario`, `clave`) VALUES
(7, 'Sebastian', 'Rodriguez', 'sebi', 'e10adc3949ba59abbe56e057f20f883e'),
(8, 'Milton', 'Delgado', 'Milton', '186f1efd9310e513f35f9d212ccd6331'),
(9, 'Adrian', 'Martinez', 'Maravilla', '3b4aae124ed338bf7dafeb28087c9e0b'),
(10, 'Devin', 'Booker', 'book', '202cb962ac59075b964b07152d234b70');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `carritos`
--
ALTER TABLE `carritos`
  ADD PRIMARY KEY (`id_carritos`);

--
-- Indices de la tabla `comentarios`
--
ALTER TABLE `comentarios`
  ADD PRIMARY KEY (`id_comentarios`),
  ADD KEY `fk_usuario_comentario` (`id_usuarios`),
  ADD KEY `fk_producto_comentario` (`id_productos`);

--
-- Indices de la tabla `comprobante`
--
ALTER TABLE `comprobante`
  ADD PRIMARY KEY (`id_comprobantes`);

--
-- Indices de la tabla `favoritos`
--
ALTER TABLE `favoritos`
  ADD PRIMARY KEY (`id_favoritos`);

--
-- Indices de la tabla `localidades`
--
ALTER TABLE `localidades`
  ADD PRIMARY KEY (`id_localidades`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_productos`);

--
-- Indices de la tabla `puntuacion`
--
ALTER TABLE `puntuacion`
  ADD PRIMARY KEY (`id_puntuacion`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `carritos`
--
ALTER TABLE `carritos`
  MODIFY `id_carritos` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `comentarios`
--
ALTER TABLE `comentarios`
  MODIFY `id_comentarios` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `comprobante`
--
ALTER TABLE `comprobante`
  MODIFY `id_comprobantes` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `favoritos`
--
ALTER TABLE `favoritos`
  MODIFY `id_favoritos` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `localidades`
--
ALTER TABLE `localidades`
  MODIFY `id_localidades` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_productos` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `puntuacion`
--
ALTER TABLE `puntuacion`
  MODIFY `id_puntuacion` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `comentarios`
--
ALTER TABLE `comentarios`
  ADD CONSTRAINT `fk_producto_comentario` FOREIGN KEY (`id_productos`) REFERENCES `productos` (`id_productos`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_usuario_comentario` FOREIGN KEY (`id_usuarios`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
