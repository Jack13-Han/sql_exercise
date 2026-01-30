<?php

include "conn.php";


// var_dump($_GET);
$id=$_GET["row_id"];


$sql="DELETE FROM courses WHERE id=$id;";

// sql query
$query=mysqli_query($conn,$sql);

if($query){
    header("Location:course_create.php");
    // var_dump($query);
}else{
   echo "<script>alert('Fail to Delete');</script>";
    
}
// echo $sql;
// echo $id; 

?>