<?php
// ============================================================
// Baba Fareed Restaurant — PDO Database Connection
// ============================================================
require_once __DIR__ . '/config.php';

try {
    $dsnServer = 'mysql:host=' . DB_HOST . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsnServer, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET ' . DB_CHARSET . ' COLLATE ' . DB_CHARSET . '_unicode_ci');

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    initialize_application_schema($pdo);
} catch (PDOException $e) {
    http_response_code(500);
    die('<div style="font-family:sans-serif;padding:2rem;color:#c0392b;">
        <h2>Database Connection Failed</h2>
        <p>Could not connect to the database. Please check <code>includes/config.php</code> and ensure MySQL is running.</p>
        <small>' . htmlspecialchars($e->getMessage()) . '</small>
    </div>');
}

function initialize_application_schema(PDO $pdo): void {
    $pdo->beginTransaction();
    try {
        if (!table_exists($pdo, 'users')) {
            $pdo->exec("CREATE TABLE `users` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(100) NOT NULL,
                `email` VARCHAR(150) NOT NULL UNIQUE,
                `password` VARCHAR(255) NOT NULL,
                `phone` VARCHAR(20) DEFAULT NULL,
                `role` ENUM('user','developer','admin') NOT NULL DEFAULT 'user',
                `is_active` TINYINT(1) NOT NULL DEFAULT 1,
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }

        if (!table_exists($pdo, 'categories')) {
            $pdo->exec("CREATE TABLE `categories` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(80) NOT NULL,
                `slug` VARCHAR(80) NOT NULL UNIQUE,
                `icon` VARCHAR(10) NOT NULL DEFAULT '🍽️',
                `sort_order` INT UNSIGNED NOT NULL DEFAULT 0
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $stmt = $pdo->prepare("INSERT INTO `categories` (`name`,`slug`,`icon`,`sort_order`) VALUES
                ('Fast Food','fast-food','🍔',1),
                ('BBQ','bbq','🔥',2),
                ('Chinese Food','chinese-food','🥡',3),
                ('Handi','handi','🫕',4),
                ('Karahi','karahi','🍲',5),
                ('Sweet Dish','sweet-dish','🍮',6),
                ('Tea','tea','🫖',7),
                ('Deals','deals','🎯',8)");
            $stmt->execute();
        }

        if (!table_exists($pdo, 'menu_items')) {
            $pdo->exec("CREATE TABLE `menu_items` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `category_id` INT UNSIGNED NOT NULL,
                `name` VARCHAR(150) NOT NULL,
                `description` TEXT DEFAULT NULL,
                `price` DECIMAL(8,2) NOT NULL,
                `image_path` VARCHAR(255) DEFAULT NULL,
                `status` TINYINT(1) NOT NULL DEFAULT 1,
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE RESTRICT
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $stmt = $pdo->prepare("INSERT INTO `menu_items` (`category_id`,`name`,`description`,`price`,`status`) VALUES
                (1,'Zinger Burger','Crispy fried chicken fillet with mayo and lettuce',280.00,1),
                (2,'Seekh Kabab (4 pcs)','Spiced minced beef skewers char-grilled',380.00,1),
                (3,'Chicken Manchurian','Crispy chicken in tangy manchurian sauce',520.00,1),
                (4,'Mutton Handi','Slow-cooked mutton in rich creamy gravy',850.00,1),
                (5,'Chicken Karahi (1 kg)','Classic desi karahi with tomato-based masala',950.00,1),
                (6,'Gajar Ka Halwa','Carrot pudding with khoya and nuts',180.00,1),
                (7,'Doodh Patti','Karachi-style strong milky tea',60.00,1)");
            $stmt->execute();
        }

        if (!table_exists($pdo, 'orders')) {
            $pdo->exec("CREATE TABLE `orders` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `user_id` INT UNSIGNED NOT NULL,
                `total_amount` DECIMAL(10,2) NOT NULL,
                `delivery_name` VARCHAR(100) NOT NULL,
                `delivery_phone` VARCHAR(20) NOT NULL,
                `delivery_address` TEXT NOT NULL,
                `notes` TEXT DEFAULT NULL,
                `payment_method` VARCHAR(30) NOT NULL DEFAULT 'cod',
                `status` ENUM('pending','confirmed','preparing','out_for_delivery','delivered','cancelled') NOT NULL DEFAULT 'pending',
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE RESTRICT
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }

        if (!table_exists($pdo, 'order_items')) {
            $pdo->exec("CREATE TABLE `order_items` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `order_id` INT UNSIGNED NOT NULL,
                `item_name` VARCHAR(150) NOT NULL,
                `unit_price` DECIMAL(8,2) NOT NULL,
                `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
                `subtotal` DECIMAL(10,2) NOT NULL,
                FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }

        if (!table_exists($pdo, 'contact_messages')) {
            $pdo->exec("CREATE TABLE `contact_messages` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(100) NOT NULL,
                `email` VARCHAR(150) NOT NULL,
                `phone` VARCHAR(20) DEFAULT NULL,
                `message` TEXT NOT NULL,
                `is_read` TINYINT(1) NOT NULL DEFAULT 0,
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }

        if (!table_exists($pdo, 'settings')) {
            $pdo->exec("CREATE TABLE `settings` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `setting_key` VARCHAR(100) NOT NULL UNIQUE,
                `setting_val` TEXT DEFAULT NULL,
                `label` VARCHAR(150) NOT NULL,
                `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $stmt = $pdo->prepare("INSERT INTO `settings` (`setting_key`,`setting_val`,`label`) VALUES
                ('hero_title','Authentic Flavors of Karachi','Hero Section Title'),
                ('hero_subtitle','Experience the true taste of Pakistani cuisine — from sizzling BBQ to rich Karahi, served fresh every evening.','Hero Subtitle'),
                ('announcement','🔥 Special Deal: Family BBQ Deal for only Rs. 1,499 tonight!','Announcement Banner'),
                ('facebook_url','https://facebook.com/babafareed','Facebook URL'),
                ('instagram_url','https://instagram.com/babafareed','Instagram URL'),
                ('whatsapp_number','923133377848','WhatsApp Number'),
                ('meta_description','Baba Fareed Restaurant — Authentic Pakistani BBQ, Karahi, Chinese food and more in North Karachi. Order online, open 7 PM to 2 AM.','Meta Description')");
            $stmt->execute();
        }

        if (!table_exists($pdo, 'deals')) {
            $pdo->exec("CREATE TABLE `deals` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(150) NOT NULL,
                `price` DECIMAL(8,2) NOT NULL,
                `details` TEXT DEFAULT NULL,
                `image_path` VARCHAR(255) DEFAULT NULL,
                `is_active` TINYINT(1) NOT NULL DEFAULT 1,
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $stmt = $pdo->prepare("INSERT INTO `deals` (`name`,`price`,`details`,`is_active`) VALUES
                ('Family BBQ Deal',1499.00,'4 Seekh Kabab + 4 Chicken Tikka + 4 Naan + Raita + 1.5L Drink',1),
                ('Burger Combo',550.00,'Zinger Burger + Large Fries + 500ml Drink',1),
                ('Chinese Feast',999.00,'Chicken Manchurian + Fried Rice + Chow Mein + 2 Spring Rolls',1),
                ('Karahi Family Pack',1899.00,'1 kg Chicken Karahi + 6 Naan + Raita + Salad',1)");
            $stmt->execute();
        }

        if (table_exists($pdo, 'orders')) {
            $col = $pdo->query("SHOW COLUMNS FROM `orders` LIKE 'payment_method'")->fetch();
            if (!$col) {
                $pdo->exec("ALTER TABLE `orders` ADD COLUMN `payment_method` VARCHAR(30) NOT NULL DEFAULT 'cod' AFTER `notes`");
            }
        }

        $stmt = $pdo->query("SELECT 1 FROM users WHERE role IN ('admin','developer') LIMIT 1");
        if (!$stmt->fetch()) {
            $password = password_hash('Admin@1234', PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO `users` (`name`,`email`,`password`,`phone`,`role`) VALUES
                ('Super Admin',     'admin@babafareed.com',     ?, '03133377848', 'admin'),
                ('Dev User',        'developer@babafareed.com', ?, '03001234567', 'developer'),
                ('Ahmed Khan',      'ahmed@example.com',        ?, '03009876543', 'user')");
            $insert->execute([$password, $password, $password]);
        }

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function table_exists(PDO $pdo, string $table): bool {
    $table = preg_replace('/[^A-Za-z0-9_]/', '', $table);
    if ($table === '') {
        return false;
    }
    $escaped = str_replace("'", "''", $table);
    $stmt = $pdo->query("SHOW TABLES LIKE '" . $escaped . "'");
    return $stmt && (bool)$stmt->fetchColumn();
}
