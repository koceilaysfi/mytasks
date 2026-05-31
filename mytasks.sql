-- MySQL dump 10.13  Distrib 8.0.45, for Linux (x86_64)
--
-- Host: localhost    Database: mytasks
-- ------------------------------------------------------
-- Server version	8.0.45-0ubuntu0.24.04.1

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
-- Table structure for table `CATEGORIE`
--

DROP TABLE IF EXISTS `CATEGORIE`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `CATEGORIE` (
  `CATEGORIE_ID` int NOT NULL AUTO_INCREMENT,
  `TITRE` varchar(100) NOT NULL,
  `COULEUR` varchar(6) DEFAULT NULL,
  PRIMARY KEY (`CATEGORIE_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `CATEGORIE`
--

LOCK TABLES `CATEGORIE` WRITE;
/*!40000 ALTER TABLE `CATEGORIE` DISABLE KEYS */;
INSERT INTO `CATEGORIE` VALUES (7,'Travail','4f46e5'),(8,'Personnel','10b981'),(9,'Courses','ef4444'),(10,'Santé','22c55e'),(11,'Finance','f59e0b'),(12,'Loisirs','8b5cf6'),(25,'WEB','10b981'),(29,'Algo','f59e0b'),(30,'ByteCraft','6366f1');
/*!40000 ALTER TABLE `CATEGORIE` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `CATEGORIE_DEFAUT`
--

DROP TABLE IF EXISTS `CATEGORIE_DEFAUT`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `CATEGORIE_DEFAUT` (
  `CATEGORIE_ID` int NOT NULL,
  `DESCRIPTION` varchar(250) NOT NULL,
  PRIMARY KEY (`CATEGORIE_ID`),
  CONSTRAINT `fk_categorie_defaut_categortie` FOREIGN KEY (`CATEGORIE_ID`) REFERENCES `CATEGORIE` (`CATEGORIE_ID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `CATEGORIE_DEFAUT`
--

LOCK TABLES `CATEGORIE_DEFAUT` WRITE;
/*!40000 ALTER TABLE `CATEGORIE_DEFAUT` DISABLE KEYS */;
INSERT INTO `CATEGORIE_DEFAUT` VALUES (7,'Tâches professionnelles et réunions.'),(8,'Vie quotidienne et loisirs.'),(9,'Liste d\'achats et fournitures.'),(10,'Sport, bien-être et rendez-vous médicaux.'),(11,'Budget, dépenses et épargne.'),(12,'Activités de détente et divertissement.');
/*!40000 ALTER TABLE `CATEGORIE_DEFAUT` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `CATEGORIE_PERSO`
--

DROP TABLE IF EXISTS `CATEGORIE_PERSO`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `CATEGORIE_PERSO` (
  `CATEGORIE_ID` int NOT NULL,
  `UTILISATEUR_ID` int NOT NULL,
  PRIMARY KEY (`CATEGORIE_ID`),
  KEY `fk_categorie_perso_utilisateur` (`UTILISATEUR_ID`),
  CONSTRAINT `fk_categorie_perso_categortie` FOREIGN KEY (`CATEGORIE_ID`) REFERENCES `CATEGORIE` (`CATEGORIE_ID`) ON DELETE CASCADE,
  CONSTRAINT `fk_categorie_perso_utilisateur` FOREIGN KEY (`UTILISATEUR_ID`) REFERENCES `UTILISATEUR` (`UTILISATEUR_ID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `CATEGORIE_PERSO`
--

LOCK TABLES `CATEGORIE_PERSO` WRITE;
/*!40000 ALTER TABLE `CATEGORIE_PERSO` DISABLE KEYS */;
/*!40000 ALTER TABLE `CATEGORIE_PERSO` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `TACHE`
--

DROP TABLE IF EXISTS `TACHE`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `TACHE` (
  `TACHE_ID` int NOT NULL AUTO_INCREMENT,
  `TITRE` varchar(100) NOT NULL,
  `DESCRIPTION` varchar(1000) NOT NULL,
  `STATUS` int NOT NULL,
  `PRIORITE` int NOT NULL,
  `DATE_LIMITE` date NOT NULL,
  `UTILISATEUR_ID` int NOT NULL,
  `CATEGORIE_ID` int NOT NULL,
  PRIMARY KEY (`TACHE_ID`),
  KEY `fk_tache_categorie` (`CATEGORIE_ID`),
  KEY `fk_tache_utilisateur` (`UTILISATEUR_ID`),
  CONSTRAINT `fk_tache_categorie` FOREIGN KEY (`CATEGORIE_ID`) REFERENCES `CATEGORIE` (`CATEGORIE_ID`) ON DELETE CASCADE,
  CONSTRAINT `fk_tache_utilisateur` FOREIGN KEY (`UTILISATEUR_ID`) REFERENCES `UTILISATEUR` (`UTILISATEUR_ID`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=163 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `TACHE`
--

LOCK TABLES `TACHE` WRITE;
/*!40000 ALTER TABLE `TACHE` DISABLE KEYS */;
/*!40000 ALTER TABLE `TACHE` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `UTILISATEUR`
--

DROP TABLE IF EXISTS `UTILISATEUR`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `UTILISATEUR` (
  `UTILISATEUR_ID` int NOT NULL AUTO_INCREMENT,
  `NOM` varchar(50) NOT NULL,
  `PRENOM` varchar(50) NOT NULL,
  `PSEUDO` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_as_cs DEFAULT NULL,
  `PASSWORD` varchar(255) NOT NULL,
  PRIMARY KEY (`UTILISATEUR_ID`),
  UNIQUE KEY `PSEUDO` (`PSEUDO`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `UTILISATEUR`
--

LOCK TABLES `UTILISATEUR` WRITE;
/*!40000 ALTER TABLE `UTILISATEUR` DISABLE KEYS */;
/*!40000 ALTER TABLE `UTILISATEUR` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-22  7:55:16
