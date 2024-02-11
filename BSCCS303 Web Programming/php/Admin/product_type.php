<!DOCTYPE html>
<html lang="en">

<?php include("header.php"); ?>

<body class="hold-transition sidebar-mini layout-fixed">

    <?php include("leftmenu.php"); ?>

    <?php

    // product  Add 
    if (isset($_REQUEST["mode"]) && $_REQUEST["mode"] == "add") {
        include("product_type_form_add.php");
    }
    // product  edite  
    else if (isset($_REQUEST["mode"]) && $_REQUEST["mode"] == "edit") {
        include("product_type_form_edit.php");
    } else {

        // include("admin_list.php");
        include("product_type_list.php");
    }

    ?>

    <?php include("footer.php"); ?>

</body>


</html>