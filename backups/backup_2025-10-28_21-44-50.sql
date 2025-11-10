-- Respaldo generado el 28/10/2025 21:44:50
-- Base de datos: bd_plantilla_maestra

DROP TABLE IF EXISTS `configuracion`;
CREATE TABLE `configuracion` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `telefono` varchar(50) DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `favicon` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `configuracion` VALUES ('1','SecuryTech','admin@correo.com','50588207826','Dirección de prueba','logo_eb64aaebc4.jpg','favicon_899a7bb207.png','2025-09-11 10:09:43','2025-10-28 00:22:13');


DROP TABLE IF EXISTS `licencias`;
CREATE TABLE `licencias` (
  `idlicencia` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text NOT NULL,
  `duracion` int(10) unsigned NOT NULL COMMENT 'Duración en días',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=Activa, 0=Inactiva',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`idlicencia`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `licencias` VALUES ('1','Licencia de prueba','Licencia para probar funcionalidad','1','1','2025-10-24 18:45:57','2025-10-27 22:40:08');
INSERT INTO `licencias` VALUES ('2','Licencia basica','Licencia basica para probar funcionalidades del sistema de plantilla maestra.','15','1','2025-10-25 05:06:21','2025-10-25 05:06:21');


DROP TABLE IF EXISTS `modulo`;
CREATE TABLE `modulo` (
  `idmodulo` bigint(20) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(50) NOT NULL,
  `descripcion` text NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`idmodulo`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_swedish_ci;

INSERT INTO `modulo` VALUES ('1','Dashboard','Modulo principal ','1');
INSERT INTO `modulo` VALUES ('2','Usuarios','Modulos usuarios','1');
INSERT INTO `modulo` VALUES ('3','Licencias','Modulo licencias para admintrar tiempo de uso para el cliente','1');


DROP TABLE IF EXISTS `permisos`;
CREATE TABLE `permisos` (
  `idpermiso` bigint(20) NOT NULL AUTO_INCREMENT,
  `rolid` bigint(20) NOT NULL,
  `moduloid` bigint(20) NOT NULL,
  `r` int(11) NOT NULL DEFAULT 0,
  `w` int(11) NOT NULL DEFAULT 0,
  `u` int(11) NOT NULL DEFAULT 0,
  `d` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`idpermiso`),
  KEY `rolid` (`rolid`),
  KEY `moduloid` (`moduloid`),
  CONSTRAINT `permisos_ibfk_1` FOREIGN KEY (`rolid`) REFERENCES `rol` (`idrol`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `permisos_ibfk_2` FOREIGN KEY (`moduloid`) REFERENCES `modulo` (`idmodulo`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=129 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_swedish_ci;

INSERT INTO `permisos` VALUES ('99','2','1','1','0','0','0');
INSERT INTO `permisos` VALUES ('100','2','2','1','1','1','0');
INSERT INTO `permisos` VALUES ('103','3','1','1','1','0','0');
INSERT INTO `permisos` VALUES ('104','3','2','1','0','0','0');
INSERT INTO `permisos` VALUES ('126','1','1','1','1','1','1');
INSERT INTO `permisos` VALUES ('127','1','2','1','1','1','1');
INSERT INTO `permisos` VALUES ('128','1','3','1','1','1','1');


DROP TABLE IF EXISTS `persona`;
CREATE TABLE `persona` (
  `idpersona` bigint(20) NOT NULL AUTO_INCREMENT,
  `identificacion` varchar(30) DEFAULT NULL,
  `nombres` varchar(80) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `telefono` bigint(20) NOT NULL,
  `email_user` varchar(100) NOT NULL,
  `password` varchar(75) NOT NULL,
  `nit` varchar(20) DEFAULT NULL,
  `nombrefiscal` varchar(80) DEFAULT NULL,
  `direccionfiscal` varchar(100) DEFAULT NULL,
  `token` varchar(100) DEFAULT NULL,
  `rolid` bigint(20) NOT NULL,
  `img_user` varchar(255) NOT NULL,
  `datecreated` datetime NOT NULL DEFAULT current_timestamp(),
  `status` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`idpersona`),
  KEY `rolid` (`rolid`),
  CONSTRAINT `persona_ibfk_1` FOREIGN KEY (`rolid`) REFERENCES `rol` (`idrol`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_swedish_ci;

INSERT INTO `persona` VALUES ('1','201-290787-0004L','Lenin Vladimir','Rios Vasquez','88207826','lenin.rios@securytech.com','$2y$10$bzltR4RvcOgEM7JBZcbK8OW5esBF7RkmSTB2GB5kYnQVANsoJb2pe','NIC2012907870004L','SECURYTECH','LA VILLA SANDINO, PROYECTO PAZ Y VIDA','','1','a7bde55e6f6779f55f54.jpg','2025-09-27 14:32:58','1');
INSERT INTO `persona` VALUES ('2','201-090589-0000P','Ingrid Vanessa','Chavez Matus','83818396','ingrid.chavez@info.com','$2y$10$gHwmL.rh5AN7k9I/iBypxObV5o2MeDFseqZFAzN.feCarRGG4InNG',NULL,NULL,NULL,NULL,'2','aae6d235d454f9dfdece.jpg','2025-09-27 15:05:19','1');
INSERT INTO `persona` VALUES ('3','201-011219-0003L','Nahomi Guadalupe','Rios Chavez','83818396','nahomi.rios@info.com','$2y$10$unclz1iGEhGSvC6fthRaBuw8nwmp1xOg.c8gaQ0.PQcTL0d.sWGee',NULL,NULL,NULL,NULL,'3','bae8cd41d1cb73a47466.jpg','2025-10-23 21:40:06','1');
INSERT INTO `persona` VALUES ('4','20107045300003J','Julia Maria','Vasquez Vegas','86530199','julia.maria@gmail.com','$2y$10$ILPNCV9Qh7KWxx/p3kbMBeqrXw1HMzy129kGQ6NLCOBqsJwfipvkO',NULL,NULL,NULL,NULL,'3','0e06f0485659515b1e99.jpg','2025-10-28 05:15:18','1');


DROP TABLE IF EXISTS `rol`;
CREATE TABLE `rol` (
  `idrol` bigint(20) NOT NULL AUTO_INCREMENT,
  `nombrerol` varchar(50) NOT NULL,
  `descripcion` text NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`idrol`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_swedish_ci;

INSERT INTO `rol` VALUES ('1','Administrador','Modulo para el administrador del sistema.','1');
INSERT INTO `rol` VALUES ('2','Supervisor','Rol de supervisorss','1');
INSERT INTO `rol` VALUES ('3','Contador','Rol del contador de la Empresasss','1');


DROP TABLE IF EXISTS `usuario_licencia`;
CREATE TABLE `usuario_licencia` (
  `idusuario_licencia` bigint(20) NOT NULL AUTO_INCREMENT,
  `idusuario` bigint(20) NOT NULL,
  `idlicencia` bigint(20) unsigned NOT NULL,
  `fecha_asignacion` datetime NOT NULL DEFAULT current_timestamp(),
  `fecha_expiracion` datetime NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=Activa, 0=Inactiva',
  PRIMARY KEY (`idusuario_licencia`),
  KEY `fk_usuario` (`idusuario`),
  KEY `fk_licencia` (`idlicencia`),
  CONSTRAINT `fk_licencia` FOREIGN KEY (`idlicencia`) REFERENCES `licencias` (`idlicencia`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_usuario` FOREIGN KEY (`idusuario`) REFERENCES `persona` (`idpersona`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `usuario_licencia` VALUES ('1','1','1','2025-10-24 18:46:48','2025-10-28 02:46:25','0');
INSERT INTO `usuario_licencia` VALUES ('2','2','2','2025-10-25 05:43:54','2025-11-09 00:00:00','1');
INSERT INTO `usuario_licencia` VALUES ('3','3','1','2025-10-26 22:06:41','2025-10-28 00:00:00','0');
INSERT INTO `usuario_licencia` VALUES ('4','4','2','2025-10-28 05:15:44','2025-11-12 00:00:00','1');


