<?php
$host = "localhost";
$dbname = "buoi2_php";
$username = "root";
$password = ""; // Cố tình nhập sai để test lỗi

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );

    // Bật chế độ báo lỗi bằng Exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Kết nối thành công → KHÔNG echo gì
} catch (PDOException $e) {
    // Hiển thị thông báo thân thiện
    die("Hệ thống đang bảo trì, vui lòng quay lại sau");
}
