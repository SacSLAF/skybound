/*
 Navicat Premium Data Transfer

 Source Server         : localhost
 Source Server Type    : MySQL
 Source Server Version : 80041
 Source Host           : localhost:3306
 Source Schema         : skybound_db

 Target Server Type    : MySQL
 Target Server Version : 80041
 File Encoding         : 65001

 Date: 20/12/2025 14:51:16
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for admin_logs
-- ----------------------------
DROP TABLE IF EXISTS `admin_logs`;
CREATE TABLE `admin_logs`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `admin_id` int UNSIGNED NULL DEFAULT NULL,
  `action` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `created_at` timestamp(0) NULL DEFAULT CURRENT_TIMESTAMP(0),
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_admin_id`(`admin_id`) USING BTREE,
  INDEX `idx_action`(`action`) USING BTREE,
  INDEX `idx_created_at`(`created_at`) USING BTREE,
  INDEX `idx_ip_address`(`ip_address`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of admin_logs
-- ----------------------------
INSERT INTO `admin_logs` VALUES (1, NULL, 'failed_login', 'Failed login attempt for username: cade_admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-20 09:57:11');
INSERT INTO `admin_logs` VALUES (2, NULL, 'failed_login', 'Failed login attempt for username: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-20 09:57:19');
INSERT INTO `admin_logs` VALUES (3, 1, 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-20 10:07:33');
INSERT INTO `admin_logs` VALUES (4, 1, 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-20 10:09:53');
INSERT INTO `admin_logs` VALUES (5, 2, 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-20 10:15:40');
INSERT INTO `admin_logs` VALUES (6, 1, 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-20 11:09:37');
INSERT INTO `admin_logs` VALUES (7, 1, 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-20 14:23:59');
INSERT INTO `admin_logs` VALUES (8, 1, 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-20 14:31:21');
INSERT INTO `admin_logs` VALUES (9, 1, 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-20 14:31:38');

-- ----------------------------
-- Table structure for admins
-- ----------------------------
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `camp_id` int NULL DEFAULT NULL,
  `role` enum('superadmin','camp_admin') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT 'camp_admin',
  `is_active` tinyint(1) NULL DEFAULT 1,
  `last_login` timestamp(0) NULL DEFAULT NULL,
  `created_at` timestamp(0) NULL DEFAULT CURRENT_TIMESTAMP(0),
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `username`(`username`) USING BTREE,
  INDEX `camp_id`(`camp_id`) USING BTREE,
  CONSTRAINT `admins_ibfk_1` FOREIGN KEY (`camp_id`) REFERENCES `camps` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of admins
-- ----------------------------
INSERT INTO `admins` VALUES (1, 'admin', '$2y$10$apD0LeZdb1vb6Jn4kvbU/.MrovveZ57GoelBFbXuK/YLCbI2IbnBW', NULL, NULL, 'superadmin', 1, '2025-12-20 14:31:38', '2025-12-19 16:44:21');
INSERT INTO `admins` VALUES (2, 'AMP-skybound-admin', '$2y$10$uA4LXa1h7H/qrbTHxSrdpeS97dzhtTo4coVimy7iPI.eFnrLvguKa', 'adminampskybound@gmail.com', 7, 'camp_admin', 1, '2025-12-20 10:15:40', '2025-12-20 10:10:39');

-- ----------------------------
-- Table structure for camps
-- ----------------------------
DROP TABLE IF EXISTS `camps`;
CREATE TABLE `camps`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `location` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `coordinator_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `coordinator_phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `created_at` timestamp(0) NULL DEFAULT CURRENT_TIMESTAMP(0),
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `code`(`code`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 24 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of camps
-- ----------------------------
INSERT INTO `camps` VALUES (1, 'SLAF China Bay (Sri Lanka Air Force Academy China Bay)', 'CBY', 'China Bay', NULL, NULL, NULL, '2025-12-19 16:56:26');
INSERT INTO `camps` VALUES (2, 'SLAF Anuradhapura (Sri Lanka Air Force Base Anuradhapura)', 'AHP', 'Anuradhapura', NULL, NULL, NULL, '2025-12-19 16:56:26');
INSERT INTO `camps` VALUES (3, 'SLAF Hingurakgoda (Sri Lanka Air Force Base Hingurakgoda)', 'HIN', 'Hingurakgoda', NULL, NULL, NULL, '2025-12-19 16:56:26');
INSERT INTO `camps` VALUES (4, 'SLAF Katunayake (Sri Lanka Air Force Base Katunayake)', 'KAT', 'Katunayake', NULL, NULL, NULL, '2025-12-19 16:56:26');
INSERT INTO `camps` VALUES (5, 'SLAF Ratmalana (Sri Lanka Air Force Base Ratmalana)', 'RMA', 'Ratmalana', NULL, NULL, NULL, '2025-12-19 16:56:26');
INSERT INTO `camps` VALUES (6, 'SLAF Vavuniya (Sri Lanka Air Force Base Vavuniya)', 'VNA', 'Vavuniya', NULL, NULL, NULL, '2025-12-19 16:56:26');
INSERT INTO `camps` VALUES (7, 'SLAF Ampara (Sri Lanka Air Force Ampara)', 'AMP', 'Ampara', NULL, NULL, NULL, '2025-12-19 16:56:26');
INSERT INTO `camps` VALUES (8, 'SLAF Batticaloa (Sri Lanka Air Force Batticaloa)', 'BCL', 'Batticaloa', NULL, NULL, NULL, '2025-12-19 16:56:26');
INSERT INTO `camps` VALUES (9, 'SLAF Colombo (Sri Lanka Air Force Colombo)', 'SJP', 'Colombo - Air Force Headquarters', NULL, NULL, NULL, '2025-12-19 16:56:26');
INSERT INTO `camps` VALUES (10, 'SLAF Diyatalawa (Sri Lanka Air Force Diyatalawa)', 'DLA', 'Diyatalawa - Ground combat training center', NULL, NULL, NULL, '2025-12-19 16:56:26');
INSERT INTO `camps` VALUES (11, 'SLAF Ekala (Sri Lanka Air Force Trade Training School Ekala)', 'EKA', 'Ekala - Trade Training School', NULL, NULL, NULL, '2025-12-19 16:56:26');
INSERT INTO `camps` VALUES (12, 'SLAF Iranamadu (Sri Lanka Air Force Station Iranamadu)', 'IRN', 'Iranamadu', NULL, NULL, NULL, '2025-12-19 16:56:26');
INSERT INTO `camps` VALUES (13, 'SLAF Katukurunda (Sri Lanka Air Force Katukurunda)', 'KTK', 'Katukurunda', NULL, NULL, NULL, '2025-12-19 16:56:26');
INSERT INTO `camps` VALUES (14, 'SLAF Koggala (Sri Lanka Air Force Koggala)', 'KGL', 'Koggala', NULL, NULL, NULL, '2025-12-19 16:56:26');
INSERT INTO `camps` VALUES (15, 'SLAF Mullaittivu (Sri Lanka Air Force Station Mullaittivu)', 'MTV', 'Mullaittivu', NULL, NULL, NULL, '2025-12-19 16:56:26');
INSERT INTO `camps` VALUES (16, 'SLAF Palaly (Sri Lanka Air Force Palaly)', 'PLY', 'Palaly', NULL, NULL, NULL, '2025-12-19 16:56:26');
INSERT INTO `camps` VALUES (17, 'SLAF Palavi (Sri Lanka Air Force Palavi)', 'PLV', 'Palavi', NULL, NULL, NULL, '2025-12-19 16:56:26');
INSERT INTO `camps` VALUES (18, 'SLAF Sigiriya (Sri Lanka Air Force Sigiriya)', 'SGR', 'Sigiriya', NULL, NULL, NULL, '2025-12-19 16:56:26');
INSERT INTO `camps` VALUES (19, 'SLAF Wirawila (Sri Lanka Air Force Wirawila)', 'WLA', 'Wirawila', NULL, NULL, NULL, '2025-12-19 16:56:26');
INSERT INTO `camps` VALUES (20, 'SLAF Mirigama (Sri Lanka Air Force Mirigama)', 'MGR', 'Mirigama - Radar station of the National Air Defence System', NULL, NULL, NULL, '2025-12-19 16:56:26');
INSERT INTO `camps` VALUES (21, 'SLAF Pidurutalagala (Sri Lanka Air Force Pidurutalagala)', 'PGL', 'Pidurutalagala - Radar station of the National Air Defence System', NULL, NULL, NULL, '2025-12-19 16:56:26');
INSERT INTO `camps` VALUES (22, 'SLAF BIA (Sri Lanka Air Force Bandaranayake International Airport)', 'BIA', 'Bandaranayake International Airport', NULL, NULL, NULL, '2025-12-19 16:56:26');
INSERT INTO `camps` VALUES (23, 'SLAF Morawewa (Sri Lanka Air Force Morawewa)', 'MOW', 'Morawewa', NULL, NULL, NULL, '2025-12-19 16:56:26');

-- ----------------------------
-- Table structure for schools
-- ----------------------------
DROP TABLE IF EXISTS `schools`;
CREATE TABLE `schools`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `camp_id` int NULL DEFAULT NULL,
  `name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL,
  `principal_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `principal_phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `student_count` int NULL DEFAULT 0,
  `created_at` timestamp(0) NULL DEFAULT CURRENT_TIMESTAMP(0),
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `code`(`code`) USING BTREE,
  INDEX `camp_id`(`camp_id`) USING BTREE,
  CONSTRAINT `schools_ibfk_1` FOREIGN KEY (`camp_id`) REFERENCES `camps` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of schools
-- ----------------------------
INSERT INTO `schools` VALUES (1, 1, 'Sangamiththa Balika Vidyalaya', 'SCH001', 'No 02, Darly Rd, Galle', 'Mr. Nayana Kalugampala', '+94711895669', 'nayana@yahoo.com', 3, '2025-12-19 17:17:29');
INSERT INTO `schools` VALUES (2, 20, 'Sangabodhi College', 'SCHMGR001', 'No 2, Main Rd, Mirigama', 'Mr. Kalpana Gimsara', '947 118 9568', 'sangabo@yahoo.com', 0, '2025-12-20 08:36:34');
INSERT INTO `schools` VALUES (3, 7, 'Inginiyagala Maha Vidyalaya', 'SCHAMP001', 'Hospital Rd, Inginiyagala, Ampara', 'Mrs. Damayanthi Perera', '947 115 8966', 'inginiyagalasc@gmail.com', 0, '2025-12-20 08:43:20');

-- ----------------------------
-- Table structure for students
-- ----------------------------
DROP TABLE IF EXISTS `students`;
CREATE TABLE `students`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `school_id` int NULL DEFAULT NULL,
  `camp_id` int NULL DEFAULT NULL,
  `full_name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `age` int NULL DEFAULT NULL,
  `gender` enum('Male','Female','Other') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `grade` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `parent_name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `parent_phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `parent_email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `medical_info` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL,
  `emergency_contact` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `attendance_date` date NULL DEFAULT NULL,
  `is_active` tinyint(1) NULL DEFAULT 1,
  `submission_ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `submission_token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `created_at` timestamp(0) NULL DEFAULT CURRENT_TIMESTAMP(0),
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `submission_token`(`submission_token`) USING BTREE,
  INDEX `idx_school`(`school_id`) USING BTREE,
  INDEX `idx_camp`(`camp_id`) USING BTREE,
  CONSTRAINT `students_ibfk_1` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `students_ibfk_2` FOREIGN KEY (`camp_id`) REFERENCES `camps` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of students
-- ----------------------------
INSERT INTO `students` VALUES (1, 1, 1, 'Timon David', 13, 'Male', 'Fugit in ipsa elit', 'Tatum Kent', '0757219475', 'zizyci@mailinator.com', 'Architecto saepe cor', '0738588771', '2025-12-19', 1, '::1', 'e9d019b180', '2025-12-19 17:37:07');

-- ----------------------------
-- Table structure for system_settings
-- ----------------------------
DROP TABLE IF EXISTS `system_settings`;
CREATE TABLE `system_settings`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `setting_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT 'string',
  `setting_group` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT 'general',
  `is_encrypted` tinyint(1) NULL DEFAULT 0,
  `display_order` int NULL DEFAULT 0,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `created_at` timestamp(0) NULL DEFAULT CURRENT_TIMESTAMP(0),
  `updated_at` timestamp(0) NULL DEFAULT CURRENT_TIMESTAMP(0) ON UPDATE CURRENT_TIMESTAMP(0),
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `setting_key`(`setting_key`) USING BTREE,
  INDEX `idx_setting_group`(`setting_group`) USING BTREE,
  INDEX `idx_setting_key`(`setting_key`) USING BTREE,
  INDEX `idx_display_order`(`display_order`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 23 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of system_settings
-- ----------------------------
INSERT INTO `system_settings` VALUES (1, 'site_name', 'Sky Bound Project', 'string', 'general', 0, 0, 'Site name', '2025-12-20 14:16:36', '2025-12-20 14:50:03');
INSERT INTO `system_settings` VALUES (2, 'site_title', 'Sri Lanka Air Force Educational Initiative', 'string', 'general', 0, 0, 'Site title', '2025-12-20 14:16:36', '2025-12-20 14:50:03');
INSERT INTO `system_settings` VALUES (3, 'timezone', 'Asia/Colombo', 'string', 'general', 0, 0, 'Timezone', '2025-12-20 14:16:36', '2025-12-20 14:50:03');
INSERT INTO `system_settings` VALUES (4, 'date_format', 'Y-m-d', 'string', 'general', 0, 0, 'Date format', '2025-12-20 14:16:36', '2025-12-20 14:50:03');
INSERT INTO `system_settings` VALUES (5, 'records_per_page', '25', 'int', 'general', 0, 0, 'Records per page', '2025-12-20 14:16:36', '2025-12-20 14:50:03');
INSERT INTO `system_settings` VALUES (6, 'enable_registration', '1', 'bool', 'general', 0, 0, 'Enable registration', '2025-12-20 14:16:36', '2025-12-20 14:50:03');
INSERT INTO `system_settings` VALUES (7, 'smtp_host', '', 'string', 'email', 0, 0, 'Smtp host', '2025-12-20 14:16:36', '2025-12-20 14:16:36');
INSERT INTO `system_settings` VALUES (8, 'smtp_port', '587', 'int', 'email', 0, 0, 'Smtp port', '2025-12-20 14:16:36', '2025-12-20 14:16:36');
INSERT INTO `system_settings` VALUES (9, 'smtp_username', 'J16F3FgbNXwu/CmtE2FZAg==', 'string', 'email', 1, 0, 'Smtp username', '2025-12-20 14:16:36', '2025-12-20 14:16:36');
INSERT INTO `system_settings` VALUES (10, 'smtp_password', 'J16F3FgbNXwu/CmtE2FZAg==', 'string', 'email', 1, 0, 'Smtp password', '2025-12-20 14:16:36', '2025-12-20 14:16:36');
INSERT INTO `system_settings` VALUES (11, 'smtp_encryption', 'tls', 'string', 'email', 0, 0, 'Smtp encryption', '2025-12-20 14:16:36', '2025-12-20 14:16:36');
INSERT INTO `system_settings` VALUES (12, 'admin_email', 'admin@skybound.lk', 'string', 'email', 0, 0, 'Admin email', '2025-12-20 14:16:36', '2025-12-20 14:16:36');
INSERT INTO `system_settings` VALUES (13, 'notification_email', 'notifications@skybound.lk', 'string', 'email', 0, 0, 'Notification email', '2025-12-20 14:16:36', '2025-12-20 14:16:36');
INSERT INTO `system_settings` VALUES (14, 'session_timeout', '30', 'int', 'security', 0, 0, 'Session timeout', '2025-12-20 14:16:36', '2025-12-20 14:16:36');
INSERT INTO `system_settings` VALUES (15, 'login_attempts', '5', 'int', 'security', 0, 0, 'Login attempts', '2025-12-20 14:16:36', '2025-12-20 14:16:36');
INSERT INTO `system_settings` VALUES (16, 'password_expiry', '90', 'int', 'security', 0, 0, 'Password expiry', '2025-12-20 14:16:36', '2025-12-20 14:16:36');
INSERT INTO `system_settings` VALUES (17, 'two_factor_auth', '0', 'bool', 'security', 0, 0, 'Two factor auth', '2025-12-20 14:16:36', '2025-12-20 14:16:36');
INSERT INTO `system_settings` VALUES (18, 'ip_whitelist', '', 'text', 'security', 0, 0, 'Ip whitelist', '2025-12-20 14:16:36', '2025-12-20 14:16:36');
INSERT INTO `system_settings` VALUES (19, 'auto_backup', '1', 'bool', 'backup', 0, 0, 'Auto backup', '2025-12-20 14:16:36', '2025-12-20 14:16:36');
INSERT INTO `system_settings` VALUES (20, 'backup_frequency', 'daily', 'string', 'backup', 0, 0, 'Backup frequency', '2025-12-20 14:16:36', '2025-12-20 14:16:36');
INSERT INTO `system_settings` VALUES (21, 'keep_backups', '30', 'int', 'backup', 0, 0, 'Keep backups', '2025-12-20 14:16:36', '2025-12-20 14:16:36');
INSERT INTO `system_settings` VALUES (22, 'backup_location', '../backups/', 'string', 'backup', 0, 0, 'Backup location', '2025-12-20 14:16:36', '2025-12-20 14:16:36');

SET FOREIGN_KEY_CHECKS = 1;
