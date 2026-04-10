<?php
   session_start();
    if( isset($_SESSION["admin_id"])){
    $mysqli = require __DIR__ . "/database.php";

    $sql ="SELECT * FROM admin WHERE admin_id={$_SESSION['admin_id']}";

    $result = $mysqli->query($sql);

    $user = $result->fetch_assoc();
 }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="https://classless.de/classless.css">
</head>
<body>
   <h1>Home</h1>
   <?php if(isset($user)): ?>
      <p> hello <?= $user["name"] ?> </p>
      <P><a href="logout.php">logout</a>
    

    <?php endif; ?>
</body>
</html>