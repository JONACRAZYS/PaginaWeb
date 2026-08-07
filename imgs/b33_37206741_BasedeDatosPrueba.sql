-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Servidor: sql312.byethost33.com
-- Tiempo de generación: 19-11-2024 a las 00:52:46
-- Versión del servidor: 10.6.19-MariaDB
-- Versión de PHP: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `b33_37206741_BasedeDatosPrueba`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nombre`) VALUES
(1, 'Figuras Animales'),
(2, 'Flores y Plantas'),
(3, 'Decoraciones'),
(4, 'Juguetes de Papel'),
(5, 'Modelos Tradicionales'),
(6, 'Figuras 3D'),
(7, 'Origami Modular'),
(8, 'Otros');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dificultad`
--

CREATE TABLE `dificultad` (
  `id_dificultad` int(11) NOT NULL,
  `nivel` varchar(50) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `dificultad`
--

INSERT INTO `dificultad` (`id_dificultad`, `nivel`) VALUES
(1, 'Fácil'),
(2, 'Medio'),
(3, 'Difícil'),
(4, 'Maestro');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `favoritos`
--

CREATE TABLE `favoritos` (
  `id_favorito` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `tutorial_id` int(11) NOT NULL,
  `fecha_agregado` datetime DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `galeria`
--

CREATE TABLE `galeria` (
  `id_imagen` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `imagen_url` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_subida` datetime DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id_rol` int(11) NOT NULL,
  `nombre_rol` varchar(50) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id_rol`, `nombre_rol`) VALUES
(1, 'usuario_base'),
(2, 'administrador');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `suscripciones`
--

CREATE TABLE `suscripciones` (
  `id_suscripcion` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `tipo_suscripcion` varchar(30) NOT NULL DEFAULT 'mensual',
  `fecha_inicio` datetime DEFAULT current_timestamp(),
  `fecha_expiracion` datetime NOT NULL,
  `estado` varchar(30) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `suscripciones`
--

INSERT INTO `suscripciones` (`id_suscripcion`, `usuario_id`, `tipo_suscripcion`, `fecha_inicio`, `fecha_expiracion`, `estado`) VALUES
(1, 20, 'Mensual', '2024-11-16 00:00:00', '2024-12-17 00:00:00', 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tutoriales`
--

CREATE TABLE `tutoriales` (
  `id_tutorial` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text NOT NULL,
  `nivel_dificultad_id` int(11) NOT NULL,
  `categoria_id` int(11) NOT NULL,
  `fecha_publicacion` datetime DEFAULT current_timestamp(),
  `usuario_id` int(11) NOT NULL,
  `imagen_url` varchar(255) NOT NULL,
  `url_youtube` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tutoriales`
--

INSERT INTO `tutoriales` (`id_tutorial`, `titulo`, `descripcion`, `nivel_dificultad_id`, `categoria_id`, `fecha_publicacion`, `usuario_id`, `imagen_url`, `url_youtube`) VALUES
(1, 'Avion de Origami', 'Materiales necesarios:\r\nUna hoja de papel cuadrada de tamaÃ±o 15x15 cm (puedes utilizar papel de origami o cualquier papel de color o diseÃ±o que prefieras).\r\n\r\nPasos:\r\nPaso inicial: Coloca la hoja de papel en posiciÃ³n vertical, con un borde hacia arriba y otro hacia abajo.\r\nDoble en diagonal: Dobla la hoja de papel por la mitad en diagonal, uniendo una esquina con la opuesta para formar un triÃ¡ngulo.\r\nDesdobla y repite: Desdobla el papel para volver al cuadrado inicial y luego dÃ³blalo en diagonal en la direcciÃ³n opuesta. Nuevamente, desdobla el papel y tendrÃ¡s dos pliegues diagonales que se cruzan en el centro del papel.\r\nDobla las esquinas: Toma una de las esquinas del cuadrado y dÃ³blala hacia el centro, asegurÃ¡ndote de seguir las lÃ­neas diagonales ya creadas. Repite este paso con la otra esquina.\r\nDoble hacia el centro: DÃ³blalo por la mitad hacia el centro, alineando los bordes y manteniendo las esquinas dobladas en su lugar.\r\nDoble las alas: Toma uno de los lados del papel y dÃ³blalo hacia afuera, comenzando desde la lÃ­nea central hasta el borde. Repite este paso con el otro lado del papel.\r\nHaz las alas mÃ¡s aerodinÃ¡micas: Dobla el extremo de cada ala hacia arriba para crear una pequeÃ±a solapa. Esto ayudarÃ¡ a que el aviÃ³n vuele mejor.\r\nAjusta y perfecciona: AsegÃºrate de que todas las esquinas estÃ©n bien dobladas y de que las alas estÃ©n simÃ©tricas. Puedes hacer pequeÃ±os ajustes para lograr la forma deseada.\r\nÂ¡Y ahÃ­ lo tienes! Tu aviÃ³n de origami estÃ¡ listo para volar.\r\nÂ¡DiviÃ©rtete plegando y disfruta de tus aviones de origami!.', 2, 4, '2024-11-18 21:23:36', 14, 'imgs/Avion de Origami.png', '<iframe width=\"1266\" height=\"712\" src=\"https://www.youtube.com/embed/MEkAqfxUaNQ\" title=\"Como hacer un AVIÃ“N de PAPEL!!!\" frameborder=\"0\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\" referrerpolicy=\"strict-origin-when-cross-origin\" allowfullscreen></iframe>'),
(2, 'Caja de Origami', 'Materiales necesarios:\r\nUna hoja de papel cuadrada de cualquier tamaÃ±o (puede ser papel de origami, papel de regalo o cualquier otro papel resistente).\r\nPasos:\r\nPaso inicial: Coloca la hoja de papel en posiciÃ³n vertical, con un borde hacia arriba y otro hacia abajo.\r\nDobla en diagonal: Dobla la hoja de papel por la mitad en diagonal, uniendo una esquina con la opuesta para formar un triÃ¡ngulo.\r\nDesdobla y repite: Desdobla el papel para volver al cuadrado inicial y luego dÃ³blalo en diagonal en la direcciÃ³n opuesta. Nuevamente, desdobla el papel y tendrÃ¡s dos pliegues diagonales que se cruzan en el centro del papel.\r\nDobla los lados hacia el centro: Toma cada uno de los cuatro lados del papel y dÃ³blalos hacia el centro, asegurÃ¡ndote de que los bordes estÃ©n alineados con las lÃ­neas diagonales. Cada lado se doblarÃ¡ hasta la mitad del papel.\r\nGira el papel: Gira el papel 90 grados en sentido horario para que un lado doblado quede en la parte superior y el otro en la parte inferior.\r\nDobla los extremos hacia el centro: Toma los dos extremos del papel (que ahora estÃ¡n en la parte superior e inferior) y dÃ³blalos hacia el centro, asegurÃ¡ndote de que los bordes se alineen correctamente. Estos pliegues crearÃ¡n las solapas de la caja.\r\nDobla las solapas: Levanta las solapas hacia arriba y dÃ³blalas hacia afuera, alejÃ¡ndolas del centro. Estos serÃ¡n los lados de la caja.\r\nAjusta y perfecciona: AsegÃºrate de que todos los pliegues estÃ©n bien marcados y de que la caja estÃ© simÃ©trica. Puedes hacer ajustes para que los bordes se ajusten correctamente.\r\nÂ¡Y ahÃ­ lo tienes! Esta caja es perfecta para almacenar pequeÃ±os objetos, regalos o como parte de tus proyectos de origami.', 2, 4, '2024-11-18 21:35:47', 14, 'imgs/Caja de Origami.png', '<iframe width=\"1266\" height=\"712\" src=\"https://www.youtube.com/embed/ArskteXst7I\" title=\"Como hacer una caja de papel en ORIGAMI\" frameborder=\"0\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\" referrerpolicy=\"strict-origin-when-cross-origin\" allowfullscreen></iframe>'),
(3, 'Cubo de Origami', 'Materiales necesarios:\r\nUna hoja de papel cuadrada de cualquier tamaÃ±o (puede ser papel de origami, papel de impresiÃ³n o cualquier otro papel resistente).\r\nPasos:\r\nPaso inicial: Coloca la hoja de papel en posiciÃ³n vertical, con un borde hacia arriba y otro hacia abajo.\r\nDobla en diagonal: Dobla la hoja de papel por la mitad en diagonal, uniendo una esquina con la opuesta para formar un triÃ¡ngulo.\r\nDesdobla y repite: Desdobla el papel para volver al cuadrado inicial y luego dÃ³blalo en diagonal en la direcciÃ³n opuesta. Nuevamente, desdobla el papel y tendrÃ¡s dos pliegues diagonales que se cruzan en el centro del papel.\r\nDobla por la mitad: Dobla el papel por la mitad en ambas direcciones, creando pliegues horizontales y verticales en el centro del papel.\r\nDobla las esquinas hacia el centro: Toma cada una de las esquinas del papel y dÃ³blalas hacia el centro, asegurÃ¡ndote de que los bordes se alineen con los pliegues diagonales.\r\nGira el papel: Gira el papel 180 grados en sentido horario.\r\nDobla las esquinas hacia el centro nuevamente: Repite el paso anterior doblando cada una de las esquinas hacia el centro, asegurÃ¡ndote de que los bordes se alineen con los pliegues diagonales.\r\nForma el cubo: Toma los extremos del papel y jÃºntalos en el centro, creando una forma de cubo. AsegÃºrate de que los bordes estÃ©n bien alineados y los pliegues sean nÃ­tidos.\r\nAjusta y perfecciona: Verifica que todas las esquinas estÃ©n bien dobladas y que los lados del cubo estÃ©n bien formados. Puedes hacer ajustes para que las caras del cubo estÃ©n bien definidas.\r\nÂ¡Y eso es todo! Has creado un cubo de papel. Puedes utilizarlo como un adorno, un juego o incluso como parte de proyectos de origami mÃ¡s complejos.', 3, 4, '2024-11-18 21:37:46', 14, 'imgs/Cubo de Origami.png', '<iframe width=\"1266\" height=\"712\" src=\"https://www.youtube.com/embed/kVg-TNAlB6Q\" title=\"Como hacer un CUBO ROMPECABEZAS en ORIGAMI\" frameborder=\"0\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\" referrerpolicy=\"strict-origin-when-cross-origin\" allowfullscreen></iframe>'),
(4, 'Conejo de Origami', 'Materiales necesarios:\r\nUna hoja de papel cuadrada de cualquier tamaÃ±o (preferiblemente papel de origami, pero cualquier papel funcionarÃ¡).\r\nPasos:\r\nPaso inicial: Coloca la hoja de papel en posiciÃ³n vertical, con un borde hacia arriba y otro hacia abajo.\r\nDobla en diagonal: Dobla la hoja de papel por la mitad en diagonal, uniendo una esquina con la opuesta para formar un triÃ¡ngulo.\r\nDesdobla y repite: Desdobla el papel para volver al cuadrado inicial y luego dÃ³blalo en diagonal en la direcciÃ³n opuesta. Nuevamente, desdobla el papel y tendrÃ¡s dos pliegues diagonales que se cruzan en el centro del papel.\r\nDobla las esquinas hacia el centro: Toma cada una de las esquinas del papel y dÃ³blalas hacia el centro, asegurÃ¡ndote de que los bordes se alineen con los pliegues diagonales.\r\nVoltea el papel: Dale la vuelta al papel para trabajar en el lado opuesto.\r\nDobla los lados hacia el centro: Toma los dos lados del papel y dÃ³blalos hacia el centro, alineando los bordes con la lÃ­nea central vertical.\r\nDobla las esquinas superiores hacia abajo: Toma las esquinas superiores del papel y dÃ³blalas hacia abajo, creando las orejas del conejo.\r\nDobla la punta inferior hacia arriba: Toma la punta inferior del papel y dÃ³blala hacia arriba, creando la cabeza del conejo.\r\nHaz los pliegues finales: Dobla las puntas inferiores hacia adentro para formar la nariz y los detalles faciales del conejo. TambiÃ©n puedes hacer pequeÃ±os pliegues en las orejas para darles forma.\r\nÂ¡Y ahÃ­ tienes tu conejo de origami! Puedes decorarlo con ojos y detalles adicionales usando lÃ¡pices de colores o marcadores. Este conejo de papel es una excelente decoraciÃ³n y un divertido proyecto de origami para hacer en cualquier momento.', 3, 1, '2024-11-18 21:40:39', 14, 'imgs/Conejo de Origami.png', '<iframe width=\"1266\" height=\"712\" src=\"https://www.youtube.com/embed/qFJWABKtQ_4\" title=\"Como hacer un CONEJO en ORIGAMI\" frameborder=\"0\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\" referrerpolicy=\"strict-origin-when-cross-origin\" allowfullscreen></iframe>'),
(5, 'Mariposa de Origami', 'Materiales necesarios:\r\nUna hoja de papel cuadrada de cualquier tamaÃ±o (preferiblemente papel de origami, pero cualquier papel funcionarÃ¡).\r\nPasos:\r\nPaso inicial: Coloca la hoja de papel en posiciÃ³n vertical, con un borde hacia arriba y otro hacia abajo.\r\nDobla en diagonal: Dobla la hoja de papel por la mitad en diagonal, uniendo una esquina con la opuesta para formar un triÃ¡ngulo.\r\nDesdobla y repite: Desdobla el papel para volver al cuadrado inicial y luego dÃ³blalo en diagonal en la direcciÃ³n opuesta. Nuevamente, desdobla el papel y tendrÃ¡s dos pliegues diagonales que se cruzan en el centro del papel.\r\nVoltea el papel: Dale la vuelta al papel para trabajar en el lado opuesto.\r\nDobla los lados hacia el centro: Toma los dos lados del papel y dÃ³blalos hacia el centro, alineando los bordes con la lÃ­nea central vertical.\r\nDobla los extremos hacia el centro: Toma los extremos del papel y dÃ³blalos hacia el centro, creando dos triÃ¡ngulos en la parte inferior del papel.\r\nHaz pliegues diagonales: Dobla los triÃ¡ngulos inferiores hacia adentro, creando pliegues diagonales que converjan en el centro del papel.\r\nVoltea el papel: Dale la vuelta al papel nuevamente para trabajar en el lado opuesto.\r\nHaz pliegues triangulares: Dobla cada esquina superior del papel hacia abajo, formando triÃ¡ngulos que serÃ¡n las alas de la mariposa.\r\nHaz los pliegues finales: Dibuja con un lÃ¡piz o utiliza tus dedos para hacer pliegues y dar forma a las alas de la mariposa. Puedes redondear los extremos de las alas para hacerlas mÃ¡s realistas.\r\nÂ¡Y ahÃ­ tienes tu mariposa de origami! Puedes decorarla con colores, dibujos o incluso agregar detalles con marcadores para hacerla mÃ¡s llamativa. ', 2, 1, '2024-11-18 21:43:15', 14, 'imgs/Mariposa de Origami.png', '<iframe width=\"1266\" height=\"712\" src=\"https://www.youtube.com/embed/PLxTpNiy8ms\" title=\"Como hacer una MARIPOSA en ORIGAMI\" frameborder=\"0\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\" referrerpolicy=\"strict-origin-when-cross-origin\" allowfullscreen></iframe>'),
(6, 'Estrellas de Origami', 'Materiales necesarios:\r\nUna hoja de papel cuadrada de cualquier tamaÃ±o (preferiblemente papel de origami, pero cualquier papel funcionarÃ¡).\r\nPasos:\r\nPaso inicial: Coloca la hoja de papel en posiciÃ³n vertical, con un borde hacia arriba y otro hacia abajo.\r\nDobla en diagonal: Dobla la hoja de papel por la mitad en diagonal, uniendo una esquina con la opuesta para formar un triÃ¡ngulo.\r\nDesdobla y repite: Desdobla el papel para volver al cuadrado inicial y luego dÃ³blalo en diagonal en la direcciÃ³n opuesta. Nuevamente, desdobla el papel y tendrÃ¡s dos pliegues diagonales que se cruzan en el centro del papel.\r\nVoltea el papel: Dale la vuelta al papel para trabajar en el lado opuesto.\r\nDobla los lados hacia el centro: Toma los dos lados del papel y dÃ³blalos hacia el centro, alineando los bordes con la lÃ­nea central vertical.\r\nDobla las esquinas superiores: Dobla las esquinas superiores hacia abajo, creando pliegues diagonales que se alineen con los pliegues diagonales existentes en el centro del papel.\r\nHaz los pliegues finales: Dobla los extremos inferiores hacia arriba y hacia adentro, creando pliegues diagonales que se unan con los pliegues diagonales existentes en la parte superior.\r\nAjusta y perfecciona: AsegÃºrate de que todos los pliegues estÃ©n bien definidos y que las puntas de la estrella estÃ©n bien formadas. Puedes hacer ajustes para que la estrella se vea simÃ©trica y equilibrada.\r\nÂ¡Y ahÃ­ tienes tu estrella de origami de cinco puntas! Puedes usarla como decoraciÃ³n, como parte de proyectos mÃ¡s grandes de origami o incluso como adorno para tarjetas y regalos.\r\nRecuerda practicar y experimentar con diferentes tamaÃ±os de papel para obtener estrellas de distintas dimensiones. Â¡DiviÃ©rtete creando tus propias estrellas de origami!', 3, 4, '2024-11-18 21:45:03', 14, 'imgs/Estrellas de Origami.png', '<iframe width=\"1266\" height=\"712\" src=\"https://www.youtube.com/embed/OuBebM82zyc\" title=\"Como hacer una ESTRELLA de la suerte en ORIGAMI\" frameborder=\"0\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\" referrerpolicy=\"strict-origin-when-cross-origin\" allowfullscreen></iframe>');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `email` varchar(60) NOT NULL,
  `password` varchar(60) NOT NULL,
  `rol_id` int(11) NOT NULL,
  `fecha_registro` datetime DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `email`, `password`, `rol_id`, `fecha_registro`) VALUES
(11, 'JonaCRAZYS2', 'totalgaymer1111@gmail.com', '$2y$10$9FzilzmoURPNwGF0KzWbluUAb4umE4qWIIQm7gQqNpoZIXhPPQP5K', 2, '2024-11-12 14:36:34'),
(10, 'JONACRAZYS', 'jonathan.bravo@alumnos.udg.mx', '$2y$10$Jt03nDQ9.FmLjxG5q1okFOUaM9.CWKmVtQnElUHwSkBOvKwpF3MsW', 2, '2024-11-12 14:36:12'),
(19, 'CRAZY', 'crazy@gmail.com', '$2y$10$vxEAb8biV1ZzyosRBFxf8.R27Dl/QENhonzZtDofW/DzmWpni15zm', 1, '2024-11-13 19:52:13'),
(14, 'Michi', 'Michi@xd', '$2y$10$w4gHUYHVzEaVF.dKqQIObeDZvVlPpVranO7GhqKv9I5FX7sLcsywK', 2, '2024-11-12 18:04:17'),
(18, 'Emanuel', 'emanuel@ema', '$2y$10$fy.IBFVMKaigfGPMIyHB7.ghiOmZSDULVDPpzCJu2rsVCO63cwMhi', 1, '2024-11-12 22:24:03'),
(20, 'Luis123', 'luis@gmail', '$2y$10$rEazkrKeK6yX8MTqs/M8R.qTDw/NrdOQ28DGR3kt0smfiPDRv6kkK', 1, '2024-11-16 12:05:26'),
(23, 'NeiaBaraja', 'NeiaBaraja@NeiaBaraja', '$2y$10$JrFUZw.Rr121hW9dx9aft.Kh7ObJaby9MJ7S9tAYFEF4fSio9E0YC', 1, '2024-11-18 22:07:58'),
(22, 'JoseJose', 'jose@gmail.com', '$2y$10$MOwVxR6l4NhaX0EGGKTp2OCgP3nA9HjyFGolKN6.k6YOgKuR1xsIa', 1, '2024-11-18 11:23:29');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `dificultad`
--
ALTER TABLE `dificultad`
  ADD PRIMARY KEY (`id_dificultad`);

--
-- Indices de la tabla `favoritos`
--
ALTER TABLE `favoritos`
  ADD PRIMARY KEY (`id_favorito`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `tutorial_id` (`tutorial_id`);

--
-- Indices de la tabla `galeria`
--
ALTER TABLE `galeria`
  ADD PRIMARY KEY (`id_imagen`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `suscripciones`
--
ALTER TABLE `suscripciones`
  ADD PRIMARY KEY (`id_suscripcion`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `tutoriales`
--
ALTER TABLE `tutoriales`
  ADD PRIMARY KEY (`id_tutorial`),
  ADD KEY `nivel_dificultad_id` (`nivel_dificultad_id`),
  ADD KEY `categoria_id` (`categoria_id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `rol_id` (`rol_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `dificultad`
--
ALTER TABLE `dificultad`
  MODIFY `id_dificultad` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `favoritos`
--
ALTER TABLE `favoritos`
  MODIFY `id_favorito` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `galeria`
--
ALTER TABLE `galeria`
  MODIFY `id_imagen` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `suscripciones`
--
ALTER TABLE `suscripciones`
  MODIFY `id_suscripcion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `tutoriales`
--
ALTER TABLE `tutoriales`
  MODIFY `id_tutorial` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
