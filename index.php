
<?php

require('connect.php');

    header("Location: index.php");
    exit;
?>

<!DOCTYPE html>
<html>
<head>
    <title>book info </title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>book pages</h1>
    <form method="POST">
        <label>title:</label>
        <input type="text" name="title" placeholder="Enter title" required>

        <label>pages:</label>
        <input type="number" name="pages" placeholder="Enter pages" required>
        <button type="submit" name="save">Add books</button>

    </form>
    <br>
    <a href="index.php">Back to index.php</a>
</div>

</body>
</html>
