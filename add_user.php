<?php
include "db.php";

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$status = "مفعل";

if($username && $password) {
    // ملاحظة: في مشروع حقيقي استخدم تشفير كلمة المرور
    $stmt = $conn->prepare("INSERT INTO users (username, password, status) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $password, $status);
    if($stmt->execute()) {
        echo "تم إنشاء المستخدم بنجاح";
    } else {
        echo "خطأ: " . $stmt->error;
    }
    $stmt->close();
} else {
    echo "يرجى إدخال اسم مستخدم وكلمة مرور";
}
?>