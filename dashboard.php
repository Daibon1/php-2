<?php
// 1. BẮT BUỘC ở dòng 1
session_start();

// 2. Kiểm tra đăng nhập
if (!isset($_SESSION['students'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>

<h2>Xin chào, <?= htmlspecialchars($_SESSION['students']) ?></h2>

<form action="logout.php" method="POST">
    <button type="submit">Đăng xuất</button>
</form>

</body>
</html>
