<?php
require '_dbconnect.php';
$showError = "false";
$showErrorpass = "false";
if($_SERVER["REQUEST_METHOD"] == "POST"){
$showError = "false";
$f_name = $_POST['f_name'];
$user_email = $_POST['signupemail'];
$user_pass = $_POST['signuppassword'];
$user_cpass = $_POST['signupcpassword'];

//check email is already exist
$existSql = "SELECT * FROM `users` WHERE user_email='$user_email'";
$result = mysqli_query($conn, $existSql);
$numRows = mysqli_num_rows($result);
// echo $numRows;



if($numRows>0){
    $showError = 'Email is already exist';
}
else{
    if($user_pass == $user_cpass){
        $hash = password_hash($user_pass, PASSWORD_DEFAULT);
        $hash = $user_pass;
        $sql = "INSERT INTO `users` (`f_name`, `user_email`, `user_pass`, `timestamp`) VALUES ('$f_name','$user_email', '$hash', current_timestamp())";
        $result = mysqli_query($conn, $sql);

        if($result){
            $showAlert = true;
            header("Location: ../index.php?signupsuccess=true");
            exit();
        }
    }
    else{
        $showError = "Password does not match";
    }
    }
  header("Location: ../index.php?signupsuccess=false&error=$showError");
}
?>