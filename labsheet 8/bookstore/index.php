<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Online Book Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>📚 Online Book Store</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="books.php">Books</a>
        <a href="cart.php">Cart</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<section class="hero">
    <h2>Welcome to Our Book Store</h2>
    <p>Buy your favorite books online</p>
</section>

<section class="books">
    <h2>Featured Books</h2>

    <?php
    $result = $conn->query("SELECT * FROM books LIMIT 3");

    while ($row = $result->fetch_assoc()) {
        echo "<div class='card'>
                <h3>{$row['title']}</h3>
                <p>₹{$row['price']}</p>
                <a href='books.php'>View</a>
              </div>";
    }
    ?>
</section>

</body>
</html>