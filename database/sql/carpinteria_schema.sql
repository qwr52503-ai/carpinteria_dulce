-- =====================================================================
-- BASE DE DATOS: CARPINTERIA (Exportación fiel de estructura y catálogos)
-- Motor: MariaDB 10.4+ / InnoDB / utf8mb4_unicode_ci
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `CARPINTERIA` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `CARPINTERIA`;

SET FOREIGN_KEY_CHECKS = 0;

-- Tabla: usuario
CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `apellidos` varchar(150) NOT NULL,
  `correo` varchar(150) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `rol` enum('cliente','admin') NOT NULL DEFAULT 'cliente',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `correo` (`correo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: cliente
CREATE TABLE `cliente` (
  `id_cliente` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `telefono` varchar(10) NOT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `ciudad` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_cliente`),
  UNIQUE KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `cliente_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: categoria_mueble
CREATE TABLE `categoria_mueble` (
  `id_categoria` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_categoria`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: mueble
CREATE TABLE `mueble` (
  `id_mueble` int(11) NOT NULL AUTO_INCREMENT,
  `categoria_id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio_base` decimal(12,2) NOT NULL DEFAULT 0.00,
  `imagen_url` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_mueble`),
  KEY `categoria_id` (`categoria_id`),
  CONSTRAINT `mueble_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categoria_mueble` (`id_categoria`),
  CONSTRAINT `CONSTRAINT_1` CHECK (`precio_base` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: madera
CREATE TABLE `madera` (
  `id_madera` int(11) NOT NULL AUTO_INCREMENT,
  `tipo_madera` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `costo_m3` decimal(12,2) NOT NULL DEFAULT 0.00,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_madera`),
  UNIQUE KEY `tipo_madera` (`tipo_madera`),
  CONSTRAINT `CONSTRAINT_1` CHECK (`costo_m3` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: acabado
CREATE TABLE `acabado` (
  `id_acabado` int(11) NOT NULL AUTO_INCREMENT,
  `tipo_acabado` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `costo_adicional` decimal(12,2) NOT NULL DEFAULT 0.00,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_acabado`),
  UNIQUE KEY `tipo_acabado` (`tipo_acabado`),
  CONSTRAINT `CONSTRAINT_1` CHECK (`costo_adicional` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: diseno
CREATE TABLE `diseno` (
  `id_diseno` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) NOT NULL,
  `mueble_id` int(11) DEFAULT NULL,
  `madera_id` int(11) NOT NULL,
  `acabado_id` int(11) NOT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `precio_estimado` decimal(12,2) NOT NULL DEFAULT 0.00,
  `estado` varchar(30) NOT NULL DEFAULT 'guardado',
  PRIMARY KEY (`id_diseno`),
  KEY `cliente_id` (`cliente_id`),
  KEY `mueble_id` (`mueble_id`),
  KEY `madera_id` (`madera_id`),
  KEY `acabado_id` (`acabado_id`),
  CONSTRAINT `diseno_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `cliente` (`id_cliente`),
  CONSTRAINT `diseno_ibfk_2` FOREIGN KEY (`mueble_id`) REFERENCES `mueble` (`id_mueble`) ON DELETE SET NULL,
  CONSTRAINT `diseno_ibfk_3` FOREIGN KEY (`madera_id`) REFERENCES `madera` (`id_madera`),
  CONSTRAINT `diseno_ibfk_4` FOREIGN KEY (`acabado_id`) REFERENCES `acabado` (`id_acabado`),
  CONSTRAINT `CONSTRAINT_1` CHECK (`precio_estimado` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: cotizacion
CREATE TABLE `cotizacion` (
  `id_cotizacion` int(11) NOT NULL AUTO_INCREMENT,
  `diseno_id` int(11) NOT NULL,
  `fecha_solicitud` timestamp NOT NULL DEFAULT current_timestamp(),
  `precio_final` decimal(12,2) DEFAULT NULL,
  `observaciones_admin` text DEFAULT NULL,
  `estado_cotizacion` enum('pendiente','en_revision','confirmada','rechazada') NOT NULL DEFAULT 'pendiente',
  PRIMARY KEY (`id_cotizacion`),
  KEY `diseno_id` (`diseno_id`),
  CONSTRAINT `cotizacion_ibfk_1` FOREIGN KEY (`diseno_id`) REFERENCES `diseno` (`id_diseno`),
  CONSTRAINT `CONSTRAINT_1` CHECK (`precio_final` is null or `precio_final` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: estado_pedido
CREATE TABLE `estado_pedido` (
  `id_estado_pedido` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_estado` varchar(50) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_estado_pedido`),
  UNIQUE KEY `nombre_estado` (`nombre_estado`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: pedido
CREATE TABLE `pedido` (
  `id_pedido` int(11) NOT NULL AUTO_INCREMENT,
  `cotizacion_id` int(11) NOT NULL,
  `cliente_id` int(11) NOT NULL,
  `fecha_pedido` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_entrega_estimada` date DEFAULT NULL,
  `monto_total` decimal(12,2) NOT NULL,
  `estado_pedido_id` int(11) NOT NULL,
  PRIMARY KEY (`id_pedido`),
  UNIQUE KEY `cotizacion_id` (`cotizacion_id`),
  KEY `cliente_id` (`cliente_id`),
  KEY `estado_pedido_id` (`estado_pedido_id`),
  CONSTRAINT `pedido_ibfk_1` FOREIGN KEY (`cotizacion_id`) REFERENCES `cotizacion` (`id_cotizacion`),
  CONSTRAINT `pedido_ibfk_2` FOREIGN KEY (`cliente_id`) REFERENCES `cliente` (`id_cliente`),
  CONSTRAINT `pedido_ibfk_3` FOREIGN KEY (`estado_pedido_id`) REFERENCES `estado_pedido` (`id_estado_pedido`),
  CONSTRAINT `CONSTRAINT_1` CHECK (`monto_total` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: bitacora_estado_pedido
CREATE TABLE `bitacora_estado_pedido` (
  `id_bitacora` int(11) NOT NULL AUTO_INCREMENT,
  `pedido_id` int(11) NOT NULL,
  `estado_pedido_id` int(11) NOT NULL,
  `fecha_cambio` timestamp NOT NULL DEFAULT current_timestamp(),
  `comentario` text DEFAULT NULL,
  PRIMARY KEY (`id_bitacora`),
  KEY `pedido_id` (`pedido_id`),
  KEY `estado_pedido_id` (`estado_pedido_id`),
  CONSTRAINT `bitacora_estado_pedido_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedido` (`id_pedido`),
  CONSTRAINT `bitacora_estado_pedido_ibfk_2` FOREIGN KEY (`estado_pedido_id`) REFERENCES `estado_pedido` (`id_estado_pedido`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: pago
CREATE TABLE `pago` (
  `id_pago` int(11) NOT NULL AUTO_INCREMENT,
  `pedido_id` int(11) NOT NULL,
  `monto` decimal(12,2) NOT NULL,
  `fecha_pago` timestamp NOT NULL DEFAULT current_timestamp(),
  `metodo_pago` enum('efectivo','transferencia','tarjeta') NOT NULL,
  `comprobante_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_pago`),
  KEY `pedido_id` (`pedido_id`),
  CONSTRAINT `pago_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedido` (`id_pedido`),
  CONSTRAINT `CONSTRAINT_1` CHECK (`monto` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: personalizacion_mesa
CREATE TABLE `personalizacion_mesa` (
  `id_personalizacion` int(11) NOT NULL AUTO_INCREMENT,
  `diseno_id` int(11) NOT NULL,
  `largo` decimal(8,2) NOT NULL,
  `ancho` decimal(8,2) NOT NULL,
  `alto` decimal(8,2) NOT NULL,
  `forma_cubierta` varchar(80) NOT NULL,
  `tipo_patas` varchar(80) NOT NULL,
  `num_personas` int(11) NOT NULL,
  PRIMARY KEY (`id_personalizacion`),
  UNIQUE KEY `diseno_id` (`diseno_id`),
  CONSTRAINT `personalizacion_mesa_ibfk_1` FOREIGN KEY (`diseno_id`) REFERENCES `diseno` (`id_diseno`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: personalizacion_silla
CREATE TABLE `personalizacion_silla` (
  `id_personalizacion` int(11) NOT NULL AUTO_INCREMENT,
  `diseno_id` int(11) NOT NULL,
  `alto_asiento` decimal(8,2) NOT NULL,
  `ancho` decimal(8,2) NOT NULL,
  `profundidad` decimal(8,2) NOT NULL,
  `tipo_respaldo` varchar(80) NOT NULL,
  `asiento_acojinado` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_personalizacion`),
  UNIQUE KEY `diseno_id` (`diseno_id`),
  CONSTRAINT `personalizacion_silla_ibfk_1` FOREIGN KEY (`diseno_id`) REFERENCES `diseno` (`id_diseno`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: personalizacion_ropero
CREATE TABLE `personalizacion_ropero` (
  `id_personalizacion` int(11) NOT NULL AUTO_INCREMENT,
  `diseno_id` int(11) NOT NULL,
  `alto` decimal(8,2) NOT NULL,
  `ancho` decimal(8,2) NOT NULL,
  `profundidad` decimal(8,2) NOT NULL,
  `num_puertas` int(11) NOT NULL,
  `num_cajones` int(11) NOT NULL,
  `num_repisas` int(11) NOT NULL,
  `espacio_colgar` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_personalizacion`),
  UNIQUE KEY `diseno_id` (`diseno_id`),
  CONSTRAINT `personalizacion_ropero_ibfk_1` FOREIGN KEY (`diseno_id`) REFERENCES `diseno` (`id_diseno`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: personalizacion_escritorio
CREATE TABLE `personalizacion_escritorio` (
  `id_personalizacion` int(11) NOT NULL AUTO_INCREMENT,
  `diseno_id` int(11) NOT NULL,
  `largo` decimal(8,2) NOT NULL,
  `ancho` decimal(8,2) NOT NULL,
  `alto` decimal(8,2) NOT NULL,
  `num_cajones` int(11) NOT NULL,
  `pasacables` tinyint(1) NOT NULL DEFAULT 0,
  `portateclado_extraible` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_personalizacion`),
  UNIQUE KEY `diseno_id` (`diseno_id`),
  CONSTRAINT `personalizacion_escritorio_ibfk_1` FOREIGN KEY (`diseno_id`) REFERENCES `diseno` (`id_diseno`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: personalizacion_librero
CREATE TABLE `personalizacion_librero` (
  `id_personalizacion` int(11) NOT NULL AUTO_INCREMENT,
  `diseno_id` int(11) NOT NULL,
  `alto` decimal(8,2) NOT NULL,
  `ancho` decimal(8,2) NOT NULL,
  `profundidad` decimal(8,2) NOT NULL,
  `num_estantes` int(11) NOT NULL,
  `fondo_cerrado` tinyint(1) NOT NULL DEFAULT 0,
  `soporte_peso_kg` decimal(8,2) NOT NULL,
  PRIMARY KEY (`id_personalizacion`),
  UNIQUE KEY `diseno_id` (`diseno_id`),
  CONSTRAINT `personalizacion_librero_ibfk_1` FOREIGN KEY (`diseno_id`) REFERENCES `diseno` (`id_diseno`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: personalizacion_closet
CREATE TABLE `personalizacion_closet` (
  `id_personalizacion` int(11) NOT NULL AUTO_INCREMENT,
  `diseno_id` int(11) NOT NULL,
  `alto` decimal(8,2) NOT NULL,
  `ancho` decimal(8,2) NOT NULL,
  `profundidad` decimal(8,2) NOT NULL,
  `num_secciones` int(11) NOT NULL,
  `num_maleteros` int(11) NOT NULL,
  `puertas_corredizas` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_personalizacion`),
  UNIQUE KEY `diseno_id` (`diseno_id`),
  CONSTRAINT `personalizacion_closet_ibfk_1` FOREIGN KEY (`diseno_id`) REFERENCES `diseno` (`id_diseno`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: personalizacion_comedor
CREATE TABLE `personalizacion_comedor` (
  `id_personalizacion` int(11) NOT NULL AUTO_INCREMENT,
  `diseno_id` int(11) NOT NULL,
  `largo_mesa` decimal(8,2) NOT NULL,
  `ancho_mesa` decimal(8,2) NOT NULL,
  `num_sillas_incluidas` int(11) NOT NULL,
  `tipo_cabecera` varchar(80) NOT NULL,
  PRIMARY KEY (`id_personalizacion`),
  UNIQUE KEY `diseno_id` (`diseno_id`),
  CONSTRAINT `personalizacion_comedor_ibfk_1` FOREIGN KEY (`diseno_id`) REFERENCES `diseno` (`id_diseno`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: personalizacion_mueble_tv
CREATE TABLE `personalizacion_mueble_tv` (
  `id_personalizacion` int(11) NOT NULL AUTO_INCREMENT,
  `diseno_id` int(11) NOT NULL,
  `ancho` decimal(8,2) NOT NULL,
  `alto` decimal(8,2) NOT NULL,
  `profundidad` decimal(8,2) NOT NULL,
  `pulgadas_pantalla` decimal(5,2) NOT NULL,
  `num_compartimentos` int(11) NOT NULL,
  `num_cajones` int(11) NOT NULL,
  PRIMARY KEY (`id_personalizacion`),
  UNIQUE KEY `diseno_id` (`diseno_id`),
  CONSTRAINT `personalizacion_mueble_tv_ibfk_1` FOREIGN KEY (`diseno_id`) REFERENCES `diseno` (`id_diseno`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
-- REGISTROS INICIALES DE CATÁLOGOS (22 registros base)
-- =====================================================================

-- Datos iniciales de categoria_mueble
INSERT IGNORE INTO `categoria_mueble` (`id_categoria`, `nombre`, `descripcion`, `activo`) VALUES (1, 'Mesas', 'Mesas de madera personalizadas', 1);
INSERT IGNORE INTO `categoria_mueble` (`id_categoria`, `nombre`, `descripcion`, `activo`) VALUES (2, 'Sillas', 'Sillas de madera personalizadas', 1);
INSERT IGNORE INTO `categoria_mueble` (`id_categoria`, `nombre`, `descripcion`, `activo`) VALUES (3, 'Roperos', 'Roperos de madera personalizados', 1);
INSERT IGNORE INTO `categoria_mueble` (`id_categoria`, `nombre`, `descripcion`, `activo`) VALUES (4, 'Escritorios', 'Escritorios de madera personalizados', 1);
INSERT IGNORE INTO `categoria_mueble` (`id_categoria`, `nombre`, `descripcion`, `activo`) VALUES (5, 'Libreros', 'Libreros de madera personalizados', 1);
INSERT IGNORE INTO `categoria_mueble` (`id_categoria`, `nombre`, `descripcion`, `activo`) VALUES (6, 'Closets', 'Closets de madera personalizados', 1);
INSERT IGNORE INTO `categoria_mueble` (`id_categoria`, `nombre`, `descripcion`, `activo`) VALUES (7, 'Comedores', 'Comedores de madera personalizados', 1);
INSERT IGNORE INTO `categoria_mueble` (`id_categoria`, `nombre`, `descripcion`, `activo`) VALUES (8, 'Muebles para TV', 'Muebles para televisión personalizados', 1);

-- Datos iniciales de madera
INSERT IGNORE INTO `madera` (`id_madera`, `tipo_madera`, `descripcion`, `costo_m3`, `activo`) VALUES (1, 'Pino', 'Madera de pino para fabricación de muebles', '8500.00', 1);
INSERT IGNORE INTO `madera` (`id_madera`, `tipo_madera`, `descripcion`, `costo_m3`, `activo`) VALUES (2, 'Encino', 'Madera resistente de encino', '18000.00', 1);
INSERT IGNORE INTO `madera` (`id_madera`, `tipo_madera`, `descripcion`, `costo_m3`, `activo`) VALUES (3, 'Cedro', 'Madera de cedro para muebles personalizados', '22000.00', 1);
INSERT IGNORE INTO `madera` (`id_madera`, `tipo_madera`, `descripcion`, `costo_m3`, `activo`) VALUES (4, 'Nogal', 'Madera de nogal para muebles de acabado especial', '25000.00', 1);

-- Datos iniciales de acabado
INSERT IGNORE INTO `acabado` (`id_acabado`, `tipo_acabado`, `descripcion`, `costo_adicional`, `activo`) VALUES (1, 'Natural', 'Acabado natural que conserva la apariencia de la madera', '0.00', 1);
INSERT IGNORE INTO `acabado` (`id_acabado`, `tipo_acabado`, `descripcion`, `costo_adicional`, `activo`) VALUES (2, 'Barniz', 'Acabado protector con barniz', '350.00', 1);
INSERT IGNORE INTO `acabado` (`id_acabado`, `tipo_acabado`, `descripcion`, `costo_adicional`, `activo`) VALUES (3, 'Laca', 'Acabado con laca para una superficie uniforme', '500.00', 1);
INSERT IGNORE INTO `acabado` (`id_acabado`, `tipo_acabado`, `descripcion`, `costo_adicional`, `activo`) VALUES (4, 'Pintura', 'Acabado de madera con pintura', '450.00', 1);

-- Datos iniciales de estado_pedido
INSERT IGNORE INTO `estado_pedido` (`id_estado_pedido`, `nombre_estado`, `descripcion`) VALUES (1, 'Pendiente', 'El pedido fue registrado y espera revisión.');
INSERT IGNORE INTO `estado_pedido` (`id_estado_pedido`, `nombre_estado`, `descripcion`) VALUES (2, 'En revisión', 'El administrador está revisando la solicitud.');
INSERT IGNORE INTO `estado_pedido` (`id_estado_pedido`, `nombre_estado`, `descripcion`) VALUES (3, 'Aceptado', 'El pedido fue aceptado por el administrador.');
INSERT IGNORE INTO `estado_pedido` (`id_estado_pedido`, `nombre_estado`, `descripcion`) VALUES (4, 'En fabricación', 'El mueble se encuentra en proceso de fabricación.');
INSERT IGNORE INTO `estado_pedido` (`id_estado_pedido`, `nombre_estado`, `descripcion`) VALUES (5, 'Terminado', 'El mueble está terminado y listo para entregar.');
INSERT IGNORE INTO `estado_pedido` (`id_estado_pedido`, `nombre_estado`, `descripcion`) VALUES (6, 'Entregado', 'El mueble fue entregado al cliente.');

