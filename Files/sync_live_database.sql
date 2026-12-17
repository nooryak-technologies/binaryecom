-- ============================================================
-- Live Database Sync SQL for BinaryEcom (bazaarwa_binaryecom)
-- Run once in cPanel -> phpMyAdmin -> SQL tab
-- ============================================================

-- 1. Product SKU & Variants columns
ALTER TABLE `products`
  ADD COLUMN IF NOT EXISTS `sku` VARCHAR(100) NULL AFTER `thumbnail`,
  ADD COLUMN IF NOT EXISTS `variant_label` VARCHAR(100) NULL AFTER `sku`,
  ADD COLUMN IF NOT EXISTS `variants` TEXT NULL AFTER `variant_label`;

UPDATE `products`
SET
  `sku` = COALESCE(NULLIF(`sku`, ''), CONCAT('BE-', LPAD(`id`, 6, '0'))),
  `variant_label` = COALESCE(NULLIF(`variant_label`, ''), 'Select Pack'),
  `variants` = COALESCE(NULLIF(`variants`, ''), '["500g", "1kg", "2kg"]')
WHERE `sku` IS NULL OR `variants` IS NULL;

-- 2. Category Image column & starter images
ALTER TABLE `categories`
  ADD COLUMN IF NOT EXISTS `image` VARCHAR(255) NULL AFTER `name`;

UPDATE `categories`
SET `image` = CONCAT('cat_', `id`, '.jpg')
WHERE `id` IN (1,2,3,4,5,6,7,8,12,13) AND (`image` IS NULL OR `image` = '');

-- 3. Coupons Table & Starter Coupons
CREATE TABLE IF NOT EXISTS `coupons` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(50) NOT NULL UNIQUE,
  `title` VARCHAR(150) NOT NULL,
  `subtitle` VARCHAR(255) NULL,
  `badge_text` VARCHAR(80) NULL DEFAULT 'SPECIAL OFFER',
  `discount_type` TINYINT(1) NOT NULL DEFAULT 1,
  `discount_amount` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
  `min_order` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `coupons` (`id`, `code`, `title`, `subtitle`, `badge_text`, `discount_type`, `discount_amount`, `min_order`, `status`, `created_at`, `updated_at`) VALUES
(1, '2027', 'New Year', 'For All Prepaid Orders', 'SPECIAL OFFER', 1, 10.00, 0.00, 1, NOW(), NOW()),
(2, 'BF123', 'Black Friday', 'On Orders Above 100.00', 'SPECIAL OFFER', 1, 15.00, 100.00, 1, NOW(), NOW()),
(3, 'XMAS10', 'Christmas', 'On Orders Above 199.00', 'EXCLUSIVE OFFER', 2, 50.00, 199.00, 1, NOW(), NOW());

-- 4. Guest Checkout, Variant, Coupon & Payment Method columns on orders
ALTER TABLE `orders`
  ADD COLUMN IF NOT EXISTS `variant` VARCHAR(100) NULL AFTER `quantity`,
  ADD COLUMN IF NOT EXISTS `coupon_code` VARCHAR(50) NULL AFTER `total_price`,
  ADD COLUMN IF NOT EXISTS `discount_amount` DECIMAL(28,8) NOT NULL DEFAULT 0.00000000 AFTER `coupon_code`,
  ADD COLUMN IF NOT EXISTS `payment_method` VARCHAR(30) NOT NULL DEFAULT 'cod' AFTER `discount_amount`,
  ADD COLUMN IF NOT EXISTS `guest_name` VARCHAR(150) NULL AFTER `payment_method`,
  ADD COLUMN IF NOT EXISTS `guest_email` VARCHAR(150) NULL AFTER `guest_name`,
  ADD COLUMN IF NOT EXISTS `guest_phone` VARCHAR(50) NULL AFTER `guest_email`,
  ADD COLUMN IF NOT EXISTS `shipping_address` TEXT NULL AFTER `guest_phone`;

-- 5. Repurchase System columns on users, orders, general_settings
ALTER TABLE `users`
  ADD COLUMN IF NOT EXISTS `repurchase_balance` DECIMAL(28,8) NOT NULL DEFAULT 0.00000000 AFTER `balance`;

ALTER TABLE `orders`
  ADD COLUMN IF NOT EXISTS `is_repurchase` TINYINT(1) NOT NULL DEFAULT 0 AFTER `shipping_address`;

ALTER TABLE `general_settings`
  ADD COLUMN IF NOT EXISTS `repurchase_status` TINYINT(1) NOT NULL DEFAULT 1,
  ADD COLUMN IF NOT EXISTS `repurchase_split_percent` DECIMAL(5,2) NOT NULL DEFAULT 10.00,
  ADD COLUMN IF NOT EXISTS `repurchase_cashback_percent` DECIMAL(5,2) NOT NULL DEFAULT 5.00,
  ADD COLUMN IF NOT EXISTS `repurchase_level_1` DECIMAL(5,2) NOT NULL DEFAULT 5.00,
  ADD COLUMN IF NOT EXISTS `repurchase_level_2` DECIMAL(5,2) NOT NULL DEFAULT 3.00,
  ADD COLUMN IF NOT EXISTS `repurchase_level_3` DECIMAL(5,2) NOT NULL DEFAULT 2.00,
  ADD COLUMN IF NOT EXISTS `repurchase_min_bv` INT(11) NOT NULL DEFAULT 0;
