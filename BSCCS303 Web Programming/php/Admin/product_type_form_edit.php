<?php include("./connect/conncect.php");

$id = $_REQUEST["id"];
$sql =  "SELECT  *  FROM  product_type where product_type_id = '$id'";
$query  = mysqli_query($conn, $sql);
$row =  mysqli_fetch_array($query);
?>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Product : Edit</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">

        <div class="card">
            <div class="card-header">
                <h3 class="card-title"> เเก้ใขชนิดสินค้า</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">

                <div class="card-body p-0">
                    <div class="bs-stepper">
                        <div class="bs-stepper-header" role="tablist">

                        </div>
                        <div class="bs-stepper-content">
                            <!-- your steps content here -->

                            <div id="logins-part" class="content" role="tabpanel" aria-labelledby="logins-part-trigger">

                                <form action="product_type_form_edit_db.php" method=post>

                                    <input type="hidden" name="product_type_id" id="product_type_id" value="<?php echo $row['product_type_id'] ?>">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">ชื่อสินค้า </label>
                                        <input type="text" class="form-control" id="product_type_name" name="product_type_name" placeholder="<?php echo $row['product_type_name'] ?>">
                                    </div>

                                    <button type="submit" class="btn btn-primary">Submit</button>

                                </form>
                            </div>

                        </div>
                    </div>
                </div>


                <!-- /.card -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
</div>
<!-- /.container-fluid -->