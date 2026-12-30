
<br clear="left">
<div id="wrapper">
	<section class="middle">
	<div class="innerbox">
		<aside class="innertop"></aside>
		<div class="innermid">
			<div class="inright" style="width:855px;">
				<?php if($success_msg == 1) { ?>
					<br clear="all"><br><br>
					<label style="width:520px;" >Your password reset successfully.</label>
					<br clear="all"><br>
					<br clear="all">
					<a class="profile_picbutton" href="<?php echo base_url(); ?>tutor/login">Go to login page</a>
					<br><br><br><br><br>
					<br><br><br><br><br><br><br><br><br><br><br>
					<!-- <label style="width:520px;" >You are logout please login now.</label>
					<br clear="all"><br> -->

				<?php } else { ?>

				<h2>Reset Password</h2>
				<bdo>New Password must contain atleast 6 character.</bdo><br clear="all">
				<form name="frm_reset_password" action="reset_password" method="post" id="frm_reset_password">
					<label style="width:220px;">Enter Current Password </label><input type="password" class="textbox3" name="txt_old_password" value="<?php echo $old_password; ?>" id="txt_old_password" tabindex="1"><?php if(!empty($error)) {
						?><span class="error"> Your current password was incorrect. </span> <?php 
					} ?><br clear="all"><br/>
					<label style="width:220px;">Enter New Password </label><input type="password" class="textbox3" name="txt_new_password" value="<?php echo $new_password; ?>" id="txt_new_password" tabindex="2"><br clear="all"><br/>
					<label style="width:220px;">Re-enter New Password </label><input type="password" class="textbox3" name="txt_re_enter_new_password" value="<?php echo $re_enter_new_password; ?>" id="txt_re_enter_new_password" tabindex="3"><br clear="all"><br/>
					<input type="submit" name="set_new_password" style="margin-left:365px;" class="regibtn fl-left" tabindex="3" value="Set New Password">
				</form>
				<?php } ?>					
			</div>					
		</div>
		<aside class="innerbottom"></aside>
	</div>
	</section>
</div>