SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;
-- --------------------------------------------------------
-- --------------------------------------------------------



-- Volcando estructura de base de datos para suburban
CREATE DATABASE IF NOT EXISTS `suburban` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `suburban`;

-- Volcando estructura para tabla suburban.categorias
DROP TABLE IF EXISTS `categorias`;
CREATE TABLE IF NOT EXISTS `categorias` (
  `codigo` int(11) NOT NULL AUTO_INCREMENT,
  `descripcion` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla suburban.categorias: ~6 rows (aproximadamente)
INSERT INTO `categorias` (`codigo`, `descripcion`) VALUES
	(1, 'COUPE'),
	(2, 'SUV'),
	(3, 'DEPORTIVO'),
	(4, 'SUPER_DEPORTIVO'),
	(5, 'MOTO'),
	(6, 'ESPECIAL');

-- Volcando estructura para tabla suburban.detalle
DROP TABLE IF EXISTS `detalle`;
CREATE TABLE IF NOT EXISTS `detalle` (
  `codigo_pedido` int(11) NOT NULL,
  `codigo_producto` int(11) NOT NULL,
  `unidades` int(11) DEFAULT 1,
  `precio_unitario` decimal(12,2) DEFAULT 0.00,
  PRIMARY KEY (`codigo_pedido`,`codigo_producto`),
  KEY `contiene` (`codigo_producto`),
  CONSTRAINT `contiene` FOREIGN KEY (`codigo_producto`) REFERENCES `productos` (`codigo`),
  CONSTRAINT `referentea` FOREIGN KEY (`codigo_pedido`) REFERENCES `pedidos` (`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- Volcando estructura para tabla suburban.estados
DROP TABLE IF EXISTS `estados`;
CREATE TABLE IF NOT EXISTS `estados` (
  `codigo` int(11) NOT NULL AUTO_INCREMENT,
  `descripcion` varchar(16) DEFAULT NULL,
  PRIMARY KEY (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla suburban.estados: ~4 rows (aproximadamente)
INSERT INTO `estados` (`codigo`, `descripcion`) VALUES
	(1, 'PENDIENTE'),
	(2, 'ENVIADO'),
	(3, 'ENTREGADO'),
	(4, 'CANCELADO');

-- Volcando estructura para tabla suburban.pedidos
DROP TABLE IF EXISTS `pedidos`;
CREATE TABLE IF NOT EXISTS `pedidos` (
  `codigo` int(11) NOT NULL AUTO_INCREMENT,
  `persona` int(11) NOT NULL,
  `fecha` date DEFAULT curdate(),
  `importe` decimal(12,2) DEFAULT 0.00,
  `estado` int(11) NOT NULL,
  PRIMARY KEY (`codigo`),
  KEY `pedidopor` (`persona`),
  KEY `enestado` (`estado`),
  CONSTRAINT `enestado` FOREIGN KEY (`estado`) REFERENCES `estados` (`codigo`),
  CONSTRAINT `pedidopor` FOREIGN KEY (`persona`) REFERENCES `usuarios` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- Volcando estructura para tabla suburban.productos
DROP TABLE IF EXISTS `productos`;
CREATE TABLE IF NOT EXISTS `productos` (
  `codigo` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL COMMENT 'Nombre del producto',
  `descripcion` varchar(255) DEFAULT 'NULL',
  `precio` decimal(15,2) DEFAULT 0.00,
  `existencias` int(11) DEFAULT 0,
  `imagen` varchar(255) DEFAULT 'NULL',
  `categoria` int(11) NOT NULL,
  PRIMARY KEY (`codigo`),
  KEY `pertenecea` (`categoria`),
  CONSTRAINT `pertenecea` FOREIGN KEY (`categoria`) REFERENCES `categorias` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla suburban.productos: ~30 rows (aproximadamente)
INSERT INTO `productos` (`codigo`, `nombre`, `descripcion`, `precio`, `existencias`, `imagen`, `categoria`) VALUES
	(1, 'Porsche 911 Carrera', 'COUPE', 120000.00, 2, 'https://wallpaper.forfun.com/fetch/53/5389dae3f2c97fde3a9691a3cbebabfa.jpeg', 1),
	(2, 'Mercedes G-Wagon', 'COUPE', 150000.00, 1, 'https://commons.wikimedia.org/wiki/Special:FilePath/2019_Mercedes-AMG_G_63.jpg?width=1280', 1),
	(3, 'Audi R8 V10 Plus', 'Motor V10 atmosférico y diseño radical.', 180000.00, 2, 'https://commons.wikimedia.org/wiki/Special:FilePath/2018_Audi_R8_Coupe_V10_plus_Front.jpg?width=1280', 1),
	(4, 'BMW M4 Coupé', 'Deportivo elegante con altas prestaciones.', 85000.00, 3, 'https://commons.wikimedia.org/wiki/Special:FilePath/BMW_M4_CSL_Coup%C3%A9_%28G82%2C_2022%29_%2852569510658%29.jpg?width=1280', 1),
	(5, 'Ferrari Daytona SP3', 'Estilo icónico y potencia italiana.', 500000.00, 1, 'https://www.topgear.com/sites/default/files/2022/07/12-Ferrari-Daytona-SP3.jpg', 1),
	(6, 'Bentley Batur', 'Lujo británico con potencia impresionante.', 450000.00, 1, 'https://www.cityam.com/wp-content/uploads/2023/11/Batur-Purple-Sector-13-1-1.jpg?w=960', 1),
	(7, 'Lamborghini Urus', 'El SUV más rápido del mundo.', 250000.00, 4, 'https://preview.thenewsmarket.com/Previews/lamb/StillAssets/1920x1440/620799_v2.jpg', 2),
	(8, 'BMW X6 M', 'Diseño agresivo con rendimiento M.', 130000.00, 5, 'https://di-uploads-pod26.dealerinspire.com/rusnakbmw/uploads/2022/05/BMW-X6-Banner.jpg', 2),
	(9, 'BMW X4 M40i', 'SUV compacto con alma deportiva.', 90000.00, 5, 'https://commons.wikimedia.org/wiki/Special:FilePath/BMW_X4_M_%28G02%29_FL_1X7A0310.jpg?width=1280', 2),
	(10, 'Porsche Cayenne Turbo GT', 'Prestaciones extremas en formato SUV.', 180000.00, 2, 'https://i.pinimg.com/736x/aa/f3/db/aaf3dbf1a16836474cd40ea1e31b5fed.jpg', 2),
	(11, 'Mercedes GLE Coupé', 'Estilo y tecnología en un SUV coupé.', 115000.00, 3, 'https://fleets.prestige.cars/fleets/d00b9498-3f5a-40c9-9700-c285f8c7a678/GLE_63s_AMG_d2ee65177c97_2e5b3277547d_lg.jpg', 2),
	(12, 'Aston Martin DBX707', 'Elegancia y fuerza en un SUV de lujo.', 220000.00, 2, 'https://commons.wikimedia.org/wiki/Special:FilePath/Aston_Martin_DBX707_AMR23_Edition_IMG_0007.jpg?width=1280', 2),
	(13, 'BMW M3', 'Clásico deportivo alemán con alma racing.', 80000.00, 6, 'https://s1.cdn.autoevolution.com/images/news/gallery/murdered-out-bmw-m3-proves-less-is-more-sports-sedan-is-darker-than-night-itself_1.jpg', 3),
	(14, 'Mercedes-AMG GT', 'Diseño único y motor V8 biturbo.', 150000.00, 4, 'https://fotos.perfil.com//2024/09/19/900/0/mercedes-amg-gt-63-pro-4matic-1875848.jpg', 3),
	(15, 'Jaguar F-Type R', 'Elegancia británica con potencia bruta.', 130000.00, 3, 'https://canadianautoreview.ca/wp-content/uploads/2024/11/jaguar-f-type-r-thunder.jpg', 3),
	(16, 'Toyota Supra GR', 'Deportivo japonés con legado legendario.', 65000.00, 5, 'https://www.buyatoyota.com/sharpr/bat/assets/img/vehicle-info/Supra/2024/gallery-10.jpeg', 3),
	(17, 'Nissan GT-R Nismo', 'Tecnología avanzada y velocidad pura.', 160000.00, 2, 'https://mir-s3-cdn-cf.behance.net/projects/404/d991c1105310523.Y3JvcCwyMjA0LDE3MjQsMTc0LDI3Mg.jpg', 3),
	(18, 'Chevrolet Corvette C8', 'Motor central y diseño moderno americano.', 95000.00, 4, 'https://motorillustrated.com/wp-content/uploads/2019/07/2020-Chevrolet-Corvette-Stingray-035.jpg', 3),
	(19, 'Lamborghini Aventador', 'Diseño agresivo y motor V12 atmosférico.', 400000.00, 0, 'https://i.ytimg.com/vi/V04PL6gQoik/hq720.jpg', 4),
	(20, 'Ferrari 488 Spider', 'V8 biturbo en un descapotable espectacular.', 250000.00, 1, 'https://commons.wikimedia.org/wiki/Special:FilePath/Ferrari_488_Spider_7.jpg?width=1280', 4),
	(21, 'McLaren 720S', 'Aerodinámica activa y motor V8 biturbo.', 300000.00, 2, 'https://www.the-lowdown.com/wp-content/uploads/2021/11/mclaren-720s-michelin-rear-quarter-doors-open-city-night-time-landscape.jpg', 4),
	(22, 'Aston Martin Valkyrie', 'Tecnología de F1 para carretera.', 3000000.00, 1, 'https://4kwallpapers.com/images/wallpapers/aston-martin-2880x1800-10236.jpg', 4),
	(23, 'Koenigsegg Jesko', 'Máxima ingeniería sueca y velocidad.', 3200000.00, 1, 'https://cdna.artstation.com/p/assets/images/images/029/745/148/large/christer-stormark-1.jpg?1598561121', 4),
	(24, 'Bugatti Chiron', 'W16 y más de 1500CV de lujo extremo.', 2500000.00, 1, 'https://imagenes.20minutos.es/files/image_1920_1080/uploads/imagenes/2023/02/20/bugatti-chiron-profilee.jpeg', 4),
	(25, 'Ducati Panigale V4 R', 'Máxima potencia en circuito y carretera.', 45000.00, 6, 'https://images.unsplash.com/photo-1698695067900-2bcfca3d2071?fm=jpg&q=60&w=3000&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8ZHVjYXRpJTIwcGFuaWdhbGUlMjB2NHxlbnwwfHwwfHx8MA%3D%3D', 5),
	(26, 'Yamaha R1M', 'Precisión japonesa y control electrónico.', 35000.00, 4, 'https://commons.wikimedia.org/wiki/Special:FilePath/2015%20Yamaha%20YZF-R1M.JPG?width=960', 5),
	(27, 'Kawasaki Ninja H2R', 'Potencia sobrealimentada sin igual.', 55000.00, 2, 'https://i.pinimg.com/736x/92/bd/99/92bd99ebb649e2dee0e65d7b1fcc014c.jpg', 5),
	(28, 'BMW S1000RR', 'Rendimiento alemán y diseño futurista.', 30000.00, 5, 'https://i.redd.it/l63opchnrbe81.jpg', 5),
	(29, 'Aprilia RSV4 Factory', 'Motor V4 y tecnología de competición.', 33000.00, 3, 'https://commons.wikimedia.org/wiki/Special:FilePath/2024%20Aprilia%20RSV4.jpg?width=960', 5),
	(30, 'Honda CBR1000RR-R Fireblade', 'Precisión extrema en pista y calle.', 32000.00, 4, 'https://commons.wikimedia.org/wiki/Special:FilePath/2024%20Honda%20CBR1000RR-R%20Fireblade%20SP.jpg?width=960', 5);

-- Volcando estructura para tabla suburban.usuarios
DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE IF NOT EXISTS `usuarios` (
  `codigo` int(11) NOT NULL AUTO_INCREMENT,
  `usuario` varchar(32) NOT NULL,
  `clave` varchar(72) DEFAULT '',
  `activo` int(11) DEFAULT 1,
  `admin` int(11) DEFAULT 0,
  `nombre` varchar(64) DEFAULT NULL,
  `apellidos` varchar(128) DEFAULT NULL,
  `domicilio` varchar(128) DEFAULT NULL,
  `poblacion` varchar(64) DEFAULT NULL,
  `provincia` varchar(32) DEFAULT NULL,
  `cp` char(5) DEFAULT NULL,
  `telefono` char(9) DEFAULT NULL,
  PRIMARY KEY (`codigo`),
  UNIQUE KEY `usuario` (`usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



-- Datos de demostración (ficticios). Solo para probar en local.
--   Panel de administración: admin / demo-admin-2025
--   Tienda:                  cliente / demo-cliente-2025
INSERT INTO `usuarios` (`codigo`,`usuario`,`clave`,`activo`,`admin`,`nombre`,`apellidos`,`domicilio`,`poblacion`,`provincia`,`cp`,`telefono`) VALUES
	(1,'admin','$2y$10$5uVPbe57FO9i8GEdyCpND./9inE2sRjuvPVCRmXR1Td.yi8DMjAzG',1,1,'Admin','Demo','Calle Ejemplo 1','Valencia','Valencia','46000','600000000'),
	(2,'cliente','$2y$10$g8.JlrKiA9mDVp809QXyLOMQshjHkhKcXRDQ.jj2wAqzBNHTTpCIG',1,0,'Cliente','Demo','Calle Ejemplo 2','Valencia','Valencia','46000','600000001');
INSERT INTO `pedidos` (`codigo`,`persona`,`fecha`,`importe`,`estado`) VALUES
	(1,2,'2025-05-04',120000.00,1),
	(2,2,'2025-05-05',180000.00,2);
INSERT INTO `detalle` (`codigo_pedido`,`codigo_producto`,`unidades`,`precio_unitario`) VALUES
	(1,1,1,120000.00),
	(2,3,1,180000.00);
SET FOREIGN_KEY_CHECKS=1;
