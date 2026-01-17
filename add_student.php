<?php
// Xử lý khi submit form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1. Nhúng file kết nối DB
    require 'db_connect.php';

    // 2. Lấy dữ liệu từ POST
    $fullname  = $_POST['fullname'];
    $student_code   = $_POST['student_code'];
    $email  = $_POST['email'];

    try {
        // 3. Viết câu lệnh INSERT (Prepared Statement)
        $sql = "INSERT INTO students (fullname, student_code, email)
                VALUES (:fullname, :student_code, :email)";

        $stmt = $conn->prepare($sql);

        // 4. Thực thi
        $stmt->execute([
            ':fullname' => $fullname,
            ':student_code'  => $student_code,
            ':email' => $email
        ]);

        // 5. Thông báo thành công
        $success = "Thêm sinh viên thành công!";
    } catch (PDOException $e) {
        $error = $e ;
        // "Có lỗi xảy ra, vui lòng thử lại"
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sinh viên</title>
</head>
<body>

    <h2>Thêm sinh viên</h2>

    <?php
        if (isset($success)) {
            echo "<p style='color: green;'>$success</p>";
        }
        if (isset($error)) {
            echo "<p style='color: red;'>$error</p>";
        }
    ?>

    <form method="POST" action="">
        <label>Họ tên:</label><br>
        <input type="text" name="fullname" required><br><br>

        <label>Mã sinh viên:</label><br>
        <input type="text" name="student_code" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <button type="submit">Thêm mới</button>
    </form>

</body>
</html>
