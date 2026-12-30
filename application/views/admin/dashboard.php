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
      <br clear="all">
    <br />
    <form action="deleteBulkLead" method="post">
    <input type="submit" name="bulkdeleteinquiry" value="delete selected" class="profile_picbutton">
    <br clear="all">
    <br />
    <table style="border:1px solid black;color:black;">
      <tr>
          <th></th>
          <th>Name</th>
          <th>Subject</th>
          <th>Mobile</th>
          <th>Message</th>
      </tr>
      <?php foreach($inquiries as $inquiry){ ?>   
      <tr>
          <td><input type="checkbox" name="inquiry_id[]" value="<?php echo $inquiry['inquiry_id']; ?>"></td>
          <td><?php echo $inquiry['name']; ?></td>
          <td><?php echo $inquiry['subject']; ?></td>
          <td><?php echo $inquiry['mobile']; ?></td>
          <td style="width:300px;"><?php echo $inquiry['message']; ?></td>
      </tr>
      <?php } ?>
    </table>
    </form>
    <br />
    	<br />
    <br />
    <br />
    <table style="border:1px solid black;color:black;">
		<tr>
      <th>Delete</th>
      <th>Action</th>
			<th>Tutor Id</th>
			<th>Verified</th>
			<th>Name</th>
			<th>Mobile No.</th>
			<th>Veirfied with mobile</th>
      <th>Verified with mobile selection</th>
			<th>Date of registration</th>

		</tr>	
		<?php foreach($details as $detail){ ?>
		<tr class="border_bottom">
      <form name="confirm_verified_number" class="frm_confirm_verified_number" method="post" action="">
      <td><input type="button" name="delete" value="Delete" onClick="delete_tutor_detail(<?php echo $detail->id; ?>)" class="profile_picbutton" style="background:#FF0033;"></td>
      <td><input type="button" name="submit" value="Save" class="profile_picbutton update_flags"></td>
			<td><?php echo $detail->id; ?></td>
      <td class="dn"><input type="hidden" name="hd_tutor_id" class="tutor_id" value="<?php echo $detail->id; ?>"></td> 
			<td><input type="checkbox" name="tmt_verified" class="tmt_verified" value="<?php echo $detail->id; ?>" <?php if($detail->tmt_verified) echo "checked"; ?>></td>
			<td><?php echo $detail->full_name; ?></td>
			<td><?php echo $detail->sms_alert_no; ?></td>
			<td style="text-align:center;"><?php echo $detail->verify_flg; ?></td>
      <td><input type="checkbox" name="verified_with_mobile" class="verified_with_mobile" value="<?php echo $detail->id; ?>" <?php if($detail->verify_flg) echo "checked"; ?>></td>
			<td><?php echo date('d-m-Y',strtotime($detail->register_date)); ?></td>
      </form>
		</tr>
		<?php } ?>
	</table>
    </div>
    <aside class="innerbottom"></aside>
    </section>
</div>

<style>
tr.border_bottom td {
  border-bottom:1pt solid black;
}
</style>
<script type="text/javascript">
$(document).ready(function(){
   $(".update_flags").click(function(){
      var tutor_id = $(this).parent().parent().find('.tutor_id').val();
      var verified_with_mobile = 0;
      if($(this).parent().parent().find('.verified_with_mobile').is(':checked')){
        verified_with_mobile =1;
      }
      var tmt_verified = 0;
      if($(this).parent().parent().find('.tmt_verified').is(':checked')){
        tmt_verified =1;
      }
      $.ajax({
          type: "POST",
          url: "update_flags",
          data:{hd_tutor_id:tutor_id,verified_mark:tmt_verified,verified_with_mobile:verified_with_mobile},
          success: function(data){
              if(data == 1){
                alert('Saved successfully');
              } else {
                alert('error');  
              }
              
          }
      });
      return false;  
    });
});
function delete_tutor_detail(tutor_id){
  if(confirm('Are you sure?')){
      $.ajax({
        type: "POST",
        url: "delete_tutor",
        data:{tutor_id:tutor_id},
        success: function(data){
            if(data == 1){
              alert('Deleted successfully');
              location.reload();
            } else {
              alert('error');  
            }              
        }
      });
  }
        
}

</script>