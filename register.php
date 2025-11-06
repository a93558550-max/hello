<?php
include("./connect.php")

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
    <center>
        <div> <form action="" method="POST">
       
            <label>Name:</label>
            <input type="text" name="name" require><br><br>

            <label>Lastname</label>
            <input type="text" name="lastname" require><br><br>

            <label>Username</label>
            <input type="text" name="username" require><br><br>

            <label>Password</label>
            <input type="text" name="password" require><br><br>
            <input type="submit" name="submit">

        <?php
            if(isset($_POST["submit"])){

                $name = $_POST["name"];
                $lastname = $_POST["lastname"];
                $username = $_POST["username"];
                $password = $_POST["password"];
                $sql = "INSERT INTO php_crud(
                    id,
                    name,
                    lastname,
                    username,
                    password) VALUES(
                    '".$id."',
                    '".$name."',
                    '".$lastname."',
                    '".$username."',
                    '".$password."' )";
                    
                     echo'<script>
                            alert("บันทึกเรียบร้อยเเล้ว");
                            location.href="./login.php";



                    </script>';
                    
                   

                

            }
        ?>
       </form> </div>
</center>
</body>
</html>