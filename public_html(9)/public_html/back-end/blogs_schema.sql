CREATE TABLE IF NOT EXISTS `blogs` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `blogs_title` varchar(255) NOT NULL,
    `slug` varchar(255) NOT NULL,
    `tags` varchar(255) DEFAULT NULL,
    `description` longtext DEFAULT NULL,
    `images` text DEFAULT NULL,
    `thumbnail` varchar(255) DEFAULT NULL,
    `status` tinyint(1) DEFAULT 1,
    `meta_title` varchar(255) DEFAULT NULL,
    `meta_description` text DEFAULT NULL,
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
    `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
