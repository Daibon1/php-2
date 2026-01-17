
<!-- require 'db_connect.php'; 

// Nếu chạy được tới đây → kết nối OK
// $sql = "SELECT * FROM students";
// $stmt = $conn->query($sql); -->
<?php
require 'db_connect.php';

try {
    $sql = "SELECT * FROM students";
    $stmt = $conn->query($sql);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "Lấy dữ liệu thành công";
} catch (PDOException $e) {
    echo "Dữ liệu chưa sẵn sàng";
}

