<?php
$conn = mysqli_connect("localhost:3306", "root", "", "blogs_schema");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

echo "<h2>Tables in blogs_schema:</h2><pre>";
$res = mysqli_query($conn, "SHOW TABLES");
if ($res) { while($r = mysqli_fetch_array($res)) echo $r[0]."\n"; }
echo "</pre>";

// Fix services table if 'name' column exists instead of 'services_name'
$check = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM information_schema.COLUMNS WHERE TABLE_SCHEMA='blogs_schema' AND TABLE_NAME='services' AND COLUMN_NAME='name'");
$row = mysqli_fetch_assoc($check);
if ($row['cnt'] > 0) {
    $fix = mysqli_query($conn, "ALTER TABLE services CHANGE `name` `services_name` varchar(255) DEFAULT NULL");
    echo "<p style='color:orange'><b>Fixed: Renamed 'name' column to 'services_name' in services table</b></p>";
} else {
    echo "<p style='color:green'>Services column check: OK (services_name exists or table is new)</p>";
}

// Create site_logo if missing
$sitelogo = mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `site_logo` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `logo_type` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
echo $sitelogo ? "<p style='color:green'>site_logo table: OK</p>" : "<p style='color:red'>site_logo error: ".mysqli_error($conn)."</p>";

// Create services with correct columns
$srv = mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `services_name` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `images` text DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
echo $srv ? "<p style='color:green'>services table: OK</p>" : "<p style='color:red'>services error: ".mysqli_error($conn)."</p>";

// Show final tables
echo "<h2>Final tables:</h2><pre>";
$res2 = mysqli_query($conn, "SHOW TABLES");
if ($res2) { while($r = mysqli_fetch_array($res2)) echo $r[0]."\n"; }
echo "</pre>";

echo "<h2>Services columns:</h2><pre>";
$cols = mysqli_query($conn, "SHOW COLUMNS FROM services");
if ($cols) { while($c = mysqli_fetch_assoc($cols)) echo $c['Field']." (".$c['Type'].")\n"; }
echo "</pre>";
echo "<h2 style='color:green'>✅ All done! Close this file and test the site.</h2>";
echo "<a href='index.php'>Go to Homepage</a>";
?>
