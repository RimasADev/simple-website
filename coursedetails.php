
<?php
  $connect = mysqli_connect("localhost","admin","admin","studentassistant");
  $sql = "SELECT * FROM courses";
  $query = mysqli_query($connect,$sql);
  $id = $_GET['id'];
  $name = $desc  = "";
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
       <img src=".jpg" alt="">
    </div>
    <div class="dropdown">
        <button onclick="myFunction()" class="dropbtn"></button>
        <div id="myDropdown" class="dropdown-content">
            <a href="home.php">Home page</a>
            <a id="coursebtn">Courses</a>
            <div id="courses">
                <?php
                    while($row = mysqli_fetch_object($query)){
                            echo "<a href='coursedetails.php?id=$row->id'>$row->name</a>";
                            if($id == $row->id){
                                $name = $row->name;
                                $desc = $row->description;
                            }
                    }
                ?>
            </div>
            <a href="login.php">Login</a>
        </div>
    </div>
    <div calss="container">
        <div class="welcome-title">
            <h1 class="course-title"><?php echo $name?></h1>
            <p class="course-content"><?php echo $desc?></p>
        </div>
    </div>
    
    <script src="index.js"></script>
</body>
</html>