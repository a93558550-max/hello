<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "php_crud";

$conn = new mysqli($servername, $username, $password, $dbname,3306);

if (!$conn){

    dei("เชื่อมต่อสำเร็จ");
}
?> 