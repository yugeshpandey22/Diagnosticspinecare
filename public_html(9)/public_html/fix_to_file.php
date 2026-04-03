<?php
$conn = mysqli_connect("localhost:3306", "root", "", "blogs_schema");
if (!$conn) { file_put_contents("fix_result.txt", "Connection failed: " . mysqli_connect_error()); exit; }

$out = "Diagnostic Log:\n";

// Check categories
$res = mysqli_query($conn, "SHOW TABLES");
$tables = [];
while($r = mysqli_fetch_array($res)) $tables[] = $r[0];
$out .= "Tables: " . implode(", ", $tables) . "\n";

// Fix services
$check = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM information_schema.COLUMNS WHERE TABLE_SCHEMA='blogs_schema' AND TABLE_NAME='services' AND COLUMN_NAME='name'");
$row = mysqli_fetch_assoc($check);
if ($row['cnt'] > 0) {
    mysqli_query($conn, "ALTER TABLE services CHANGE `name` `services_name` varchar(255) DEFAULT NULL");
    $out .= "FIXED: Renamed 'name' to 'services_name' in services table.\n";
} else {
    $out .= "Services column 'services_name' already correct or table missing.\n";
}

// Ensure site_logo exists
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `site_logo` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `logo_type` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$out .= "Ensured site_logo table exists.\n";

file_put_contents("fix_result.txt", $out);
echo "Done";
?>
