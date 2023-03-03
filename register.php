<?php
    
    if(isset($_POST['register'])){
        
        $fname = $_POST['firstname'];
        $lname = $_POST['lastname'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $connect = mysqli_connect("localhost","admin","admin","studentassistant");
        $sql = "INSERT INTO students VALUES (NULL,'$fname','$lname','$email','$password')";
        $query = mysqli_query($connect,$sql);
        header("location:home.php");
    }
   
   
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <img src="images/background.jpg" alt="">
    </div>
    <div class="dropdown">
        <button onclick="myFunction()" class="dropbtn"></button>
        <div id="myDropdown" class="dropdown-content">
            <a href="index.php">Home page</a>
            <a href="register.php">Register</a>
            <a href="login.php">Login</a>
        </div>
    </div>
    <div calss="container">
        <form class="register-form" action="" method="POST">
            <h2>Register</h2>
            <label for="firstname">First name </label>
            <input type="text" required name="firstname" placeholder='Enter your first name ....'>
            <label for="lastname">Last name </label>
            <input type="text" required name="lastname" placeholder='Enter your last name ....'>
            <label for="email">Email</label>
            <input type="email" required  name="email" placeholder='Enter your email ....'>
            <label for="password">Password</label>
            <input type="password" required name="password" placeholder="Enter your password ...">
            <input type="submit" name="register" value="Register">
        </form>
    </div>
    <script src="index.js"></script>
</body>
</html>