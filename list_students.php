<?php
// 1. Kết nối DB
require 'db_connect.php';

try {
    // 2. Câu lệnh SELECT
    $sql = "SELECT * FROM students";
    $stmt = $conn->query($sql);

    // 3. Lấy dữ liệu dạng mảng
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Không thể lấy dữ liệu sinh viên");
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sinh viên</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        th {
            background: #f2f2f2;
        }
        a {
            margin-right: 8px;
            text-decoration: none;
            color: blue;
        }
    </style>
</head>
<body>

<h2>Danh sách sinh viên</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Họ tên</th>
            <th>Mã SV</th>
            <th>Email</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($students)): ?>
            <?php foreach ($students as $sv): ?>
                <tr>
                    <td><?= $sv['id'] ?></td>
                    <td><?= htmlspecialchars($sv['fullname']) ?></td>
                    <td><?= htmlspecialchars($sv['student_code']) ?></td>
                    <td><?= htmlspecialchars($sv['email']) ?></td>
                    <td>
                        <a href="#">Sửa</a>
                        <a href="#">Xóa</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">Chưa có sinh viên nào</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>
