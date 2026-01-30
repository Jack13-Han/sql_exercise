<?php
echo "<pre>";

// print_r($_POST);

$name = $_POST["name"];
$price = $_POST["price"];
$stock = $_POST["stock"];

$server = "localhost";
$username = "han";
$password = "hanwaihtun";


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



$conn = mysqli_connect($server, $username, $password, "php_shop");
// var_dump($conn);
if (!$conn) {
    die(mysqli_connect_errno());
}


// SQL

$sql = "INSERT INTO products (name,price,stock) VALUES ('$name',$price,$stock)";

$query = mysqli_query($conn, $sql);

if($query){
    header("Location:index.php");
}
// var_dump($query);
// echo $sql;
