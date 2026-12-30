<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="Trymytutor">
    <meta name="keyword" content="">
    <link rel="shortcut icon" href="<?php echo base_url('img/favicon.png'); ?>">

    <title>Trymytuor - Tutor Mangement Software</title>

    <!-- Bootstrap core CSS -->
    <link href="<?php echo base_url('css/bootstrap.min.css'); ?>" rel="stylesheet">
    <link href="<?php echo base_url('css/bootstrap-reset.css'); ?>" rel="stylesheet">
    <!--external css-->
    <link href="<?php echo base_url('assets/font-awesome/css/font-awesome.css'); ?>" rel="stylesheet" />
    <!-- Custom styles for this template -->
    <link href="<?php echo base_url('css/style.css'); ?>" rel="stylesheet">
    <link href="<?php echo base_url('css/style-responsive.css'); ?>" rel="stylesheet" />
</head>

<body class="lock-screen" onload="startTime()">
    <div class="lock-wrapper">
        <form class="form-signin" name="form-signin" action="<?php echo site_url('login/sign_in'); ?>" method="post">
          <h2 class="form-signin-heading">sign in now</h2>
          <div class="login-wrap">
              <div class="alert alert-block alert-danger fade in dn">
                  <button type="button" class="close close-sm" data-dismiss="alert">
                      <i class="icon-remove" onClick="$(this).hide();"></i>
                  </button>
                  <strong>Oh !</strong> Please enter correct username & password.
              </div>
              <input type="text" class="form-control" placeholder="User ID" name="username"  autofocus>
              <input type="password" class="form-control" placeholder="Password" name="password">
              <button class="btn btn-lg btn-login btn-block" type="submit">Sign in</button>
          </div>
        </form>
    </div>
</body>
</html>
