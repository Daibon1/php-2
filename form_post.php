<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Form đăng ký POST</title>
</head>
<body>

    <form method="POST" action="">
        <label>Tài Khoản:</label>
        <input type="text" name="name" required>
        <br><br>

        <label>Mật khẩu:</label>
        <input type="password" name="password" required>
        <br><br>

        <button type="submit">Đăng ký</button>
    </form>

    <?php
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $name = $_POST['name'];
            echo "<p>Đã nhận thông tin của <strong>"
                 . htmlspecialchars($name) .
                 "</strong></p>";
        }
    ?>

</body>
</html>
