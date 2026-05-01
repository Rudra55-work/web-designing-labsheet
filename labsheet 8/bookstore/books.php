<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Books</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>All Books</h2>

<div class="books">
<?php
$result = $conn->query("SELECT * FROM books");

while ($row = $result->fetch_assoc()) {
    echo "<div class='card'>
            <h3>{$row['title']}</h3>
            <p>Author: {$row['author']}</p>
            <p>₹{$row['price']}</p>
            <form method='POST' action='cart.php'>
                <input type='hidden' name='title' value='{$row['title']}'>
                <input type='hidden' name='price' value='{$row['price']}'>
                <button type='submit'>Add to Cart</button>
            </form>
          </div>";
}
?>
</div>

</body>
</html>