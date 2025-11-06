<?php
$sname = "localhost";
$uname = "root";
$pw = "";
$dbname = "php_crud";
$conn = new Mysqli($sname, $uname, $pw, $dbname,);
if (!$conn){
    dei ("connection failed:".$conn->connect_error);
}
echo "การเชื่อมต่อฐานข้อมูลสำเร็จ";
?>