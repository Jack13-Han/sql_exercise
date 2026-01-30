<?php

require_once "conn.php";

// echo "<pre>";
// print_r($_POST);

// die();

$title = $_POST["title"];
$short = $_POST["short"];
$fee = $_POST["fee"];

// $server = "localhost";
// $username = "han";
// $password = "hanwaihtun";


// try {
//     $conn = new PDO("mysql:host=$server;dbname=php_shop", $username, $password);
//     $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//     $sql = "INSERT INTO products (name,price,stock) 
//                             VALUES ('$name',$price,$stock); ";
    
//     $conn->exec($sql);

//    header("location:index.php");
// } catch (PDOException $e) {
//     echo $sql."Connection Fail" . $e->getMessage();
// }

// $conn = null;


// SQL

$sql = "INSERT INTO courses (title,short,fee) VALUES ('$title','$short',$fee)";

$query = mysqli_query($conn, $sql);

if($query){
    header("Location:course_create.php");
}
// var_dump($query);
// echo $sql;
