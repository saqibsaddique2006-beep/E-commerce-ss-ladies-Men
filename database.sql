-- ============================================================================
-- File Name: database.sql
-- Ye file InfinityFree (ya kisi bhi cPanel/MySQL) phpMyAdmin mein import
-- karne ke liye hai. Is se 4 tables banti hain (products, orders, order_items,
-- messages) aur 16 kapron ke sample products (8 Ladies aur 8 Men) insert hote hain.
-- Note: InfinityFree par CREATE DATABASE/USE nahi chalta, is liye pehle Control
-- Panel mein database banayein aur phir us database ko select karke ye file import karein.
-- ============================================================================
-- ============================================================================
-- TABLE 1: products
-- Is table mein website ke tamam ladies aur men ke kapron ki maloomat save hoti hain
-- ============================================================================
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `category` ENUM('Ladies', 'Men') NOT NULL,
  `description` TEXT NOT NULL,
  `fabric` VARCHAR(100) NOT NULL,
  `price` DECIMAL(10, 2) NOT NULL,
  `discount_percent` INT NOT NULL DEFAULT 0,
  `sizes` VARCHAR(50) NOT NULL DEFAULT 'S,M,L,XL',
  `image` VARCHAR(255) NOT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_sale` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLE 2: orders
-- Is table mein har naye customer order ka record (order number, address, total) save hota hai
-- ============================================================================
CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `order_number` VARCHAR(30) NOT NULL,
  `customer_name` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `address` TEXT NOT NULL,
  `city` VARCHAR(80) NOT NULL,
  `payment_method` VARCHAR(50) NOT NULL DEFAULT 'Cash on Delivery',
  `total_amount` DECIMAL(10, 2) NOT NULL,
  `email_status` VARCHAR(120) NOT NULL DEFAULT 'Pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_order_number` (`order_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLE 3: order_items
-- Is table mein har order ke andar khareeday gaye kapre, size, quantity aur price save hote hain
-- ============================================================================
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `order_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `product_name` VARCHAR(150) NOT NULL,
  `size` VARCHAR(10) NOT NULL,
  `quantity` INT NOT NULL,
  `unit_price` DECIMAL(10, 2) NOT NULL,
  `line_total` DECIMAL(10, 2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order_id` (`order_id`),
  KEY `idx_product_id` (`product_id`),
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLE 4: messages
-- Is table mein contact.php form se bheje gaye customer ke paighamat save hote hain
-- ============================================================================
CREATE TABLE IF NOT EXISTS `messages` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(30) NOT NULL DEFAULT '',
  `subject` VARCHAR(150) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SAMPLE DATA INSERTION: 8 Ladies Dresses + 8 Men's Dresses (Total 16 Products)
-- Purana sample data clear karke fresh 16 products insert karte hain taake duplicate na hon
-- ============================================================================
DELETE FROM `products`;
ALTER TABLE `products` AUTO_INCREMENT = 1;

INSERT INTO `products`
(`name`, `category`, `description`, `fabric`, `price`, `discount_percent`, `sizes`, `image`, `is_featured`, `is_sale`)
VALUES
-- 8 Ladies Dresses
(
  'Maroon Embroidered Lawn Suit',
  'Ladies',
  'Deep maroon 3-piece unstitched aur stitched style Swiss lawn suit jis par khoobsurat golden thread embroidery aur matching dupatta shamil hai. Garmiyon aur dawat ke liye behtareen.',
  'Swiss Lawn',
  4800.00,
  20,
  'S,M,L,XL',
  'images/ladies-1.png',
  1,
  1
),
(
  'Cream & Gold Chiffon Festive Dress',
  'Ladies',
  'Shadi aur Eid ki taqreebat ke liye cream aur gold pure chiffon festive dress. Zari work, soft lining aur flowing embroidered dupatta ke sath.',
  'Pure Chiffon',
  8500.00,
  15,
  'S,M,L,XL',
  'images/ladies-2.png',
  1,
  1
),
(
  'Pastel Ice-Blue Embroidered Kurti Suit',
  'Ladies',
  'Halke asmani rang ki embroidered cotton cambric kurti aur matching organza dupatta. Din ki dawat aur casual formal wear ke liye stylish choice.',
  'Cotton Cambric',
  3200.00,
  10,
  'S,M,L,XL',
  'images/ladies-3.png',
  1,
  0
),
(
  'Silver & Rose Festive Anarkali Gown',
  'Ladies',
  'Silver grey aur rose velvet border wali shahi embroidered evening anarkali jo shadiyon aur walima functions ke liye khas tayyar ki gayi hai.',
  'Silk & Net Embroidery',
  12000.00,
  25,
  'S,M,L,XL',
  'images/ladies-4.png',
  0,
  1
),
(
  'Pastel Rose Organza Maxi',
  'Ladies',
  'Nazuk gulabi rang ki embroidered organza maxi dress golden border aur soft silk inner ke sath. Party wear ke liye modern aur graceful look.',
  'Embroidered Organza',
  9500.00,
  15,
  'S,M,L,XL',
  'images/ladies-5.png',
  1,
  1
),
(
  'Emerald Jacquard 3-Piece Suit',
  'Ladies',
  'Sabz rang ka Banarsi jacquard 3-piece suit jis par sunehri booti aur traditional border bana hua hai. Formal dinners ke liye shandar.',
  'Banarsi Jacquard',
  6400.00,
  0,
  'S,M,L,XL',
  'images/ladies-6.png',
  0,
  0
),
(
  'Ivory Chikankari Summer Shirt',
  'Ladies',
  'Off-white chikankari embroidered lawn shirt aur matching straight trouser. Saaf suthra aur thanda summer outfit.',
  'Soft Lawn',
  3800.00,
  12,
  'S,M,L,XL',
  'images/ladies-7.png',
  0,
  1
),
(
  'Emerald Embroidered Gharara Suit',
  'Ladies',
  'Sabz rang ka heavy embroidered festive kameez aur gharara suit matching scalloped dupatta ke sath. Mehndi aur formal events ke liye shandar.',
  'Georgette & Silk',
  6800.00,
  0,
  'S,M,L,XL',
  'images/ladies-8.png',
  0,
  0
),

-- 8 Men's Dresses
(
  'Ivory Gold Embroidered Sherwani',
  'Men',
  'Dulha aur formal taqreebat ke liye ivory cream jamawar silk sherwani jis par bareek golden embroidery aur matching churidar shamil hai.',
  'Jamawar Silk',
  16000.00,
  20,
  'S,M,L,XL',
  'images/men-1.png',
  1,
  1
),
(
  'Deep Maroon Cotton Kurta Pajama',
  'Men',
  'Premium Egyptian cotton mein deep maroon kurta aur white pajama. Neat band collar aur fine stitching ke sath Jumma aur Eid ke liye ideal.',
  'Egyptian Cotton',
  4200.00,
  15,
  'S,M,L,XL',
  'images/men-2.png',
  1,
  1
),
(
  'Navy Blue Classic Executive Suit',
  'Men',
  'Formal events aur office meetings ke liye deep navy blue tailored 2-piece suiting set crisp white shirt ke sath.',
  'Wool Blend Suiting',
  11500.00,
  10,
  'S,M,L,XL',
  'images/men-3.png',
  1,
  0
),
(
  'White Contrast Collar Shalwar Kameez',
  'Men',
  'Sada saaf white wash-and-wear shalwar kameez slate blue collar aur pocket flap contrast ke sath. Har mausam mein pehanne ke liye asaan.',
  'Boski Wash & Wear',
  4500.00,
  25,
  'S,M,L,XL',
  'images/men-4.png',
  0,
  1
),
(
  'Light Yellow Festive Kurta',
  'Men',
  'Halka peela textured cotton festive kurta cream shalwar ke sath. Mehndi, dholki aur din ki taqreebat ke liye taza aur pur-kashish design.',
  'Textured Cotton',
  3600.00,
  10,
  'S,M,L,XL',
  'images/men-5.png',
  1,
  0
),
(
  'Royal Blue Floral Waistcoat & Kurta',
  'Men',
  'Crimson red kurta aur us ke upar royal blue floral brocade Nehru waistcoat. Shadi aur mehndi functions ke liye shandar traditional set.',
  'Jamawar & Cotton',
  6900.00,
  15,
  'S,M,L,XL',
  'images/men-6.png',
  0,
  1
),
(
  'Teal Green Casual Linen Kurta',
  'Men',
  'Halka aur hawa-dar pure linen teal green casual kurta matching trouser ke sath. Rozana aur summer gatherings ke liye behtareen.',
  'Pure Linen',
  3900.00,
  0,
  'S,M,L,XL',
  'images/men-7.png',
  0,
  0
),
(
  'Navy Silk Kurta & Embroidered Waistcoat Set',
  'Men',
  'Navy blue raw silk kurta aur us ke sath grey textured embroidered formal waistcoat. Valima aur family functions ke liye mukammal festive set.',
  'Raw Silk & Fine Suiting',
  7800.00,
  20,
  'S,M,L,XL',
  'images/men-8.png',
  0,
  1
);

