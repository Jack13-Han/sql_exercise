<?php

include "conn.php";


// print_r($_GET);
$id=$_GET["row_id"];




// die();
$sql="DELETE FROM batches WHERE id=$id;";

// sql query
$query=mysqli_query($conn,$sql);

if($query){
    header("Location:bath_list.php");
    // var_dump($query);
}else{
   echo "<script>alert('Fail to Delete');</script>";
    
}
// echo $sql;
// echo $id; 

?>