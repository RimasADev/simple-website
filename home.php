
<?php
  $connect = mysqli_connect("localhost","root","","studentassistant");
  $sql = "SELECT * FROM courses";
  $query = mysqli_query($connect,$sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home page</title>
    <link rel="stylesheet" href="style.css">
<!------------------------------------------------------------------------- -->
<!------------------------------------------------------------------------- -->
<!------------------------------------------------------------------------- -->


    
</head>
<body>

<header>
<nav>
    <!------------------------------------------------------------------------- -->
<!------------------------------------------------------------------------- -->
<!------------------------------------------------------------------------- -->

  
<div class = "logo" <h1 style="color:white;"><strong>Student Assistant</strong></h1></div>
<!-- menu items -->
<div class = "mainmenu">
<a href="home.php">Home</a>
<a href="#rrrrr">About Us</a>
<a href="#opening">Contact Us</a>

</div>
</nav>

<!------------------------------------------------------------------------- -->
<!------------------------------------------------------------------------- -->
<!------------------------------------------------------------------------- -->


<div id="bac">
    <div class="dropdown">
        <button onclick="myFunction()" class="dropbtn"></button>
        <div id="myDropdown" class="dropdown-content">
            <a href="home.php">Home page</a>
            <a id="coursebtn">Courses</a>
            <div id="courses">
                <?php

                    while($row = mysqli_fetch_object($query)){
                            echo "<a href='coursedetails.php?id=$row->id'>$row->name</a>";
                    }
                ?>
            </div>
            <a href="login.php">Logout</a>
        </div>
    </div>
    <div calss="container">
        <
<section id="se">
<!------------------------------------------------------------------------- -->
<div id="rrrrr"class = "change_text"><b>WELCOME TO Student Assistant </b></div>
<!------------------------------------------------------------------------- -->
<p class="p"><i>All your electronics needs in one place</i></p><br>
<!------------------------------------------------------------------------- -->
<form action="last.php" class="sub" >
<input type="submit" value="Viwe More" />
</form>
    </div>
    <script src="index.js"></script>

                </div>
<!------------------------------------------------------------------------- -->
<!------------------------------------------------------------------------- -->
<!------------------------------------------------------------------------- -->


                
<div class="container">
<?php 
                         
                         if (isset($_GET['error'])){
                             echo '<h3 style="color:red;"> <b>You did not filled up the form correctly.</b> </h3>'; 
                         }else if (isset($_GET['sec'])){
                            echo '<h3 style="color:green;" > <b>Your Message Has Been Sent.</b> </h3>'; 
                         }
                         ?>

<h5 class="Con">Contact Us</h5>


  <form id="opening" action="connect.php" method="post">

    <input type="text" id="fname" name="firstname" placeholder="Your name..">

    <input type="text" id="lname" name="email" placeholder="Your email..">

    <select id="country" name="country">
      <option value="australia">Australia</option>
      <option value="canada">Canada</option>
      <option value="usa">USA</option>
    </select>

    <label for="subject">Subject</label>
    <textarea id="subject" name="subject" placeholder="Write something.." style="height:200px"></textarea>

    <input type="submit" class="btn_submit" name="submitcon"value="Submit">

  </form>
</div>
<!------------------------------------------------------------------------- -->
<!------------------------------------------------------------------------- -->
<!------------------------------------------------------------------------- -->

<!--------------------------------------Icon Contact ----------------------------------------------->
<br><br>
<br>
<br>


<form id="gooo">
<a class="social-icon"href="https://mail.google.com/mail/mailto:astudentasistant@gmail.com">
<ion-icon name="mail-outline"></ion-icon>
<p>astudentasistant@gmail.com</p>

</a>
<a class="social-iconl"href="https://www.google.com/maps/dir/18.3214994,42.7564659/%D9%85%D9%88%D9%82%D8%B9+%D9%83%D9%84%D9%8A%D8%A9+%D8%A7%D9%84%D8%B3%D8%A7%D9%85%D8%B1%E2%80%AD%E2%80%AD/@18.2758179,42.7863947,11z/data=!3m1!4b1!4m9!4m8!1m1!4e1!1m5!1m1!1s0x15e3545ff815921b:0x4f196d5077b6dedc!2m2!1d42.5116282!2d18.2280836">
<ion-icon name="pin-outline"></ion-icon>
                        </a>



                        

<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>




<br><br>
<br>
<h3>Project Web for Ms.Raghad</h3>
<h5>Reemas Abdulrhman 439808955</h5>
<h5>Waad saeed 438803660</h5>
<h5>Rahaf Mansour 441813580</h5>
<h5>Shahad saad 441803780</h5>

<br>



<br>
<br>
<br><br><br>
<br>
<br>
<br>
<br>
<br>


                        </form>





</body>
</html>