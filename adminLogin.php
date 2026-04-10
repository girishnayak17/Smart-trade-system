<?php
 $is_invalid = false;


 if($_SERVER["REQUEST_METHOD"] === "POST"){
    $mysqli = require __DIR__ . "/database.php";
    
    $sql = sprintf("SELECT * FROM admin where name = '%s' ",
                        $mysqli->real_escape_string($_POST['name']));

    $result = $mysqli->query($sql);

    $user = $result->fetch_assoc();


    // Verify password
    if($user){
        if($_POST['password'] === $user['password']){
           session_start();
           $_SESSION["admin_id"] = $user["admin_id"];
           header("Location: adminDashboard.php");  //change this to admin dash board
           exit;
        }

       
    }

     $is_invalid = true;



  }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://classless.de/classless.css">
</head>
<body>
    <?php 
       if($is_invalid):
       
    ?>
       <script> 
          alert("Invalid Login : password or name are not correct");
          window.location.href="adminLogin.php";
       </script>
       <?php endif ?>
    <h1>AdminLogin</h1>
    <form  method="post">
       <label for="name">Name</label>
       <input type="name" name="name" id="name">
       <label for="password">Password</label>
       <input type="password" name="password" id="password">
       <button>signin</button>
    </form>
</body>


</html>