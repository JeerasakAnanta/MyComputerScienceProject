<!DOCTYPE html>
<html lang="en">

<?php include("header.php"); ?>

<body class="hold-transition sidebar-mini layout-fixed">

  <?php include("leftmenu.php"); ?>

  <?php
  //   add  mode 
  if (isset($_REQUEST['mode']) &&  $_REQUEST['mode'] == 'add') {
    include("admin_from_add.php");
  } //  edite mode   
  else if (isset($_REQUEST['mode']) &&  $_REQUEST['mode'] == 'edit') {
    include("admin_from_edit.php");
  }
  //  product  type  page  
  else if (isset($_REQUEST["mode"]) && $_REQUEST["mode"] == "manage") {
    include("product_type.php");
  }
  // product  Add 
  else if (isset($_REQUEST["mode"]) && $_REQUEST["mode"] == "add") {
    include("product_type_form_add.php");
  } else {

    include("admin_list.php");
  }

  ?>

  <?php include("footer.php"); ?>

</body>


</html>