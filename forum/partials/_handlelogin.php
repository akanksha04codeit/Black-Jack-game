<?php
$er = "";
$showError = "false";
$result="";
if($_SERVER["REQUEST_METHOD"] == "POST"){
    include '_dbconnect.php';
    $email = $_POST['loginEmail'];
    $pass = $_POST['loginPass'];

    $sql = "SELECT * FROM `users` WHERE user_email='$email'";
    $result= mysqli_query($conn, $sql);
    $numRows = mysqli_num_rows($result);
    
    if($numRows==1){
        while($row = mysqli_fetch_assoc($result)){
            $e = $row['user_email'];
            $new_pass = $row['user_pass'];
            $name = $row['f_name'];
            $u_id = $row['sno'];
            
                if($pass == $new_pass){
                    session_start();
                    $_SESSION['loggedin'] = true;
                    $_SESSION['u_id'] = $u_id;
                    $_SESSION['user_email'] = $email;
                    $_SESSION['f_name'] = $name;
                    header("location:../index.php"); 
                }else{
                    $er = "Invalid Password";
                    header("location:../index.php?er=$er");
                }             
        }
    }else{
        $er = "Invalid Email";
        header("location:../index.php?er=$er");
    } 
}
?>