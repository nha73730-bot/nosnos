<?php
$host = "localhost";
$db = "academy_nassaime";
$user = "root";
$pass = "";

// الاتصال بقاعدة البيانات
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}
mysqli_set_charset($conn, "utf8mb4");
?>