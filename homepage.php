
<?php
session_start();
include "connect.php";

$isAdmin = false;

if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];
    $checkAdmin = mysqli_query($conn, "SELECT * FROM admin WHERE email = '$email'");
    if (mysqli_num_rows($checkAdmin) === 1) {
        $isAdmin = true;
    }
}



$sql = "CREATE TABLE users (
id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
first_name VARCHAR(20) NOT NULL,
last_name VARCHAR(20) NOT NULL,
email  VARCHAR(100) UNIQUE,
password VARCHAR(50) NOT NULL


)";

$sql2 = "CREATE TABLE admin (
id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
first_name VARCHAR(20) NOT NULL,
last_name VARCHAR(20) NOT NULL,
email  VARCHAR(100) UNIQUE,
password VARCHAR(50) NOT NULL


)";

$sql3 = "CREATE TABLE product (
code INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
amount INT(6) NOT NULL,
name VARCHAR(20) NOT NULL,
price INT(6) NOT NULL,
color VARCHAR(20) NOT NULL,
weight INT(6) NOT NULL,
img VARCHAR(20) NOT NULL



)";


// $sql4 = "CREATE TABLE cart  (
//     id INT AUTO_INCREMENT PRIMARY KEY,
//     user_email VARCHAR(255) NOT NULL,
//     product_code VARCHAR(100) NOT NULL,
//     amount INT NOT NULL,
//     added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
// )";
// if ($conn->query($sql4) === TRUE) {
//     echo "Table users created successfully";
// } else {
//     echo "Error creating table: " . $conn->error;
// }


// if ($conn->query($sql3) === TRUE) {
//     echo "Table users created successfully";
// } else {
//     echo "Error creating table: " . $conn->error;
// }
?>
<?php
if(isset($_POST['first_name'])&&
   isset($_POST['last_name']) &&
   isset($_POST['email'])     &&
   isset($_POST['password'])  &&
   isset($_POST['confirm_password'])){

    echo $_POST['first_name'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="stylesheet" href="style2.css" />
    
    <title>Home Page</title>
    <style> 
    
    body {
      background-image: url('b1.jpg');
      background-size: cover; 
      background-position: center; 
      background-repeat: no-repeat; 
      background-attachment: fixed; 
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #050827;
    }
  </style>

    </style>
</head>
<body>
    <div class="container welcome-container">
        <h1 class="welcome-heading">Welcome To Anime Fashion👋</h1>
        <p class="welcome-text">Welcome to our market platform. You can explore products, manage your cart, or log out below.</p>

        <div class="welcome-links">
            <a href="products.php" class="link primary-link">🛒 Products</a>
            <a href="cart.php" class="link primary-link">🧺 Cart</a>
      <?php if ($isAdmin): ?>
        <a href="admin.php" class="link primary-link">👑 Admin</a>
    <?php endif; ?>
            <a href="logout.php" class="link logout-link">🚪 Logout</a>
        </div>
    </div>
</body>
</html>
