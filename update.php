<?php

include "conn.php";

$id=$_POST["row_id"];
$name=$_POST["name"];
$price=$_POST["price"];
$stock=$_POST["stock"];


$sql="UPDATE products SET name='$name',price=$price,stock=$stock WHERE id=$id ";

$query= mysqli_query($conn,$sql);


if($query){
    header("Location:index.php");
}
// print_r($_POST)

?>