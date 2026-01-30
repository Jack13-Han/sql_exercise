<?php

require_once "conn.php";

// echo "<pre>";
// print_r($_POST);

// die();   

$name = $_POST["name"];
$course_id=$_POST["course_id"];
$start_date = $_POST["start_date"];
$start_time = $_POST["start_time"];
$end_time = $_POST["end_time"];
$student_limit = $_POST["student_limit"];
$is_register_open = isset($_POST["is_register_open"]) ? 1 : 0;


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

$sql = "INSERT INTO batches (name,course_id,start_date,start_time,end_time,student_limit,is_register_open) VALUES ('$name',$course_id,'$start_date','$start_time','$end_time','$student_limit',$is_register_open)";

$query = mysqli_query($conn, $sql);

if($query){
    header("Location:bath_list.php");
}
// var_dump($query);
// echo $sql;
