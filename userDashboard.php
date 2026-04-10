<?php
   session_start();
    if (isset($_SESSION["user_id"])) {

    $mysqli = require __DIR__ . "/database.php";

    $sql = "SELECT * FROM user WHERE user_id={$_SESSION['user_id']}";
    $result = $mysqli->query($sql);
    $user = $result->fetch_assoc();
    $is_verified = $user["is_id_verified"];
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User DashBoard</title>
    <link rel="stylesheet" href="https://classless.de/classless.css">
</head>
<body>
   <?php if (isset($user) && $is_verified == 0): ?>

       <div id="popup" style="
       position:fixed;
       left:35%;
       top:30%;
       padding:20px;
       background:white;
       z-index:1000;
       border:2px solid black;
       
">
     <h3>Please verify your ID</h3>

    <button onclick="goVerify()">Verify</button>
    <button onclick="closePopup()">Cancel</button>

    </div>

    <script>
    function goVerify(){
    window.location.href = "verify-id.php";
  }

    function closePopup(){
     document.getElementById("popup").style.display = "none";
  }
   </script>


      
    
    

    <?php endif; ?>
    <p> hello <?= $user["name"] ?> </p>
      <P><a href="logout.php">logout</a>

</body>
</html>