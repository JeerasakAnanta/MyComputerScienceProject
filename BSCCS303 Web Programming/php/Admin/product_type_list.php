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
                        <li class="breadcrumb-item active">Dashboard : ProductList</li>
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
                <h3 class="card-title"> ตารางเเสดงจำนวนของรายการสินค้าทั้งหมด</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <a href="product_type.php?mode=add" class="btn btn-primary btn-lg active" role="button" aria-pressed="true"> เพิ่มรายการสินค้า</a>
                <?php

                $x = 0;

                $sql = "SELECT * FROM product_type";
                $query = mysqli_query($conn, $sql);

                echo  '<table id="example1" class="table table-bordered table-striped">';
                echo  '      <thead>';
                echo  '      <tr>';
                echo  '       <th>ลำดับ</th>';
                echo  '       <th>รหัสสินค้า</th>';
                echo  '       <th>ชื่อสินค้า</th>';
                echo  '        <th>เเก้ใข</th>';
                echo  '        <th>ลบ</th>';
                echo  '      </tr>';
                echo  '      </thead>';
                echo  '      <tbody>';
                while ($row = mysqli_fetch_array($query)) {
                    $x = $x + 1;
                    echo  '      <tr>';
                    echo  '       <td>' . $x . '</td>';
                    echo  '       <td>' . $row['product_type_id'] . '</td>';
                    echo  '       <td>' . $row['product_type_name'] . '</td>';
                    echo  '        <td><a href="product_type.php?mode=edit&id=' . $row['product_type_id'] . '"class="btn btn-warning" role="button">เเก้ใข</a></td>';
                    echo  "<td><a href='product_type_form_del.php?mode=del&id=$row[product_type_id]' class='btn btn-danger' role='button' onclick=\"return confirm('คุณต้องการลบใช่หรือไม่')\">ลบ</a></td>";
                    echo  '     </tr>';
                }

                echo  '   </tbody>';
                echo  ' </table>';

                ?>


            </div>
            <?php
            ?>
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