<?php session_start();

if (@$$type_id != "") {
    $type_id =  $_SESSION['user_id'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Game | Log in</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="dist/css/adminlte.min.css">


    <script>
        var http = new XMLHttpRequest();
        var url = 'login_form_add_db.php';
        var user_email = '<?php echo $_REQUEST['user_email'] ?>';
        var user_password = '<?php echo $_REQUEST['user_password'] ?>';
        var params = 'user_email=' + user_email + '&user_password=' + user_password;
        http.open('POST', url, true);


        //send to header
        http.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        http.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                //document.getElementById("demo").innerHTML = this.responseText;
                //alert(this.responseText);
                console.log(this.responseText);

                if (this.responseText == 1) {
                    alert("เข้าสู่ระบบสำเร็จ");
                    var = type_id = '<?php echo $type_id; ?>';
                    if (type_id == 1) {
                        window.location = "index_admin.php";

                    } else {
                        window.location = "index_user.php";
                    }
                } else {
                    alert("อีเมลหรือรหัสผ่านไม่ถูกต้อง");
                    window.location = "login_form_add.php";
                }
            }
        };

        console.log(params);
        http.send(params);
    </script>
</head>

<body class="hold-transition login-page">
    <div class="login-box">
        <div class="login-logo">
            <a href="#"><b> Admin N shop </b>Login</a>
        </div>

        <!-- /.login-logo -->
        <div class="card">
            <div class="card-body login-card-body">
                <p class="login-box-msg">ลงชื่อ เราสู่ระบบของคุณ </p>

                <!-- from  login   -->
                <form action="login_form_add.php" method="get">
                    <div class="input-group mb-3">
                        <input type="email" class="form-control" placeholder="Email" name="user_email" id="user_email">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <input type="password" class="form-control" placeholder="Password" name="user_password" id="user_password">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">

                        <!-- /.col -->
                        <div class="col-4">
                            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
                        </div>
                        <!-- /.col -->
                    </div>
                </form>


                <p class="mb-0">
                    <a href="./register_form_add.php" class="text-center">Register a new membership</a>
                </p>
            </div>
            <!-- /.login-card-body -->
        </div>
    </div>
    <!-- /.login-box -->



    <!-- jQuery -->
    <script src="plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="dist/js/adminlte.min.js"></script>


</body>

</html>