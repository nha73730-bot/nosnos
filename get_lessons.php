<?php
include "db.php";
$res = $conn->query("SELECT id, name, file_url FROM lessons ORDER BY uploaded_at DESC");
$lessons = [];
while($row = $res->fetch_assoc()) {
    $lessons[] = $row;
}
header("Content-Type: application/json; charset=utf-8");
echo json_encode($lessons);
?>