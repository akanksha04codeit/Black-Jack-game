
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>iDiscuss - Forum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
        <style>
            .widt{
                width : 100vw;
            }
        </style>
</head>

<body>

    <?php 

         include 'partials/_header.php'; 
         include 'partials/_dbconnect.php';
    ?>

    <?php

        $id = $_GET['threadid'];
        $sql = "SELECT * FROM `threads` WHERE thread_id=$id";
        $result = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_assoc($result)){
        $title = $row['thread_title'];
        $desc = $row['thread_desc'];
        $t_u_id = $row['thread_user_id'];

        
        $sql1 = "SELECT * FROM `users` WHERE sno=$t_u_id";
        $result1 = mysqli_query($conn, $sql1);
        while($row1 = mysqli_fetch_assoc($result1)){
            $t_owner = $row1['f_name'];
        }
        }

    ?>
<?php
    $showAlert = false;
    $method = $_SERVER['REQUEST_METHOD'];
    if($method == 'POST'){
        //Insert the comment into db
        if($_SESSION['loggedin'] == true){
        $comment = $_POST['desc'];
        str_replace("<","&lt","$comment");
        $u_id = $_SESSION['u_id'];
        $sql ="INSERT INTO `comments` ( `comment_content`, `thread_id`, `comment_by`, `comment_time`) VALUES ( '$comment', '$id', '$u_id', current_timestamp())";
        $result = mysqli_query($conn, $sql);
        $showAlert = true;
        if($showAlert){
        echo'<div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong>Successful!</strong> Your comment has been added!
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
        }
        }
    }
    
?>

    <!-- Category container starts here -->
    <div class="container text-light mt-4">
        <div class="jumbotron p-5 mb-4 bg-dark rounded-3">
            <div class="container-fluid py-5">
                <h1 class="display-5 fw-bold "> <?php echo $title; ?></h1>
                <p class="lead"><?php echo $desc; ?></p>
                <hr class="my-4">
                <p>This is a peer to peer forum. No Spam / Advertising / Self-promote in the forums is not allowed. Do
                    not post copyright-infringing material. Do not post “offensive” posts, links or images. Do not cross
                    post questions. Remain respectful of other members at all times.</p>
                <p><b>Posted by: <?php echo $t_owner; ?></b></p>
            </div>
        </div>
    </div>
    <div class="container">
        <h1>Post Comment</h1>

        <form action= "threadlong.php?threadid=<?php echo $id; ?>" method="post">

            <div class="mb-3">
                <label for="exampleFormControlTextarea1" class="form-label">Enter Your Comment</label>
                <textarea class="form-control" id="desc" name="desc" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-success">Post Comment</button>


        </form>
    </div>

    <div class="container">
        <h1>Discussions</h1>

        <?php
            $id = $_GET['threadid'];
            $sql = "SELECT * FROM `comments` WHERE thread_id=$id";
            $result = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($result)){
                $id = $row['comment_id'];
                $content = $row['comment_content'];
                $time = $row['comment_time'];

                // $u_id = $row['f_name'];
                $u_id = $row['comment_by'];
                $sql2 = "SELECT * FROM `users` WHERE sno=$u_id";
                $result2 = mysqli_query($conn, $sql2);

                while($row2 = mysqli_fetch_assoc($result2)){
                    $f_name = $row2['f_name'];
                }
                
                echo'<div class="d-flex align-items-center">
                <div class="flex-shrink-0">
                    <img src="img/user.jpg" alt="..." style="height: 60px; margin: 50px;">
                </div>
                <div class="media-body"> 
                <div class="flex-grow-1 my-3">'.$content.'
                
                <p> at '.$time.' </p>
                <p> at '.$f_name.' </p>
                </div>
                </div>
                </div>';
            }
        ?>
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