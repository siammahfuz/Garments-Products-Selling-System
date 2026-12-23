-- MySQL dump 10.13  Distrib 9.1.0, for Win64 (x86_64)
--
-- Host: localhost    Database: garments_store
-- ------------------------------------------------------
-- Server version	9.1.0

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
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `action` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `model_type` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_created_at_index` (`user_id`,`created_at`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `addresses`
--

DROP TABLE IF EXISTS `addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `addresses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `label` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Home',
  `full_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address_line_1` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address_line_2` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `district` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `postal_code` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Bangladesh',
  `is_default_shipping` tinyint(1) NOT NULL DEFAULT '0',
  `is_default_billing` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `addresses_user_id_foreign` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `addresses`
--

LOCK TABLES `addresses` WRITE;
/*!40000 ALTER TABLE `addresses` DISABLE KEYS */;
INSERT INTO `addresses` VALUES (1,2,'Home','Demo Customer','01700000002','House 12, Road 7, Dhanmondi',NULL,'Dhaka','Dhaka','1205','Bangladesh',1,1,'2026-12-23 08:54:30','2026-12-23 08:54:30');
/*!40000 ALTER TABLE `addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attribute_values`
--

DROP TABLE IF EXISTS `attribute_values`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attribute_values` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `attribute_id` bigint unsigned NOT NULL,
  `value` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hex_code` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attribute_values_attribute_id_value_unique` (`attribute_id`,`value`)
) ENGINE=MyISAM AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attribute_values`
--

LOCK TABLES `attribute_values` WRITE;
/*!40000 ALTER TABLE `attribute_values` DISABLE KEYS */;
INSERT INTO `attribute_values` VALUES (1,1,'XS','XS',NULL,1,1,'2026-12-23 08:54:32','2026-12-23 08:54:32'),(2,1,'S','S',NULL,2,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(3,1,'M','M',NULL,3,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(4,1,'L','L',NULL,4,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(5,1,'XL','XL',NULL,5,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(6,1,'XXL','XXL',NULL,6,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(7,1,'XXXL','XXXL',NULL,7,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(8,2,'ivory','Ivory','#EDE6DA',1,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(9,2,'charcoal','Charcoal','#3A3A38',2,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(10,2,'navy','Navy','#2B3E56',3,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(11,2,'olive','Olive','#6E7A5B',4,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(12,2,'sand','Sand','#C8B396',5,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(13,2,'terracotta','Terracotta','#B26A4C',6,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(14,2,'sage','Sage','#8E9E8B',7,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(15,2,'black','Black','#1B1A18',8,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(16,2,'white','White','#F8F7F4',9,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(17,2,'burgundy','Burgundy','#7B3F49',10,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(18,2,'sky-blue','Sky Blue','#9CB6C9',11,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(19,2,'denim-blue','Denim Blue','#3D5A7A',12,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(20,3,'100pct-cotton','100% Cotton',NULL,1,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(21,3,'linen-blend','Linen Blend',NULL,2,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(22,3,'merino-wool','Merino Wool',NULL,3,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(23,3,'selvedge-denim','Selvedge Denim',NULL,4,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(24,3,'performance-polyester','Performance Polyester',NULL,5,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(25,3,'cotton-twill','Cotton Twill',NULL,6,1,'2026-12-23 08:54:33','2026-12-23 08:54:33');
/*!40000 ALTER TABLE `attribute_values` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attributes`
--

DROP TABLE IF EXISTS `attributes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attributes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'custom',
  `is_filterable` tinyint(1) NOT NULL DEFAULT '1',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attributes_slug_unique` (`slug`),
  KEY `attributes_type_index` (`type`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attributes`
--

LOCK TABLES `attributes` WRITE;
/*!40000 ALTER TABLE `attributes` DISABLE KEYS */;
INSERT INTO `attributes` VALUES (1,'Size','size','size',1,1,'2026-12-23 08:54:32','2026-12-23 08:54:32'),(2,'Color','color','color',1,1,'2026-12-23 08:54:32','2026-12-23 08:54:32'),(3,'Material','material','material',1,1,'2026-12-23 08:54:32','2026-12-23 08:54:32');
/*!40000 ALTER TABLE `attributes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `banners`
--

DROP TABLE IF EXISTS `banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `banners` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtitle` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `eyebrow` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `button_text` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `button_link` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_path` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'hero',
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `banners_position_index` (`position`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `banners`
--

LOCK TABLES `banners` WRITE;
/*!40000 ALTER TABLE `banners` DISABLE KEYS */;
INSERT INTO `banners` VALUES (1,'The New Season','Considered essentials, tailored for every day.','New Collection','Shop New Arrivals','/new-arrivals','/images/banners/hero-1.svg','hero',1,1,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(2,'Modern Tailoring','Refined silhouettes with effortless comfort.','Editorial','Explore Men','/mens-collection','/images/banners/hero-2.svg','hero',2,1,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(3,'Weekend Edit','Soft layers and relaxed staples.','Featured','Shop Women','/womens-collection','/images/banners/hero-3.svg','hero',3,1,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(4,'Essential Layers','Build your core wardrobe.','Promotion','Shop All','/products','/images/banners/promo-1.svg','promo',4,1,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(5,'Everyday Denim','Crafted for movement.','Collection','Shop Jeans','/products?category=jeans','/images/banners/promo-2.svg','promo',5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39');
/*!40000 ALTER TABLE `banners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `blog_posts`
--

DROP TABLE IF EXISTS `blog_posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `blog_posts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_path` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blog_posts_slug_unique` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blog_posts`
--

LOCK TABLES `blog_posts` WRITE;
/*!40000 ALTER TABLE `blog_posts` DISABLE KEYS */;
INSERT INTO `blog_posts` VALUES (1,'Choosing the Right Fabric for Every Season','choosing-the-right-fabric-for-every-season','Fabric','From breathable cotton to cool linen and warm merino, understanding fabric helps you build a wardrobe that lasts. Look for fabric details…','<p>From breathable cotton to cool linen and warm merino, understanding fabric helps you build a wardrobe that lasts. Look for fabric details on every product page before choosing.</p>','/images/blog/fabric.svg','published','2026-12-23 08:54:40','2026-12-23 08:54:40','2026-12-23 08:54:40'),(2,'Inside the Atelier: Thoughtful Essentials','inside-the-atelier-thoughtful-essentials','Journal','Our design philosophy centers on refined proportions, honest materials and versatile color palettes that mix effortlessly.…','<p>Our design philosophy centers on refined proportions, honest materials and versatile color palettes that mix effortlessly.</p>','/images/blog/atelier.svg','published','2026-12-23 08:54:40','2026-12-23 08:54:40','2026-12-23 08:54:40'),(3,'Garment Care Guide','garment-care-guide','Care','Wash cold, dry in shade and store knitwear folded. Small habits keep your garments looking new season after season.…','<p>Wash cold, dry in shade and store knitwear folded. Small habits keep your garments looking new season after season.</p>','/images/blog/care.svg','published','2026-12-23 08:54:40','2026-12-23 08:54:40','2026-12-23 08:54:40');
/*!40000 ALTER TABLE `blog_posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `brands`
--

DROP TABLE IF EXISTS `brands`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `brands` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `logo` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `brands_slug_unique` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `brands`
--

LOCK TABLES `brands` WRITE;
/*!40000 ALTER TABLE `brands` DISABLE KEYS */;
INSERT INTO `brands` VALUES (1,'Aurelia Essentials','aurelia-essentials','Everyday essentials designed in-house.',NULL,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(2,'Atelier Studio','atelier-studio','Contemporary tailoring and relaxed layers.',NULL,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(3,'Northline','northline','Functional sportswear and outerwear.',NULL,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(4,'Solace Studio','solace-studio','Soft natural fabrics for all-day comfort.',NULL,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL);
/*!40000 ALTER TABLE `brands` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cart_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cart_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `product_variant_id` bigint unsigned NOT NULL,
  `quantity` int unsigned NOT NULL DEFAULT '1',
  `unit_price` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cart_items_cart_id_product_variant_id_unique` (`cart_id`,`product_variant_id`),
  KEY `cart_items_product_id_foreign` (`product_id`),
  KEY `cart_items_product_variant_id_foreign` (`product_variant_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart_items`
--

LOCK TABLES `cart_items` WRITE;
/*!40000 ALTER TABLE `cart_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `cart_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `carts`
--

DROP TABLE IF EXISTS `carts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `carts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `session_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `coupon_code` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `carts_user_id_session_id_index` (`user_id`,`session_id`),
  KEY `carts_session_id_index` (`session_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carts`
--

LOCK TABLES `carts` WRITE;
/*!40000 ALTER TABLE `carts` DISABLE KEYS */;
/*!40000 ALTER TABLE `carts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint unsigned DEFAULT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'all',
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  KEY `categories_parent_id_foreign` (`parent_id`),
  KEY `categories_gender_index` (`gender`)
) ENGINE=MyISAM AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,NULL,'Men','men',NULL,'/images/banners/hero-2.svg','men',1,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(2,NULL,'Women','women',NULL,'/images/banners/hero-3.svg','women',2,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(3,NULL,'Kids','kids',NULL,'/images/banners/promo-1.svg','kids',3,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(4,NULL,'Accessories','accessories',NULL,'/images/products/linen-beret-cap.svg','all',4,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(5,NULL,'Custom Garments','custom-garments',NULL,'/images/banners/hero-1.svg','all',5,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(6,1,'T-Shirts','t-shirts',NULL,NULL,'men',1,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(7,1,'Polo Shirts','polo-shirts',NULL,NULL,'men',2,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(8,1,'Shirts','shirts',NULL,NULL,'men',3,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(9,1,'Pants & Trousers','pants-trousers',NULL,NULL,'men',4,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(10,1,'Jeans','jeans',NULL,NULL,'men',5,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(11,1,'Jackets','jackets',NULL,NULL,'men',6,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(12,1,'Hoodies','hoodies',NULL,NULL,'men',7,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(13,1,'Sweaters','sweaters',NULL,NULL,'men',8,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(14,1,'Sportswear','sportswear',NULL,NULL,'men',9,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(15,2,'Dresses','dresses',NULL,NULL,'women',10,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(16,2,'Women Tops','women-tops',NULL,NULL,'women',11,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(17,2,'Women Outerwear','women-outerwear',NULL,NULL,'women',12,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(18,2,'Women Bottoms','women-bottoms',NULL,NULL,'women',13,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(19,3,'Kids Tops','kids-tops',NULL,NULL,'kids',14,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(20,3,'Kids Hoodies','kids-hoodies',NULL,NULL,'kids',15,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(21,4,'Hats & Caps','hats-caps',NULL,NULL,'all',16,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(22,5,'Custom T-Shirts','custom-t-shirts',NULL,NULL,'all',17,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL);
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `reply` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
INSERT INTO `contact_messages` VALUES (1,'Demo Visitor','demo@inquiry.local',NULL,'Sample inquiry','This is a sample contact message for demonstration purposes.','new',NULL,'2026-12-23 08:54:40','2026-12-23 08:54:40');
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupon_usages`
--

DROP TABLE IF EXISTS `coupon_usages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `coupon_usages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `coupon_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `order_id` bigint unsigned DEFAULT NULL,
  `guest_email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `coupon_usages_coupon_id_foreign` (`coupon_id`),
  KEY `coupon_usages_user_id_foreign` (`user_id`),
  KEY `coupon_usages_order_id_foreign` (`order_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupon_usages`
--

LOCK TABLES `coupon_usages` WRITE;
/*!40000 ALTER TABLE `coupon_usages` DISABLE KEYS */;
/*!40000 ALTER TABLE `coupon_usages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupons`
--

DROP TABLE IF EXISTS `coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `coupons` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'percentage',
  `value` decimal(12,2) NOT NULL DEFAULT '0.00',
  `min_order_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `max_discount` decimal(12,2) DEFAULT NULL,
  `usage_limit` int unsigned DEFAULT NULL,
  `per_customer_limit` int unsigned DEFAULT NULL,
  `category_id` bigint unsigned DEFAULT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `is_free_shipping` tinyint(1) NOT NULL DEFAULT '0',
  `starts_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coupons_code_unique` (`code`),
  KEY `coupons_category_id_foreign` (`category_id`),
  KEY `coupons_product_id_foreign` (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupons`
--

LOCK TABLES `coupons` WRITE;
/*!40000 ALTER TABLE `coupons` DISABLE KEYS */;
INSERT INTO `coupons` VALUES (1,'WELCOME10','percentage',10.00,1500.00,500.00,1000,3,NULL,NULL,0,'2026-12-13 08:54:39','2027-12-23 08:54:39',1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(2,'FREESHIP','free_shipping',0.00,2500.00,NULL,500,NULL,NULL,NULL,1,NULL,'2027-12-23 08:54:39',1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(3,'AURELIA500','fixed',500.00,4000.00,NULL,200,1,NULL,NULL,0,NULL,'2027-06-23 08:54:39',1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL);
/*!40000 ALTER TABLE `coupons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `faqs`
--

DROP TABLE IF EXISTS `faqs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `faqs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'General',
  `question` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faqs`
--

LOCK TABLES `faqs` WRITE;
/*!40000 ALTER TABLE `faqs` DISABLE KEYS */;
INSERT INTO `faqs` VALUES (1,'Sizing & Fit','How do I choose my size?','Each product page lists available sizes and colors with live stock. Select your size and color before adding to cart; unavailable variations are disabled. If you are between sizes, we recommend sizing up for a relaxed fit.',1,1,'2026-12-23 08:54:40','2026-12-23 08:54:40'),(2,'Sizing & Fit','Can I order a custom size?','A custom garments category is included. For custom orders, please contact us with your measurements and requirements through the Contact Us page.',2,1,'2026-12-23 08:54:40','2026-12-23 08:54:40'),(3,'Orders','How do I track my order?','Log in to your dashboard and open My Orders to view status and tracking number. Order status updates from Pending through Delivered are shown in your order details.',3,1,'2026-12-23 08:54:40','2026-12-23 08:54:40'),(4,'Payments','Which payment methods are available?','Cash on Delivery, bKash, Nagad and Bank Transfer are configurable manual methods. Online Payment Gateway is integration-ready but not active until credentials and sandbox testing are completed. Manual payments require admin verification.',4,1,'2026-12-23 08:54:40','2026-12-23 08:54:40'),(5,'Shipping','How much is delivery?','Inside Dhaka ৳60 and Outside Dhaka ৳120 by default. Free shipping applies above the configured thresholds. Administrators can manage all zones and charges.',5,1,'2026-12-23 08:54:40','2026-12-23 08:54:40'),(6,'Returns','How do I request a return?','Open your order in My Orders and submit a return request with the reason. Our team will review and record the refund once approved.',6,1,'2026-12-23 08:54:40','2026-12-23 08:54:40');
/*!40000 ALTER TABLE `faqs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventory_movements`
--

DROP TABLE IF EXISTS `inventory_movements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inventory_movements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_variant_id` bigint unsigned NOT NULL,
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int NOT NULL,
  `balance_after` int NOT NULL,
  `reference_type` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_id` bigint unsigned DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `user_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inventory_movements_product_variant_id_foreign` (`product_variant_id`),
  KEY `inventory_movements_user_id_foreign` (`user_id`),
  KEY `inventory_movements_type_index` (`type`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory_movements`
--

LOCK TABLES `inventory_movements` WRITE;
/*!40000 ALTER TABLE `inventory_movements` DISABLE KEYS */;
/*!40000 ALTER TABLE `inventory_movements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_01_01_000001_create_users_and_rbac_tables',1),(5,'2026_01_01_000002_create_catalog_tables',1),(6,'2026_01_01_000003_create_cart_wishlist_address_tables',1),(7,'2026_01_01_000004_create_shipping_and_coupon_tables',1),(8,'2026_01_01_000005_create_order_tables',1),(9,'2026_01_01_000006_create_engagement_tables',1),(10,'2026_01_01_000007_create_content_tables',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `newsletter_subscribers`
--

DROP TABLE IF EXISTS `newsletter_subscribers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `newsletter_subscribers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `newsletter_subscribers_email_unique` (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `newsletter_subscribers`
--

LOCK TABLES `newsletter_subscribers` WRITE;
/*!40000 ALTER TABLE `newsletter_subscribers` DISABLE KEYS */;
/*!40000 ALTER TABLE `newsletter_subscribers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `product_variant_id` bigint unsigned DEFAULT NULL,
  `product_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sku` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `size_label` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color_label` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color_hex` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_path` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unit_price` decimal(12,2) NOT NULL,
  `quantity` int unsigned NOT NULL,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `line_total` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  KEY `order_items_product_variant_id_foreign` (`product_variant_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,1,2,'Classic Cotton Crew Tee','AA-CLASSI-1-S-CHA','S','Charcoal','#3A3A38','/images/products/classic-cotton-tee.svg',690.00,1,0.00,690.00,'2026-12-23 08:54:40','2026-12-23 08:54:40'),(2,2,1,2,'Classic Cotton Crew Tee','AA-CLASSI-1-S-CHA','S','Charcoal','#3A3A38','/images/products/classic-cotton-tee.svg',690.00,2,0.00,1380.00,'2026-12-23 08:54:40','2026-12-23 08:54:40');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `shipping_status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_method` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cod',
  `currency` varchar(8) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'BDT',
  `subtotal` decimal(12,2) NOT NULL,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `shipping_charge` decimal(12,2) NOT NULL DEFAULT '0.00',
  `tax_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total` decimal(12,2) NOT NULL,
  `coupon_code` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `shipping_email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `shipping_phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `shipping_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `shipping_city` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `shipping_district` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `shipping_postal_code` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_instructions` text COLLATE utf8mb4_unicode_ci,
  `billing_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `billing_email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `billing_phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `billing_address` text COLLATE utf8mb4_unicode_ci,
  `billing_city` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `billing_district` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `billing_postal_code` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_zone_id` bigint unsigned DEFAULT NULL,
  `tracking_number` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `placed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  KEY `orders_shipping_zone_id_foreign` (`shipping_zone_id`),
  KEY `orders_user_id_created_at_index` (`user_id`,`created_at`),
  KEY `orders_status_index` (`status`),
  KEY `orders_payment_status_index` (`payment_status`),
  KEY `orders_tracking_number_index` (`tracking_number`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'AA-DEMO-0001',2,'delivered','paid','delivered','cod','BDT',690.00,0.00,60.00,0.00,750.00,NULL,'Demo Customer','customer@example.com','01700000002','House 12, Road 7, Dhanmondi','Dhaka','Dhaka','1205',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'TRKDEMO0001',NULL,'2026-12-20 08:54:40','2026-12-23 08:54:40','2026-12-23 08:54:40'),(2,'AA-DEMO-0002',2,'shipped','awaiting_verification','shipped','bkash','BDT',1380.00,0.00,60.00,0.00,1440.00,NULL,'Demo Customer','customer@example.com','01700000002','House 12, Road 7, Dhanmondi','Dhaka','Dhaka','1205',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'TRKDEMO0002',NULL,'2026-12-20 08:54:40','2026-12-23 08:54:40','2026-12-23 08:54:40');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci,
  `meta_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pages_slug_unique` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
INSERT INTO `pages` VALUES (1,'About Us','about-us','<h2>Our Story</h2><p>Aurelia Atelier is an original demo fashion brand created for this e-commerce application. We focus on considered essentials, clean tailoring and honest materials for men, women and children.</p><h3>What We Stand For</h3><ul><li>Thoughtful design and timeless silhouettes</li><li>Transparent sizing, color and stock information</li><li>Responsive customer support</li></ul><p><em>All brand content, product descriptions and imagery in this installation are sample demo material and can be managed from the admin dashboard.</em></p>','About Us | Aurelia Atelier',NULL,1,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(2,'Contact Us','contact-us','<h2>Get in Touch</h2><p>Have a question about sizing, an order or delivery? Reach out using the contact form or the details below.</p><p><strong>Address:</strong> House 12, Road 7, Dhanmondi, Dhaka 1205, Bangladesh<br><strong>Email:</strong> hello@aurelia-atelier.local<br><strong>Phone:</strong> +880 1700-000001<br><strong>Hours:</strong> Sat – Thu, 10:00 AM – 8:00 PM</p>','Contact Us | Aurelia Atelier',NULL,1,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(3,'FAQ','faq','<h2>Frequently Asked Questions</h2><p>Find answers about sizing, shipping, payments and returns below, or visit our detailed policy pages.</p>','FAQ | Aurelia Atelier',NULL,1,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(4,'Shipping Policy','shipping-policy','<h2>Shipping &amp; Delivery</h2><p>We deliver across Bangladesh with district-based shipping charges configured by our administrators.</p><ul><li><strong>Inside Dhaka:</strong> ৳60, estimated 1–3 business days</li><li><strong>Outside Dhaka:</strong> ৳120, estimated 3–6 business days</li><li><strong>Free shipping:</strong> Orders of ৳4,000 or more (Inside Dhaka) and ৳5,000 or more (Outside Dhaka), or with a valid free-shipping coupon</li></ul><p>Every order receives a unique tracking number once placed. Delivery timelines are estimates and may vary during holidays.</p>','Shipping Policy | Aurelia Atelier',NULL,1,'2026-12-23 08:54:40','2026-12-23 08:54:40'),(5,'Return & Refund Policy','return-refund-policy','<h2>Returns &amp; Refunds</h2><p>We accept return requests within 7 days of delivery for unworn items with original tags and packaging.</p><ol><li>Submit a return request from your customer dashboard with your order number and reason.</li><li>Our team reviews and approves the request.</li><li>Once the item is received and inspected, a refund is recorded against your original payment method.</li></ol><p>For Cash on Delivery orders, refunds are processed via bank transfer or mobile payment after verification. Refund records are maintained by the admin team.</p>','Return & Refund Policy | Aurelia Atelier',NULL,1,'2026-12-23 08:54:40','2026-12-23 08:54:40'),(6,'Privacy Policy','privacy-policy','<h2>Privacy Policy</h2><p>We collect only the information needed to process your orders: name, email, phone, delivery address and order history. Passwords are stored using secure one-way hashing. We never store raw payment card details.</p><p>Your data is never sold. Contact information is used for order updates and, if you subscribe, occasional newsletter messages.</p>','Privacy Policy | Aurelia Atelier',NULL,1,'2026-12-23 08:54:40','2026-12-23 08:54:40'),(7,'Terms and Conditions','terms-and-conditions','<h2>Terms &amp; Conditions</h2><p>By placing an order you confirm that the information provided is accurate and that you are authorized to purchase. Product availability and prices are subject to change; orders are confirmed only after stock verification at checkout.</p><p>This is a demonstration storefront. Manual payment instructions are samples and require administrator verification. No live payment gateway is active.</p>','Terms and Conditions | Aurelia Atelier',NULL,1,'2026-12-23 08:54:40','2026-12-23 08:54:40');
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_transactions`
--

DROP TABLE IF EXISTS `payment_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `payment_id` bigint unsigned NOT NULL,
  `order_id` bigint unsigned NOT NULL,
  `gateway` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'initiated',
  `payload` json DEFAULT NULL,
  `response` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payment_transactions_payment_id_foreign` (`payment_id`),
  KEY `payment_transactions_order_id_foreign` (`order_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_transactions`
--

LOCK TABLES `payment_transactions` WRITE;
/*!40000 ALTER TABLE `payment_transactions` DISABLE KEYS */;
/*!40000 ALTER TABLE `payment_transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `method` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `amount` decimal(12,2) NOT NULL,
  `transaction_reference` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instructions` text COLLATE utf8mb4_unicode_ci,
  `sender_number` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verified_by` bigint unsigned DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payments_order_id_foreign` (`order_id`),
  KEY `payments_verified_by_foreign` (`verified_by`),
  KEY `payments_status_index` (`status`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,1,'cod','paid',750.00,NULL,'Pay in cash when your order arrives at your doorstep. Please keep the exact amount ready.',NULL,NULL,NULL,'2026-12-23 08:54:40','2026-12-23 08:54:40'),(2,2,'bkash','awaiting_verification',1440.00,'DEMO-BKASH-998877','DEMO INSTRUCTIONS: Send the order total to bKash merchant number 01700-000001 (Demo Merchant) and submit your Transaction ID at checkout. An administrator will verify the transaction before processing your order. No live bKash API is connected.',NULL,NULL,NULL,'2026-12-23 08:54:40','2026-12-23 08:54:40');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permission_role`
--

DROP TABLE IF EXISTS `permission_role`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permission_role` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `permission_role_role_id_foreign` (`role_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permission_role`
--

LOCK TABLES `permission_role` WRITE;
/*!40000 ALTER TABLE `permission_role` DISABLE KEYS */;
INSERT INTO `permission_role` VALUES (1,1),(1,2),(2,1),(2,2),(3,1),(4,1),(5,1),(5,2),(6,1),(6,2),(7,1),(8,1),(9,1),(10,1),(10,2),(11,1),(12,1),(13,1),(14,1),(15,1);
/*!40000 ALTER TABLE `permission_role` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `module` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_slug_unique` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'Dashboard','dashboard','dashboard','2026-12-23 08:54:28','2026-12-23 08:54:28'),(2,'Products','products.manage','catalog','2026-12-23 08:54:28','2026-12-23 08:54:28'),(3,'Categories','categories.manage','catalog','2026-12-23 08:54:28','2026-12-23 08:54:28'),(4,'Attributes','attributes.manage','catalog','2026-12-23 08:54:28','2026-12-23 08:54:28'),(5,'Inventory','inventory.manage','catalog','2026-12-23 08:54:28','2026-12-23 08:54:28'),(6,'Orders','orders.manage','sales','2026-12-23 08:54:28','2026-12-23 08:54:28'),(7,'Payments','payments.manage','sales','2026-12-23 08:54:28','2026-12-23 08:54:28'),(8,'Coupons','coupons.manage','sales','2026-12-23 08:54:28','2026-12-23 08:54:28'),(9,'Returns','returns.manage','sales','2026-12-23 08:54:28','2026-12-23 08:54:28'),(10,'Customers','customers.manage','customers','2026-12-23 08:54:28','2026-12-23 08:54:28'),(11,'Shipping','shipping.manage','store','2026-12-23 08:54:28','2026-12-23 08:54:28'),(12,'Content','content.manage','content','2026-12-23 08:54:28','2026-12-23 08:54:28'),(13,'Reports','reports.view','reports','2026-12-23 08:54:28','2026-12-23 08:54:28'),(14,'Settings','settings.manage','settings','2026-12-23 08:54:28','2026-12-23 08:54:28'),(15,'Activity Logs','logs.view','settings','2026-12-23 08:54:28','2026-12-23 08:54:28');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_attributes`
--

DROP TABLE IF EXISTS `product_attributes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_attributes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `attribute_id` bigint unsigned NOT NULL,
  `attribute_value_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `prod_attr_unique` (`product_id`,`attribute_value_id`),
  KEY `product_attributes_attribute_id_foreign` (`attribute_id`),
  KEY `product_attributes_attribute_value_id_foreign` (`attribute_value_id`)
) ENGINE=MyISAM AUTO_INCREMENT=148 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_attributes`
--

LOCK TABLES `product_attributes` WRITE;
/*!40000 ALTER TABLE `product_attributes` DISABLE KEYS */;
INSERT INTO `product_attributes` VALUES (1,1,1,2,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(2,1,1,3,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(3,1,1,4,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(4,1,1,5,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(5,1,1,6,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(6,1,2,8,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(7,1,2,9,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(8,1,2,10,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(9,1,2,14,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(10,2,1,2,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(11,2,1,3,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(12,2,1,4,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(13,2,1,5,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(14,2,1,6,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(15,2,2,10,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(16,2,2,16,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(17,2,2,9,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(18,3,1,2,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(19,3,1,3,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(20,3,1,4,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(21,3,1,5,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(22,3,1,6,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(23,3,2,18,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(24,3,2,16,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(25,3,2,12,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(26,4,1,2,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(27,4,1,3,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(28,4,1,4,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(29,4,1,5,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(30,4,1,6,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(31,4,2,12,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(32,4,2,11,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(33,4,2,9,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(34,5,1,2,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(35,5,1,3,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(36,5,1,4,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(37,5,1,5,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(38,5,1,6,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(39,5,2,19,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(40,5,2,15,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(41,6,1,2,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(42,6,1,3,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(43,6,1,4,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(44,6,1,5,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(45,6,2,9,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(46,6,2,10,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(47,7,1,2,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(48,7,1,3,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(49,7,1,4,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(50,7,1,5,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(51,7,1,6,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(52,7,2,14,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(53,7,2,9,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(54,7,2,8,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(55,8,1,2,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(56,8,1,3,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(57,8,1,4,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(58,8,1,5,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(59,8,2,13,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(60,8,2,11,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(61,8,2,10,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(62,9,1,2,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(63,9,1,3,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(64,9,1,4,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(65,9,1,5,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(66,9,1,6,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(67,9,2,9,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(68,9,2,18,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(69,10,2,12,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(70,10,2,11,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(71,10,2,15,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(72,11,1,1,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(73,11,1,2,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(74,11,1,3,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(75,11,1,4,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(76,11,2,12,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(77,11,2,18,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(78,11,2,13,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(79,12,1,1,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(80,12,1,2,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(81,12,1,3,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(82,12,1,4,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(83,12,1,5,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(84,12,2,13,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(85,12,2,8,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(86,12,2,17,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(87,13,1,1,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(88,13,1,2,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(89,13,1,3,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(90,13,1,4,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(91,13,1,5,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(92,13,2,8,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(93,13,2,12,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(94,13,2,14,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(95,14,1,1,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(96,14,1,2,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(97,14,1,3,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(98,14,1,4,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(99,14,1,5,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(100,14,2,19,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(101,14,2,15,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(102,15,1,1,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(103,15,1,2,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(104,15,1,3,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(105,15,1,4,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(106,15,1,5,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(107,15,2,12,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(108,15,2,8,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(109,15,2,17,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(110,16,1,1,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(111,16,1,2,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(112,16,1,3,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(113,16,1,4,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(114,16,1,5,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(115,16,2,9,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(116,16,2,12,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(117,16,2,11,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(118,17,1,1,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(119,17,1,2,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(120,17,1,3,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(121,17,1,4,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(122,17,1,5,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(123,17,2,8,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(124,17,2,16,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(125,17,2,9,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(126,18,1,2,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(127,18,1,3,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(128,18,1,4,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(129,18,1,5,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(130,18,1,6,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(131,18,2,11,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(132,18,2,12,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(133,18,2,9,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(134,19,1,2,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(135,19,1,3,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(136,19,1,4,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(137,19,1,5,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(138,19,1,6,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(139,19,2,9,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(140,19,2,10,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(141,20,1,1,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(142,20,1,2,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(143,20,1,3,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(144,20,1,4,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(145,20,2,14,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(146,20,2,8,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(147,20,2,18,'2026-12-23 08:54:39','2026-12-23 08:54:39');
/*!40000 ALTER TABLE `product_attributes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `image_path` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alt_text` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_images_product_id_foreign` (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_images`
--

LOCK TABLES `product_images` WRITE;
/*!40000 ALTER TABLE `product_images` DISABLE KEYS */;
INSERT INTO `product_images` VALUES (1,1,'/images/products/classic-cotton-tee.svg','Classic Cotton Crew Tee',1,0,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(2,1,'/images/products/classic-cotton-tee-alt.svg','Classic Cotton Crew Tee alternate view',0,1,'2026-12-23 08:54:33','2026-12-23 08:54:33'),(3,2,'/images/products/essential-polo.svg','Essential Piqué Polo',1,0,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(4,2,'/images/products/essential-polo-alt.svg','Essential Piqué Polo alternate view',0,1,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(5,3,'/images/products/oxford-button-shirt.svg','Oxford Button-Down Shirt',1,0,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(6,3,'/images/products/oxford-button-shirt-alt.svg','Oxford Button-Down Shirt alternate view',0,1,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(7,4,'/images/products/slim-fit-chinos.svg','Slim Fit Cotton Chinos',1,0,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(8,4,'/images/products/slim-fit-chinos-alt.svg','Slim Fit Cotton Chinos alternate view',0,1,'2026-12-23 08:54:34','2026-12-23 08:54:34'),(9,5,'/images/products/raw-selvedge-jeans.svg','Raw Selvedge Straight Jeans',1,0,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(10,5,'/images/products/raw-selvedge-jeans-alt.svg','Raw Selvedge Straight Jeans alternate view',0,1,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(11,6,'/images/products/tailored-blazer.svg','Tailored Single-Breasted Blazer',1,0,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(12,6,'/images/products/tailored-blazer-alt.svg','Tailored Single-Breasted Blazer alternate view',0,1,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(13,7,'/images/products/heavyweight-hoodie.svg','Heavyweight Fleece Hoodie',1,0,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(14,7,'/images/products/heavyweight-hoodie-alt.svg','Heavyweight Fleece Hoodie alternate view',0,1,'2026-12-23 08:54:35','2026-12-23 08:54:35'),(15,8,'/images/products/merino-crew-sweater.svg','Merino Crew Neck Sweater',1,0,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(16,8,'/images/products/merino-crew-sweater-alt.svg','Merino Crew Neck Sweater alternate view',0,1,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(17,9,'/images/products/performance-training-tee.svg','Performance Training Tee',1,0,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(18,9,'/images/products/performance-training-tee-alt.svg','Performance Training Tee alternate view',0,1,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(19,10,'/images/products/linen-beret-cap.svg','Linen Blend Beret Cap',1,0,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(20,10,'/images/products/linen-beret-cap-alt.svg','Linen Blend Beret Cap alternate view',0,1,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(21,11,'/images/products/kids-play-set.svg','Kids Cotton Play Set',1,0,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(22,11,'/images/products/kids-play-set-alt.svg','Kids Cotton Play Set alternate view',0,1,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(23,12,'/images/products/wrap-summer-dress.svg','Wrap Summer Linen Dress',1,0,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(24,12,'/images/products/wrap-summer-dress-alt.svg','Wrap Summer Linen Dress alternate view',0,1,'2026-12-23 08:54:36','2026-12-23 08:54:36'),(25,13,'/images/products/linen-relaxed-shirt.svg','Linen Relaxed Shirt',1,0,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(26,13,'/images/products/linen-relaxed-shirt-alt.svg','Linen Relaxed Shirt alternate view',0,1,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(27,14,'/images/products/cropped-denim-jacket.svg','Cropped Denim Jacket',1,0,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(28,14,'/images/products/cropped-denim-jacket-alt.svg','Cropped Denim Jacket alternate view',0,1,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(29,15,'/images/products/knit-cardigan.svg','Soft Knit Cardigan',1,0,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(30,15,'/images/products/knit-cardigan-alt.svg','Soft Knit Cardigan alternate view',0,1,'2026-12-23 08:54:37','2026-12-23 08:54:37'),(31,16,'/images/products/pleated-wide-trousers.svg','Pleated Wide-Leg Trousers',1,0,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(32,16,'/images/products/pleated-wide-trousers-alt.svg','Pleated Wide-Leg Trousers alternate view',0,1,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(33,17,'/images/products/striped-graphic-tee.svg','Minimal Stripe Graphic Tee',1,0,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(34,17,'/images/products/striped-graphic-tee-alt.svg','Minimal Stripe Graphic Tee alternate view',0,1,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(35,18,'/images/products/utility-overshirt.svg','Utility Cotton Overshirt',1,0,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(36,18,'/images/products/utility-overshirt-alt.svg','Utility Cotton Overshirt alternate view',0,1,'2026-12-23 08:54:38','2026-12-23 08:54:38'),(37,19,'/images/products/athletic-joggers.svg','Athletic Tapered Joggers',1,0,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(38,19,'/images/products/athletic-joggers-alt.svg','Athletic Tapered Joggers alternate view',0,1,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(39,20,'/images/products/kids-cotton-hoodie.svg','Kids Cotton Pullover Hoodie',1,0,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(40,20,'/images/products/kids-cotton-hoodie-alt.svg','Kids Cotton Pullover Hoodie alternate view',0,1,'2026-12-23 08:54:39','2026-12-23 08:54:39');
/*!40000 ALTER TABLE `product_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_reviews`
--

DROP TABLE IF EXISTS `product_reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_reviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `order_id` bigint unsigned DEFAULT NULL,
  `rating` tinyint unsigned NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_verified_purchase` tinyint(1) NOT NULL DEFAULT '0',
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `is_reported` tinyint(1) NOT NULL DEFAULT '0',
  `report_reason` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `review_unique` (`product_id`,`user_id`,`order_id`),
  KEY `product_reviews_user_id_foreign` (`user_id`),
  KEY `product_reviews_order_id_foreign` (`order_id`),
  KEY `product_reviews_status_index` (`status`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_reviews`
--

LOCK TABLES `product_reviews` WRITE;
/*!40000 ALTER TABLE `product_reviews` DISABLE KEYS */;
INSERT INTO `product_reviews` VALUES (1,1,2,1,5,'Excellent quality','Great fabric and true-to-size fit. Would happily order again.',1,'approved',0,NULL,'2026-12-23 08:54:40','2026-12-23 08:54:40');
/*!40000 ALTER TABLE `product_reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_variants`
--

DROP TABLE IF EXISTS `product_variants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_variants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `size_value_id` bigint unsigned DEFAULT NULL,
  `color_value_id` bigint unsigned DEFAULT NULL,
  `sku` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price_adjustment` decimal(12,2) NOT NULL DEFAULT '0.00',
  `stock_quantity` int NOT NULL DEFAULT '0',
  `low_stock_threshold` int NOT NULL DEFAULT '5',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_variants_sku_unique` (`sku`),
  KEY `product_variants_size_value_id_foreign` (`size_value_id`),
  KEY `product_variants_color_value_id_foreign` (`color_value_id`),
  KEY `product_variants_product_id_is_active_index` (`product_id`,`is_active`)
) ENGINE=MyISAM AUTO_INCREMENT=258 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_variants`
--

LOCK TABLES `product_variants` WRITE;
/*!40000 ALTER TABLE `product_variants` DISABLE KEYS */;
INSERT INTO `product_variants` VALUES (1,1,2,8,'AA-CLASSI-1-S-IVO',0.00,0,5,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(2,1,2,9,'AA-CLASSI-1-S-CHA',0.00,13,5,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(3,1,2,10,'AA-CLASSI-1-S-NAV',0.00,10,5,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(4,1,2,14,'AA-CLASSI-1-S-SAG',0.00,20,5,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(5,1,3,8,'AA-CLASSI-1-M-IVO',0.00,14,5,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(6,1,3,9,'AA-CLASSI-1-M-CHA',0.00,14,5,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(7,1,3,10,'AA-CLASSI-1-M-NAV',0.00,11,5,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(8,1,3,14,'AA-CLASSI-1-M-SAG',0.00,17,5,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(9,1,4,8,'AA-CLASSI-1-L-IVO',0.00,20,5,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(10,1,4,9,'AA-CLASSI-1-L-CHA',0.00,6,5,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(11,1,4,10,'AA-CLASSI-1-L-NAV',0.00,10,5,1,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(12,1,4,14,'AA-CLASSI-1-L-SAG',0.00,16,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(13,1,5,8,'AA-CLASSI-1-XL-IVO',0.00,6,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(14,1,5,9,'AA-CLASSI-1-XL-CHA',0.00,6,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(15,1,5,10,'AA-CLASSI-1-XL-NAV',0.00,16,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(16,1,5,14,'AA-CLASSI-1-XL-SAG',0.00,14,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(17,1,6,8,'AA-CLASSI-1-XXL-IVO',100.00,15,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(18,1,6,9,'AA-CLASSI-1-XXL-CHA',100.00,14,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(19,1,6,10,'AA-CLASSI-1-XXL-NAV',100.00,19,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(20,1,6,14,'AA-CLASSI-1-XXL-SAG',100.00,17,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(21,2,2,10,'AA-ESSENT-2-S-NAV',0.00,14,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(22,2,2,16,'AA-ESSENT-2-S-WHI',0.00,11,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(23,2,2,9,'AA-ESSENT-2-S-CHA',0.00,15,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(24,2,3,10,'AA-ESSENT-2-M-NAV',0.00,22,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(25,2,3,16,'AA-ESSENT-2-M-WHI',0.00,19,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(26,2,3,9,'AA-ESSENT-2-M-CHA',0.00,9,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(27,2,4,10,'AA-ESSENT-2-L-NAV',0.00,11,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(28,2,4,16,'AA-ESSENT-2-L-WHI',0.00,8,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(29,2,4,9,'AA-ESSENT-2-L-CHA',0.00,18,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(30,2,5,10,'AA-ESSENT-2-XL-NAV',0.00,8,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(31,2,5,16,'AA-ESSENT-2-XL-WHI',0.00,22,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(32,2,5,9,'AA-ESSENT-2-XL-CHA',0.00,8,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(33,2,6,10,'AA-ESSENT-2-XXL-NAV',100.00,19,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(34,2,6,16,'AA-ESSENT-2-XXL-WHI',100.00,10,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(35,2,6,9,'AA-ESSENT-2-XXL-CHA',100.00,16,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(36,3,2,18,'AA-OXFORD-3-S-SKY',0.00,14,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(37,3,2,16,'AA-OXFORD-3-S-WHI',0.00,11,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(38,3,2,12,'AA-OXFORD-3-S-SAN',0.00,16,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(39,3,3,18,'AA-OXFORD-3-M-SKY',0.00,18,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(40,3,3,16,'AA-OXFORD-3-M-WHI',0.00,21,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(41,3,3,12,'AA-OXFORD-3-M-SAN',0.00,13,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(42,3,4,18,'AA-OXFORD-3-L-SKY',0.00,7,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(43,3,4,16,'AA-OXFORD-3-L-WHI',0.00,17,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(44,3,4,12,'AA-OXFORD-3-L-SAN',0.00,7,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(45,3,5,18,'AA-OXFORD-3-XL-SKY',0.00,6,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(46,3,5,16,'AA-OXFORD-3-XL-WHI',0.00,16,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(47,3,5,12,'AA-OXFORD-3-XL-SAN',0.00,12,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(48,3,6,18,'AA-OXFORD-3-XXL-SKY',100.00,22,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(49,3,6,16,'AA-OXFORD-3-XXL-WHI',100.00,17,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(50,3,6,12,'AA-OXFORD-3-XXL-SAN',100.00,13,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(51,4,2,12,'AA-SLIMFI-4-S-SAN',0.00,13,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(52,4,2,11,'AA-SLIMFI-4-S-OLI',0.00,14,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(53,4,2,9,'AA-SLIMFI-4-S-CHA',0.00,9,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(54,4,3,12,'AA-SLIMFI-4-M-SAN',0.00,16,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(55,4,3,11,'AA-SLIMFI-4-M-OLI',0.00,21,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(56,4,3,9,'AA-SLIMFI-4-M-CHA',0.00,19,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(57,4,4,12,'AA-SLIMFI-4-L-SAN',0.00,13,5,1,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(58,4,4,11,'AA-SLIMFI-4-L-OLI',0.00,10,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(59,4,4,9,'AA-SLIMFI-4-L-CHA',0.00,21,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(60,4,5,12,'AA-SLIMFI-4-XL-SAN',0.00,10,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(61,4,5,11,'AA-SLIMFI-4-XL-OLI',0.00,14,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(62,4,5,9,'AA-SLIMFI-4-XL-CHA',0.00,19,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(63,4,6,12,'AA-SLIMFI-4-XXL-SAN',100.00,17,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(64,4,6,11,'AA-SLIMFI-4-XXL-OLI',100.00,21,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(65,4,6,9,'AA-SLIMFI-4-XXL-CHA',100.00,17,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(66,5,2,19,'AA-RAWSEL-5-S-DEN',0.00,7,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(67,5,2,15,'AA-RAWSEL-5-S-BLA',0.00,18,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(68,5,3,19,'AA-RAWSEL-5-M-DEN',0.00,7,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(69,5,3,15,'AA-RAWSEL-5-M-BLA',0.00,21,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(70,5,4,19,'AA-RAWSEL-5-L-DEN',0.00,13,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(71,5,4,15,'AA-RAWSEL-5-L-BLA',0.00,6,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(72,5,5,19,'AA-RAWSEL-5-XL-DEN',0.00,7,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(73,5,5,15,'AA-RAWSEL-5-XL-BLA',0.00,19,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(74,5,6,19,'AA-RAWSEL-5-XXL-DEN',100.00,8,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(75,5,6,15,'AA-RAWSEL-5-XXL-BLA',100.00,6,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(76,6,2,9,'AA-TAILOR-6-S-CHA',0.00,7,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(77,6,2,10,'AA-TAILOR-6-S-NAV',0.00,15,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(78,6,3,9,'AA-TAILOR-6-M-CHA',0.00,7,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(79,6,3,10,'AA-TAILOR-6-M-NAV',0.00,18,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(80,6,4,9,'AA-TAILOR-6-L-CHA',0.00,20,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(81,6,4,10,'AA-TAILOR-6-L-NAV',0.00,11,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(82,6,5,9,'AA-TAILOR-6-XL-CHA',0.00,12,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(83,6,5,10,'AA-TAILOR-6-XL-NAV',0.00,9,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(84,7,2,14,'AA-HEAVYW-7-S-SAG',0.00,10,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(85,7,2,9,'AA-HEAVYW-7-S-CHA',0.00,19,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(86,7,2,8,'AA-HEAVYW-7-S-IVO',0.00,7,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(87,7,3,14,'AA-HEAVYW-7-M-SAG',0.00,22,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(88,7,3,9,'AA-HEAVYW-7-M-CHA',0.00,17,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(89,7,3,8,'AA-HEAVYW-7-M-IVO',0.00,8,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(90,7,4,14,'AA-HEAVYW-7-L-SAG',0.00,7,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(91,7,4,9,'AA-HEAVYW-7-L-CHA',0.00,9,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(92,7,4,8,'AA-HEAVYW-7-L-IVO',0.00,6,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(93,7,5,14,'AA-HEAVYW-7-XL-SAG',0.00,15,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(94,7,5,9,'AA-HEAVYW-7-XL-CHA',0.00,19,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(95,7,5,8,'AA-HEAVYW-7-XL-IVO',0.00,0,5,1,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(96,7,6,14,'AA-HEAVYW-7-XXL-SAG',100.00,21,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(97,7,6,9,'AA-HEAVYW-7-XXL-CHA',100.00,0,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(98,7,6,8,'AA-HEAVYW-7-XXL-IVO',100.00,8,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(99,8,2,13,'AA-MERINO-8-S-TER',0.00,12,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(100,8,2,11,'AA-MERINO-8-S-OLI',0.00,6,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(101,8,2,10,'AA-MERINO-8-S-NAV',0.00,13,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(102,8,3,13,'AA-MERINO-8-M-TER',0.00,12,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(103,8,3,11,'AA-MERINO-8-M-OLI',0.00,17,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(104,8,3,10,'AA-MERINO-8-M-NAV',0.00,13,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(105,8,4,13,'AA-MERINO-8-L-TER',0.00,18,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(106,8,4,11,'AA-MERINO-8-L-OLI',0.00,8,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(107,8,4,10,'AA-MERINO-8-L-NAV',0.00,0,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(108,8,5,13,'AA-MERINO-8-XL-TER',0.00,13,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(109,8,5,11,'AA-MERINO-8-XL-OLI',0.00,0,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(110,8,5,10,'AA-MERINO-8-XL-NAV',0.00,11,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(111,9,2,9,'AA-PERFOR-9-S-CHA',0.00,16,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(112,9,2,18,'AA-PERFOR-9-S-SKY',0.00,17,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(113,9,3,9,'AA-PERFOR-9-M-CHA',0.00,17,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(114,9,3,18,'AA-PERFOR-9-M-SKY',0.00,16,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(115,9,4,9,'AA-PERFOR-9-L-CHA',0.00,22,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(116,9,4,18,'AA-PERFOR-9-L-SKY',0.00,0,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(117,9,5,9,'AA-PERFOR-9-XL-CHA',0.00,0,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(118,9,5,18,'AA-PERFOR-9-XL-SKY',0.00,7,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(119,9,6,9,'AA-PERFOR-9-XXL-CHA',100.00,12,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(120,9,6,18,'AA-PERFOR-9-XXL-SKY',100.00,9,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(121,10,NULL,12,'AA-LINENB-10-OS-SAN',0.00,22,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(122,10,NULL,11,'AA-LINENB-10-OS-OLI',0.00,16,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(123,10,NULL,15,'AA-LINENB-10-OS-BLA',0.00,0,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(124,11,1,12,'AA-KIDSPL-11-XS-SAN',0.00,11,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(125,11,1,18,'AA-KIDSPL-11-XS-SKY',0.00,0,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(126,11,1,13,'AA-KIDSPL-11-XS-TER',0.00,7,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(127,11,2,12,'AA-KIDSPL-11-S-SAN',0.00,0,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(128,11,2,18,'AA-KIDSPL-11-S-SKY',0.00,8,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(129,11,2,13,'AA-KIDSPL-11-S-TER',0.00,22,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(130,11,3,12,'AA-KIDSPL-11-M-SAN',0.00,20,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(131,11,3,18,'AA-KIDSPL-11-M-SKY',0.00,8,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(132,11,3,13,'AA-KIDSPL-11-M-TER',0.00,22,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(133,11,4,12,'AA-KIDSPL-11-L-SAN',0.00,16,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(134,11,4,18,'AA-KIDSPL-11-L-SKY',0.00,9,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(135,11,4,13,'AA-KIDSPL-11-L-TER',0.00,14,5,1,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(136,12,1,13,'AA-WRAPSU-12-XS-TER',0.00,0,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(137,12,1,8,'AA-WRAPSU-12-XS-IVO',0.00,12,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(138,12,1,17,'AA-WRAPSU-12-XS-BUR',0.00,10,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(139,12,2,13,'AA-WRAPSU-12-S-TER',0.00,13,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(140,12,2,8,'AA-WRAPSU-12-S-IVO',0.00,7,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(141,12,2,17,'AA-WRAPSU-12-S-BUR',0.00,19,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(142,12,3,13,'AA-WRAPSU-12-M-TER',0.00,20,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(143,12,3,8,'AA-WRAPSU-12-M-IVO',0.00,14,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(144,12,3,17,'AA-WRAPSU-12-M-BUR',0.00,10,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(145,12,4,13,'AA-WRAPSU-12-L-TER',0.00,15,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(146,12,4,8,'AA-WRAPSU-12-L-IVO',0.00,11,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(147,12,4,17,'AA-WRAPSU-12-L-BUR',0.00,16,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(148,12,5,13,'AA-WRAPSU-12-XL-TER',0.00,21,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(149,12,5,8,'AA-WRAPSU-12-XL-IVO',0.00,16,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(150,12,5,17,'AA-WRAPSU-12-XL-BUR',0.00,21,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(151,13,1,8,'AA-LINENR-13-XS-IVO',0.00,6,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(152,13,1,12,'AA-LINENR-13-XS-SAN',0.00,12,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(153,13,1,14,'AA-LINENR-13-XS-SAG',0.00,6,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(154,13,2,8,'AA-LINENR-13-S-IVO',0.00,22,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(155,13,2,12,'AA-LINENR-13-S-SAN',0.00,16,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(156,13,2,14,'AA-LINENR-13-S-SAG',0.00,6,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(157,13,3,8,'AA-LINENR-13-M-IVO',0.00,7,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(158,13,3,12,'AA-LINENR-13-M-SAN',0.00,6,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(159,13,3,14,'AA-LINENR-13-M-SAG',0.00,7,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(160,13,4,8,'AA-LINENR-13-L-IVO',0.00,19,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(161,13,4,12,'AA-LINENR-13-L-SAN',0.00,11,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(162,13,4,14,'AA-LINENR-13-L-SAG',0.00,13,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(163,13,5,8,'AA-LINENR-13-XL-IVO',0.00,15,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(164,13,5,12,'AA-LINENR-13-XL-SAN',0.00,9,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(165,13,5,14,'AA-LINENR-13-XL-SAG',0.00,9,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(166,14,1,19,'AA-CROPPE-14-XS-DEN',0.00,15,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(167,14,1,15,'AA-CROPPE-14-XS-BLA',0.00,16,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(168,14,2,19,'AA-CROPPE-14-S-DEN',0.00,6,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(169,14,2,15,'AA-CROPPE-14-S-BLA',0.00,22,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(170,14,3,19,'AA-CROPPE-14-M-DEN',0.00,13,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(171,14,3,15,'AA-CROPPE-14-M-BLA',0.00,7,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(172,14,4,19,'AA-CROPPE-14-L-DEN',0.00,21,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(173,14,4,15,'AA-CROPPE-14-L-BLA',0.00,6,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(174,14,5,19,'AA-CROPPE-14-XL-DEN',0.00,12,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(175,14,5,15,'AA-CROPPE-14-XL-BLA',0.00,12,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(176,15,1,12,'AA-KNITCA-15-XS-SAN',0.00,17,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(177,15,1,8,'AA-KNITCA-15-XS-IVO',0.00,9,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(178,15,1,17,'AA-KNITCA-15-XS-BUR',0.00,12,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(179,15,2,12,'AA-KNITCA-15-S-SAN',0.00,11,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(180,15,2,8,'AA-KNITCA-15-S-IVO',0.00,16,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(181,15,2,17,'AA-KNITCA-15-S-BUR',0.00,15,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(182,15,3,12,'AA-KNITCA-15-M-SAN',0.00,7,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(183,15,3,8,'AA-KNITCA-15-M-IVO',0.00,10,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(184,15,3,17,'AA-KNITCA-15-M-BUR',0.00,16,5,1,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(185,15,4,12,'AA-KNITCA-15-L-SAN',0.00,16,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(186,15,4,8,'AA-KNITCA-15-L-IVO',0.00,13,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(187,15,4,17,'AA-KNITCA-15-L-BUR',0.00,11,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(188,15,5,12,'AA-KNITCA-15-XL-SAN',0.00,10,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(189,15,5,8,'AA-KNITCA-15-XL-IVO',0.00,8,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(190,15,5,17,'AA-KNITCA-15-XL-BUR',0.00,18,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(191,16,1,9,'AA-PLEATE-16-XS-CHA',0.00,19,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(192,16,1,12,'AA-PLEATE-16-XS-SAN',0.00,13,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(193,16,1,11,'AA-PLEATE-16-XS-OLI',0.00,20,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(194,16,2,9,'AA-PLEATE-16-S-CHA',0.00,15,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(195,16,2,12,'AA-PLEATE-16-S-SAN',0.00,17,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(196,16,2,11,'AA-PLEATE-16-S-OLI',0.00,22,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(197,16,3,9,'AA-PLEATE-16-M-CHA',0.00,13,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(198,16,3,12,'AA-PLEATE-16-M-SAN',0.00,17,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(199,16,3,11,'AA-PLEATE-16-M-OLI',0.00,6,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(200,16,4,9,'AA-PLEATE-16-L-CHA',0.00,7,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(201,16,4,12,'AA-PLEATE-16-L-SAN',0.00,7,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(202,16,4,11,'AA-PLEATE-16-L-OLI',0.00,12,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(203,16,5,9,'AA-PLEATE-16-XL-CHA',0.00,7,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(204,16,5,12,'AA-PLEATE-16-XL-SAN',0.00,19,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(205,16,5,11,'AA-PLEATE-16-XL-OLI',0.00,7,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(206,17,1,8,'AA-STRIPE-17-XS-IVO',0.00,21,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(207,17,1,16,'AA-STRIPE-17-XS-WHI',0.00,22,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(208,17,1,9,'AA-STRIPE-17-XS-CHA',0.00,12,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(209,17,2,8,'AA-STRIPE-17-S-IVO',0.00,19,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(210,17,2,16,'AA-STRIPE-17-S-WHI',0.00,9,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(211,17,2,9,'AA-STRIPE-17-S-CHA',0.00,8,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(212,17,3,8,'AA-STRIPE-17-M-IVO',0.00,9,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(213,17,3,16,'AA-STRIPE-17-M-WHI',0.00,10,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(214,17,3,9,'AA-STRIPE-17-M-CHA',0.00,19,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(215,17,4,8,'AA-STRIPE-17-L-IVO',0.00,13,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(216,17,4,16,'AA-STRIPE-17-L-WHI',0.00,18,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(217,17,4,9,'AA-STRIPE-17-L-CHA',0.00,15,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(218,17,5,8,'AA-STRIPE-17-XL-IVO',0.00,21,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(219,17,5,16,'AA-STRIPE-17-XL-WHI',0.00,8,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(220,17,5,9,'AA-STRIPE-17-XL-CHA',0.00,0,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(221,18,2,11,'AA-UTILIT-18-S-OLI',0.00,17,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(222,18,2,12,'AA-UTILIT-18-S-SAN',0.00,15,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(223,18,2,9,'AA-UTILIT-18-S-CHA',0.00,21,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(224,18,3,11,'AA-UTILIT-18-M-OLI',0.00,15,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(225,18,3,12,'AA-UTILIT-18-M-SAN',0.00,13,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(226,18,3,9,'AA-UTILIT-18-M-CHA',0.00,12,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(227,18,4,11,'AA-UTILIT-18-L-OLI',0.00,22,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(228,18,4,12,'AA-UTILIT-18-L-SAN',0.00,19,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(229,18,4,9,'AA-UTILIT-18-L-CHA',0.00,15,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(230,18,5,11,'AA-UTILIT-18-XL-OLI',0.00,21,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(231,18,5,12,'AA-UTILIT-18-XL-SAN',0.00,15,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(232,18,5,9,'AA-UTILIT-18-XL-CHA',0.00,0,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(233,18,6,11,'AA-UTILIT-18-XXL-OLI',100.00,18,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(234,18,6,12,'AA-UTILIT-18-XXL-SAN',100.00,0,5,1,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(235,18,6,9,'AA-UTILIT-18-XXL-CHA',100.00,16,5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(236,19,2,9,'AA-ATHLET-19-S-CHA',0.00,11,5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(237,19,2,10,'AA-ATHLET-19-S-NAV',0.00,20,5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(238,19,3,9,'AA-ATHLET-19-M-CHA',0.00,7,5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(239,19,3,10,'AA-ATHLET-19-M-NAV',0.00,22,5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(240,19,4,9,'AA-ATHLET-19-L-CHA',0.00,8,5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(241,19,4,10,'AA-ATHLET-19-L-NAV',0.00,11,5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(242,19,5,9,'AA-ATHLET-19-XL-CHA',0.00,11,5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(243,19,5,10,'AA-ATHLET-19-XL-NAV',0.00,0,5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(244,19,6,9,'AA-ATHLET-19-XXL-CHA',100.00,0,5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(245,19,6,10,'AA-ATHLET-19-XXL-NAV',100.00,18,5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(246,20,1,14,'AA-KIDSCO-20-XS-SAG',0.00,11,5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(247,20,1,8,'AA-KIDSCO-20-XS-IVO',0.00,16,5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(248,20,1,18,'AA-KIDSCO-20-XS-SKY',0.00,20,5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(249,20,2,14,'AA-KIDSCO-20-S-SAG',0.00,17,5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(250,20,2,8,'AA-KIDSCO-20-S-IVO',0.00,18,5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(251,20,2,18,'AA-KIDSCO-20-S-SKY',0.00,0,5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(252,20,3,14,'AA-KIDSCO-20-M-SAG',0.00,22,5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(253,20,3,8,'AA-KIDSCO-20-M-IVO',0.00,0,5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(254,20,3,18,'AA-KIDSCO-20-M-SKY',0.00,13,5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(255,20,4,14,'AA-KIDSCO-20-L-SAG',0.00,0,5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(256,20,4,8,'AA-KIDSCO-20-L-IVO',0.00,9,5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(257,20,4,18,'AA-KIDSCO-20-L-SKY',0.00,21,5,1,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL);
/*!40000 ALTER TABLE `product_variants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sku` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` text COLLATE utf8mb4_unicode_ci,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `category_id` bigint unsigned NOT NULL,
  `subcategory_id` bigint unsigned DEFAULT NULL,
  `brand_id` bigint unsigned DEFAULT NULL,
  `regular_price` decimal(12,2) NOT NULL,
  `sale_price` decimal(12,2) DEFAULT NULL,
  `cost_price` decimal(12,2) DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_new_arrival` tinyint(1) NOT NULL DEFAULT '0',
  `is_best_seller` tinyint(1) NOT NULL DEFAULT '0',
  `gender` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'all',
  `material` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fabric_type` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pattern` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fit_type` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `view_count` int unsigned NOT NULL DEFAULT '0',
  `sold_count` int unsigned NOT NULL DEFAULT '0',
  `rating_avg` decimal(3,2) NOT NULL DEFAULT '0.00',
  `rating_count` int unsigned NOT NULL DEFAULT '0',
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  UNIQUE KEY `products_sku_unique` (`sku`),
  KEY `products_category_id_foreign` (`category_id`),
  KEY `products_subcategory_id_foreign` (`subcategory_id`),
  KEY `products_brand_id_foreign` (`brand_id`),
  KEY `products_created_by_foreign` (`created_by`),
  KEY `products_status_category_id_index` (`status`,`category_id`),
  KEY `products_status_index` (`status`),
  KEY `products_is_featured_index` (`is_featured`),
  KEY `products_is_new_arrival_index` (`is_new_arrival`),
  KEY `products_is_best_seller_index` (`is_best_seller`),
  KEY `products_gender_index` (`gender`)
) ENGINE=MyISAM AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'Classic Cotton Crew Tee','classic-cotton-tee','AA-CLASSI-1','Thoughtfully crafted Classic Cotton Crew Tee in breathable 100% Cotton. Designed for effortless everyday wear.','<p>The Classic Cotton Crew Tee from Aurelia Atelier combines considered tailoring with all-day comfort. Made from quality 100% Cotton with a Regular Fit silhouette, it pairs easily with your core wardrobe.</p><ul><li>Premium 100% Cotton construction</li><li>Regular Fit for a refined silhouette</li><li>Available in multiple sizes and colors</li><li>Machine wash cold, line dry</li></ul><p><em>Demo catalog item — all product details and imagery can be edited from the admin dashboard.</em></p>',6,NULL,1,890.00,690.00,400.50,'active',1,1,1,'men','100% Cotton','100% Cotton','Solid','Regular Fit','Classic Cotton Crew Tee | Aurelia Atelier','Shop the Classic Cotton Crew Tee — Regular Fit in 100% Cotton. Free shipping available on qualifying orders.',0,54,0.00,0,NULL,'2026-12-23 08:54:33','2026-12-23 08:54:33',NULL),(2,'Essential Piqué Polo','essential-polo','AA-ESSENT-2','Thoughtfully crafted Essential Piqué Polo in breathable 100% Cotton. Designed for effortless everyday wear.','<p>The Essential Piqué Polo from Aurelia Atelier combines considered tailoring with all-day comfort. Made from quality 100% Cotton with a Regular Fit silhouette, it pairs easily with your core wardrobe.</p><ul><li>Premium 100% Cotton construction</li><li>Regular Fit for a refined silhouette</li><li>Available in multiple sizes and colors</li><li>Machine wash cold, line dry</li></ul><p><em>Demo catalog item — all product details and imagery can be edited from the admin dashboard.</em></p>',7,NULL,1,1250.00,NULL,562.50,'active',0,1,0,'men','100% Cotton','100% Cotton','Solid','Regular Fit','Essential Piqué Polo | Aurelia Atelier','Shop the Essential Piqué Polo — Regular Fit in 100% Cotton. Free shipping available on qualifying orders.',0,16,0.00,0,NULL,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(3,'Oxford Button-Down Shirt','oxford-button-shirt','AA-OXFORD-3','Thoughtfully crafted Oxford Button-Down Shirt in breathable 100% Cotton. Designed for effortless everyday wear.','<p>The Oxford Button-Down Shirt from Aurelia Atelier combines considered tailoring with all-day comfort. Made from quality 100% Cotton with a Slim Fit silhouette, it pairs easily with your core wardrobe.</p><ul><li>Premium 100% Cotton construction</li><li>Slim Fit for a refined silhouette</li><li>Available in multiple sizes and colors</li><li>Machine wash cold, line dry</li></ul><p><em>Demo catalog item — all product details and imagery can be edited from the admin dashboard.</em></p>',8,NULL,2,1850.00,1490.00,832.50,'active',1,0,1,'men','100% Cotton','100% Cotton','Solid','Slim Fit','Oxford Button-Down Shirt | Aurelia Atelier','Shop the Oxford Button-Down Shirt — Slim Fit in 100% Cotton. Free shipping available on qualifying orders.',0,40,0.00,0,NULL,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(4,'Slim Fit Cotton Chinos','slim-fit-chinos','AA-SLIMFI-4','Thoughtfully crafted Slim Fit Cotton Chinos in breathable Cotton Twill. Designed for effortless everyday wear.','<p>The Slim Fit Cotton Chinos from Aurelia Atelier combines considered tailoring with all-day comfort. Made from quality Cotton Twill with a Slim Fit silhouette, it pairs easily with your core wardrobe.</p><ul><li>Premium Cotton Twill construction</li><li>Slim Fit for a refined silhouette</li><li>Available in multiple sizes and colors</li><li>Machine wash cold, line dry</li></ul><p><em>Demo catalog item — all product details and imagery can be edited from the admin dashboard.</em></p>',9,NULL,2,2150.00,NULL,967.50,'active',0,0,1,'men','Cotton Twill','Cotton Twill','Solid','Slim Fit','Slim Fit Cotton Chinos | Aurelia Atelier','Shop the Slim Fit Cotton Chinos — Slim Fit in Cotton Twill. Free shipping available on qualifying orders.',0,74,0.00,0,NULL,'2026-12-23 08:54:34','2026-12-23 08:54:34',NULL),(5,'Raw Selvedge Straight Jeans','raw-selvedge-jeans','AA-RAWSEL-5','Thoughtfully crafted Raw Selvedge Straight Jeans in breathable Selvedge Denim. Designed for effortless everyday wear.','<p>The Raw Selvedge Straight Jeans from Aurelia Atelier combines considered tailoring with all-day comfort. Made from quality Selvedge Denim with a Straight Fit silhouette, it pairs easily with your core wardrobe.</p><ul><li>Premium Selvedge Denim construction</li><li>Straight Fit for a refined silhouette</li><li>Available in multiple sizes and colors</li><li>Machine wash cold, line dry</li></ul><p><em>Demo catalog item — all product details and imagery can be edited from the admin dashboard.</em></p>',10,NULL,3,2950.00,2450.00,1327.50,'active',1,0,0,'men','Selvedge Denim','Selvedge Denim','Solid','Straight Fit','Raw Selvedge Straight Jeans | Aurelia Atelier','Shop the Raw Selvedge Straight Jeans — Straight Fit in Selvedge Denim. Free shipping available on qualifying orders.',0,24,0.00,0,NULL,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(6,'Tailored Single-Breasted Blazer','tailored-blazer','AA-TAILOR-6','Thoughtfully crafted Tailored Single-Breasted Blazer in breathable Linen Blend. Designed for effortless everyday wear.','<p>The Tailored Single-Breasted Blazer from Aurelia Atelier combines considered tailoring with all-day comfort. Made from quality Linen Blend with a Tailored Fit silhouette, it pairs easily with your core wardrobe.</p><ul><li>Premium Linen Blend construction</li><li>Tailored Fit for a refined silhouette</li><li>Available in multiple sizes and colors</li><li>Machine wash cold, line dry</li></ul><p><em>Demo catalog item — all product details and imagery can be edited from the admin dashboard.</em></p>',11,NULL,2,4890.00,3990.00,2200.50,'active',1,1,0,'men','Linen Blend','Linen Blend','Solid','Tailored Fit','Tailored Single-Breasted Blazer | Aurelia Atelier','Shop the Tailored Single-Breasted Blazer — Tailored Fit in Linen Blend. Free shipping available on qualifying orders.',0,14,0.00,0,NULL,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(7,'Heavyweight Fleece Hoodie','heavyweight-hoodie','AA-HEAVYW-7','Thoughtfully crafted Heavyweight Fleece Hoodie in breathable 100% Cotton. Designed for effortless everyday wear.','<p>The Heavyweight Fleece Hoodie from Aurelia Atelier combines considered tailoring with all-day comfort. Made from quality 100% Cotton with a Relaxed Fit silhouette, it pairs easily with your core wardrobe.</p><ul><li>Premium 100% Cotton construction</li><li>Relaxed Fit for a refined silhouette</li><li>Available in multiple sizes and colors</li><li>Machine wash cold, line dry</li></ul><p><em>Demo catalog item — all product details and imagery can be edited from the admin dashboard.</em></p>',12,NULL,1,2290.00,1890.00,1030.50,'active',0,1,1,'men','100% Cotton','100% Cotton','Solid','Relaxed Fit','Heavyweight Fleece Hoodie | Aurelia Atelier','Shop the Heavyweight Fleece Hoodie — Relaxed Fit in 100% Cotton. Free shipping available on qualifying orders.',0,85,0.00,0,NULL,'2026-12-23 08:54:35','2026-12-23 08:54:35',NULL),(8,'Merino Crew Neck Sweater','merino-crew-sweater','AA-MERINO-8','Thoughtfully crafted Merino Crew Neck Sweater in breathable Merino Wool. Designed for effortless everyday wear.','<p>The Merino Crew Neck Sweater from Aurelia Atelier combines considered tailoring with all-day comfort. Made from quality Merino Wool with a Regular Fit silhouette, it pairs easily with your core wardrobe.</p><ul><li>Premium Merino Wool construction</li><li>Regular Fit for a refined silhouette</li><li>Available in multiple sizes and colors</li><li>Machine wash cold, line dry</li></ul><p><em>Demo catalog item — all product details and imagery can be edited from the admin dashboard.</em></p>',13,NULL,4,2650.00,NULL,1192.50,'active',1,0,0,'men','Merino Wool','Merino Wool','Solid','Regular Fit','Merino Crew Neck Sweater | Aurelia Atelier','Shop the Merino Crew Neck Sweater — Regular Fit in Merino Wool. Free shipping available on qualifying orders.',0,9,0.00,0,NULL,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(9,'Performance Training Tee','performance-training-tee','AA-PERFOR-9','Thoughtfully crafted Performance Training Tee in breathable Performance Polyester. Designed for effortless everyday wear.','<p>The Performance Training Tee from Aurelia Atelier combines considered tailoring with all-day comfort. Made from quality Performance Polyester with a Athletic Fit silhouette, it pairs easily with your core wardrobe.</p><ul><li>Premium Performance Polyester construction</li><li>Athletic Fit for a refined silhouette</li><li>Available in multiple sizes and colors</li><li>Machine wash cold, line dry</li></ul><p><em>Demo catalog item — all product details and imagery can be edited from the admin dashboard.</em></p>',14,NULL,3,1190.00,990.00,535.50,'active',0,1,0,'men','Performance Polyester','Performance Polyester','Solid','Athletic Fit','Performance Training Tee | Aurelia Atelier','Shop the Performance Training Tee — Athletic Fit in Performance Polyester. Free shipping available on qualifying orders.',0,21,0.00,0,NULL,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(10,'Linen Blend Beret Cap','linen-beret-cap','AA-LINENB-10','Thoughtfully crafted Linen Blend Beret Cap in breathable Linen Blend. Designed for effortless everyday wear.','<p>The Linen Blend Beret Cap from Aurelia Atelier combines considered tailoring with all-day comfort. Made from quality Linen Blend with a One Size silhouette, it pairs easily with your core wardrobe.</p><ul><li>Premium Linen Blend construction</li><li>One Size for a refined silhouette</li><li>Available in multiple sizes and colors</li><li>Machine wash cold, line dry</li></ul><p><em>Demo catalog item — all product details and imagery can be edited from the admin dashboard.</em></p>',21,NULL,4,690.00,NULL,310.50,'active',0,1,0,'all','Linen Blend','Linen Blend','Solid','One Size','Linen Blend Beret Cap | Aurelia Atelier','Shop the Linen Blend Beret Cap — One Size in Linen Blend. Free shipping available on qualifying orders.',0,8,0.00,0,NULL,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(11,'Kids Cotton Play Set','kids-play-set','AA-KIDSPL-11','Thoughtfully crafted Kids Cotton Play Set in breathable 100% Cotton. Designed for effortless everyday wear.','<p>The Kids Cotton Play Set from Aurelia Atelier combines considered tailoring with all-day comfort. Made from quality 100% Cotton with a Regular Fit silhouette, it pairs easily with your core wardrobe.</p><ul><li>Premium 100% Cotton construction</li><li>Regular Fit for a refined silhouette</li><li>Available in multiple sizes and colors</li><li>Machine wash cold, line dry</li></ul><p><em>Demo catalog item — all product details and imagery can be edited from the admin dashboard.</em></p>',19,NULL,1,990.00,790.00,445.50,'active',0,1,1,'kids','100% Cotton','100% Cotton','Solid','Regular Fit','Kids Cotton Play Set | Aurelia Atelier','Shop the Kids Cotton Play Set — Regular Fit in 100% Cotton. Free shipping available on qualifying orders.',0,44,0.00,0,NULL,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(12,'Wrap Summer Linen Dress','wrap-summer-dress','AA-WRAPSU-12','Thoughtfully crafted Wrap Summer Linen Dress in breathable Linen Blend. Designed for effortless everyday wear.','<p>The Wrap Summer Linen Dress from Aurelia Atelier combines considered tailoring with all-day comfort. Made from quality Linen Blend with a Relaxed Fit silhouette, it pairs easily with your core wardrobe.</p><ul><li>Premium Linen Blend construction</li><li>Relaxed Fit for a refined silhouette</li><li>Available in multiple sizes and colors</li><li>Machine wash cold, line dry</li></ul><p><em>Demo catalog item — all product details and imagery can be edited from the admin dashboard.</em></p>',15,NULL,4,2790.00,2290.00,1255.50,'active',1,1,1,'women','Linen Blend','Linen Blend','Solid','Relaxed Fit','Wrap Summer Linen Dress | Aurelia Atelier','Shop the Wrap Summer Linen Dress — Relaxed Fit in Linen Blend. Free shipping available on qualifying orders.',0,80,0.00,0,NULL,'2026-12-23 08:54:36','2026-12-23 08:54:36',NULL),(13,'Linen Relaxed Shirt','linen-relaxed-shirt','AA-LINENR-13','Thoughtfully crafted Linen Relaxed Shirt in breathable Linen Blend. Designed for effortless everyday wear.','<p>The Linen Relaxed Shirt from Aurelia Atelier combines considered tailoring with all-day comfort. Made from quality Linen Blend with a Relaxed Fit silhouette, it pairs easily with your core wardrobe.</p><ul><li>Premium Linen Blend construction</li><li>Relaxed Fit for a refined silhouette</li><li>Available in multiple sizes and colors</li><li>Machine wash cold, line dry</li></ul><p><em>Demo catalog item — all product details and imagery can be edited from the admin dashboard.</em></p>',16,NULL,4,1990.00,NULL,895.50,'active',0,1,0,'women','Linen Blend','Linen Blend','Solid','Relaxed Fit','Linen Relaxed Shirt | Aurelia Atelier','Shop the Linen Relaxed Shirt — Relaxed Fit in Linen Blend. Free shipping available on qualifying orders.',0,7,0.00,0,NULL,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(14,'Cropped Denim Jacket','cropped-denim-jacket','AA-CROPPE-14','Thoughtfully crafted Cropped Denim Jacket in breathable Selvedge Denim. Designed for effortless everyday wear.','<p>The Cropped Denim Jacket from Aurelia Atelier combines considered tailoring with all-day comfort. Made from quality Selvedge Denim with a Boxy Fit silhouette, it pairs easily with your core wardrobe.</p><ul><li>Premium Selvedge Denim construction</li><li>Boxy Fit for a refined silhouette</li><li>Available in multiple sizes and colors</li><li>Machine wash cold, line dry</li></ul><p><em>Demo catalog item — all product details and imagery can be edited from the admin dashboard.</em></p>',17,NULL,3,3450.00,2890.00,1552.50,'active',1,0,0,'women','Selvedge Denim','Selvedge Denim','Solid','Boxy Fit','Cropped Denim Jacket | Aurelia Atelier','Shop the Cropped Denim Jacket — Boxy Fit in Selvedge Denim. Free shipping available on qualifying orders.',0,12,0.00,0,NULL,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(15,'Soft Knit Cardigan','knit-cardigan','AA-KNITCA-15','Thoughtfully crafted Soft Knit Cardigan in breathable Merino Wool. Designed for effortless everyday wear.','<p>The Soft Knit Cardigan from Aurelia Atelier combines considered tailoring with all-day comfort. Made from quality Merino Wool with a Relaxed Fit silhouette, it pairs easily with your core wardrobe.</p><ul><li>Premium Merino Wool construction</li><li>Relaxed Fit for a refined silhouette</li><li>Available in multiple sizes and colors</li><li>Machine wash cold, line dry</li></ul><p><em>Demo catalog item — all product details and imagery can be edited from the admin dashboard.</em></p>',16,NULL,4,2350.00,NULL,1057.50,'active',0,0,1,'women','Merino Wool','Merino Wool','Solid','Relaxed Fit','Soft Knit Cardigan | Aurelia Atelier','Shop the Soft Knit Cardigan — Relaxed Fit in Merino Wool. Free shipping available on qualifying orders.',0,73,0.00,0,NULL,'2026-12-23 08:54:37','2026-12-23 08:54:37',NULL),(16,'Pleated Wide-Leg Trousers','pleated-wide-trousers','AA-PLEATE-16','Thoughtfully crafted Pleated Wide-Leg Trousers in breathable Cotton Twill. Designed for effortless everyday wear.','<p>The Pleated Wide-Leg Trousers from Aurelia Atelier combines considered tailoring with all-day comfort. Made from quality Cotton Twill with a Wide Fit silhouette, it pairs easily with your core wardrobe.</p><ul><li>Premium Cotton Twill construction</li><li>Wide Fit for a refined silhouette</li><li>Available in multiple sizes and colors</li><li>Machine wash cold, line dry</li></ul><p><em>Demo catalog item — all product details and imagery can be edited from the admin dashboard.</em></p>',18,NULL,2,2250.00,1850.00,1012.50,'active',0,1,0,'women','Cotton Twill','Cotton Twill','Solid','Wide Fit','Pleated Wide-Leg Trousers | Aurelia Atelier','Shop the Pleated Wide-Leg Trousers — Wide Fit in Cotton Twill. Free shipping available on qualifying orders.',0,13,0.00,0,NULL,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(17,'Minimal Stripe Graphic Tee','striped-graphic-tee','AA-STRIPE-17','Thoughtfully crafted Minimal Stripe Graphic Tee in breathable 100% Cotton. Designed for effortless everyday wear.','<p>The Minimal Stripe Graphic Tee from Aurelia Atelier combines considered tailoring with all-day comfort. Made from quality 100% Cotton with a Relaxed Fit silhouette, it pairs easily with your core wardrobe.</p><ul><li>Premium 100% Cotton construction</li><li>Relaxed Fit for a refined silhouette</li><li>Available in multiple sizes and colors</li><li>Machine wash cold, line dry</li></ul><p><em>Demo catalog item — all product details and imagery can be edited from the admin dashboard.</em></p>',16,NULL,1,950.00,750.00,427.50,'active',0,1,0,'women','100% Cotton','100% Cotton','Solid','Relaxed Fit','Minimal Stripe Graphic Tee | Aurelia Atelier','Shop the Minimal Stripe Graphic Tee — Relaxed Fit in 100% Cotton. Free shipping available on qualifying orders.',0,4,0.00,0,NULL,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(18,'Utility Cotton Overshirt','utility-overshirt','AA-UTILIT-18','Thoughtfully crafted Utility Cotton Overshirt in breathable Cotton Twill. Designed for effortless everyday wear.','<p>The Utility Cotton Overshirt from Aurelia Atelier combines considered tailoring with all-day comfort. Made from quality Cotton Twill with a Relaxed Fit silhouette, it pairs easily with your core wardrobe.</p><ul><li>Premium Cotton Twill construction</li><li>Relaxed Fit for a refined silhouette</li><li>Available in multiple sizes and colors</li><li>Machine wash cold, line dry</li></ul><p><em>Demo catalog item — all product details and imagery can be edited from the admin dashboard.</em></p>',11,NULL,3,2590.00,NULL,1165.50,'active',0,0,0,'men','Cotton Twill','Cotton Twill','Solid','Relaxed Fit','Utility Cotton Overshirt | Aurelia Atelier','Shop the Utility Cotton Overshirt — Relaxed Fit in Cotton Twill. Free shipping available on qualifying orders.',0,21,0.00,0,NULL,'2026-12-23 08:54:38','2026-12-23 08:54:38',NULL),(19,'Athletic Tapered Joggers','athletic-joggers','AA-ATHLET-19','Thoughtfully crafted Athletic Tapered Joggers in breathable Performance Polyester. Designed for effortless everyday wear.','<p>The Athletic Tapered Joggers from Aurelia Atelier combines considered tailoring with all-day comfort. Made from quality Performance Polyester with a Tapered Fit silhouette, it pairs easily with your core wardrobe.</p><ul><li>Premium Performance Polyester construction</li><li>Tapered Fit for a refined silhouette</li><li>Available in multiple sizes and colors</li><li>Machine wash cold, line dry</li></ul><p><em>Demo catalog item — all product details and imagery can be edited from the admin dashboard.</em></p>',14,NULL,3,1750.00,1450.00,787.50,'active',0,1,0,'men','Performance Polyester','Performance Polyester','Solid','Tapered Fit','Athletic Tapered Joggers | Aurelia Atelier','Shop the Athletic Tapered Joggers — Tapered Fit in Performance Polyester. Free shipping available on qualifying orders.',0,23,0.00,0,NULL,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL),(20,'Kids Cotton Pullover Hoodie','kids-cotton-hoodie','AA-KIDSCO-20','Thoughtfully crafted Kids Cotton Pullover Hoodie in breathable 100% Cotton. Designed for effortless everyday wear.','<p>The Kids Cotton Pullover Hoodie from Aurelia Atelier combines considered tailoring with all-day comfort. Made from quality 100% Cotton with a Regular Fit silhouette, it pairs easily with your core wardrobe.</p><ul><li>Premium 100% Cotton construction</li><li>Regular Fit for a refined silhouette</li><li>Available in multiple sizes and colors</li><li>Machine wash cold, line dry</li></ul><p><em>Demo catalog item — all product details and imagery can be edited from the admin dashboard.</em></p>',20,NULL,1,1290.00,1050.00,580.50,'active',0,1,0,'kids','100% Cotton','100% Cotton','Solid','Regular Fit','Kids Cotton Pullover Hoodie | Aurelia Atelier','Shop the Kids Cotton Pullover Hoodie — Regular Fit in 100% Cotton. Free shipping available on qualifying orders.',0,15,0.00,0,NULL,'2026-12-23 08:54:39','2026-12-23 08:54:39',NULL);
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `refund_records`
--

DROP TABLE IF EXISTS `refund_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `refund_records` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `return_request_id` bigint unsigned DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `method` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `reference` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `processed_by` bigint unsigned DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `refund_records_order_id_foreign` (`order_id`),
  KEY `refund_records_return_request_id_foreign` (`return_request_id`),
  KEY `refund_records_processed_by_foreign` (`processed_by`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `refund_records`
--

LOCK TABLES `refund_records` WRITE;
/*!40000 ALTER TABLE `refund_records` DISABLE KEYS */;
/*!40000 ALTER TABLE `refund_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `return_requests`
--

DROP TABLE IF EXISTS `return_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `return_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `reason` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `requested_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `admin_note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `return_requests_order_id_foreign` (`order_id`),
  KEY `return_requests_user_id_foreign` (`user_id`),
  KEY `return_requests_status_index` (`status`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `return_requests`
--

LOCK TABLES `return_requests` WRITE;
/*!40000 ALTER TABLE `return_requests` DISABLE KEYS */;
/*!40000 ALTER TABLE `return_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_user`
--

DROP TABLE IF EXISTS `role_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_user` (
  `role_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`user_id`),
  KEY `role_user_user_id_foreign` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_user`
--

LOCK TABLES `role_user` WRITE;
/*!40000 ALTER TABLE `role_user` DISABLE KEYS */;
INSERT INTO `role_user` VALUES (1,1),(3,2),(3,3),(3,4),(3,5);
/*!40000 ALTER TABLE `role_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_slug_unique` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Administrator','admin',NULL,'2026-12-23 08:54:28','2026-12-23 08:54:28'),(2,'Store Staff','staff',NULL,'2026-12-23 08:54:29','2026-12-23 08:54:29'),(3,'Customer','customer',NULL,'2026-12-23 08:54:29','2026-12-23 08:54:29');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shipments`
--

DROP TABLE IF EXISTS `shipments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `shipments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `shipping_zone_id` bigint unsigned DEFAULT NULL,
  `carrier` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tracking_number` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `shipped_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `shipments_order_id_foreign` (`order_id`),
  KEY `shipments_shipping_zone_id_foreign` (`shipping_zone_id`),
  KEY `shipments_tracking_number_index` (`tracking_number`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shipments`
--

LOCK TABLES `shipments` WRITE;
/*!40000 ALTER TABLE `shipments` DISABLE KEYS */;
INSERT INTO `shipments` VALUES (1,1,NULL,'Aurelia Express','TRKDEMO0001','delivered','2026-12-22 08:54:40','2026-12-23 02:54:40',NULL,'2026-12-23 08:54:40','2026-12-23 08:54:40'),(2,2,NULL,'Aurelia Express','TRKDEMO0002','shipped','2026-12-22 08:54:40',NULL,NULL,'2026-12-23 08:54:40','2026-12-23 08:54:40');
/*!40000 ALTER TABLE `shipments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shipping_rates`
--

DROP TABLE IF EXISTS `shipping_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `shipping_rates` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `shipping_zone_id` bigint unsigned NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `charge` decimal(12,2) NOT NULL,
  `free_shipping_threshold` decimal(12,2) DEFAULT NULL,
  `min_order_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `max_order_amount` decimal(12,2) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `shipping_rates_shipping_zone_id_foreign` (`shipping_zone_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shipping_rates`
--

LOCK TABLES `shipping_rates` WRITE;
/*!40000 ALTER TABLE `shipping_rates` DISABLE KEYS */;
INSERT INTO `shipping_rates` VALUES (1,1,'Standard Inside Dhaka',60.00,4000.00,0.00,NULL,1,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(2,2,'Standard Outside Dhaka',120.00,5000.00,0.00,NULL,1,'2026-12-23 08:54:39','2026-12-23 08:54:39');
/*!40000 ALTER TABLE `shipping_rates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shipping_zones`
--

DROP TABLE IF EXISTS `shipping_zones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `shipping_zones` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'custom',
  `districts` json DEFAULT NULL,
  `estimated_days_min` int NOT NULL DEFAULT '2',
  `estimated_days_max` int NOT NULL DEFAULT '5',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `shipping_zones_type_index` (`type`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shipping_zones`
--

LOCK TABLES `shipping_zones` WRITE;
/*!40000 ALTER TABLE `shipping_zones` DISABLE KEYS */;
INSERT INTO `shipping_zones` VALUES (1,'Inside Dhaka','inside_dhaka','[\"Dhaka\"]',1,3,1,'2026-12-23 08:54:39','2026-12-23 08:54:39'),(2,'Outside Dhaka','outside_dhaka','[\"Chattogram\", \"Sylhet\", \"Rajshahi\", \"Khulna\", \"Barishal\", \"Rangpur\", \"Mymensingh\", \"Cumilla\", \"Gazipur\", \"Narayanganj\"]',3,6,1,'2026-12-23 08:54:39','2026-12-23 08:54:39');
/*!40000 ALTER TABLE `shipping_zones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `testimonials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` tinyint unsigned NOT NULL DEFAULT '5',
  `image_path` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (1,'Ayesha K.','Verified Customer','The fabric quality and fit exceeded my expectations. Delivery to Dhanmondi was quick and nicely packaged.',5,NULL,1,'2026-12-23 08:54:40','2026-12-23 08:54:40'),(2,'Rafiul H.','Verified Customer','Easy to pick the exact size and color, and the order tracking kept me informed at every step.',5,NULL,1,'2026-12-23 08:54:40','2026-12-23 08:54:40'),(3,'Mim C.','Verified Customer','Clean, elegant essentials that work for the office and weekends. Great value.',5,NULL,1,'2026-12-23 08:54:40','2026-12-23 08:54:40');
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `avatar` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Store Administrator','admin@aurelia-atelier.local','01700000001',NULL,'$2y$12$pujE07Jz8jQ7gu0njKtDO.0pKFE/ArNIuy1d0n1GhkdJFmXdTP9WK','admin',1,NULL,NULL,'2026-12-23 08:54:29','2026-12-23 08:54:29',NULL),(2,'Demo Customer','customer@example.com','01700000002',NULL,'$2y$12$tnha23RNOXWEM4RexIB7g.Cv5IedVrdlvPLjLu4B4bxcr26ldKiLi','customer',1,NULL,NULL,'2026-12-23 08:54:30','2026-12-23 08:54:30',NULL),(3,'Nadia Rahman','nadia@example.com','01800000000',NULL,'$2y$12$WTNWBLRpGdQl8pCQy8tD1.qZG//LT/RQPZDCtQtDeb18CzJ3KdqT2','customer',1,NULL,NULL,'2026-12-23 08:54:31','2026-12-23 08:54:31',NULL),(4,'Tanvir Ahmed','tanvir@example.com','01800000000',NULL,'$2y$12$4zRMm.EwrteTxHTSKy7KkeyasIeEaVvFABPYaVUyLbax936GSI.CO','customer',1,NULL,NULL,'2026-12-23 08:54:31','2026-12-23 08:54:31',NULL),(5,'Sadia Islam','sadia@example.com','01800000000',NULL,'$2y$12$EtPVvzJYIqZnU2CWoHXRCOpKSQ1MBk0Pq7TOgm4c/Rdr1wAAWbjoe','customer',1,NULL,NULL,'2026-12-23 08:54:32','2026-12-23 08:54:32',NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `website_settings`
--

DROP TABLE IF EXISTS `website_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `website_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `group` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `label` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `website_settings_key_unique` (`key`)
) ENGINE=MyISAM AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `website_settings`
--

LOCK TABLES `website_settings` WRITE;
/*!40000 ALTER TABLE `website_settings` DISABLE KEYS */;
INSERT INTO `website_settings` VALUES (1,'store_name','Aurelia Atelier','general','text','Store Name','2026-12-23 08:54:39','2026-12-23 08:54:39'),(2,'store_tagline','Considered essentials for modern living','general','text','Store Tagline','2026-12-23 08:54:39','2026-12-23 08:54:39'),(3,'store_logo','','general','image','Store Logo','2026-12-23 08:54:39','2026-12-23 08:54:39'),(4,'store_favicon','','general','image','Favicon','2026-12-23 08:54:39','2026-12-23 08:54:39'),(5,'store_address','House 12, Road 7, Dhanmondi, Dhaka 1205, Bangladesh','general','textarea','Store Address','2026-12-23 08:54:39','2026-12-23 08:54:39'),(6,'store_phone','+880 1700-000001','general','text','Store Phone','2026-12-23 08:54:39','2026-12-23 08:54:39'),(7,'store_email','hello@aurelia-atelier.local','general','text','Store Email','2026-12-23 08:54:39','2026-12-23 08:54:39'),(8,'store_hours','Sat – Thu: 10:00 AM – 8:00 PM','general','text','Business Hours','2026-12-23 08:54:39','2026-12-23 08:54:39'),(9,'facebook_url','https://facebook.com','social','text','Facebook URL','2026-12-23 08:54:39','2026-12-23 08:54:39'),(10,'instagram_url','https://instagram.com','social','text','Instagram URL','2026-12-23 08:54:39','2026-12-23 08:54:39'),(11,'youtube_url','https://youtube.com','social','text','YouTube URL','2026-12-23 08:54:39','2026-12-23 08:54:39'),(12,'currency_code','BDT','store','text','Currency Code','2026-12-23 08:54:39','2026-12-23 08:54:39'),(13,'currency_symbol','৳','store','text','Currency Symbol','2026-12-23 08:54:39','2026-12-23 08:54:39'),(14,'tax_rate','0','store','text','Tax Rate (%)','2026-12-23 08:54:39','2026-12-23 08:54:39'),(15,'free_shipping_threshold','4000','shipping','text','Global Free Shipping Threshold','2026-12-23 08:54:39','2026-12-23 08:54:39'),(16,'estimated_delivery','Inside Dhaka: 1–3 days · Outside Dhaka: 3–6 days','shipping','text','Estimated Delivery','2026-12-23 08:54:39','2026-12-23 08:54:39'),(17,'payment_instructions_cod','Pay in cash when your order arrives at your doorstep. Please keep the exact amount ready.','payments','textarea','Cash on Delivery Instructions','2026-12-23 08:54:39','2026-12-23 08:54:39'),(18,'payment_instructions_bkash','DEMO INSTRUCTIONS: Send the order total to bKash merchant number 01700-000001 (Demo Merchant) and submit your Transaction ID at checkout. An administrator will verify the transaction before processing your order. No live bKash API is connected.','payments','textarea','bKash Instructions','2026-12-23 08:54:39','2026-12-23 08:54:39'),(19,'payment_instructions_nagad','DEMO INSTRUCTIONS: Send the order total to Nagad merchant number 01700-000001 (Demo Merchant) and submit your Transaction ID at checkout. An administrator will verify manually. No live Nagad API is connected.','payments','textarea','Nagad Instructions','2026-12-23 08:54:39','2026-12-23 08:54:39'),(20,'payment_instructions_bank_transfer','DEMO INSTRUCTIONS: Transfer to Aurelia Atelier Demo Account, Bank: Example Bank, A/C: 1000-0000-0001, Branch: Dhanmondi. Include your order number as reference and submit the transaction reference at checkout.','payments','textarea','Bank Transfer Instructions','2026-12-23 08:54:39','2026-12-23 08:54:39'),(21,'payment_instructions_gateway','Online gateway is integration-ready but not active. Credentials and sandbox testing are required before enabling live payments. Please choose Cash on Delivery or a manual method.','payments','textarea','Online Gateway Instructions','2026-12-23 08:54:39','2026-12-23 08:54:39'),(22,'gateway_enabled','0','payments','boolean','Enable Online Gateway (requires credentials)','2026-12-23 08:54:39','2026-12-23 08:54:39'),(23,'smtp_configured','0','email','boolean','SMTP Configured','2026-12-23 08:54:39','2026-12-23 08:54:39'),(24,'meta_title','Aurelia Atelier | Modern Garments & Essentials','seo','text','Default Meta Title','2026-12-23 08:54:39','2026-12-23 08:54:39'),(25,'meta_description','Discover thoughtfully crafted men, women and kids garments at Aurelia Atelier.','seo','textarea','Default Meta Description','2026-12-23 08:54:39','2026-12-23 08:54:39'),(26,'announcement_text','Complimentary shipping on orders over ৳4,000 · Use WELCOME10 for 10% off','general','text','Announcement Text','2026-12-23 08:54:39','2026-12-23 08:54:39'),(27,'demo_notice','Demo store: sample products, artwork and orders. Manual payments require admin verification; no live payment gateway is active.','general','textarea','Demo Notice','2026-12-23 08:54:39','2026-12-23 08:54:39');
/*!40000 ALTER TABLE `website_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlist_items`
--

DROP TABLE IF EXISTS `wishlist_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wishlist_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `wishlist_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wishlist_items_wishlist_id_product_id_unique` (`wishlist_id`,`product_id`),
  KEY `wishlist_items_product_id_foreign` (`product_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlist_items`
--

LOCK TABLES `wishlist_items` WRITE;
/*!40000 ALTER TABLE `wishlist_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `wishlist_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlists`
--

DROP TABLE IF EXISTS `wishlists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wishlists` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wishlists_user_id_unique` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlists`
--

LOCK TABLES `wishlists` WRITE;
/*!40000 ALTER TABLE `wishlists` DISABLE KEYS */;
/*!40000 ALTER TABLE `wishlists` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-23 20:57:35
