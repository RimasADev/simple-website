
<?php require_once('config3.php');?>


<!DOCTYPE html>
<html>
<head>
<title>الإتصال بقاعدة البيانات  2  </title>
</head>

<body>



<?php
if (isset($_POST['addn'])){
    $t = $_POST['title'];
    $a = $_POST['author'];
    $c = $_POST['category'];
    

}
if (empty($t) || empty($a) || empty($c) ){
    header('location:last.php?error');
}else{
    try {

            $connString = "mysql:host=localhost;dbname=note";
            $user = "admin"; 
            $pass = "admin";
            $pdoCon = new PDO($connString,$user,$pass);
            $pdoCon->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }catch (PDOException $e) {
            die( $e->getMessage() ); 
        }
        $conn = new mysqli('localhost','admin','admin','note');
        if (isset($_POST['addn'])){
            $t = $_POST['title'];
            $a = $_POST['author'];
            $c = $_POST['category'];



            $stm = $conn->prepare("insert into notes(title,author,category)
            values(?,?,?,?)");
            $stm->bind_param("ssss",$t,$a,$c);
            $stm->execute();
            header('location:last.php?sec');
            $stm->close();
            $conn->close();
        
        } 
    }
