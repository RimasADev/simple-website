<?php 
function getDBConnection(){
    $conString = "mysql:host=localhost;dbname=team";
    $user = "admin";
    $pass = "admin";
    $pdoCo = new PDO($conString,$user,$pass);
    $pdoCo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $pdoCo;
}

        $nameErr = $emailErr = $genderErr = $websiteErr = $comErr = "";
        $name = $email = $gender = $comment = $website = $female=$male= "";
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (empty($_POST["name"])) {
            $nameErr = "Name is required";
        } else {
            $name = test_input($_POST["name"]);
            if (!preg_match("/^[a-zA-Z-' ]*$/",$name)) {
            $nameErr = "Only letters and white space allowed";
            }
        }
        if (empty($_POST["email"])) {
            $emailErr = "Email is required";
        } else {
            $email = test_input($_POST["email"]);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "The email address is incorrect";
            }
        }  
        if (empty($_POST["website"])) {
            $website = "";
        } else {
            $website = test_input($_POST["website"]);
            if (!preg_match("/\b(?:(?:https?|ftp):\/\/|www\.)[-a-z0-9+&@#\/%?=~_|!:,.;]*[-a-z0-9+&@#\/%=~_|](.com)/i",$website)) {
            $websiteErr = "Enter a valid Webiste URL";
            }    
        }
        if (empty($_POST["comment"])) {
            $comment = "";
        } else {
            $comment = test_input($_POST["comment"]);
            if (!preg_match("/^[a-zA-Z-' ]*$/",$comment)) {
            $comErr = "Only letters and white space allowed";
                }
        }        
         if(!isset($_POST['female']) && !isset($_POST['male'])){
            $genderErr = "Gender is required";
        }else if(isset($_POST['female']) && isset($_POST['male']) ){
            $genderErr = "You must choose only one";
         } else {
            $genderErr = "";
            if(isset($_POST['gender']))
                $gender = "male";
            else
                $gender = "female";}
        }

        function test_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
        }
    ?>

<!Doctype html>
<html>
    <head>
        <title> Courses</title>
        <style>
        </style>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>

        <form action=" " method="POST">
        <legend style="color: green"><h1>Courses</h1></legend>
            <fieldset>
        <span class = "error1" style="text-align: left">* required field </span>
        <br/> 
            
               <p> Course name<span class="error"> * 
                <input class="inputs" type="text"  name="name" value ="<?php echo $name;?>" placeholder="Enter course Name .... ">
                 <?php echo $nameErr;?></span>
                </p>
                <br/>
                <p>Dr.Mobile<span class="error"> *</span>
                    <input class="inputs" type="text" name="mobile"  placeholder="Enter Dr.mobile number..">
                </p>
                </br>
                




                <p>
                Dr.Email<span class="error"> * 
                <input class="inputs" type="text"  name="email" value ="<?php echo $email;?>" placeholder="Enter  Dr.email..">
                <?php echo $emailErr;?></span>
                </p>
                <br/>
               <p>Book Link
                <input class="inputs" type="text"  name="website" value ="<?php echo $website;?>" placeholder="Enter Link Sourse for book (optional)...">
                <span class="error"><?php echo $websiteErr;?></span>
                </p>
                <br/>
                <p> Comment
                <textarea  name="comment" placeholder="Enter your comment (optional)"><?php echo $comment?></textarea>
                <span class="error"><?php echo $comErr;?></span>
                </p>
                <br/>
            
                <input class="btn" type="submit" value="Display" name="display" formaction="display.php">
                <input class="btn" type="submit" value="Add" name="add">
                


                </fieldset>
                <br/>
                <fieldset>
                <?php
               try {
                $connString = "mysql:host=localhost;dbname=team";
                $user = "admin"; 
                $pass = "admin";
                $pdoCon = new PDO($connString,$user,$pass);
                $pdoCon->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            }catch (PDOException $e) {
                die( $e->getMessage() ); 
            }
            $conn = new mysqli('localhost','admin','admin','team');
            if (isset($_POST["add"])){
                $FullName = $_POST ['name'];
                $Mobile = $_POST['mobile'];
                $Email  = $_POST['email'];
                $Website =$_POST['website'];
                $Comment=$_POST['comment'];

                $stm = $conn->prepare("insert into staff(FullName,Mobile,Email,Website,Comment)
                values(?,?,?,?,?)");
                $stm->bind_param("sssss",$FullName,$Mobile,$Email,$Website,$Comment);
                $stm->execute();
                echo '<h3 style="color:green;" > <b>You have sucessfully registered.</b> </h3>'; 
                $stm->close();
                $conn->close();
            
            }
            
            
                ?>
                </fieldset>
        
            
        </form>
    </body>
</html>
