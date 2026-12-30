<script type="text/javascript">

  var _gaq = _gaq || [];
  _gaq.push(['_setAccount', 'UA-43688115-1']);
  _gaq.push(['_trackPageview']);

  (function() {
    var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
    ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
  })();

</script>
<br clear="left">
<div id="wrapper">
	<section class="middle">
	<div class="innerbox">
		<aside class="innertop"></aside>
		<div class="innermid">
			<div class="inleft">
				<h2 style="margin-left:94px;">How we process?</h2>
				<aside>
				<img src="../images/process_flow.png">
				</aside>
			</div>
			<div class="inright login_top">
			<a href="register" class="regibtn" style="float:left;margin:20px 0 15px 152px;">Register for Free!</a>
				<img src="../images/icon_or.png">
				<h2>Already Registered?</h2>
				<label></label><span class="error"><?php if($error == 1) echo "Please enter valid username/email and password."; ?></span><br clear="all" />
				<form name="tutor_login" action="login" method="post">
					<label>Email </label>
					<input type="text" class="textbox3" name="useremail"  tabindex="1"><br clear="all"><br>
					<label>Password </label>
					<input type="password" class="textbox3" tabindex="2" name="password" /><br clear="all">
					<a style="fl-right;color: black;float: right;margin: 5px 18px 0 0;text-decoration:underline;" href="forgot_password">Forgot Password?</a><br clear="all"><br>
					<a style="fl-right;color: black;float: right;margin: 5px 18px 0 0;text-decoration:underline;" href="verification">Do you have verification code and want to verify mobile number?</a><br clear="all"><br>
					<input type="submit" name="get_in" class="regibtn" tabindex="3" value="Login">			
				</form>
			</div>
		</div>
		<aside class="innerbottom"></aside>
	</section>
</div>
