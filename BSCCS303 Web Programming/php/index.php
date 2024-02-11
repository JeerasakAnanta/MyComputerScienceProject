<?php include("Admin/connect/conncect.php"); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Bootstrap Example</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="/css/styles.css"></script>

    <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
    <!-- Ekko Lightbox -->

    <style>
        /* Set height of the grid so .sidenav can be 100% (adjust if needed) */
        .row.content {
            height: 1500px
        }

        /* Set gray background color and 100% height */
        .sidenav {
            background-color: #f1f1f1;
            height: 100%;
        }

        /* Set black background color, white text and some padding */
        footer {
            background-color: #555;
            color: white;
            padding: 15px;
        }

        /* On small screens, set height to 'auto' for sidenav and grid */
        @media screen and (max-width: 767px) {
            .sidenav {
                height: auto;
                padding: 15px;
            }

            .row.content {
                height: auto;
            }
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row content">
            <div class="col-sm-2 sidenav">
                <h4>หมวดหมู่</h4>
                <ul class="nav nav-pills nav-stacked">
                    <?php
                    $sql = "SELECT * FROM product_type";
                    $query =  mysqli_query($conn, $sql);
                    while ($row = mysqli_fetch_array($query)) {
                    ?>
                        <li class="active"><a href="index.php?id=<?php echo $row['product_type_id']; ?>"> <?php echo $row['product_type_name']; ?> </a>
                        </li>

                    <?php }
                    ?>
                </ul><br>
            </div>

            <div class="col-sm-9">

                <h4><small>RECENT POSTS </small></h4>
                <hr>
                <h2> Image </h2>
                <h5><span class="glyphicon glyphicon-time"></span> Post by Jane Dane, Sep 27, 2015.</h5>
                <h5><span class="label label-danger">Food</span> <span class="label label-primary">Ipsum</span></h5><br>


                <!--   to-do display image  -->
                <?php
                if (isset($_REQUEST['id'])) {
                    $id =  $_REQUEST['id'];
                    $sql =  "SELECT  * FROM product WHERE product_type_id =  $id";
                    $query =  mysqli_query($conn, $sql);


                    while ($row =  mysqli_fetch_array($query)) {
                ?>

                        <div class="container">

                            <img src="./Admin/image/<?php echo $row['product_image'] ?>" width="200" heigh="200">
                        </div>

                <?php
                    }
                } else {
                    $sql =  "SELECT  * FROM product";
                    $query =  mysqli_query($conn, $sql);
                }
                ?>
            </div>

            </section>
        </div>
    </div>

    <footer class="container-fluid">
        <p>Footer Text</p>
    </footer>

</body>

</html>