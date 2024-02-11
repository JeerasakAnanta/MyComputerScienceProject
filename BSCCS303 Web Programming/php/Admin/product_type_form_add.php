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
                        <li class="breadcrumb-item active">Dashboard v1</li>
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
                <h3 class="card-title">เพิ่มชนิด ของสินค้า</h3>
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
                                <!-- from  edit user information   -->
                                <form action="product_type_form_add_db.php" method="post">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">ชื่อชนิดขอสินค้า </label>
                                        <input type="text" class="form-control" id="product_type_name" name="product_type_name" placeholder="เพิ่มสินค้า">
                                    </div>

                                    <button type="submit" class="btn btn-primary"> บันทึก </button>
                                    </from>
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