<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Form tìm kiếm GET</title>
</head>
<body>

    <form method="GET" action="">
        <label>Từ khóa:</label>
        <input type="text" name="keyword" 
               value="<?php echo isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>">
        <button type="submit">Tìm kiếm</button>
    </form>

    <?php
        if (isset($_GET['keyword']) && $_GET['keyword'] !== '') {
            echo "<p>Bạn đang tìm kiếm từ khóa: <strong>"
                 . htmlspecialchars($_GET['keyword']) .
                 "</strong></p>";
        }
    ?>

</body>
</html>
