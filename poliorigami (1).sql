-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 22-11-2024 a las 01:49:07
-- Versión del servidor: 8.3.0
-- Versión de PHP: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `poliorigami`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

DROP TABLE IF EXISTS `categorias`;
CREATE TABLE IF NOT EXISTS `categorias` (
  `id_categoria` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  PRIMARY KEY (`id_categoria`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dificultad`
--

DROP TABLE IF EXISTS `dificultad`;
CREATE TABLE IF NOT EXISTS `dificultad` (
  `id_dificultad` int NOT NULL AUTO_INCREMENT,
  `nivel` varchar(50) NOT NULL,
  PRIMARY KEY (`id_dificultad`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `favoritos`
--

DROP TABLE IF EXISTS `favoritos`;
CREATE TABLE IF NOT EXISTS `favoritos` (
  `id_favorito` int NOT NULL AUTO_INCREMENT,
  `usuario_id` int NOT NULL,
  `tutorial_id` int NOT NULL,
  `fecha_agregado` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_favorito`),
  KEY `usuario_id` (`usuario_id`),
  KEY `tutorial_id` (`tutorial_id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `favoritos`
--

INSERT INTO `favoritos` (`id_favorito`, `usuario_id`, `tutorial_id`, `fecha_agregado`) VALUES
(12, 20, 19, '2024-11-20 04:18:46');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `galeria`
--

DROP TABLE IF EXISTS `galeria`;
CREATE TABLE IF NOT EXISTS `galeria` (
  `id_imagen` int NOT NULL AUTO_INCREMENT,
  `usuario_id` int NOT NULL,
  `imagen_url` varchar(255) NOT NULL,
  `descripcion` text,
  `fecha_subida` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_imagen`),
  KEY `usuario_id` (`usuario_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id_rol` int NOT NULL AUTO_INCREMENT,
  `nombre_rol` varchar(50) NOT NULL,
  PRIMARY KEY (`id_rol`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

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

DROP TABLE IF EXISTS `suscripciones`;
CREATE TABLE IF NOT EXISTS `suscripciones` (
  `id_suscripcion` int NOT NULL AUTO_INCREMENT,
  `usuario_id` int NOT NULL,
  `tipo_suscripcion` varchar(30) NOT NULL DEFAULT 'mensual',
  `fecha_inicio` datetime DEFAULT CURRENT_TIMESTAMP,
  `fecha_expiracion` datetime NOT NULL,
  `estado` varchar(30) NOT NULL,
  PRIMARY KEY (`id_suscripcion`),
  KEY `usuario_id` (`usuario_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `suscripciones`
--

INSERT INTO `suscripciones` (`id_suscripcion`, `usuario_id`, `tipo_suscripcion`, `fecha_inicio`, `fecha_expiracion`, `estado`) VALUES
(1, 20, 'Mensual', '2024-11-16 00:00:00', '2024-12-17 00:00:00', 'Activo'),
(6, 18, 'mensual', '2024-11-19 19:23:32', '2024-11-20 01:23:21', 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tutoriales`
--

DROP TABLE IF EXISTS `tutoriales`;
CREATE TABLE IF NOT EXISTS `tutoriales` (
  `id_tutorial` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text NOT NULL,
  `nivel_dificultad_id` int NOT NULL,
  `categoria_id` int NOT NULL,
  `fecha_publicacion` datetime DEFAULT CURRENT_TIMESTAMP,
  `usuario_id` int NOT NULL,
  `imagen_url` varchar(255) NOT NULL,
  `url_youtube` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  PRIMARY KEY (`id_tutorial`),
  KEY `nivel_dificultad_id` (`nivel_dificultad_id`),
  KEY `categoria_id` (`categoria_id`),
  KEY `usuario_id` (`usuario_id`)
) ENGINE=MyISAM AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `tutoriales`
--

INSERT INTO `tutoriales` (`id_tutorial`, `titulo`, `descripcion`, `nivel_dificultad_id`, `categoria_id`, `fecha_publicacion`, `usuario_id`, `imagen_url`, `url_youtube`) VALUES
(2, 'Caja de Origami', 'Materiales necesarios:\nUna hoja de papel cuadrada de cualquier tamaÃ±o (puede ser papel de origami, papel de regalo o cualquier otro papel resistente).\nPasos:\nPaso inicial: Coloca la hoja de papel en posiciÃ³n vertical, con un borde hacia arriba y otro hacia abajo.\nDobla en diagonal: Dobla la hoja de papel por la mitad en diagonal, uniendo una esquina con la opuesta para formar un triÃ¡ngulo.\nDesdobla y repite: Desdobla el papel para volver al cuadrado inicial y luego dÃ³blalo en diagonal en la direcciÃ³n opuesta. Nuevamente, desdobla el papel y tendrÃ¡s dos pliegues diagonales que se cruzan en el centro del papel.\nDobla los lados hacia el centro: Toma cada uno de los cuatro lados del papel y dÃ³blalos hacia el centro, asegurÃ¡ndote de que los bordes estÃ©n alineados con las lÃ­neas diagonales. Cada lado se doblarÃ¡ hasta la mitad del papel.\nGira el papel: Gira el papel 90 grados en sentido horario para que un lado doblado quede en la parte superior y el otro en la parte inferior.\nDobla los extremos hacia el centro: Toma los dos extremos del papel (que ahora estÃ¡n en la parte superior e inferior) y dÃ³blalos hacia el centro, asegurÃ¡ndote de que los bordes se alineen correctamente. Estos pliegues crearÃ¡n las solapas de la caja.\nDobla las solapas: Levanta las solapas hacia arriba y dÃ³blalas hacia afuera, alejÃ¡ndolas del centro. Estos serÃ¡n los lados de la caja.\nAjusta y perfecciona: AsegÃºrate de que todos los pliegues estÃ©n bien marcados y de que la caja estÃ© simÃ©trica. Puedes hacer ajustes para que los bordes se ajusten correctamente.\nÂ¡Y ahÃ­ lo tienes! Esta caja es perfecta para almacenar pequeÃ±os objetos, regalos o como parte de tus proyectos de origami.', 2, 4, '2024-11-18 21:35:47', 14, 'imgs/Caja de Origami.png', '<iframe width=\"1266\" height=\"712\" src=\"https://www.youtube.com/embed/ArskteXst7I\" title=\"Como hacer una caja de papel en ORIGAMI\" frameborder=\"0\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\" referrerpolicy=\"strict-origin-when-cross-origin\" allowfullscreen></iframe>'),
(1, 'Avion de Origami', 'Materiales necesarios:\r\nUna hoja de papel cuadrada de tamaÃ±o 15x15 cm (puedes utilizar papel de origami o cualquier papel de color o diseÃ±o que prefieras).\r\n\r\nPasos:\r\nPaso inicial: Coloca la hoja de papel en posiciÃ³n vertical, con un borde hacia arriba y otro hacia abajo.\r\nDoble en diagonal: Dobla la hoja de papel por la mitad en diagonal, uniendo una esquina con la opuesta para formar un triÃ¡ngulo.\r\nDesdobla y repite: Desdobla el papel para volver al cuadrado inicial y luego dÃ³blalo en diagonal en la direcciÃ³n opuesta. Nuevamente, desdobla el papel y tendrÃ¡s dos pliegues diagonales que se cruzan en el centro del papel.\r\nDobla las esquinas: Toma una de las esquinas del cuadrado y dÃ³blala hacia el centro, asegurÃ¡ndote de seguir las lÃ­neas diagonales ya creadas. Repite este paso con la otra esquina.\r\nDoble hacia el centro: DÃ³blalo por la mitad hacia el centro, alineando los bordes y manteniendo las esquinas dobladas en su lugar.\r\nDoble las alas: Toma uno de los lados del papel y dÃ³blalo hacia afuera, comenzando desde la lÃ­nea central hasta el borde. Repite este paso con el otro lado del papel.\r\nHaz las alas mÃ¡s aerodinÃ¡micas: Dobla el extremo de cada ala hacia arriba para crear una pequeÃ±a solapa. Esto ayudarÃ¡ a que el aviÃ³n vuele mejor.\r\nAjusta y perfecciona: AsegÃºrate de que todas las esquinas estÃ©n bien dobladas y de que las alas estÃ©n simÃ©tricas. Puedes hacer pequeÃ±os ajustes para lograr la forma deseada.\r\nÂ¡Y ahÃ­ lo tienes! Tu aviÃ³n de origami estÃ¡ listo para volar.\r\nÂ¡DiviÃ©rtete plegando y disfruta de tus aviones de origami!.', 2, 4, '2024-11-18 21:23:36', 14, 'imgs/Avion de papel.png', '<iframe width=\"1266\" height=\"712\" src=\"https://www.youtube.com/embed/MEkAqfxUaNQ\" title=\"Como hacer un AVIÃ“N de PAPEL!!!\" frameborder=\"0\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\" referrerpolicy=\"strict-origin-when-cross-origin\" allowfullscreen></iframe>'),
(3, 'Cubo de Origami', 'Materiales necesarios:\r\nUna hoja de papel cuadrada de cualquier tamaÃ±o (puede ser papel de origami, papel de impresiÃ³n o cualquier otro papel resistente).\r\nPasos:\r\nPaso inicial: Coloca la hoja de papel en posiciÃ³n vertical, con un borde hacia arriba y otro hacia abajo.\r\nDobla en diagonal: Dobla la hoja de papel por la mitad en diagonal, uniendo una esquina con la opuesta para formar un triÃ¡ngulo.\r\nDesdobla y repite: Desdobla el papel para volver al cuadrado inicial y luego dÃ³blalo en diagonal en la direcciÃ³n opuesta. Nuevamente, desdobla el papel y tendrÃ¡s dos pliegues diagonales que se cruzan en el centro del papel.\r\nDobla por la mitad: Dobla el papel por la mitad en ambas direcciones, creando pliegues horizontales y verticales en el centro del papel.\r\nDobla las esquinas hacia el centro: Toma cada una de las esquinas del papel y dÃ³blalas hacia el centro, asegurÃ¡ndote de que los bordes se alineen con los pliegues diagonales.\r\nGira el papel: Gira el papel 180 grados en sentido horario.\r\nDobla las esquinas hacia el centro nuevamente: Repite el paso anterior doblando cada una de las esquinas hacia el centro, asegurÃ¡ndote de que los bordes se alineen con los pliegues diagonales.\r\nForma el cubo: Toma los extremos del papel y jÃºntalos en el centro, creando una forma de cubo. AsegÃºrate de que los bordes estÃ©n bien alineados y los pliegues sean nÃ­tidos.\r\nAjusta y perfecciona: Verifica que todas las esquinas estÃ©n bien dobladas y que los lados del cubo estÃ©n bien formados. Puedes hacer ajustes para que las caras del cubo estÃ©n bien definidas.\r\nÂ¡Y eso es todo! Has creado un cubo de papel. Puedes utilizarlo como un adorno, un juego o incluso como parte de proyectos de origami mÃ¡s complejos.', 3, 4, '2024-11-18 21:37:46', 14, 'imgs/Cubo de Origami.png', '<iframe width=\"1266\" height=\"712\" src=\"https://www.youtube.com/embed/kVg-TNAlB6Q\" title=\"Como hacer un CUBO ROMPECABEZAS en ORIGAMI\" frameborder=\"0\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\" referrerpolicy=\"strict-origin-when-cross-origin\" allowfullscreen></iframe>'),
(4, 'Conejo de Origami', 'Materiales necesarios:\r\nUna hoja de papel cuadrada de cualquier tamaÃ±o (preferiblemente papel de origami, pero cualquier papel funcionarÃ¡).\r\nPasos:\r\nPaso inicial: Coloca la hoja de papel en posiciÃ³n vertical, con un borde hacia arriba y otro hacia abajo.\r\nDobla en diagonal: Dobla la hoja de papel por la mitad en diagonal, uniendo una esquina con la opuesta para formar un triÃ¡ngulo.\r\nDesdobla y repite: Desdobla el papel para volver al cuadrado inicial y luego dÃ³blalo en diagonal en la direcciÃ³n opuesta. Nuevamente, desdobla el papel y tendrÃ¡s dos pliegues diagonales que se cruzan en el centro del papel.\r\nDobla las esquinas hacia el centro: Toma cada una de las esquinas del papel y dÃ³blalas hacia el centro, asegurÃ¡ndote de que los bordes se alineen con los pliegues diagonales.\r\nVoltea el papel: Dale la vuelta al papel para trabajar en el lado opuesto.\r\nDobla los lados hacia el centro: Toma los dos lados del papel y dÃ³blalos hacia el centro, alineando los bordes con la lÃ­nea central vertical.\r\nDobla las esquinas superiores hacia abajo: Toma las esquinas superiores del papel y dÃ³blalas hacia abajo, creando las orejas del conejo.\r\nDobla la punta inferior hacia arriba: Toma la punta inferior del papel y dÃ³blala hacia arriba, creando la cabeza del conejo.\r\nHaz los pliegues finales: Dobla las puntas inferiores hacia adentro para formar la nariz y los detalles faciales del conejo. TambiÃ©n puedes hacer pequeÃ±os pliegues en las orejas para darles forma.\r\nÂ¡Y ahÃ­ tienes tu conejo de origami! Puedes decorarlo con ojos y detalles adicionales usando lÃ¡pices de colores o marcadores. Este conejo de papel es una excelente decoraciÃ³n y un divertido proyecto de origami para hacer en cualquier momento.', 3, 1, '2024-11-18 21:40:39', 14, 'imgs/Conejo de Origami.png', '<iframe width=\"1266\" height=\"712\" src=\"https://www.youtube.com/embed/qFJWABKtQ_4\" title=\"Como hacer un CONEJO en ORIGAMI\" frameborder=\"0\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\" referrerpolicy=\"strict-origin-when-cross-origin\" allowfullscreen></iframe>'),
(5, 'Mariposa de Origami', 'Materiales necesarios:\r\nUna hoja de papel cuadrada de cualquier tamaÃ±o (preferiblemente papel de origami, pero cualquier papel funcionarÃ¡).\r\nPasos:\r\nPaso inicial: Coloca la hoja de papel en posiciÃ³n vertical, con un borde hacia arriba y otro hacia abajo.\r\nDobla en diagonal: Dobla la hoja de papel por la mitad en diagonal, uniendo una esquina con la opuesta para formar un triÃ¡ngulo.\r\nDesdobla y repite: Desdobla el papel para volver al cuadrado inicial y luego dÃ³blalo en diagonal en la direcciÃ³n opuesta. Nuevamente, desdobla el papel y tendrÃ¡s dos pliegues diagonales que se cruzan en el centro del papel.\r\nVoltea el papel: Dale la vuelta al papel para trabajar en el lado opuesto.\r\nDobla los lados hacia el centro: Toma los dos lados del papel y dÃ³blalos hacia el centro, alineando los bordes con la lÃ­nea central vertical.\r\nDobla los extremos hacia el centro: Toma los extremos del papel y dÃ³blalos hacia el centro, creando dos triÃ¡ngulos en la parte inferior del papel.\r\nHaz pliegues diagonales: Dobla los triÃ¡ngulos inferiores hacia adentro, creando pliegues diagonales que converjan en el centro del papel.\r\nVoltea el papel: Dale la vuelta al papel nuevamente para trabajar en el lado opuesto.\r\nHaz pliegues triangulares: Dobla cada esquina superior del papel hacia abajo, formando triÃ¡ngulos que serÃ¡n las alas de la mariposa.\r\nHaz los pliegues finales: Dibuja con un lÃ¡piz o utiliza tus dedos para hacer pliegues y dar forma a las alas de la mariposa. Puedes redondear los extremos de las alas para hacerlas mÃ¡s realistas.\r\nÂ¡Y ahÃ­ tienes tu mariposa de origami! Puedes decorarla con colores, dibujos o incluso agregar detalles con marcadores para hacerla mÃ¡s llamativa. ', 2, 1, '2024-11-18 21:43:15', 14, 'imgs/Mariposa de Origami.png', '<iframe width=\"1266\" height=\"712\" src=\"https://www.youtube.com/embed/PLxTpNiy8ms\" title=\"Como hacer una MARIPOSA en ORIGAMI\" frameborder=\"0\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\" referrerpolicy=\"strict-origin-when-cross-origin\" allowfullscreen></iframe>'),
(6, 'Estrellas de Origami', 'Materiales necesarios:\r\nUna hoja de papel cuadrada de cualquier tamaÃ±o (preferiblemente papel de origami, pero cualquier papel funcionarÃ¡).\r\nPasos:\r\nPaso inicial: Coloca la hoja de papel en posiciÃ³n vertical, con un borde hacia arriba y otro hacia abajo.\r\nDobla en diagonal: Dobla la hoja de papel por la mitad en diagonal, uniendo una esquina con la opuesta para formar un triÃ¡ngulo.\r\nDesdobla y repite: Desdobla el papel para volver al cuadrado inicial y luego dÃ³blalo en diagonal en la direcciÃ³n opuesta. Nuevamente, desdobla el papel y tendrÃ¡s dos pliegues diagonales que se cruzan en el centro del papel.\r\nVoltea el papel: Dale la vuelta al papel para trabajar en el lado opuesto.\r\nDobla los lados hacia el centro: Toma los dos lados del papel y dÃ³blalos hacia el centro, alineando los bordes con la lÃ­nea central vertical.\r\nDobla las esquinas superiores: Dobla las esquinas superiores hacia abajo, creando pliegues diagonales que se alineen con los pliegues diagonales existentes en el centro del papel.\r\nHaz los pliegues finales: Dobla los extremos inferiores hacia arriba y hacia adentro, creando pliegues diagonales que se unan con los pliegues diagonales existentes en la parte superior.\r\nAjusta y perfecciona: AsegÃºrate de que todos los pliegues estÃ©n bien definidos y que las puntas de la estrella estÃ©n bien formadas. Puedes hacer ajustes para que la estrella se vea simÃ©trica y equilibrada.\r\nÂ¡Y ahÃ­ tienes tu estrella de origami de cinco puntas! Puedes usarla como decoraciÃ³n, como parte de proyectos mÃ¡s grandes de origami o incluso como adorno para tarjetas y regalos.\r\nRecuerda practicar y experimentar con diferentes tamaÃ±os de papel para obtener estrellas de distintas dimensiones. Â¡DiviÃ©rtete creando tus propias estrellas de origami!', 3, 4, '2024-11-18 21:45:03', 14, 'imgs/Estrellas de Origami.png', '<iframe width=\"1266\" height=\"712\" src=\"https://www.youtube.com/embed/OuBebM82zyc\" title=\"Como hacer una ESTRELLA de la suerte en ORIGAMI\" frameborder=\"0\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\" referrerpolicy=\"strict-origin-when-cross-origin\" allowfullscreen></iframe>'),
(7, 'Shuriken Ninja', 'Materiales necesarios:\r\nUna hoja de papel cuadrada de cualquier tamaÃ±o (preferiblemente papel de origami, pero cualquier papel funcionarÃ¡).\r\nPasos:\r\nPaso inicial: Coloca la hoja de papel en posiciÃ³n vertical, con un borde hacia arriba y otro hacia abajo.\r\nDobla en diagonal: Dobla la hoja de papel por la mitad en diagonal, uniendo una esquina con la opuesta para formar un triÃ¡ngulo.\r\nDesdobla y repite: Desdobla el papel para volver al cuadrado inicial y luego dÃ³blalo en diagonal en la direcciÃ³n opuesta. Nuevamente, desdobla el papel y tendrÃ¡s dos pliegues diagonales que se cruzan en el centro del papel.\r\nVoltea el papel: Dale la vuelta al papel para trabajar en el lado opuesto.\r\nDobla los lados hacia el centro: Toma los dos lados del papel y dÃ³blalos hacia el centro, alineando los bordes con la lÃ­nea central vertical.\r\nDobla las esquinas inferiores hacia arriba: Toma las esquinas inferiores del papel y dÃ³blalas hacia arriba, creando los pliegues para formar las alas de la paloma.\r\nDobla la punta inferior hacia arriba: Toma la punta inferior del papel y dÃ³blala hacia arriba, creando la cabeza de la paloma.\r\nHaz los pliegues finales: Dibuja con un lÃ¡piz o utiliza tus dedos para hacer pliegues y dar forma al cuerpo y la cabeza de la paloma. Puedes hacer pliegues adicionales en las alas para darles forma y volumen.\r\nAjusta y perfecciona: AsegÃºrate de que todos los pliegues estÃ©n bien definidos y que la paloma se vea simÃ©trica y equilibrada. Puedes hacer ajustes para que las alas se vean bien desplegadas y la cola estÃ© bien formada.\r\nÂ¡Y ahÃ­ tienes tu paloma de origami! Puedes decorarla con detalles adicionales, como ojos y pico, utilizando un marcador o lÃ¡pices de colores. Esta paloma de papel es una hermosa decoraciÃ³n y un proyecto de origami encantador.', 4, 4, '2024-11-20 19:33:56', 14, 'imgs/Shuriken Ninja.png', '<iframe width=\"1266\" height=\"712\" src=\"https://www.youtube.com/embed/RcYpQ-Nz9eY\" title=\"Como hacer una SHURIKEN en ORIGAMI\" frameborder=\"0\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\" referrerpolicy=\"strict-origin-when-cross-origin\" allowfullscreen></iframe>'),
(8, 'Paloma de Origami', 'Materiales necesarios:\r\nUna hoja de papel cuadrada de cualquier tamaÃ±o (preferiblemente papel de origami, pero cualquier papel funcionarÃ¡).\r\nPasos:\r\nPaso inicial: Coloca la hoja de papel en posiciÃ³n vertical, con un borde hacia arriba y otro hacia abajo.\r\nDobla en diagonal: Dobla la hoja de papel por la mitad en diagonal, uniendo una esquina con la opuesta para formar un triÃ¡ngulo.\r\nDesdobla y repite: Desdobla el papel para volver al cuadrado inicial y luego dÃ³blalo en diagonal en la direcciÃ³n opuesta. Nuevamente, desdobla el papel y tendrÃ¡s dos pliegues diagonales que se cruzan en el centro del papel.\r\nVoltea el papel: Dale la vuelta al papel para trabajar en el lado opuesto.\r\nDobla los lados hacia el centro: Toma los dos lados del papel y dÃ³blalos hacia el centro, alineando los bordes con la lÃ­nea central vertical.\r\nDobla las esquinas inferiores hacia arriba: Toma las esquinas inferiores del papel y dÃ³blalas hacia arriba, creando los pliegues para formar las alas de la paloma.\r\nDobla la punta inferior hacia arriba: Toma la punta inferior del papel y dÃ³blala hacia arriba, creando la cabeza de la paloma.\r\nHaz los pliegues finales: Dibuja con un lÃ¡piz o utiliza tus dedos para hacer pliegues y dar forma al cuerpo y la cabeza de la paloma. Puedes hacer pliegues adicionales en las alas para darles forma y volumen.\r\nAjusta y perfecciona: AsegÃºrate de que todos los pliegues estÃ©n bien definidos y que la paloma se vea simÃ©trica y equilibrada. Puedes hacer ajustes para que las alas se vean bien desplegadas y la cola estÃ© bien formada.\r\nÂ¡Y ahÃ­ tienes tu paloma de origami! Puedes decorarla con detalles adicionales, como ojos y pico, utilizando un marcador o lÃ¡pices de colores. Esta paloma de papel es una hermosa decoraciÃ³n y un proyecto de origami encantador.', 2, 1, '2024-11-20 19:36:06', 14, 'imgs/Paloma de Origami.png', '<iframe width=\"1266\" height=\"712\" src=\"https://www.youtube.com/embed/GEBTyUpclnk\" title=\"Como hacer una PALOMA en ORIGAMI\" frameborder=\"0\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\" referrerpolicy=\"strict-origin-when-cross-origin\" allowfullscreen></iframe>'),
(9, 'Rana de Origami', 'Materiales necesarios:\r\nUna hoja cuadrada de papel verde (puede ser origami o cualquier papel de tamaÃ±o similar)\r\nPasos:\r\nComienza con la hoja de papel verde y dÃ³blala por la mitad en diagonal para formar un triÃ¡ngulo. AsegÃºrate de que los bordes estÃ©n bien alineados.\r\nDespliega el triÃ¡ngulo y dobla la hoja por la mitad en la otra direcciÃ³n, formando un triÃ¡ngulo mÃ¡s pequeÃ±o. Luego, despliega nuevamente el triÃ¡ngulo.\r\nDobla la hoja por la mitad horizontalmente, llevando el borde inferior hacia el borde superior. Luego, despliega la hoja nuevamente.\r\nGira la hoja para que el lado blanco quede hacia arriba. Luego, toma la esquina superior derecha y dÃ³blala hacia abajo, alineÃ¡ndola con la esquina inferior izquierda. Presiona para que quede bien marcado.\r\nVoltea el papel para que el lado verde quede hacia arriba. Dobla la esquina superior izquierda hacia el centro del papel, creando un pliegue diagonal.\r\nRepite el paso anterior con la esquina superior derecha, doblando hacia el centro del papel y creando otro pliegue diagonal. El resultado serÃ¡ un triÃ¡ngulo mÃ¡s pequeÃ±o en la parte superior.\r\nToma la esquina inferior del triÃ¡ngulo que acabas de crear y dÃ³blala hacia arriba, hacia el borde superior del triÃ¡ngulo. Este pliegue crearÃ¡ la cabeza de la rana.\r\nDobla los extremos del triÃ¡ngulo hacia abajo, formando las patas de la rana. AsegÃºrate de que los pliegues sean simÃ©tricos.\r\nVoltea la figura para que el lado blanco quede hacia arriba. Dobla la parte inferior hacia arriba, creando un pequeÃ±o pliegue que servirÃ¡ como base para sostener la rana en posiciÃ³n vertical.\r\nY ahÃ­ tienes tu rana de papel! Puedes decorarla aÃ±adiendo ojos con un marcador, dibujando detalles en las patas o incluso aÃ±adiendo una lengua hecha de papel rojo.', 3, 1, '2024-11-20 19:41:05', 10, 'imgs/Rana de Origami.png', '<iframe width=\"1266\" height=\"712\" src=\"https://www.youtube.com/embed/IQozTLanJ-M\" title=\"Como hacer una RANA SALTARINA en ORIGAMI\" frameborder=\"0\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\" referrerpolicy=\"strict-origin-when-cross-origin\" allowfullscreen></iframe>'),
(10, 'ftgyh', 'hujmk', 1, 1, '2024-11-21 13:46:30', 14, 'imgs/Captura de pantalla 2024-09-11 083112.png', 'sd');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id_usuario` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(60) NOT NULL,
  `email` varchar(60) NOT NULL,
  `password` varchar(60) NOT NULL,
  `rol_id` int NOT NULL,
  `fecha_registro` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `email` (`email`),
  KEY `rol_id` (`rol_id`)
) ENGINE=MyISAM AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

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
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
