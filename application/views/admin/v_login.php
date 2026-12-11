<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Login Admin - MCC-LKSA MUHAMMADIYAH AJIBARANG</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="shorcut icon" type="text/css" href="<?php echo base_url() . 'theme/images/panama.png' ?>">
  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/bootstrap/css/bootstrap.min.css' ?>">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/font-awesome/css/font-awesome.min.css' ?>">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/dist/css/AdminLTE.min.css' ?>">
  <!-- iCheck -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/plugins/iCheck/square/blue.css' ?>">

<style>
.login-box-body{
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
    padding:30px;
}

.login-box{
    margin-top:5%;
}

.btn-primary:hover{
    transform:scale(1.03);
    transition:0.3s;
}
</style>

</head>

<body class="hold-transition login-page" style="background: linear-gradient(135deg,#1E3A8A,#3B82F6);">
  <div class="login-box">
    <div>
      <p>
        <?php echo $this->session->flashdata('msg'); ?>
      </p>
    </div>
    <div class="login-box-body">
      <h2 style="text-align:center;color:#1E3A8A;font-weight:bold;">
  MCC-LKSA
</h2>

<h4 style="text-align:center;">
  Muhammadiyah Ajibarang
</h4>
      <p class="login-box-msg"> <img style="max-width:120px;height:auto;"
     src="<?php echo base_url().'theme/images/panama.png'; ?>"></p>
      <hr />
      <h3 style="text-align:center;color:#1E3A8A;">
    Login Administrator
</h3>

<p style="text-align:center;">
    Sistem Informasi MCC-LKSA MUHAMMADIYAH AJIBARANG
</p><br>
      <form action="<?php echo site_url() . 'admin/login/auth' ?>" method="post">
        <div class="form-group has-feedback">
          <input type="text" name="username" class="form-control" placeholder="Username" required>
          <span class="glyphicon glyphicon-user form-control-feedback"></span>
        </div>
        <div class="form-group has-feedback">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
          <span class="glyphicon glyphicon-lock form-control-feedback"></span>
        </div>
        <div class="row">
          <div class="col-xs-8">
            <div class="checkbox icheck">
            </div>
          </div>
          <div class="col-xs-4">
            <button type="submit" class="btn btn-primary btn-block btn-flat">Login</button>
          </div>
        </div>
      </form>
      <hr />
      <p>
        <center>
Copyright © <?php echo date('Y'); ?><br>
MCC-LKSA MUHAMMADIYAH AJIBARANG<br>
All Rights Reserved
</center>
      </p>
    </div>
  </div>

  <script src="<?php echo base_url() . 'assets/plugins/jQuery/jquery-2.2.3.min.js' ?>"></script>
  <script src="<?php echo base_url() . 'assets/bootstrap/js/bootstrap.min.js' ?>"></script>
  <script src="<?php echo base_url() . 'assets/plugins/iCheck/icheck.min.js' ?>"></script>
  <script>
    $(function () {
      $('input').iCheck({
        checkboxClass: 'icheckbox_square-blue',
        radioClass: 'iradio_square-blue',
        increaseArea: '20%' // optional
      });
    });
  </script>
</body>

</html>