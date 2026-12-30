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
				<aside>
				</aside>
			</div>
			<div class="inright">
				<h2>Forgot Password?</h2>
				<bdo>Provide registered email/mobile number to get password.</bdo>
				<form name="forgot_password" action="forgot_password" method="post">
					<span class="forgotpass_medium"><input type="radio" id="by_email" name="password_sent_medium" <?php if($radio_sel == 1)  echo "checked"; ?> value="1">Get password by email</span>
					<span class="forgotpass_medium"><input type="radio" id="by_mobile" name="password_sent_medium" <?php if($radio_sel == 2)  echo "checked"; ?>  value="2">Get password by sms</span><br><br><br>
					<label></label><span class="error"><?php if(!empty($error)) echo $error; ?></span><br clear="all">
					<div id="forgot_email" ><label>Email </label><input type="text" class="textbox3" name="forgot_email" tabindex="1"><br clear="all"><br/></div>
					<div id="forgot_pass_mobile" class="dn"><label style="width:150px;">Mobile Number </label><input type="text" class="textbox3" style="width:282px;" name="forgot_pass_mobile" tabindex="1"><br clear="all"><br></div>
					<input type="submit" name="get_in" class="regibtn" tabindex="3" value="Get Password">
				</form>
			</div>
		</div>
		<aside class="innerbottom"></aside>
	</div>
	</section>
</div>