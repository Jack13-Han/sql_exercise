<?php

echo "<pre>";


$server = "localhost";
$username = "han";
$password = "hanwaihtun";

//connection
$conn=mysqli_connect($server,$username,$password,"php_shop");

if(!$conn){
    die(mysqli_connect_errno());
}

//sql statement
$sql="SELECT * FROM products";

$query=mysqli_query($conn,$sql);



//fetch data
// var_dump($query);
?>