
<?php require_once('config1.php');?>


<!DOCTYPE html>
<html>
<head>
<title>الإتصال بقاعدة البيانات  </title>
</head>

<body>



<?php
if (isset($_POST['submitcon'])){
    $UserName = $_POST['firstname'];
    $LastName = $_POST['email'];
    $Counrty = $_POST['country'];
    $Subject = $_POST['subject'];

    if (empty($UserName) || empty($LastName) || empty($Counrty) || empty($Subject)){
        header('location:home.php?error');
    }else{
        try {
            $connString = "mysql:host=localhost;dbname=stu";
            $user = "admin"; 
            $pass = "admin";
            $pdoCon = new PDO($connString,$user,$pass);
            $pdoCon->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }catch (PDOException $e) {
            die( $e->getMessage() ); 
        }
        $conn = new mysqli('localhost','admin','admin','stu');
        if (isset($_POST["submitcon"])){
            $UserName = $_POST['firstname'];
            $LastName = $_POST['email'];
            $Counrty = $_POST['country'];
            $Subject = $_POST['subject'];


            $stm = $conn->prepare("insert into con(firstname,email,country,subject)
            values(?,?,?,?)");
            $stm->bind_param("ssss",$UserName,$LastName,$Counrty,$Subject);
            $stm->execute();
            header('location:home.php?sec');
            $stm->close();
            $conn->close();
        
        } 
    }

    
     
}

?>
















</body>
</html>