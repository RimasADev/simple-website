
<?php 
 $mysqli = new mysqli("localhost","admin","admin","team");
 $con =mysqli_connect("localhost","admin","admin","team");
 $conn = new mysqli('localhost','admin','admin','team');
if(isset($_GET['did'])){
    $id=$_GET['did'];
    $sql="DELETE FROM staff WHERE id=$id";
    $result=mysqli_query($conn,$sql);
    if($result){
        
        header('location:display.php');
        
    }else{
        echo '<h3 style="color:red;" > <b>Faild to delet.</b> </h3>';

    }
       
}
?>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<table border="1" >
     <thead>
     <tr>
     <th>Full Name</th>
     <th>Mobile</th>
     <th>Email</th>
     <th>Website</th>
     <th>Comment</th>
     </tr>
     </thead> 
     <tbody>                
      <?php
          $sql="SELECT * FROM staff";
          $result=mysqli_query($conn,$sql);
          if($result){
          while ($row =mysqli_fetch_assoc($result)) { 
              echo
    
      '<tr>
          <td>'.$row["FullName"].'</td>
          <td>'.$row["Mobile"].'</td>
          <td>'.$row["Email"].'</td>
          <td>'.$row["website"].'</td>
          <td>'.$row["Comment"].'</td>
          <td><button><a href="display.php?did='.$row["id"].'">Delete</a></button></td>
          <td><button><a href="Up.php?did='.$row["id"].'">Update</a></button></td>

      </tr>';
}
}?>
  </table>

</body>

</html>

