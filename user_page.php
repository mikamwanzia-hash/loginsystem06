<?php

session_start();
if (!isset($_SESSION['email'])) {
    header("location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Page</title>
    <link rel="stylesheet" href="styles/user.css">
</head>
<body>

    <img class="background" src="images/istockphoto-1390650720-612x612.jpg" alt="Network Connection">
    <div class="header_section">
        <div class="background_logo">
            Logo
        </div>
        <div class="links_container">
        <a href="user/home.php" class="active_links">Home</a>
        <a href="user/about.php" class="active_links">About</a>
        <a href="user/services.php" class="active_links">Services</a>
        </div>
    </div>
   
        <div class="flex_box">
        <h1>
            <?php
            $t = date("H");
            if($t <12){
                echo "Good Morning";
            }elseif($t <16){
                echo "Good Afternoon";
            }elseif($t <18){
                echo "Good Evining";
            }else{
                echo "Hello,Welcome";
            }

           
            
     ?>
        <p> <?= $_SESSION['name']; ?> </p>
        
         <h2>Welcome</h2>
         </h1>
         
          <button onclick="window.location.href='logout.php'">
        <h3>Logout</h3>
    </button>
    </div>
   
<footer >
    <div class="explore">
         <div class="footer-links_container">
            <h4>Explore:</h4>
        <a href="user/home.php" class="active_links">Home</a>
        <a href="user/about.php" class="active_links">About</a>
        <a href="user/services.php" class="active_links">Services</a>
        </div>
    </div>
    <div class="logo"></div>
    <div class="footer_infor">
        <h5>Tel: 0740463326 </br> Email:michael@gmail.com</h5>
    </div>
</footer>
</body>
</html>