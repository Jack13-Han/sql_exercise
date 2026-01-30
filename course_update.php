<?php

include "conn.php";

$id=$_POST["row_id"];
$title=$_POST["title"];
$short=$_POST["short"];
$fee=$_POST["fee"];


$sql="UPDATE courses SET title='$title',short='$short',fee=$fee WHERE id=$id ";

$query= mysqli_query($conn,$sql);


if($query){
    header("Location:course_create.php");
}
// print_r($_POST)

?>