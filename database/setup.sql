-- =====================================================
-- ระบบจัดการข้อมูลนักศึกษา มหาวิทยาลัยราชภัฎสวนสุนันทา
-- SSRU Student Management System
-- =====================================================

CREATE DATABASE IF NOT EXISTS `ssru_students`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `ssru_students`;

-- =====================================================
-- Table: admins
-- =====================================================
CREATE TABLE IF NOT EXISTS `admins` (
  `id`         INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `username`   VARCHAR(50)     NOT NULL UNIQUE,
  `password`   VARCHAR(255)    NOT NULL,
  `fullname`   VARCHAR(150)    NOT NULL,
  `email`      VARCHAR(150)    DEFAULT NULL,
  `role`       ENUM('superadmin','admin') DEFAULT 'admin',
  `last_login` TIMESTAMP       NULL DEFAULT NULL,
  `created_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Table: faculties (คณะ)
-- =====================================================
CREATE TABLE IF NOT EXISTS `faculties` (
  `id`      INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code`    VARCHAR(10)  NOT NULL,
  `name_th` VARCHAR(200) NOT NULL,
  `name_en` VARCHAR(200) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Table: departments (สาขาวิชา)
-- =====================================================
CREATE TABLE IF NOT EXISTS `departments` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `faculty_id` INT UNSIGNED NOT NULL,
  `code`       VARCHAR(10)  DEFAULT NULL,
  `name_th`    VARCHAR(200) NOT NULL,
  `name_en`    VARCHAR(200) DEFAULT NULL,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_dept_faculty` (`faculty_id`),
  CONSTRAINT `fk_dept_faculty`
    FOREIGN KEY (`faculty_id`) REFERENCES `faculties` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Table: students (นักศึกษา)
-- =====================================================
CREATE TABLE IF NOT EXISTS `students` (
  `id`             INT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `student_id`     VARCHAR(20)    NOT NULL UNIQUE COMMENT 'รหัสนักศึกษา',
  `prefix`         ENUM('นาย','นาง','นางสาว') NOT NULL DEFAULT 'นาย',
  `firstname`      VARCHAR(100)   NOT NULL COMMENT 'ชื่อ (ภาษาไทย)',
  `lastname`       VARCHAR(100)   NOT NULL COMMENT 'นามสกุล (ภาษาไทย)',
  `firstname_en`   VARCHAR(100)   DEFAULT NULL COMMENT 'ชื่อ (ภาษาอังกฤษ)',
  `lastname_en`    VARCHAR(100)   DEFAULT NULL COMMENT 'นามสกุล (ภาษาอังกฤษ)',
  `faculty_id`     INT UNSIGNED   DEFAULT NULL COMMENT 'คณะ',
  `department_id`  INT UNSIGNED   DEFAULT NULL COMMENT 'สาขาวิชา',
  `year_of_study`  TINYINT UNSIGNED NOT NULL DEFAULT 1 COMMENT 'ชั้นปี',
  `admission_year` YEAR           DEFAULT NULL COMMENT 'ปีการศึกษาที่เข้า',
  `gender`         ENUM('male','female','other') NOT NULL DEFAULT 'male',
  `birthdate`      DATE           DEFAULT NULL,
  `national_id`    VARCHAR(13)    DEFAULT NULL COMMENT 'เลขบัตรประชาชน',
  `email`          VARCHAR(150)   DEFAULT NULL,
  `phone`          VARCHAR(20)    DEFAULT NULL,
  `address`        TEXT           DEFAULT NULL,
  `gpa`            DECIMAL(3,2)   NOT NULL DEFAULT 0.00 COMMENT 'เกรดเฉลี่ย',
  `status`         ENUM('active','inactive','graduated','suspended') NOT NULL DEFAULT 'active',
  `photo`          VARCHAR(255)   DEFAULT NULL,
  `note`           TEXT           DEFAULT NULL COMMENT 'หมายเหตุ',
  `created_at`     TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`     TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_student_faculty` (`faculty_id`),
  KEY `fk_student_dept`    (`department_id`),
  KEY `idx_student_status` (`status`),
  CONSTRAINT `fk_student_faculty`
    FOREIGN KEY (`faculty_id`) REFERENCES `faculties` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_student_dept`
    FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Seed: faculties
-- =====================================================
INSERT IGNORE INTO `faculties` (`code`, `name_th`, `name_en`) VALUES
('EDU',  'คณะครุศาสตร์', 'Faculty of Education'),
('HUM',  'คณะมนุษยศาสตร์และสังคมศาสตร์', 'Faculty of Humanities and Social Sciences'),
('SCI',  'คณะวิทยาศาสตร์และเทคโนโลยี', 'Faculty of Science and Technology'),
('MGT',  'คณะวิทยาการจัดการ', 'Faculty of Management Sciences'),
('IND',  'คณะเทคโนโลยีอุตสาหกรรม', 'Faculty of Industrial Technology'),
('FINE', 'คณะศิลปกรรมศาสตร์', 'Faculty of Fine Arts'),
('PH',   'คณะสาธารณสุขศาสตร์', 'Faculty of Public Health'),
('LOG',  'วิทยาลัยโลจิสติกส์และซัพพลายเชน', 'College of Logistics and Supply Chain'),
('INN',  'วิทยาลัยนวัตกรรมและการจัดการ', 'College of Innovation and Management'),
('LAW',  'คณะนิติศาสตร์', 'Faculty of Law');

-- =====================================================
-- Seed: departments
-- =====================================================
INSERT IGNORE INTO `departments` (`faculty_id`, `code`, `name_th`, `name_en`) VALUES
-- คณะครุศาสตร์
(1, 'EDU01', 'การศึกษาปฐมวัย', 'Early Childhood Education'),
(1, 'EDU02', 'คณิตศาสตร์', 'Mathematics'),
(1, 'EDU03', 'ภาษาไทย', 'Thai Language'),
(1, 'EDU04', 'ภาษาอังกฤษ', 'English'),
(1, 'EDU05', 'วิทยาศาสตร์', 'Science'),
-- คณะมนุษยศาสตร์และสังคมศาสตร์
(2, 'HUM01', 'ภาษาไทย', 'Thai Language'),
(2, 'HUM02', 'ภาษาอังกฤษ', 'English'),
(2, 'HUM03', 'ภาษาจีน', 'Chinese'),
(2, 'HUM04', 'สารสนเทศศาสตร์', 'Information Science'),
(2, 'HUM05', 'การพัฒนาชุมชน', 'Community Development'),
-- คณะวิทยาศาสตร์และเทคโนโลยี
(3, 'SCI01', 'คอมพิวเตอร์', 'Computer Science'),
(3, 'SCI02', 'เทคโนโลยีสารสนเทศ', 'Information Technology'),
(3, 'SCI03', 'วิทยาศาสตร์สิ่งแวดล้อม', 'Environmental Science'),
(3, 'SCI04', 'คณิตศาสตร์และสถิติ', 'Mathematics and Statistics'),
-- คณะวิทยาการจัดการ
(4, 'MGT01', 'การบัญชี', 'Accounting'),
(4, 'MGT02', 'การตลาด', 'Marketing'),
(4, 'MGT03', 'การจัดการ', 'Management'),
(4, 'MGT04', 'การเงิน', 'Finance'),
(4, 'MGT05', 'การจัดการทรัพยากรมนุษย์', 'Human Resource Management'),
-- คณะเทคโนโลยีอุตสาหกรรม
(5, 'IND01', 'วิศวกรรมไฟฟ้า', 'Electrical Engineering'),
(5, 'IND02', 'วิศวกรรมอุตสาหการ', 'Industrial Engineering'),
(5, 'IND03', 'เทคโนโลยีอาหาร', 'Food Technology'),
-- คณะศิลปกรรมศาสตร์
(6, 'FINE01', 'ทัศนศิลป์', 'Visual Arts'),
(6, 'FINE02', 'ดนตรี', 'Music'),
(6, 'FINE03', 'นาฏศิลป์', 'Performing Arts'),
-- คณะสาธารณสุขศาสตร์
(7, 'PH01', 'สาธารณสุขชุมชน', 'Community Public Health'),
(7, 'PH02', 'อาชีวอนามัยและความปลอดภัย', 'Occupational Health and Safety'),
-- วิทยาลัยโลจิสติกส์
(8, 'LOG01', 'การจัดการโลจิสติกส์', 'Logistics Management'),
(8, 'LOG02', 'การจัดการซัพพลายเชน', 'Supply Chain Management'),
-- วิทยาลัยนวัตกรรม
(9, 'INN01', 'นวัตกรรมธุรกิจ', 'Business Innovation'),
(9, 'INN02', 'การจัดการนวัตกรรม', 'Innovation Management'),
-- คณะนิติศาสตร์
(10, 'LAW01', 'นิติศาสตร์', 'Law');

-- =====================================================
-- Seed: default admin  (password = admin1234)
-- =====================================================
INSERT IGNORE INTO `admins` (`username`, `password`, `fullname`, `email`, `role`) VALUES
('admin', '$2y$10$lyXuVPk3qX1Y4KtrYT3a0e33q4/.SKSpuy6qxT/en.VVVBnv9z7qS', 'ผู้ดูแลระบบ', 'admin@ssru.ac.th', 'superadmin');
