<?php
// Xử lý khi submit form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1. Kết nối DB
    require 'db_connect.php';

    // 2. Lấy dữ liệu từ form
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 3. Mã hóa mật khẩu
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    try {
        // 4. Lưu vào database (PDO + Prepared Statement)
        $sql = "INSERT INTO students (email, password)
                VALUES (:email, :password)";
        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ':email' => $email,
            ':password' => $hashedPassword
        ]);

        $success = "Đăng ký tài khoản thành công!";
    } catch (PDOException $e) {
        $error = "Có lỗi xảy ra, vui lòng thử lại";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký tài khoản</title>
</head>
<body>

<h2>Đăng ký</h2>

<?php
    if (isset($success)) {
        echo "<p style='color:green'>$success</p>";
    }
    if (isset($error)) {
        echo "<p style='color:red'>$error</p>";
    }
?>

<form method="POST" action="">
    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Mật khẩu:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Đăng ký</button>
</form>

</body>
</html>
