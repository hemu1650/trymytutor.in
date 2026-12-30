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
				<h2>Benefits of registering</h2>
				<aside>
				<ul style="list-style:inherit !important;">
					<li>Trymytutor works hard to match your strengths with the need of children to make it a positive experience for you.</li><br/>
					<li>As soon as you are registered with us, we start contacting you with details of prospective students in your area with good rates, as and when they arise.</li><br/>
					<li>Offering personally and friendly attention to all our tutors.We try to accommodate individual needs and preferences.</li><br/>
					<li>Commission rates are low and clear. The membership is valid for lifetime*.</li><br/>
					<li>Once you are registered with Trymytutor, you get so many assignments that you never need to pay any other agencies. You can take as many tuition you want.</li><br/>
					<li>More than 50 lakhs students/parents will be visiting this website. They can approach you.</li><br/>
				</ul>
				</aside>
			</div>

		<div class="inright">
			<h2>Let us know about you </h2>
			<bdo>Provide following details to register with Trymytutor</bdo>
			<form name="tutor_register" action="" method="post" id="tutor_register">
				<?php echo form_error('full_name'); ?>
				<label>Full Name </label>
				<input type="text" class="textbox3" name="full_name"  tabindex="1" value="<?php echo set_value('full_name'); ?>"><br clear="all"><br>

				<?php echo form_error('email'); ?>
				<label>Email </label>
				<input type="text" class="textbox3" name="email" tabindex="2" value="<?php echo set_value('email'); ?>" ><br clear="all"><br>

				<?php echo form_error('password'); ?>
				<label style="padding:0px;">Create Password </label>
				<input type="password" class="textbox3" tabindex="3" name="password" value="<?php echo set_value('password'); ?>"  ><br clear="all"><br>

				<?php echo form_error('mobile'); ?>
				<label>Mobile No.</label>
				<input type="text" class="textbox3" tabindex="4" name="mobile" value="<?php echo set_value('mobile'); ?>"  ><br clear="all"><br>
				<input type="checkbox" name="checkbox_terms" checked=""> I agree with <a href="http://www.trymytutor.com/info/terms_and_conditions">terms and condition</a>
				<input type="submit" name="get_in" class="regibtn" tabindex="6" value="Register">
			</form>
		</div>
	</div>
	<aside class="innerbottom"></aside>
	</section>
</div>
<script type="text/javascript">
$(document).ready(function(){
	$(".regibtn").click(function(){
		$(this).css('color','#AFAFAF');
	});
	$('#frm_tutor_register').submit(function(){
	    	$(this).children('input[type=submit]').prop('disabled', true);
		$(this).children('input[type=submit]').css('color', '#AFAFAF');
	});
	
});
</script>
