-- MySQL dump 10.13  Distrib 8.0.33, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: gestion_user
-- ------------------------------------------------------
-- Server version	5.5.5-10.4.32-MariaDB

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
-- Table structure for table `alumnos`
--

DROP TABLE IF EXISTS `alumnos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `alumnos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `apellidos` varchar(50) NOT NULL,
  `direccion` varchar(100) NOT NULL,
  `telefono` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `foto` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `alumnos`
--

/*!40000 ALTER TABLE `alumnos` DISABLE KEYS */;
INSERT INTO `alumnos` VALUES (6,'Prueba Roniel','Chambilla','Ciudad',983399283,'roniel.car.50@outlook.es','1759764715_signal-2025-10-01-112104_002.jpeg'),(7,'fdasfds','Pérez García','Plaza Mayor s/n, Valencia',0,'admin@edutravel.com','1759764732_dados.png');
/*!40000 ALTER TABLE `alumnos` ENABLE KEYS */;

--
-- Table structure for table `alumnos_cursos`
--

DROP TABLE IF EXISTS `alumnos_cursos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `alumnos_cursos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_alumno` int(11) NOT NULL,
  `id_curso` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_alumno` (`id_alumno`),
  KEY `id_curso` (`id_curso`),
  CONSTRAINT `alumnos_cursos_ibfk_1` FOREIGN KEY (`id_alumno`) REFERENCES `alumnos` (`id`),
  CONSTRAINT `alumnos_cursos_ibfk_2` FOREIGN KEY (`id_curso`) REFERENCES `cursos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `alumnos_cursos`
--

/*!40000 ALTER TABLE `alumnos_cursos` DISABLE KEYS */;
INSERT INTO `alumnos_cursos` VALUES (4,6,2),(5,6,3),(6,7,4);
/*!40000 ALTER TABLE `alumnos_cursos` ENABLE KEYS */;

--
-- Table structure for table `cursos`
--

DROP TABLE IF EXISTS `cursos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cursos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_curso` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cursos`
--

/*!40000 ALTER TABLE `cursos` DISABLE KEYS */;
INSERT INTO `cursos` VALUES (2,'informatica basica 2'),(3,'informatica basica 3a'),(4,'Roniel Prueba');
/*!40000 ALTER TABLE `cursos` ENABLE KEYS */;

--
-- Table structure for table `profesores`
--

DROP TABLE IF EXISTS `profesores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `profesores` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `direccion` varchar(150) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `dni` varchar(20) NOT NULL,
  `anios_experiencia` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profesores`
--

/*!40000 ALTER TABLE `profesores` DISABLE KEYS */;
INSERT INTO `profesores` VALUES (2,'Yair Emmanuel','Ventura Mamani','the robles 331','953751543','yirvent@gmail.com','74094592',3),(3,'Mikhail','Nuñes Paredes','tucuman 223','935131411','mikhailNP@gmail.com','73941721',2),(4,'Lucía','Ramírez Soto','Av. Perú 123','987654321','lucia.ramirez@gmail.com','74125896',4),(5,'Carlos','Mendoza Ruiz','Calle Lima 456','986543210','carlos.mendoza@hotmail.com','75236985',5),(6,'Ana','Torres Delgado','Jr. Ayacucho 789','985432109','ana.torres@yahoo.com','76325874',2),(7,'Jorge','Paredes León','Pasaje Sol 321','984321098','jorge.paredes@gmail.com','77412563',6),(8,'María','Gómez Chávez','Av. Arequipa 654','983210987','maria.gomez@outlook.com','78541236',3),(9,'Luis','Fernández Ríos','Calle Cusco 987','982109876','luis.fernandez@gmail.com','79632541',4),(10,'Elena','Salazar Vela','Jr. Tacna 147','981098765','elena.salazar@hotmail.com','70741258',1),(11,'Ricardo','Cáceres Peña','Av. Grau 258','980987654','ricardo.caceres@yahoo.com','71856322',7),(12,'Sofía','Navarro Díaz','Calle Bolívar 369','979876543','sofia.navarro@gmail.com','72987415',2),(13,'Martín','Vargas López','Jr. Libertad 741','978765432','martin.vargas@outlook.com','73098526',5),(14,'Valeria','Quispe Ramos','Pasaje Luna 852','977654321','valeria.quispe@gmail.com','74109637',3),(15,'Diego','Reyes Medina','Av. San Martín 963','976543210','diego.reyes@hotmail.com','75210748',4),(16,'Camila','Ortega Núñez','Calle Puno 174','975432109','camila.ortega@yahoo.com','76321859',2),(17,'Andrés','Silva Torres','Jr. Moquegua 285','974321098','andres.silva@gmail.com','77436985',6),(18,'Paola','Rojas Herrera','Av. Bolognesi 396','973210987','paola.rojas@outlook.com','78541296',3);
/*!40000 ALTER TABLE `profesores` ENABLE KEYS */;

--
-- Dumping routines for database 'gestion_user'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-10-07 11:29:01
