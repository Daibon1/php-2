<?php
session_start();

// Xử lý khi submit form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1. Kết nối DB
    require 'db_connect.php';

    // 2. Lấy dữ liệu từ form
    $email = $_POST['email'];
    $password_input = $_POST['password'];

    try {
        // 3. Query tìm students theo email
        $sql = "SELECT * FROM students WHERE email = :email LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':email' => $email]);

        $students = $stmt->fetch(PDO::FETCH_ASSOC);

        // 4. Nếu tìm thấy students và mật khẩu đúng
        if ($students && password_verify($password_input, $students['password'])) {

            // Lưu session
            $_SESSION['students'] = $students['email'];

            // Chuyển hướng
            header("Location: dashboard.php");
            exit;
        } else {
            // Sai email hoặc mật khẩu
            $error = "Sai email hoặc mật khẩu";
        }
    } catch (PDOException $e) {
        $error = "Có lỗi xảy ra, vui lòng thử lại";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
</head>
<body>

<h2>Đăng nhập</h2>

<?php
    if (isset($error)) {
        echo "<p style='color:red'>$error</p>";
    }
?>

<form method="POST" action="">
    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Mật khẩu:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Đăng nhập</button>
</form>

</body>
</html>
