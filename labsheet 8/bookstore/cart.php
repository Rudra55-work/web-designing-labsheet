<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item = [
        "title" => $_POST['title'],
        "price" => $_POST['price']
    ];
    $_SESSION['cart'][] = $item;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Your Cart</h2>

<?php
$total = 0;

foreach ($_SESSION['cart'] as $item) {
    echo "<p>{$item['title']} - ₹{$item['price']}</p>";
    $total += $item['price'];
}

echo "<h3>Total: ₹$total</h3>";
?>

</body>
</html>