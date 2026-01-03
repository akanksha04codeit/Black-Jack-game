<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>iDiscuss - Forum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>
<style>
a {
    text-decoration: none;
    color: blue;
}

.my-5 {
    margin-top: -2rem !important;

}
.px-3{
    display: flex;
    float: right;
}
</style>

<body>

    <?php include 'partials/_header.php'; 
    include 'partials/_dbconnect.php';
    ?>
    <?php
        $id = $_GET['catid'];
        $sql = "SELECT * FROM `categories` WHERE category_id=$id";
        $result = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_assoc($result)){
            $catname = $row['category_name'];
            $catdesc = $row['category_description'];      
        }
    ?>

    <?php
$showAlert = false;
if($_SERVER['REQUEST_METHOD']=='POST'){
    //Insert the que into db
    if($_SESSION['loggedin'] == true){
    $th_title = $_POST['title'];
    $th_desc = $_POST['desc'];
    $u_id = $_SESSION['u_id'];
    $sql ="INSERT INTO `threads` (`thread_title`, `thread_desc`, `thread_cat_id`, `thread_user_id`, `timestamp`) VALUES ('$th_title', '$th_desc', '$id', '$u_id', current_timestamp())";
    $result = mysqli_query($conn, $sql);
    $showAlert = true;
    if($showAlert){
        echo'
        <div class="alert alert-success alert-dismissible fade show" role="alert">
  <strong>Successful!</strong> Your question has been added! Please wait for community respond.
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>';
    }
    }else{
        echo'
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
  <strong>Fail!</strong>You Cant Add Threads Before Login Please Login First
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>';
    }
}

?>

    <!-- Category container starts here -->
    <div class="container text-light mt-4">
        <div class="jumbotron p-5 mb-4 bg-dark rounded-3">
            <div class="container-fluid py-5">
                <h1 class="display-5 fw-bold ">Welcome to <?php echo $catname; ?> forum</h1>
                <p class="lead"><?php echo $catdesc; ?></p>
                <hr class="my-4">
                <p>This is a peer to peer forum. No Spam / Advertising / Self-promote in the forums is not allowed. Do
                    not post copyright-infringing material. Do not post “offensive” posts, links or images. Do not cross
                    post questions. Remain respectful of other members at all times.</p>

            </div>
        </div>
    </div>

    <div class="container">
        <h1>Ask A Questions</h1>

        <form action="<?php echo $_SERVER['REQUEST_URI']?>" method="post">

            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Enter Your Problem</label>
                <input type="text" class="form-control" id="title" name="title" aria-describedby="emailHelp">
                <div id="emailHelp" class="form-text">Keep your title as short as possible.</div>
            </div>

            <div class="mb-3">
                <label for="exampleFormControlTextarea1" class="form-label">Elaborate your problem</label>
                <textarea class="form-control" id="desc" name="desc" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-success">Submit</button>


        </form>

    </div>
    <div class="container">
        <h1>Browse Questions</h1>

        <?php
$id = $_GET['catid'];
$sql = "SELECT * FROM `threads` WHERE thread_cat_id=$id";
$result = mysqli_query($conn, $sql);
$noResult = true;
while($row = mysqli_fetch_assoc($result)){
    $noResult = false;
    $id = $row['thread_id'];
    $title = $row['thread_title'];
    $desc = $row['thread_desc'];
    $th_time = $row['timestamp'];
    $u_id = $row['thread_user_id'];
    $sql2 = "SELECT * FROM `users` WHERE sno=$u_id";
    $result2 = mysqli_query($conn, $sql2);

    while($row2 = mysqli_fetch_assoc($result2)){
        $f_name = $row2['f_name'];
    }

    echo'<div class="d-flex align-items-center">
    <div class="flex-shrink-0">
        <img src="img/user.jpg" alt="..." style="height: 60px;margin: 50px;">
    </div>
    <div class="media-body">
        <h5 class="mt-0"><a href="threadlong.php?threadid='.$id.'">'.$title.'</a> </h5>
    </div>
</div>';
echo '<div class="flex-grow-1 my-5">'.$desc.'
 <em class="px-3">By ' . $f_name . '</em>
 <em class="px-3">At ' . $th_time . '</em></p>
</div>';
}

if($noResult){
    echo '<div class="container text-dark mt-4">
    <div class="jumbotron p-3 mb-3 bg-light rounded-3">
    <div class="container-fluid py-5">
        <h2 class="display-5 fw-bold ">No Questions</h2>
        <p class="lead"></p>
        <hr class="my-4">
        <p>Be the first person to ask a question</p>
        
     </div>
    </div>
</div>
';
}
?>
        <!-- remove later -->

        <!-- <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
                <img src="img/user.jpg" alt="..." style="height: 60px;">
            </div>
            <div class="media-body">
                <h5 class="mt-0">Unable to install vs :  </h5>
            </div>
            <div class="flex-grow-1 my-5">
                This is some content from a media component. You can replace this with any content and adjust it as
                needed.
            </div>
        </div>-->
    </div> 



        <?php include 'partials/_footer.php'; ?>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous">
        </script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
        </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"
            integrity="sha384-fbbOQedDUMZZ5KreZpsbe1LCZPVmfTnH7ois6mU1QK+m14rQ1l2bGBq41eYeM/fS" crossorigin="anonymous">
        </script>
</body>

</html>