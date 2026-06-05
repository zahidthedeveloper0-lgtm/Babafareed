-- ============================================================
-- Baba Fareed Restaurant — Full Database Schema + Seed Data
-- Import via phpMyAdmin or: mysql -u root baba_fareed < baba_fareed.sql
-- ============================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

CREATE DATABASE IF NOT EXISTS `baba_fareed` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `baba_fareed`;

-- -------------------------------------------------------
-- TABLE: users
-- -------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(100)  NOT NULL,
  `email`      VARCHAR(150)  NOT NULL UNIQUE,
  `password`   VARCHAR(255)  NOT NULL,
  `phone`      VARCHAR(20)   DEFAULT NULL,
  `role`       ENUM('user','developer','admin') NOT NULL DEFAULT 'user',
  `is_active`  TINYINT(1)    NOT NULL DEFAULT 1,
  `created_at` DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default admin: admin@babafareed.com / fareed@3967
INSERT INTO `users` (`name`,`email`,`password`,`phone`,`role`) VALUES
('fareed',  'admin@babafareed.com',     '$2y$10$tu1KlhomRTjgdL6YyXCZSusrtFkOUAfKkxf3oSrvft6YDyaxHuB/2', '03133377848', 'admin'),
('Dev User',     'developer@babafareed.com', '$2y$12$92kAUjGOdtyqv8y.KlbWZuLgQXTpNjL6sJJeC4hDxkDmjt2PXRXyC', '03001234567', 'developer'),
('Ahmed Khan',   'ahmed@example.com',        '$2y$12$92kAUjGOdtyqv8y.KlbWZuLgQXTpNjL6sJJeC4hDxkDmjt2PXRXyC', '03009876543', 'user'),
('Sara Malik',   'sara@example.com',         '$2y$12$92kAUjGOdtyqv8y.KlbWZuLgQXTpNjL6sJJeC4hDxkDmjt2PXRXyC', '03111234567', 'user');

-- -------------------------------------------------------
-- TABLE: categories
-- -------------------------------------------------------
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id`   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(80)  NOT NULL,
  `slug` VARCHAR(80)  NOT NULL UNIQUE,
  `icon` VARCHAR(10)  NOT NULL DEFAULT '🍽️',
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `categories` (`name`,`slug`,`icon`,`sort_order`) VALUES
('Fast Food',   'fast-food',   '🍔', 1),
('BBQ',         'bbq',         '🔥', 2),
('Chinese Food','chinese-food','🥡', 3),
('Handi',       'handi',       '🫕', 4),
('Karahi',      'karahi',      '🍲', 5),
('Sweet Dish',  'sweet-dish',  '🍮', 6),
('Tea',         'tea',         '🫖', 7),
('Deals',       'deals',       '🎯', 8);

-- -------------------------------------------------------
-- TABLE: menu_items
-- -------------------------------------------------------
DROP TABLE IF EXISTS `menu_items`;
CREATE TABLE `menu_items` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT UNSIGNED NOT NULL,
  `name`        VARCHAR(150) NOT NULL,
  `description` TEXT         DEFAULT NULL,
  `price`       DECIMAL(8,2) NOT NULL,
  `image_path`  VARCHAR(255) DEFAULT NULL,
  `status`      TINYINT(1)   NOT NULL DEFAULT 1,
  `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `menu_items` (`category_id`,`name`,`description`,`price`,`status`) VALUES
-- Fast Food (1)
(1,'Zinger Burger',        'Crispy fried chicken fillet with mayo and lettuce',  280.00, 1),
(1,'Double Patty Burger',  'Juicy double beef patty with all the fixings',       350.00, 1),
(1,'Chicken Shawarma',     'Wrapped in pitta with garlic sauce & veggies',       220.00, 1),
(1,'French Fries (Large)', 'Golden crispy fries seasoned to perfection',          120.00, 1),
(1,'Club Sandwich',        'Triple-decker sandwich with chicken, egg & cheese',  280.00, 1),
-- BBQ (2)
(2,'Seekh Kabab (4 pcs)',  'Spiced minced beef skewers char-grilled',            380.00, 1),
(2,'Chicken Tikka (4 pcs)','Marinated chicken pieces in smoky spices',           420.00, 1),
(2,'Boti Kabab (4 pcs)',   'Tender beef boti marinated overnight',               350.00, 1),
(2,'Mixed BBQ Platter',    'Assortment of seekh, tikka and boti with naan',      850.00, 1),
(2,'Shami Kabab (4 pcs)',  'Soft lentil & beef kababs with green chutney',       280.00, 1),
-- Chinese (3)
(3,'Chicken Manchurian',   'Crispy chicken in tangy manchurian sauce',           520.00, 1),
(3,'Fried Rice (Chicken)', 'Wok-tossed rice with chicken and vegetables',        380.00, 1),
(3,'Chow Mein (Beef)',     'Stir-fried noodles with tender beef strips',         420.00, 1),
(3,'Sweet & Sour Chicken', 'Crispy chicken in classic sweet and sour sauce',     480.00, 1),
(3,'Spring Rolls (6 pcs)', 'Crispy vegetable spring rolls with dipping sauce',   220.00, 1),
-- Handi (4)
(4,'Mutton Handi',         'Slow-cooked mutton in rich creamy gravy',            850.00, 1),
(4,'Chicken Handi',        'Tender chicken pieces in luscious handi gravy',      620.00, 1),
(4,'Paya Handi',           'Traditional slow-cooked trotters with spices',       750.00, 1),
-- Karahi (5)
(5,'Chicken Karahi (1 kg)','Classic desi karahi with tomato-based masala',       950.00, 1),
(5,'Mutton Karahi (1 kg)', 'Premium mutton in bold karahi spices',              1350.00, 1),
(5,'Beef Karahi (1 kg)',   'Juicy beef pieces in spicy karahi gravy',           1100.00, 1),
(5,'Chicken Karahi (500g)','Half portion classic desi chicken karahi',            520.00, 1),
-- Sweet Dish (6)
(6,'Zarda (Meetha Chawal)','Sweet rice with dry fruits and cardamom',            220.00, 1),
(6,'Gajar Ka Halwa',       'Carrot pudding with khoya and nuts',                 180.00, 1),
(6,'Kheer',                'Creamy rice pudding with rose water',                160.00, 1),
(6,'Kulfi (2 pcs)',        'Traditional desi ice cream on stick',                140.00, 1),
-- Tea (7)
(7,'Doodh Patti',          'Karachi-style strong milky tea',                      60.00, 1),
(7,'Kashmiri Chai',        'Salty pink tea with crushed pistachios',              90.00, 1),
(7,'Green Tea',            'Fresh brewed green tea with lemon',                   70.00, 1),
(7,'Kahwa',                'Traditional herbal tea with cardamom',                80.00, 1);

-- -------------------------------------------------------
-- TABLE: deals
-- -------------------------------------------------------
DROP TABLE IF EXISTS `deals`;
CREATE TABLE `deals` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(150) NOT NULL,
  `price`      DECIMAL(8,2) NOT NULL,
  `details`    TEXT         DEFAULT NULL,
  `image_path` VARCHAR(255) DEFAULT NULL,
  `is_active`  TINYINT(1)   NOT NULL DEFAULT 1,
  `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `deals` (`name`,`price`,`details`,`is_active`) VALUES
('Family BBQ Deal',     1499.00, '4 Seekh Kabab + 4 Chicken Tikka + 4 Naan + Raita + 1.5L Drink', 1),
('Burger Combo',          550.00, 'Zinger Burger + Large Fries + 500ml Drink',                      1),
('Chinese Feast',         999.00, 'Chicken Manchurian + Fried Rice + Chow Mein + 2 Spring Rolls',   1),
('Karahi Family Pack',   1899.00, '1 kg Chicken Karahi + 6 Naan + Raita + Salad',                   1);

-- -------------------------------------------------------
-- TABLE: orders
-- -------------------------------------------------------
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id`               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id`          INT UNSIGNED NOT NULL,
  `total_amount`     DECIMAL(10,2) NOT NULL,
  `delivery_name`    VARCHAR(100) NOT NULL,
  `delivery_phone`   VARCHAR(20)  NOT NULL,
  `delivery_address` TEXT         NOT NULL,
  `notes`            TEXT         DEFAULT NULL,
  `payment_method`   VARCHAR(30)  NOT NULL DEFAULT 'cod',
  `status`           ENUM('pending','confirmed','preparing','out_for_delivery','delivered','cancelled') NOT NULL DEFAULT 'pending',
  `created_at`       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------------------------------------
-- TABLE: order_items
-- -------------------------------------------------------
DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `order_id`     INT UNSIGNED  NOT NULL,
  `item_name`    VARCHAR(150)  NOT NULL,
  `unit_price`   DECIMAL(8,2)  NOT NULL,
  `quantity`     INT UNSIGNED  NOT NULL DEFAULT 1,
  `subtotal`     DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------------------------------------
-- TABLE: media
-- -------------------------------------------------------
DROP TABLE IF EXISTS `media`;
CREATE TABLE `media` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title`       VARCHAR(150) NOT NULL,
  `file_path`   VARCHAR(255) NOT NULL,
  `type`        ENUM('image','video') NOT NULL DEFAULT 'image',
  `uploaded_by` INT UNSIGNED NOT NULL,
  `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`uploaded_by`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------------------------------------
-- TABLE: settings
-- -------------------------------------------------------
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_val` TEXT         DEFAULT NULL,
  `label`       VARCHAR(150) NOT NULL,
  `updated_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `settings` (`setting_key`,`setting_val`,`label`) VALUES
('hero_title',       'Authentic Flavors of Karachi',              'Hero Section Title'),
('hero_subtitle',    'Experience the true taste of Pakistani cuisine — from sizzling BBQ to rich Karahi, served fresh every evening.', 'Hero Subtitle'),
('announcement',     '🔥 Special Deal: Family BBQ Deal for only Rs. 1,499 tonight!', 'Announcement Banner'),
('facebook_url',     'https://facebook.com/babafareed',           'Facebook URL'),
('instagram_url',    'https://instagram.com/babafareed',          'Instagram URL'),
('whatsapp_number',  '923133377848',                              'WhatsApp Number'),
('meta_description', 'Baba Fareed Restaurant — Authentic Pakistani BBQ, Karahi, Chinese food and more in North Karachi. Order online, open 7 PM to 2 AM.', 'Meta Description');

-- -------------------------------------------------------
-- TABLE: contact_messages
-- -------------------------------------------------------
DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(100) NOT NULL,
  `email`      VARCHAR(150) NOT NULL,
  `phone`      VARCHAR(20)  DEFAULT NULL,
  `message`    TEXT         NOT NULL,
  `is_read`    TINYINT(1)   NOT NULL DEFAULT 0,
  `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET foreign_key_checks = 1;
