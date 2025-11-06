<?php
session_start();
include("connect.php");
if(isset($_SESSION["username"])){
  header("location ./");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

</head>
<body>
<div class="container" method="POST">
    <div class="row">
    <div class="col-md-6 offset-md-3">
        
        <div class="card my-5">

          <form class="card-body cardbody-color p-lg-5" method="POST" action="">
         <center>
            <div class="text-center">
                <h2 class="text-center text-dark mt-5">เข้าสู่ระบบ</h2>
            </div>
<br>
            <div class="mb-3">
              <div class="input-container">
                <input type="input-fieid" class="form-control" name="username" aria-describedby="emailHelp"placeholder="name">
              </div>
            </div>

            <div class="mb-3">
              <div class="input-container">
                <input type="input-fieid" class="form-control" name="password" aria-describedby="emailHelp" placeholder="password">
              </div>
            </div>

            <center> <p> <!-- HTML !-->
   <button><a href="./index1.php">เข้าสู่ระบบ</a></button>
  <a href="./register.php">Register</a>
</button></p>
            </center>
<br>
          
            <?php
                        if(isset($_POST["submit"])){
                            $username = $_POST["username"];
                            $password = $_POST["password"];
                            $sql = "SELECT * FROM user WHERE username ='".$username."' AND password = '".$password."'";
                            $result = $conn->query($sql);
                            if ($result->num_rows == 1){
                                $row = $result->fetch_assoc();
                                $_SESSION["username"] = $row["username"];
                                $_SESSION["password"] = $row["password"];

                            echo' <script>
                                    alert("Login Successfully");
                                    location.href="./index.php";
                                 </script> ';
                                }else{
                                    die("login failed");
                                } 
                              }
                            ?>
   </div>
  </div></form></center>
 </div>
</body>
</body> 
 </html>
</body>
</html>