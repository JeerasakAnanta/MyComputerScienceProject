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
        <h3 class="card-title"> จำนวนของ admin ทั้งหมด</h3>
      </div>
      <!-- /.card-header -->
      <div class="card-body">
        <a href="index_admin.php?mode=add" class="btn btn-primary btn-lg active" role="button" aria-pressed="true"> เพิ่มข้อมูล</a>
        <?php

        $x = 0;

        $sql = "SELECT * FROM users  WHERE  user_type =0";
        $query = mysqli_query($conn, $sql);

        echo  '<table id="example1" class="table table-bordered table-striped">';
        echo  '      <thead>';
        echo  '      <tr>';
        echo  '       <th>ลำดับ</th>';
        echo  '       <th>รหัสผู้ใช้งาน</th>';
        echo  '       <th>ชื่อผู้ใช้งาน</th>';
        echo  '       <th>อีเมล</th>';
        echo  '        <th>แก้ไข</th>';
        echo  '        <th>ลบ</th>';
        echo  '      </tr>';
        echo  '      </thead>';
        echo  '      <tbody>';
        while ($row = mysqli_fetch_array($query)) {
          $x = $x + 1;
          echo  '      <tr>';
          echo  '       <td>' . $x . '</td>';
          echo  '       <td>' . $row['user_id'] . '</td>';
          echo  '       <td>' . $row['user_name'] . '</td>';
          echo  '       <td>' . $row['user_email'] . '</td>';
          echo  '        <td><a href="index_admin.php?mode=edit&id=' . $row['user_id'] . '"class="btn btn-warning" role="button">เเก้ใข</a></td>';
          echo  "<td><a href='admin_form_del_db.php?mode=del&id=$row[user_id]' class='btn btn-danger' role='button' onclick=\"return confirm('คุณต้องการลบใช่หรือไม่')\">ลบ</a></td>";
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