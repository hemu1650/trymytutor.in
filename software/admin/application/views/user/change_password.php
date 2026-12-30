<div class="lock-wrapper">
    <form class="form-signin" name="form-change-password" id="form-change-password" action="update_password" method="post">
      <h2 class="form-signin-heading">Change Password</h2>
      <div class="login-wrap">
          <div class="alert alert-block alert-danger fade in dn">
              <button type="button" class="close close-sm" data-dismiss="alert">
                  <i class="icon-remove" onClick="$(this).hide();"></i>
              </button>
          </div>
          <input type="text" class="form-control" placeholder="User ID" name="username"  autofocus>
          <input type="password" class="form-control" placeholder="Current Password" name="password">
          <input type="password" class="form-control" placeholder="New Password" name="new_password">
          <input type="password" class="form-control" placeholder="Confirm New Password" name="confirm_new_password">
          <button class="btn btn-lg btn-login btn-block" type="submit">Update</button>
      </div>
    </form>
</div>
<script type="text/javascript">
$(document).ready(function(){
	$("#form-change-password").validate({
        submitHandler:function(form){
            blockUI();
            var login_data = $(form).serialize();
            $.ajax({
                type: "POST",
                url: "<?php echo site_url('users/update_password'); ?>",
                data: login_data,
                success: function(data){
                	alert(data);
                }
            });
            unBlockUI();
            return false;
        }
    });
});	
</script>