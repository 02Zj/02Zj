<!DOCTYPE html>
<html>
<head>
    <title>PHP and HTML Form</title>
</head>
<body>

<form method="post" action="">
    Name: <input type="text" name="name">
    <input type="submit" value="Submit">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    echo "Hello, " . $name . "!";
}
?>
e
</body>
</html>