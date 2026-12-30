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
				<h2>Master Password</h2>
				<form name="forgot_password" action="master_dashboard" method="post">
					<label></label><span class="error"></span><br clear="all">
					<div id="forgot_email" >
						<label>User Id</label>
						<input type="text" class="textbox3" name="userid" tabindex="1"><br clear="all"><br/>
					</div>
					<div id="forgot_pass_mobile">
						<label style="width:150px;">Master Password </label>
						<input type="password" class="textbox3" style="width:282px;" name="master_password" tabindex="1"><br clear="all"><br>
					</div>
					<input type="submit" name="get_in" class="regibtn" tabindex="3" value="Go to dashboard">
				</form>
			</div>
		</div>
		<aside class="innerbottom"></aside>
	</div>
	</section>
</div>