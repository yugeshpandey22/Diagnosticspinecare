<?php
$conn = mysqli_connect("localhost:3306", "root", "", "blogs_schema");
if (!$conn) { die("Conn failed"); }

// Categories
mysqli_query($conn, "INSERT IGNORE INTO categories (id, name, status) VALUES (1, 'Spine Care', 1), (2, 'Joint Pain', 1)");

// Dummy Services
mysqli_query($conn, "INSERT IGNORE INTO services (services_name, category_id, status) VALUES 
('Interventional Spine Management', 1, 1), 
('Physical Therapy', 1, 1), 
('Joint Injection', 2, 1), 
('Back Pain Treatment', 1, 1), 
('Nerve Block', 2, 1)");

echo "Dummy data inserted!";
?>
