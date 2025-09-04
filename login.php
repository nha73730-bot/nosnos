<?php
include "db.php";

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if($username && $password) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND password=? AND status='مفعل'");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows > 0) {
        session_start();
        $_SESSION['username'] = $username;
        echo "نجح تسجيل الدخول";
    } else {
        echo "بيانات الدخول خاطئة أو الحساب محظور";
    }
    $stmt->close();
} else {
    echo "يرجى إدخال اسم المستخدم وكلمة المرور";
}
?>