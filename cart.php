<?php
session_start();
// danh sách sp
$products = [
    1 => "Áo thun",
    2 => "Quần jean",
    3 => "Giày thể thao",
    4 => "Balo"
];


// 2. Khởi tạo giỏ hàng
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

//    3. Thêm vào giỏ hàng
if (isset($_GET['add'])) {
    $id = (int)$_GET['add'];

    // Chỉ thêm nếu ID hợp lệ
    if (array_key_exists($id, $products)) {
        $_SESSION['cart'][] = $id;
    }

    //CHUYỂN HƯỚNG VỀ cart.php (KHÔNG CÒN ?add=)
    header("Location: cart.php");
    exit;
}
//    4. Xóa giỏ hàng (reset)
if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng</title>
</head>
<body>

<h2>Danh sách sản phẩm</h2>
<ul>
    <?php foreach ($products as $id => $name): ?>
        <li>
            <?= $name ?>
            <a href="?add=<?= $id ?>">[Thêm vào giỏ]</a>
        </li>
    <?php endforeach; ?>
</ul>

<hr>

<h2>Giỏ hàng</h2>

<?php if (!empty($_SESSION['cart'])): ?>
    <ul>
        <?php foreach ($_SESSION['cart'] as $id): ?>
            <li>
                ID sản phẩm: <?= $id ?> -
                <?= $products[$id] ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <a href="?clear=1">Xóa giỏ hàng</a>
<?php else: ?>
    <p>Giỏ hàng trống</p>
<?php endif; ?>

</body>
</html>
