<div class="col-lg-9">
	<div class="dataTables_info" style="margin-top:8px;font-size:16px;" ><?php echo $total_results; ?></div>
	<div class="dataTables_paginate paging_bootstrap pagination">
		<ul>
			<input type="hidden" name="total_pages" id="total_pages" value="<?php echo $pages; ?>">
			<li class=""><a href="#frm_search_tutor" onclick="tutor_pager(1)"><- First</a></li>
			<?php for($i =1; $i<=$pages ; $i++){  ?>
			<li class="tutor_page_block tutor_page_no_block_<?php echo $i; ?> <?php if(($i>$page_no+2) || ($i<$page_no-2)) echo 'dn'; ?> "><a href="#send_inquiry_sms" onclick="tutor_pager(<?php echo $i; ?>)"><?php echo $i; ?></a></li>
			<!-- <li class="lead_page_block"><a href="#frm_search_tutor" onclick="tutor_pager(<?php echo $i; ?>)"><?php echo $i; ?></a></li> -->
			<?php } ?>
			<li class=" "><a href="#frm_search_tutor" onclick="tutor_pager(<?php echo $pages; ?>);">Last -></a></li>
			</li>
		</ul>
	</div>
</div>
<style type="text/css">
	.m5{
		margin: 2px 2px 2px 2px;
		font-size: 12px;
	}
</style>
<div class="adv-table" id="listing_only_result">
	<!-- <form name="frm_delete_tutors" id="frm_delete_tutors" method="post" action="bulkDeleteTutors"> -->
	<table  class="display table table-bordered table-striped" id="tutor-listing">
		<thead>
			<tr>
				<th style="width:15px;"><input type="checkbox" name="select_all_result" class="check_all"></th>
				<th style="width:25px;">Id</th>
				<th>Name</th>
				<th class="col-lg-3">Education</th>
				<th class="col-lg-3">Performance</th>
				<th class="col-lg-1">Contact No</th>
				<th class="col-lg-1">Hourly Rate</th>
				<th class="col-lg-2">Residential Area</th>
				<th class="col-lg-1">Gender</th>
				<th class="col-lg-1">Experience</th>
				<th class="col-lg-1">Membership</th>
				<th class="col-lg-1">English</th>
				<th class="col-lg-1">Priority</th>
				<th class="col-lg-1">Distance(In KMs)</th>
				<th style="width:15px;"><!-- <input type="checkbox" class="chk_delete_all"> -->Del</th>
			</tr>
		</thead>
		<tbody>
			
			<?php foreach($tutors as $tutor){ 
				if($tutor["profile_pic_name"])
					$image_path = base_url()."avatar/".$tutor["profile_pic_name"];
				else 
					$image_path = "";
			?>
			<tr>
				<td>
					<input type='checkbox' class='tutor_check' name='selected_tutor[]' mobile-no='<?php echo $tutor["mobile"]; ?>,' value='<?php echo $tutor["tutor_id"]; ?>' data-tutor-id='<?php echo $tutor["tutor_id"]; ?>' data-mobile='<?php echo $tutor["mobile"]; ?>' data-name='<?php echo htmlspecialchars($tutor["name"], ENT_QUOTES); ?>' data-area='<?php echo htmlspecialchars($tutor["tutor_area_name"], ENT_QUOTES); ?>' onClick="addmobileformessage(this); if(typeof updateWhatsAppSelectedCount==='function'){ updateWhatsAppSelectedCount(); }">
				</td>
				<td><?php echo $tutor["tutor_id"]; 
					if($tutor["from_website_flg"]  == 1){
						?> 
						<span class="label label-info">T ( <?php echo $tutor["website_tutor_id"]; ?> ) </span>
						<?php
					}
				?></td>
				<td> 
					<a data-tutor-image="<?php echo $image_path; ?>" class="hover-profile-pic" id="hover-profile-pic-<?php echo $tutor["tutor_id"]; ?>" href='<?php echo base_url()."tutors/display_profile?id=".$tutor["tutor_id"]; ?>' target="_blank" ><?php echo $tutor["name"]; ?></a>
				</td>
				<td><?php echo implode(",",array_unique(explode("|",$tutor["degree_list"]))); ?></td>
				<td><?php if(isset($performance[$tutor['tutor_id']])) {
						echo "<span class='label label-success m5'>".$performance[$tutor['tutor_id']]['confirmed']."</span>"; 
						echo "<span class='label label-warning m5'>".$performance[$tutor['tutor_id']]['not_confirm']."</span>"; 
						echo "<span class='label label-danger m5'>".$performance[$tutor['tutor_id']]['demo_given']."</span>"; 
						echo "<span class='label label-info m5'>".$performance[$tutor['tutor_id']]['payment_hour']."</span>";
						
					} ?></td>
				<td><?php echo ($tutor['mobile'])?("***".substr($tutor['mobile'], 3)):"No Number"; ?>
					<?php if(!empty($tutor['mobile'])) { ?>
						<a href="javascript:void(0);" onclick="openSingleTutorWhatsApp('<?php echo $tutor['mobile']; ?>', '<?php echo htmlspecialchars($tutor['name'], ENT_QUOTES); ?>', <?php echo $tutor['tutor_id']; ?>)" title="Notify this Tutor on WhatsApp" class="btn btn-xs btn-success pull-right" style="background:#25D366;border-color:#1ebe5d;padding:1px 5px;color:#fff;"><i class="icon-phone"></i> WA</a>
					<?php } ?>
				</td>
				<td><?php echo $tutor["hourly_rate"]; ?></td>				
				<td><?php echo $tutor["tutor_area_name"]; ?></td>			
				<td><?php echo $tutor["gender"]; ?></td>
				<td><?php $exp_years = date('Y')-$tutor["teaching_since"]; echo $exp_years; ?></td>
				<td><?php if($tutor["paid_member"] == 1) echo '<span class="label label-success">Paid</span>'; else echo '<span class="label label-danger">Not Paid</span>'; ?></td>
				<td><?php 
							if(empty($tutor["english_fluency"])){ echo "N/A"; }
							else if($tutor["english_fluency"] == "Good"){ echo '<span class="label label-success">Good</span>';  }
							else if($tutor["english_fluency"] == "Average"){ echo '<span class="label label-info">Average</span>'; }
							else if($tutor["english_fluency"] == "Poor"){ echo '<span class="label label-danger">Poor</span>'; }
					 ?></td>
				<td><?php echo $tutor["priority"]; ?></td>
				<td><?php if(!empty($distancepincodes[$tutor["area_id"]])) echo round($distancepincodes[$tutor["area_id"]],1,PHP_ROUND_HALF_UP); else echo "0"; ?></td>
				<td>
					<button type='button' class='btn btn-xs btn-danger' onclick="deleteTutorEntry(<?php echo $tutor["tutor_id"]; ?>,this);"><i class="icon-trash"></i></button>
				</td>
			</tr>
			<?php } ?>
			<!-- <tr>
				<td colspan="13">
					<input class="btn btn-sm btn-danger pull-right" type="submit" value="Bulk delete">
				</td>				
			</tr> -->
		</tbody>                        
	</table>

			</form>
</div>
<div class="col-lg-12">
	<div class="dataTables_info" style="margin-top:8px;font-size:16px;"><?php echo $total_results; ?></div>
	<div class="dataTables_paginate paging_bootstrap pagination">
		<ul>
			<!-- <input type="hidden" name="total_pages" id="total_pages" value="<?php echo $pages; ?>"> -->
			<li class=""><a href="#frm_search_tutor" onclick="tutor_pager(1)"><- First</a></li>
			<?php for($i =1; $i<=$pages ; $i++){  ?>
			<li class="tutor_page_block tutor_page_no_block_<?php echo $i; ?> <?php if(($i>$page_no+2) || ($i<$page_no-2)) echo 'dn'; ?> "><a href="#send_inquiry_sms" onclick="tutor_pager(<?php echo $i; ?>)"><?php echo $i; ?></a></li>
			<?php } ?>
			<li class=" "><a href="#frm_search_tutor" onclick="tutor_pager(<?php echo $pages; ?>);">Last -></a></li>
			</li>
		</ul>
	</div>
</div>
<script type="text/javascript">
$(document).ready(function(){
	$('.tutor_page_no_block_'+<?php echo $page_no; ?>).addClass("active");
	$('.hover-profile-pic').qtip({
		show: {
			delay: 10
		},
		style: {
			classes: 'qtip-bootstrap qtip-shadow',
			width:300
		},
		content: {
			text:  function(event, api){
				var  tutor_image_path = $(this).attr('data-tutor-image');
				if(tutor_image_path)
					return '<img src="'+tutor_image_path+'" style="width:200px;height:200px;" alt="No image found!" />';
				else 
					return 'No image found!';
			}
		}
	});
});
function tutor_pager(page_no){
	$("#tutor_search_page_no").val(page_no);
	$("#frm_search_tutor").submit();
	$('.tutor_page_block').removeClass("active");
	$('.tutor_page_block').hide();  
	$('.tutor_page_no_block_'+page_no).addClass("active");
}
function deleteTutorEntry(tutor_id,obj){
	if (confirm("Are you sure?") == true) {
        $.ajax({
			type: "POST",
			url: getBaseUrl()+"tutors/bulkDeleteTutors",
			data: {tutor_id:tutor_id},
			success: function(data){
				$(obj).parent().parent().remove();
				alert("Tutor profile deleted");
			}
		});
    } 
	
}
initTutor();
</script>