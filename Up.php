<?php

try{
$connString="mysql:host=localhost;dbname=team";
$user="admin";
$pass="admin";
$pdoCon=new PDO($connString,$user,$pass);
echo 'Connected';

$sql="UPDATE staff set FullName='JAVA' WHERE id='39';";

$pdoCon->exec($sql);
}
catch(PDOException $e){

    die($e->getMessage());

}


?>