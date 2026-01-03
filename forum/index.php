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
    body{
        width: 100%;
        height: 100%;
        background: linear-gradient(80deg, #1a85ac,#E94584, #F17C58,  #FF3706 );
        background-size: 600% 100%;
        animation: gradient 5s linear infinite;
        animation-direction: alternate;
    }
    @keyframes gradient{
        0%{background-position: 0%}
        100%{background-position: 100%}
    }
    </style>
<body>

    <?php include 'partials/_header.php'; 
    include 'partials/_dbconnect.php';
    ?>


    <!-- Slider start -->
    <div id="carouselExampleIndicators" class="carousel slide carousel-fade" data-bs-ride="carousel"data-ride="carousel" >
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
                aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"
                aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active" style="width: 100rem">
                <img src="img/p5.jpg" class="d-block w-100" alt="..." style="height: 500px;">
            </div>
            <div class="carousel-item" style="width: 100rem">
                <img src="https://miro.medium.com/v2/resize:fit:1400/0*3rUPkN16k2umLhCi" class="d-block w-100" alt="..." style="height: 500px;">
            </div>
            <div class="carousel-item" style="width: 100rem">
                <img src="img/p4.jpg" class="d-block w-100" alt="..." style="height: 500px;">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <div class="container my-4">
        <h2 class="text-center">iDiscuss - Browse Categories</h2>
        <div class="row">

            <?php
            //  Fetch all the categories, use loop to iterate categories
            $sql = "SELECT * FROM `categories`";
            $result = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($result)){
            //  echo $row['category_id'];
            //  echo   $row['category_name'];
            $id = $row['category_id'];
            $cat = $row['category_name'];
            $desc = $row['category_description'];
            echo '<div class="col-md-4 my-3">
            <div class="card" style="width: 18rem;">
                <img src="https://source.unsplash.com/random/400x200/?'. $cat .',code" class="card-img-top" alt="p1">
                <div class="card-body">
                    <h5 class="card-title"><a href="threads.php?catid='.$id.'">'.$cat.'</a></h5>
                    <p class="card-text">'.substr($desc, 0, 80).'...</p>
                    <a href="threads.php?catid='.$id.'" class="btn btn-primary">View Threads</a>
                </div>
            </div>
        </div>';
            }

            ?>
        </div>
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