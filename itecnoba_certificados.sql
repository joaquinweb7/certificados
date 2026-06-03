-- MySQL dump 10.13  Distrib 8.0.39, for Linux (x86_64)
--
-- Host: localhost    Database: itecnoba_verificar
-- ------------------------------------------------------
-- Server version	8.0.39-0ubuntu0.22.04.1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `carnets`
--

DROP TABLE IF EXISTS `carnets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `carnets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombres` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellidos` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cedula_identidad` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `codigo_estudiante` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_emision` date NOT NULL,
  `fecha_caducidad` date NOT NULL,
  `carrera` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `semestre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `observacion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'vigente',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `carnets_cedula_identidad_unique` (`cedula_identidad`),
  UNIQUE KEY `carnets_codigo_estudiante_unique` (`codigo_estudiante`)
) ENGINE=InnoDB AUTO_INCREMENT=158 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carnets`
--

LOCK TABLES `carnets` WRITE;
/*!40000 ALTER TABLE `carnets` DISABLE KEYS */;
INSERT INTO `carnets` VALUES (1,'JUAN PEREZ','ENRIQUE','11110000','2000A1','2025-09-01','2025-09-24','MECANICA AUTOMOTRIZ','SEXTO',NULL,'vigente','2025-09-19 19:22:17','2025-09-19 19:30:37'),(2,'AGUILAR COCA','LUIS FERNANDO','14235513','202601155','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(3,'APAZA CALDERON','ALEX','13035755','202601156','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(4,'BRAVO CONDO','ELVIS','13257016','202601157','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(5,'CESPEDES MAMANI','RUBEN','8695504','202601158','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(6,'COLQUE MAMANI','SAMUEL','8277535','202601159','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(7,'COSTANA ARGOTE','ERICK BRAYAN','13910683','202601160','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(8,'CUICO ROMERO','ROBERTH ALEX','8764387','202601161','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(9,'ESCOBAR MAMANI','RAUL','9340714','202601162','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(10,'FALZO ESPINOZA','EVER','13646807','202601163','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(11,'FERNANDEZ ALVAREZ','JAVIER','9464730','202601164','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(12,'FLORES GUTIERREZ','WILDER CARLOS','12681486','202601165','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(13,'GOMEZ JANCO','BRYAN HIPOLITO','14329365','202601166','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(14,'GUAYACHO ALVAREZ','FERNANDO JOSE','14345426','202601167','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(15,'MARAZ ZURITA','JOSE BEYMAR','15623314','202601168','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(16,'NOLASCO FLORES','CRISTHIAN','9495196','202601169','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(17,'OLARTE JAMIRA','BRAYAN ALEXANDER','9439680','202601170','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(18,'PINTO ROMERO','LUIS HECTOR','9519190','202601171','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(19,'QUISPE ORTEGA','LUIS GONZALO','9337506','202601172','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(20,'QUISPE TICONA','IVAN','9252396','202601173','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(21,'RIVAS ANDRADE','RILBER','12464549','202601174','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(22,'RODRIGUEZ FRANCO','DAVID','14329592','202601175','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(23,'ROMERO MENDOZA','LUIS MIGUEL','12938603','202601176','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(24,'SALAS SANTOS','ELVIS','9431669','202601177','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(25,'TINTA RODRIGUEZ','IVAN','9434525','202601178','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(26,'VEIZAGA CORDOVA','BEIMAR','9308881','202601179','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(27,'BALDERRAMA QUIROZ','MIJAEL JHORDIS','8832307','202601180','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(28,'CUTIMBA QUISPE','RAUL','6445164','202601181','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(29,'DIAZ ASCARRUNZ','NICOLAS ANTONIO','8859329','202601182','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(30,'LIMACHI CADENA','LIMBER LUIS','14737908','202601183','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(31,'CORTEZ MONTEJO','RAUL','13725341','202601184','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 04:54:23','2026-02-27 04:54:23'),(101,'FREDDY','LOPEZ DELGADILLO','13131922','202601101','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(102,'ADOLFO','GUADUAY SEMO','13746997','202601102','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(103,'BRIAN','AGUILAR VERGARA','8720159','202601103','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(104,'ELISEO','ALANES HUANCA','9458875','202601104','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(105,'OSCAR WILLY','BANDA RAMIREZ','13064049','202601105','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(106,'JULIO FERNANDO','CASILLAS ABASTO','15719946','202601106','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(107,'RODRIGO','CAZANA PANOSO','16345173','202601107','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(108,'JOSE MARIA','CHAMBILLA IRIARTE','13588197','202601108','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(109,'CRISTIAN','VELIZ TABOADA','14235308','202601109','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(110,'WILFREDO','DURAN QUISPE','13588805','202601110','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(111,'MARCIAL','ESPADERO CALANI','14698257','202601111','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(112,'ANCELMO','FLORES FERNANDEZ','9462584','202601112','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(113,'ERICK','HINOJOSA PACO','8772926','202601113','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(114,'JHONATHAN','RAMOS REYES','13158303','202601114','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(115,'JHON BANGENLSY','JIMENEZ COSSIO','12998376','202601115','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(116,'DEYVI','LOPEZ CAMACHO','10534062','202601116','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(117,'JOEL','LOPEZ RIOS','9516135','202601117','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(118,'EDGAR','LOVERA MERCADO','13587515','202601118','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(119,'LUIS GUSTAVO','ESCOBAR','13042189','202601119','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(120,'LUIS GUSTAVO','VELIZ MEDINA','13892313','202601120','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(121,'ANTONIO JOSE CARLOS','MAMANI CORONOEL','13099495','202601121','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(122,'HAROLD ADRIAN','MAMANI GONZALES','9532778','202601122','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(123,'ROLANDO','MARIN QUIROGA','14699287','202601124','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(124,'MAXIMILIANO','MAYTA CHOQUE','6543592','202601125','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(125,'GUSTAVO DANIEL','MORALES MERCADO','13226962','202601126','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(126,'ROMEL','PAHUASI MARIACA','9390001','202601127','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(127,'RUAN CESAR','CASTAYA MAMANI','11090052','202601128','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(128,'ALEJANDRO FRANCISCO','SALAZAR PORTILLO','3572363','202601129','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(129,'PABLO BRUNO','TORRES TERCEROS','14121909','202601130','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(130,'DANIEL','TITO SALINAS','14695058','202601131','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(131,'ALAN SAID','VARGAS MENDOZA','13034159','202601132','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(132,'RIMBER','VARGAS PORTILLO','13659710','202601133','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(133,'GROVER','ZURITA BARRIOS','14057726','202601134','2026-02-26','2026-12-31','Tec. Sup. Mecánica Automotriz','1',NULL,'vigente','2026-02-27 19:16:07','2026-02-27 19:16:07'),(146,'ISRAEL','GUZMAN FLORES','7963130','202601201','2026-04-04','2026-12-31','MECANICA AUTOMOTRIZ','1',NULL,'vigente','2026-04-11 18:40:15','2026-04-11 18:40:15'),(147,'SERGIO ANTONIO','GUTIERREZ MERLO','13842033','202601202','2026-04-04','2026-12-31','MECANICA AUTOMOTRIZ','1',NULL,'vigente','2026-04-11 18:40:15','2026-04-11 18:40:15'),(148,'HERNAN','HEREDIA SANCHEZ','13387819','202601203','2026-04-04','2026-12-31','MECANICA AUTOMOTRIZ','1',NULL,'vigente','2026-04-11 18:40:15','2026-04-11 18:40:15'),(149,'DAVID','HIDALGO MAMANI','8745726','202601204','2026-04-04','2026-12-31','MECANICA AUTOMOTRIZ','1',NULL,'vigente','2026-04-11 18:40:15','2026-04-11 18:40:15'),(150,'ALEX','PORTUGUEZ ESCOBAR','14440221','202601207','2026-04-04','2026-12-31','MECANICA AUTOMOTRIZ','1',NULL,'vigente','2026-04-11 18:40:15','2026-04-11 18:40:15'),(151,'RONALD FERNANDO','QUENTA SANTIVAÑEZ','7450002','202601208','2026-04-04','2026-12-31','MECANICA AUTOMOTRIZ','1',NULL,'vigente','2026-04-11 18:40:15','2026-04-11 18:40:15'),(152,'RAOMIR EDSON','RAMIREZ PEREZ','5159021','202601209','2026-04-04','2026-12-31','MECANICA AUTOMOTRIZ','1',NULL,'vigente','2026-04-11 18:40:15','2026-04-11 18:40:15'),(153,'DIEGO ARMANDO','REQUE GUEVARA','8717442','202601210','2026-04-04','2026-12-31','MECANICA AUTOMOTRIZ','1',NULL,'vigente','2026-04-11 18:40:15','2026-04-11 18:40:15'),(154,'KEVIN','ROJAS SARABIA','9339507','202601211','2026-04-04','2026-12-31','MECANICA AUTOMOTRIZ','1',NULL,'vigente','2026-04-11 18:40:15','2026-04-11 18:40:15'),(155,'ALEX','SEGOVIA COSSIO','13744936','202601212','2026-04-04','2026-12-31','MECANICA AUTOMOTRIZ','1',NULL,'vigente','2026-04-11 18:40:15','2026-04-11 18:40:15'),(156,'DIEGO','TERRAZAS RIVERA','8682905','202601213','2026-04-04','2026-12-31','MECANICA AUTOMOTRIZ','1',NULL,'vigente','2026-04-11 18:40:15','2026-04-11 18:40:15'),(157,'ELMER','ZAPATA','8670416','202601214','2026-04-04','2026-12-31','MECANICA AUTOMOTRIZ','1',NULL,'vigente','2026-04-11 18:40:15','2026-04-11 18:40:15');
/*!40000 ALTER TABLE `carnets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `certificados`
--

DROP TABLE IF EXISTS `certificados`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `certificados` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre_estudiante` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre_curso_id` bigint unsigned NOT NULL,
  `carnet` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `codigo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `plantilla_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `certificados_nombre_curso_id_foreign` (`nombre_curso_id`),
  KEY `certificados_plantilla_id_foreign` (`plantilla_id`),
  CONSTRAINT `certificados_nombre_curso_id_foreign` FOREIGN KEY (`nombre_curso_id`) REFERENCES `certificados_cursos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `certificados_plantilla_id_foreign` FOREIGN KEY (`plantilla_id`) REFERENCES `certificados_plantillas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `certificados`
--

LOCK TABLES `certificados` WRITE;
/*!40000 ALTER TABLE `certificados` DISABLE KEYS */;
INSERT INTO `certificados` VALUES (1,'PRUEBA CURSO',1,'AAA111','AAA33asd13@gmail.com','1111ASD',1,'2025-09-19 19:44:28','2025-09-19 19:44:28'),(2,'PEDRO ARMANDO ESCALERA',2,'75917410','tenorioweb7@gmail.com','75917410',4,'2026-03-20 20:48:59','2026-03-20 20:48:59');
/*!40000 ALTER TABLE `certificados` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `certificados_cursos`
--

DROP TABLE IF EXISTS `certificados_cursos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `certificados_cursos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `duracion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` enum('activo','inactivo') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'activo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `certificados_cursos`
--

LOCK TABLES `certificados_cursos` WRITE;
/*!40000 ALTER TABLE `certificados_cursos` DISABLE KEYS */;
INSERT INTO `certificados_cursos` VALUES (1,'PRUEBA CURSO','ASD','1111','activo','2025-09-19 19:43:46','2025-09-19 19:43:46'),(2,'CONVERSION MOTORES A GASOLINA A GAS VEHICULAR(GNV)',NULL,NULL,'activo','2026-03-20 20:48:14','2026-03-20 20:48:14');
/*!40000 ALTER TABLE `certificados_cursos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `certificados_plantillas`
--

DROP TABLE IF EXISTS `certificados_plantillas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `certificados_plantillas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `imagen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre_estudiante_x` int DEFAULT '0',
  `nombre_estudiante_y` int DEFAULT '90',
  `nombre_curso_x` int DEFAULT '75',
  `nombre_curso_y` int DEFAULT '123',
  `qr_x` int DEFAULT '210',
  `qr_y` int DEFAULT '14',
  `codigo_x` int DEFAULT '210',
  `codigo_y` int DEFAULT '60',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `certificados_plantillas`
--

LOCK TABLES `certificados_plantillas` WRITE;
/*!40000 ALTER TABLE `certificados_plantillas` DISABLE KEYS */;
INSERT INTO `certificados_plantillas` VALUES (1,'NOMBRE 1','path/to/image1',1275,1650,1275,1800,2200,3000,1275,3100,'2025-09-19 19:21:05','2025-09-19 19:21:05'),(2,'NOMBRE 2','path/to/image2',1275,1600,1275,1750,2100,2900,1275,3050,'2025-09-19 19:21:05','2025-09-19 19:21:05'),(3,'NOMBRE 3','path/to/image3',0,90,75,123,210,14,210,60,'2025-09-19 19:21:05','2025-09-19 19:21:05'),(4,'CONVERSION A GAS 2026','certificados/background_images/F2GcAdWBUbGP3OmOGKGXx9MfXMN8cB3ecu39LJTd.png',0,90,75,123,210,14,210,60,'2026-03-20 20:46:24','2026-03-20 20:46:24');
/*!40000 ALTER TABLE `certificados_plantillas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2024_11_14_173051_create_certificados_plantillas_table',1),(5,'2024_11_14_204500_create_certificados_cursos_table',1),(6,'2024_11_15_164039_create_certificados_table',1),(7,'2024_11_18_114047_create_smtp_table',1),(8,'2025_08_12_222349_create_carnets_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('6YIAq4KDlk403z9WnENLsYBcWcRKRfmKFhbhLRKM',NULL,'172.70.214.67','Mozilla/5.0 (Linux; Android 10; HUAWEI P30 Pro) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/89.0.4389.105 Mobile Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiaWpRMVUwanhrNTBhdEdlOFJ1M1ZOdk5DN3Noc1NicmxHNk8yUnl1YyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDA6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5iby9jYXJuZXQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1780349445),('ctwcOBYdfZQZBZxukLJaZcaEzPESLlADWEz9uI3o',NULL,'104.23.221.177','Mozilla/5.0 (Windows NT 6.3; Win64; x64; rv:109.0) Gecko/20100101 Firefox/115','YTozOntzOjY6Il90b2tlbiI7czo0MDoiQzZhU1Fac1RVTmFKaVloczVkM0xvYVhnVkV2UWRGVW91QXN0TkhkZCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDA6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5iby9jYXJuZXQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1780234604),('DdjtPUCbovdND5wIWExy6DtGWBqjPSszp365QtPd',NULL,'104.23.251.116','Mozilla/5.0 (Linux; Android 11; CPH2185) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.101 Mobile Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiSjFFMlFWNTY0QVBjMm5zQmx0aXphNTlrTDh1NDZBRVM1Sk9zRWVVZyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDU6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5iby9jZXJ0aWZpY2FkbyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780349447),('EIDOwbvXCECXJTT5SPdlU8tATyFvFRkyqND2WToy',NULL,'172.71.234.75','Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity','YTozOntzOjY6Il90b2tlbiI7czo0MDoiSjNTSGdORkp4UE9CbFE4NnR1aWh0Y3BMckR2VDRzNm9hbXYzRkZUOCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDU6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5iby9jZXJ0aWZpY2FkbyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780304441),('hbk19QDdwq28Bp2yyZD8DUKApE8xKPNYealZfsU4',NULL,'172.71.144.5','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiOVJxdE5GQ0g1S3diV2VxcGJaN29wNnZwc05FM2xwaFF3VXVoRUl2SCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTQ6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5iby8/d21vX2hjPWs3SHg5bVFwMndSdCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780327923),('HkyNKUm0JPRoRyO3dMOPPakIu7O6wksu9yJGNdFg',NULL,'104.23.243.212','visionheight.com/scan Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) Chrome/126.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiZDhXUFlETVpiQWF0UlJGY1ptVDhseTN4czRFd1JEMWYzS0QxWG9sViI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDU6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5iby9jZXJ0aWZpY2FkbyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780340926),('IBsCOxHsDtDpon52UiaIeNWKSev8tZjrBOfYAKgv',NULL,'104.23.243.212','visionheight.com/scan Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) Chrome/126.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiYkJwamQxUjh4U1dVV2R5WndMY0lodnNVYTk4amZZTXhSY0F1ZnU2MiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5ibyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780340926),('IJd3LiDaQvKb4DCcTG6QbyMwjRAvOFoJfOmVmHI2',NULL,'172.71.98.16','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiUEdWa01ZejdYYWt4WGJEOEI1eW9XWFZKbUZDQnVYbkY3dDl2NzNubSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5ibyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780210088),('iupapybVs0iQLkHt2xQ4HubbXCHpTEAGSveVI13E',NULL,'172.70.207.65','Mozilla/5.0 (Linux; Android 11; CPH2185) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.101 Mobile Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiUVFVRmRmV0R1cDNYWGZUQms5RGtmb3U3R0lBTGVpQUpHYUZ3ZGFhNCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDU6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5iby9jZXJ0aWZpY2FkbyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780349445),('keusLHT2KSPZHzsQbq46t5VOsgxDZEZEcDR5l15R',NULL,'172.68.192.210','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiNTlYeEFOZEdmczVrcTBxRDZEVlliRXJoQllPVjNrd2luOWpsRjBGYyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTQ6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5iby8/d21vX2hjPWs3SHg5bVFwMndSdCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780142821),('kyyfkodIjBlIA5wXEwurXedoR080Q3siJ424kNHj',NULL,'172.71.95.124','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiR2JNbDZid2dPTnhReHhpNFR5NzkxakE2OHIyZWJpTk12bDN0UE4wTSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDU6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5iby9jZXJ0aWZpY2FkbyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780210089),('li8LhbGgRbmwJHpvmXvTIs8HLbxSJsEpgacd6onQ',NULL,'172.68.150.54','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiUGdGdWUycGVUbzNlSFJhVzBvRTM3YXk4TE5wTzA2RTlUR2NRaTJWRyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5ibyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780196792),('lZMVBx6l81xyYF2Z1mKjqVPqZZdiUQqQMqGReqZ2',NULL,'172.71.144.170','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiWkliYm9xVmUxMXpndDNtbFVRY1B3dllNTDIwaVF1cUYyVVRLZHM4RiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDU6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5iby9jZXJ0aWZpY2FkbyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780327923),('mbwE2ccZeyRK7dk75FIQoX3Qdf06FTEDTOAd5ro5',NULL,'172.70.248.96','Mozilla/5.0 (Windows NT 10.0; WOW64; rv:51.0) Gecko/20100101 Firefox/51.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiNFppaHVOY0R4dG44clZUSDBRck1Sd2I4eTJHVlNpY3dEdU12UjdlQiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDU6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5iby9jZXJ0aWZpY2FkbyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780249611),('MVOvIAw2Gji35gqk6AecUMZInudHbOLeO4ystUkW',NULL,'141.101.99.107','','YTozOntzOjY6Il90b2tlbiI7czo0MDoiQTFndWVJS0FYMmI5SFZ4YVFoU0NTSnMyNTQ2ODExS0RzdDl3QUdkbyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDU6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5iby9jZXJ0aWZpY2FkbyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780167457),('Oc63zE5hzem41bD1dGGTM6yN3LLISdVTpbsrbcxW',NULL,'162.158.182.140','Mozilla/5.0 (Windows NT 6.3; Win64; x64; rv:109.0) Gecko/20100101 Firefox/115','YTozOntzOjY6Il90b2tlbiI7czo0MDoiZjhUSEx4Wmp4MnJ4dDlud0ZHZktVQ3ZQZ0ZGMGt5TTZXN3I4VG9XNCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDU6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5iby9jZXJ0aWZpY2FkbyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780234603),('PqgzvfJFWGBcNQdEDgw9NaW8jMTQHObGZHg5bbAV',NULL,'104.22.24.84','meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler)','YTozOntzOjY6Il90b2tlbiI7czo0MDoiTEFwS0Z4c3RMVThFYTZyanFRVktrRlpid1d1TFdRa0MyV1RSbllHRCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5ibyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780299864),('psR1UoEU4C2AxnImjz7BX5KVWZ6FdF9pvfMqpNZH',NULL,'104.23.217.123','Mozilla/5.0 (X11; Ubuntu; Linux i686 on x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/53.0.2814.25 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiWFNyNnNrbktleGExMExaQ21MZ3Iyb3dJTGhVMzNwRkFpMEJUOGtDaCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDU6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5iby9jZXJ0aWZpY2FkbyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780212239),('QIXsaqDJBw1MBRYnY2jfgO9pHdOgwWd8X1Rg12fp',NULL,'104.23.221.176','Mozilla/5.0 (ZZ; Linux i686) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiTnNIYU9BRTJreXNFd3dieEt0aGZxRG9OVmNVWXlBWDNCdGZ6UmNwcyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5ibyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780249076),('RvTw23UJGuV2IrDKfd1ske2koGJpnOtO2oRaA64A',NULL,'172.68.192.210','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiRVRLUDA4T2JXU0dJMHVicXpic0lzV3d2MDJKWmowclIyaE1POXJpUiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDU6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5iby9jZXJ0aWZpY2FkbyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780142821),('SQ9ckLYcqq91o2Y42QuSz5SvQCoCeqwkM73mRGtF',NULL,'172.68.19.81','Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity','YTozOntzOjY6Il90b2tlbiI7czo0MDoiS3BkV2QyaTZ2RnpqdVMxNG94TUNLT2tKV1lLUW52Tm90VmUyQzA2ZSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5ibyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780304440),('sQm09A4y1nyPKaMKssKLeYM1M9dvPCaRntsj4nk7',NULL,'172.69.6.215','Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity','YTozOntzOjY6Il90b2tlbiI7czo0MDoiYUZxRWNVcWVtSzJtT3c5QzRjZXFIRGxFdHh4VkR3d1Eza0RuRk0weCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5ibyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780154428),('SwAyaCdd3IHKdo7LLP9JIvsiU3fkmf2D07nHjpmU',NULL,'162.158.243.184','Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity','YTozOntzOjY6Il90b2tlbiI7czo0MDoiVjdnOUhqV1p1UmlsTHR5N3F4MTVnVmo5eHJVVFFVbEdONUFaM2ZJciI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5ibyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780151295),('TYMPMDq3g03T9QGdX61ZPFy0qQdVX0PWYPvlBv9x',NULL,'141.101.98.90','','YTozOntzOjY6Il90b2tlbiI7czo0MDoibkZjRHFSU3RWd0R1ZVE5RmMycXo4Mmo1ckE1NFBnd0NHb0VUdnlvbyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5ibyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780167457),('vISCBx38Jxb6j8XGpmGM4XlDKw9mZ7RTBtrlAZjx',NULL,'162.158.243.184','Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity','YTozOntzOjY6Il90b2tlbiI7czo0MDoiNk16UVFueUNZRVJ3eUhBbEppbGt3SUhYZWROV01MeFlYOHk0M3NUTiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDU6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5iby9jZXJ0aWZpY2FkbyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780151295),('wRfTbAtxksLDjfymRY429s4dgSboKm3J3kLqZFts',NULL,'172.70.240.107','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiWVh6aDkzN3pabUxxRWlRNUNBb1B3R3RBSURxOGd0bnZlSFpoQnd6SCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDA6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5iby9jYXJuZXQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1780262983),('x16LGTs65kUjgJ1yImWBRlZOValCGPtcOsXJ2aIT',NULL,'172.70.127.182','Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity','YTozOntzOjY6Il90b2tlbiI7czo0MDoiNFZBekxOelNDZVRvbDk2cTBFQkNXeGFYcUMzOWUyRkFsWEp5bXV6bCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDU6Imh0dHBzOi8vdmVyaWZpY2FyLml0ZWNub2JhLmVkdS5iby9jZXJ0aWZpY2FkbyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1780154429);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `smtp`
--

DROP TABLE IF EXISTS `smtp`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `smtp` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `host` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `port` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `encryption` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `from_address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `from_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `smtp`
--

LOCK TABLES `smtp` WRITE;
/*!40000 ALTER TABLE `smtp` DISABLE KEYS */;
/*!40000 ALTER TABLE `smtp` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'tenorioweb7','tenorioweb7@gmail.com',NULL,'$2y$12$QjCvwnShy0V/ObGsKGtNmOE4ANQWhGLjWi1CDAMKEOXS.ElAtvs2.',NULL,NULL,'2026-04-04 18:00:20');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-06-01 17:39:59
