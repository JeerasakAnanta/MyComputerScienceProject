<?php include("./connect/conncect.php"); ?>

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
                        <li class="breadcrumb-item active">Product Add </li>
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
                <h3 class="card-title">เพิ่มรายการสินค้า</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">

                <div class="     p-0">
                    <div class="bs-stepper">
                        <div class="bs-stepper-header" role="tablist">

                        </div>
                        <div class="bs-stepper-content">
                            <!-- your steps content here -->
                            <div id="logins-part" class="content" role="tabpanel" aria-labelledby="logins-part-trigger">

                                <!-- from  edit user information   -->
                                <form action="product_form_add_db.php" method="post" enctype="multipart/form-data">
                                    <!-- <input type="hidden" name="product_type_id" id="product_type_id"> -->
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"> สินค้า </label>
                                        <!--  connection  DB   -->
                                        <?php
                                        $sql =  "SELECT * FROM product_type";
                                        $query  =  mysqli_query($conn,  $sql);
                                        ?>
                                        <select id="product_type_id" name="product_type_id" class="form-control">
                                            <?php
                                            while ($row =  mysqli_fetch_array($query)) {
                                                echo $row['product_type_name'];

                                            ?>
                                                <option value="<?php echo $row['product_type_id']; ?>"><?php echo $row["product_type_name"]; ?></option>

                                            <?php }  ?>
                                        </select>

                                        <div class=" form-group">
                                            <label for="exampleInputEmail1">ชื่อสินค้า</label>
                                            <input type="text" class="form-control" id="product_name" name="product_name" placeholder="ซื่อสินค้า">
                                        </div>

                                        <div class="form-group">
                                            <label for="exampleInputEmail1">จำนวน</label>
                                            <input type="text" class="form-control" id="product_amount" name="product_amount" placeholder="จำนวน">
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">ต้นทุน</label>
                                            <input type="text" class="form-control" id="product_cost" name="product_cost" placeholder="ค้นทุน">
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">ราคา</label>
                                            <input type="text" class="form-control" id="product_price" name="product_price" placeholder="ราคา">
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">เลือกไฟล์ </label>
                                            <input type="file" class="form-control" id="product_image" name="product_image" placeholder="เลือกไฟล์">
                                        </div>

                                    </div>
                                    <button type="submit" class="btn btn-primary"> บันทึก </button>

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




</section>


</div>
<!-- /.card-body -->
</div>
<!-- /.card -->
</div>
<!-- /.col -->
</div>
<!-- /.row -->
</div>
<!-- /.container-fluid -->



</section>
<!-- /.content -->
</div>