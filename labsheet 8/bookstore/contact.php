<?php
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    if ($name && $email && $message) {
        $msg = "Message Sent Successfully!";
    } else {
        $msg = "All fields required!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Contact Us</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Name">
    <input type="email" name="email" placeholder="Email">
    <textarea name="message"></textarea>
    <button type="submit">Send</button>
</form>

<p><?php echo $msg; ?></p>

</body>
</html>