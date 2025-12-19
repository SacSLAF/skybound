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

 Date: 19/12/2025 17:55:31
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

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
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of admins
-- ----------------------------
INSERT INTO `admins` VALUES (1, 'admin', '$2y$10$apD0LeZdb1vb6Jn4kvbU/.MrovveZ57GoelBFbXuK/YLCbI2IbnBW', NULL, NULL, 'superadmin', 1, '2025-12-19 17:53:18', '2025-12-19 16:44:21');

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
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = Dynamic;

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
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of schools
-- ----------------------------
INSERT INTO `schools` VALUES (1, 1, 'Sangamiththa Balika Vidyalaya', 'SCH001', 'No 02, Darly Rd, Galle', 'Mr. Nayana Kalugampala', '+94711895669', 'nayana@yahoo.com', 3, '2025-12-19 17:17:29');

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
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of students
-- ----------------------------
INSERT INTO `students` VALUES (1, 1, 1, 'Timon David', 13, 'Male', 'Fugit in ipsa elit', 'Tatum Kent', '0757219475', 'zizyci@mailinator.com', 'Architecto saepe cor', '0738588771', '2025-12-19', 1, '::1', 'e9d019b180', '2025-12-19 17:37:07');

SET FOREIGN_KEY_CHECKS = 1;
