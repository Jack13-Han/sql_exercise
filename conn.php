<?php


$server="localhost";
$user = "han";
$password="hanwaihtun";

$conn=mysqli_connect($server,$user,$password,"php_shop");

if(!$conn){
    die(mysqli_connect_errno());
}

?>