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
    <script type="text/javascript" src="//code.jquery.com/jquery-1.10.2.js"></script>
</head>
<script type="text/javascript">
$(document).ready(function() {
    // var i = 30;
    // var t = 1;
    // for (var i = 30; i >= 0; i--) { 
      
    //   $('#timer').text(30);
    //   $('#resend').delay(1000).hide(0);
    //   t++;
    // }
    // $('#resend').delay(20000).show(0);
});



</script>
<body class="lock-screen" >
    <div class="lock-wrapper">
        <form class="form-signin" name="form-signin" action="<?php echo site_url('login/sign_in'); ?>" method="post">
          <h2 class="form-signin-heading">Enter OTP</h2>
          <div class="login-wrap">
              <input type="text" class="form-control" placeholder="OTP" name="otp"  autofocus>
              <input type="hidden" name="auth_id" value="<?=$user_id?>">
              <button class="btn btn-lg btn-login btn-block" type="submit">Submit</button>
              <!-- <div>Resend OTP in <span id="timer" style="color: black;">20</span> Seconds!</div> -->
              <!-- <button class="btn btn-lg btn-login btn-block" id="resend" style="display: none;" onclick="resend_otp(<?=$user_id?>)">Resend OTP</button> -->
          </div>
        </form>
    </div>
</body>
</html>
