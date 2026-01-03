<?php
session_start();
$showError = "false";
$showErrorpass = "false";
echo '<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container-fluid">
  <a class="navbar-brand" href="/forum">iDiscuss</a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
      <li class="nav-item">
        <a class="nav-link active" aria-current="page" href="/forum">Home</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="about.php">About</a>
      </li>
      
      <li class="nav-item">
        <a class="nav-link" href="contact.php">Contact</a>
      </li>
      
    </ul>';
   
    if(isset($_SESSION['loggedin']) && ($_SESSION['loggedin'])==true){
      echo '
      <form class="d-flex" role="search" action="partials/_logout.php" method="POST">
      
      <p class="text-light my-1 mx-2">Welcome '.$_SESSION['f_name'].'</p>
      <button class="btn btn-outline-success" >Logout</button>
      </form>';
    }
    // <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
      // <button class="btn btn-success" type="submit">Search</button>
    else{
      echo '
    <div class="mx-2">
      <button class="btn btn-outline-success"data-bs-toggle="modal" data-bs-target="#loginmodal">Login</button>
      <button class="btn btn-outline-success"data-bs-toggle="modal" data-bs-target="#signupmodal">SignUp</button>';
    }
    // <form class="d-flex" role="search">
      // <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
      // <button class="btn btn-success" type="submit">Search</button>
    // </form>
    
      echo 
      '</div>
  </div>
</div>
</nav>';

include 'partials/_loginmodal.php';
include 'partials/_signupmodal.php';
if(isset($_GET['signupsuccess']) && $_GET['signupsuccess'] == "true"){
  echo '<div class="alert alert-success alert-dismissible fade show my-0" role="alert">
<strong>Successful!</strong> SignUp Successful! You can now login
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>';
}
else{
  $error = "You have to login first";
  
}
// if ((!isset($_SESSION['loggedin'])) && ($_GET['showError'] != "")) {
//   $error = $_GET['showError'];
// }else{
// echo"yes";
// }

// 

if(isset($_GET['er'])){
  $er = $_GET['er'];
  echo '<div class="alert alert-warning alert-dismissible fade show my-0" role="alert">
<strong>Alert!</strong> '.$er.'
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>';
}
?>