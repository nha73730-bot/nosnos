<?php
include "db.php";

if(isset($_FILES['lesson_file']) && isset($_POST['name'])) {
    $file = $_FILES['lesson_file'];
    $name = $_POST['name'];
    $target = "uploads/" . basename($file['name']);
    if(move_uploaded_file($file['tmp_name'], $target)) {
        $stmt = $conn->prepare("INSERT INTO lessons (name, file_url) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $target);
        $stmt->execute();
        $stmt->close();
        echo "تم رفع الدرس";
    } else {
        echo "فشل رفع الملف";
    }
} else {
    echo "بيانات ناقصة";
}
?>