-- =============================================
-- DATABASE: portofolio
-- Buat database ini dulu di phpMyAdmin
-- lalu import file ini
-- =============================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+07:00";

-- ---------------------------------------------
-- Table: projects
-- ---------------------------------------------
CREATE TABLE `projects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `category` enum('UI/UX','Web Dev','Data','Mobile','Research') NOT NULL,
  `tools_used` varchar(255) NOT NULL COMMENT 'comma separated, e.g. Laravel,MySQL,Figma',
  `image_path` varchar(255) DEFAULT NULL COMMENT 'path relatif dari public/images/projects/',
  `figma_link` varchar(500) DEFAULT NULL,
  `live_link` varchar(500) DEFAULT NULL,
  `github_link` varchar(500) DEFAULT NULL,
  `featured` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 = tampil di hero section',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------
-- Table: messages (contact form)
-- ---------------------------------------------
CREATE TABLE `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------
-- Sample Data: ganti sesuai project kamu
-- ---------------------------------------------
INSERT INTO `projects` (`title`, `description`, `category`, `tools_used`, `image_path`, `figma_link`, `live_link`, `github_link`, `featured`, `sort_order`) VALUES
('BookSphare - Book Donation Platform', 'Platform donasi buku berbasis web dengan sistem multi-role (donor, adopter, admin). Mengelola alur status donasi dari pengajuan hingga selesai dengan notifikasi real-time.', 'Web Dev', 'Laravel,MySQL,Bootstrap 5,JavaScript,phpMyAdmin', 'booksphare.png', NULL, NULL, NULL, 1, 1),
('BookSphare Mobile', 'Versi Android dari platform BookSphare dengan workflow multi-role dan manajemen status donasi yang lengkap.', 'Mobile', 'Android Studio,Java,MySQL', 'booksphare-mobile.png', NULL, NULL, NULL, 0, 2),
('Instagram Usage Behavior Research', 'Penelitian PLS-SEM tentang perilaku penggunaan Instagram mahasiswa UPN menggunakan SmartPLS 4 dan Jamovi. Menganalisis konstruk Perceived Overload, Privacy Concerns, Social Media Fatigue, dan Passive Usage Intention.', 'Research', 'SmartPLS,Jamovi,SPSS', NULL, NULL, NULL, NULL, 0, 3),
('BookSphare UI/UX Prototype', 'Desain prototype interaktif BookSphare menggunakan Figma dengan usability testing via Maze. Mencakup alur donor, adopter, dan admin.', 'UI/UX', 'Figma,Maze', 'booksphare-figma.png', 'https://figma.com', NULL, NULL, 0, 4);

COMMIT;
