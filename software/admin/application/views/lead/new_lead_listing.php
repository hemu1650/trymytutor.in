<?php foreach($leads as $lead){ ?> 
	<?php 
			$status_color = "";
			if(!empty($lead['status_ids'])){
				$res = explode(",",$lead['status_ids']);
					if(in_array(15, $res)) { // Payment
						$status_color = "#d6d6f9";
					} else if(in_array(3, $res)) { // Confirmed`
							$status_color = "#ADFC9F";
					} else if(in_array(10, $res)) { // hired another
						$status_color = "#FCC7C7";
					} else if(in_array(2, $res)){ // Assgined 
						 $status_color = "#fdfc99";
					} else if(in_array(11, $res)) { // Junk Lead
						$status_color = "#FCC7C7";
					} else if(in_array(12, $res)) { // Tutor
						$status_color = "#FCC7C7";
					}  else if(in_array(13, $res)) { // Duplicate
						$status_color = "#FCC7C7";
					} else if(in_array(14, $res)) { // Low Budget
						$status_color = "#FCC7C7";
					}else {
						if(in_array(4, $res) && in_array(1, $res)){
							$occurances = array_count_values($res);
							if($occurances[4]+$occurances[1] == count($res))
								$status_color = "#FFF";
							else 
								$status_color = "#fdfc99";
							
						} else if(in_array(4, $res)){
							$occurances = array_count_values($res);
							if($occurances[4] == count($res))
								$status_color = "#FFF";
							else 
								$status_color = "#fdfc99";

						} else if(in_array(1, $res)){
							$occurances = array_count_values($res);
							if($occurances[1] == count($res))
								$status_color = "#FFF";
							else 
								$status_color = "#fdfc99";
						}
						else 
							$status_color = "#fdfc99";
					}  
			} else {
				$status_color = "#FFF";
			}
	?>
	<tr>                        
			<!-- <td style="background:<?php echo $status_color; ?>">
			</td> -->
			<tr style="cursor:pointer;background-color:<?php echo $status_color; ?>">
		 <!--  <td class="center">
				<img  src="<?php echo base_url(); ?>assets/advanced-datatable/examples/examples_support/details_open.png">
				<img onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);$(this).toggle();$(this).prev().toggle();" src="<?php echo base_url(); ?>assets/advanced-datatable/examples/examples_support/details_close.png" class="dn"></td> -->
			<td onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);"><?php
						if(date("d-M-Y",$lead['created_date']) == date("d-M-Y")) 
							echo date("H:i",$lead['created_date']); 
						else 
							echo date("d-m-y H:i",$lead['created_date']); 
					?>
					<br clear="all">
					<span class="badge pull-left"><?php echo $lead['lead_id']; ?></span>
					<?php if($lead['source_id'] ==2){ ?> <span class="badge bg-primary pull-right">J</span><?php } ?>
					<?php if($lead['source_id'] ==1){ ?> <span class="badge bg-info pull-right">T</span><?php } ?>
					<?php if($lead['source_id'] ==3){ ?> <span class="badge bg-danger pull-right">G</span><?php } ?>
					<?php if($lead['source_id'] ==4){ ?> <span class="badge bg-warning pull-right">F</span><?php } ?>
			</td>
			<td  onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);" style="">
				<b>
					<?php echo $lead['lead_from']; ?>
				</b>
				<?php if($lead['total_similar_lead'] >1) { ?>
				<span class="badge bg-warning pull-right"><?php echo $lead['total_similar_lead']; ?></span>
				<?php } ?>
			</td>
			<td onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);" ><?php echo $lead['mobile']; ?></td>
			<td onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);"><?php echo $lead['subject']; ?></td>
			<td onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);"><?php echo $lead['lead_class']; if(!empty($lead['edu_board'])){ echo " (".$lead['edu_board'].")"; }  ?></td>
			<td onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);"><?php echo $lead['pincodes']; ?></td>
			<td onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);"><?php echo $lead['rate']; ?></td>
			<td onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);"><?php if($lead['demo_time']) echo  date("d F y h:i A",$lead['demo_time']); ?> </td>
			<td onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);"><?php echo $lead['remarks']; ?> </td>
			<td onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);"><?php echo $lead['assign_user_id']; ?> </td>
			<td>
				<a data-toggle="modal" id="btn_add_lead" class="btn btn-xs btn-info " onclick="edit_lead(<?php echo $lead['lead_id']; ?>,1)" href="#addLead"> <b>View</b> </a>
				<label class="btn-xs btn-success"><input type="checkbox"  name="lead_delete[]"  onClick="shrinkAllLeadDetail();" value="<?php echo $lead['lead_id']; ?>" class="checkbox_bulklead_delete"></label>
				<a title="Lead history" href="<?php echo base_url().'leads/index?search_mobile='.$lead['mobile']; ?>"  onClick="show_similar_leads(<?php echo $lead['mobile']; ?>);"><i class="icon-search"></i></a>
				<a title="Create duplicate lead" href="#main-content" onClick="DuplicateLead(<?php echo $lead['lead_id']; ?>);" ><i class="icon-copy"></i></a>
			</td>
			</tr>
			
			<tr id="lead_extra_detail_<?php echo $lead['lead_id']; ?>" class="dn assignment_detail details" style="background:#EEEEEE !important;">
				<td colspan="3" style="width:200px;">
						<?php if($lead['remarks']) { ?>
							<span><b>Remarks</b>   : <?php echo $lead['remarks']; ?></span><br />
						<?php } ?>
						<?php if($lead['regular_class_time']) { ?>
							<span><b>Preffered Class Time</b>   : <?php echo $lead['regular_class_time']; ?></span><br />
						<?php } ?>
						<?php if($lead['landline']){ ?>
							<span><b>Landline No</b> : <?php echo $lead['landline']; ?></span><br />
						<?php } ?>
						<?php if($lead['preffered_gender']){ ?>
							<span><b>Gender Preference</b> : <?php if($lead['preffered_gender'] == "M" ) echo "Male"; else if ($lead['preffered_gender'] == "F" )echo "Female"; else echo "None"; ?></span><br />
						<?php } ?>
						<?php if($lead['student_gender']){ ?>
							<span><b>Student Gender</b> : <?php if($lead['student_gender'] == "M" ) echo "Boy"; else if ($lead['student_gender'] == "F" )echo "Girl"; else echo "None"; ?></span><br />
						<?php } ?>
						<?php if($lead['address']){ ?>
							<span><b>Address</b>   : <?php echo $lead['address']; ?></span><br /> 
						<?php } ?>
						<?php if($lead['school']){ ?>
							<span><b>School</b>   : <?php echo $lead['school']; ?></span><br /> 
						<?php } ?>
						<?php 
									$aletrnate_detail = "";
									if($lead['alternate_name']) 
										$aletrnate_detail = $lead['alternate_name'];
									if($lead['alternate_mobile']) 
										$aletrnate_detail .=" ( ".$lead['alternate_mobile']." )";
						?>             
						<?php if($aletrnate_detail) { ?>               
						<span><b>Alternate detail </b>   : <?php echo $aletrnate_detail; ?></span>                              
						<?php } ?>						
						<br />
						<input type="text" name="hd_mobile_number_for_sms_<?php echo $lead['lead_id']; ?>" id="hd_mobile_number_for_sms_<?php echo $lead['lead_id']; ?>" value="<?php echo $lead['mobile']; ?>" data-mobile-number="<?php echo $lead['mobile']; ?>">									
						<select name="txt_sms_template_<?php echo $lead['lead_id']; ?>" id="txt_sms_template_<?php echo $lead['lead_id']; ?>" onClick="javascript:showHideSMSOption(jQuery(this).val(),<?php echo $lead['lead_id']; ?>);">
							<option value="Dear Parent ">Parent</option>
							<option value="DearTeacher ">Teacher</option>
							<option value="DearStudent, ">Student</option>
							<option value="Call back">Call back</option>
							<option value="Parent Link">Parent Link</option>
							<option value="Teacher Link">Teacher Link</option>
							<option value="Payment Options">Payment Options</option>
						</select>
			<div id="send_sms_to_teacher_<?php echo $lead['lead_id']; ?>" class="dn">
				<textarea name="txt_send_sms_box_teacher_<?php echo $lead['lead_id']; ?>" onkeyup="countSMSCharacter(this,'#teacher_sms_char_count_<?php echo $lead['lead_id']; ?>',12)" id="txt_send_sms_box_teacher_<?php echo $lead['lead_id']; ?>" class="col-lg-12" rows="5" ><?php echo $sms_teacher_for_call." ".$lead['lead_from']." ".$lead['mobile']." ".$lead['address']; ?></textarea><br clear="all"><br />
				<span id="teacher_sms_char_count_<?php echo $lead['lead_id']; ?>"></span> Characters	
				<button value="1" type="button" name="save" class="btn btn-success btn-xs pull-right" style="margin-left:5px;" onclick="send_inquiry_sms_to_teacher(<?php echo $lead['lead_id']; ?>);"><i class="icon-location-arrow"></i> Send</button>
				<button type="button" class="btn btn-primary btn-xs pull-right" onclick="countSMSCharacter('#txt_send_sms_box_teacher_<?php echo $lead['lead_id']; ?>','#teacher_sms_char_count_<?php echo $lead['lead_id']; ?>',12)"><i class="icon-keyboard"></i> Calculate</button>
			</div>
			<div id="send_sms_to_parents_<?php echo $lead['lead_id']; ?>">
				<textarea name="txt_send_sms_box_<?php echo $lead['lead_id']; ?>" id="txt_send_sms_box_<?php echo $lead['lead_id']; ?>" onkeyup="countSMSCharacter(this,'#parent_sms_char_count_<?php echo $lead['lead_id']; ?>',12)" id="txt_send_sms_box_<?php echo $lead['lead_id']; ?>" class="col-lg-12" rows="5" ><?php echo $sms_parent_for_tutotr_assigned." ".$lead['subject']; ?></textarea><br clear="all"><br />
				<span id="parent_sms_char_count_<?php echo $lead['lead_id']; ?>"></span> Characters	
				<button value="1" type="button" name="save" class="btn btn-success btn-xs pull-right" style="margin-left:5px;" onclick="send_inquiry_sms_to_parent(<?php echo $lead['lead_id']; ?>);"><i class="icon-location-arrow"></i> Send</button>
				<button type="button" class="btn btn-primary btn-xs pull-right" onclick="countSMSCharacter('#txt_send_sms_box_<?php echo $lead['lead_id']; ?>','#parent_sms_char_count_<?php echo $lead['lead_id']; ?>',12)"><i class="icon-keyboard"></i> Calculate</button>
			</div>
			<div id="send_sms_to_parents_callback_<?php echo $lead['lead_id']; ?>" class="dn">
				<textarea name="txt_send_callback_sms_box_<?php echo $lead['lead_id']; ?>" nkeyup = "countSMSCharacter(this,'#callback_sms_char_count_<?php echo $lead['lead_id']; ?>',0)" id="txt_send_callback_sms_box_<?php echo $lead['lead_id']; ?>"class="col-lg-12" rows="5" ><?php echo $callback_sms_template; ?></textarea><br clear="all"><br />
				<span id="callback_sms_char_count_<?php echo $lead['lead_id']; ?>"></span> Characters 
				<button value="1" type="button" name="save" class="btn btn-success btn-xs pull-right" style="margin-left:5px;" onclick="send_callback_sms_to_parent(<?php echo $lead['lead_id']; ?>);"><i class="icon-location-arrow"></i> Send</button>
				<button type="button" class="btn btn-primary btn-xs pull-right" onclick="countSMSCharacter('#txt_send_callback_sms_box_<?php echo $lead['lead_id']; ?>','#callback_sms_char_count_<?php echo $lead['lead_id']; ?>',0)"><i class="icon-keyboard"></i> Calculate</button>
			</div>
			<div id="send_parent_link_<?php echo $lead['lead_id']; ?>" class="dn">
				<textarea name="txt_parent_link_<?php echo $lead['lead_id']; ?>" id="txt_parent_link_<?php echo $lead['lead_id']; ?>" onkeyup="countSMSCharacter(this,'#parent_link_sms_char_count_<?php echo $lead['lead_id']; ?>',0)" id="txt_parent_link_<?php echo $lead['lead_id']; ?>" class="col-lg-12" rows="5" ><?php echo $parent_link_template; ?></textarea><br clear="all"><br />
				<span id="parent_link_sms_char_count_<?php echo $lead['lead_id']; ?>"></span> Characters	
				<button value="1" type="button" name="save" class="btn btn-success btn-xs pull-right" style="margin-left:5px;" onclick="send_link_sms_to_parent(<?php echo $lead['lead_id']; ?>);"><i class="icon-location-arrow"></i> Send</button>
				<button type="button" class="btn btn-primary btn-xs pull-right" onclick="countSMSCharacter('#txt_parent_link_<?php echo $lead['lead_id']; ?>','#parent_link_sms_char_count_<?php echo $lead['lead_id']; ?>',0)"><i class="icon-keyboard"></i> Calculate</button>
			</div>
			<div id="send_teacher_link_<?php echo $lead['lead_id']; ?>" class="dn">
				<textarea name="txt_teacher_link_<?php echo $lead['lead_id']; ?>" id="txt_teacher_link_<?php echo $lead['lead_id']; ?>" onkeyup="countSMSCharacter(this,'#teacher_link_sms_char_count_<?php echo $lead['lead_id']; ?>',0)" id="txt_teacher_link_<?php echo $lead['lead_id']; ?>" class="col-lg-12" rows="5" ><?php echo $teacher_link_template; ?></textarea><br clear="all"><br />
				<span id="teacher_link_sms_char_count_<?php echo $lead['lead_id']; ?>"></span> Characters	
				<button value="1" type="button" name="save" class="btn btn-success btn-xs pull-right" style="margin-left:5px;" onclick="send_link_sms_to_teacher(<?php echo $lead['lead_id']; ?>);"><i class="icon-location-arrow"></i> Send</button>
				<button type="button" class="btn btn-primary btn-xs pull-right" onclick="countSMSCharacter('#txt_teacher_link_<?php echo $lead['lead_id']; ?>','#teacher_link_sms_char_count_<?php echo $lead['lead_id']; ?>',0)"><i class="icon-keyboard"></i> Calculate</button>
			</div>
			<div id="send_payment_options_<?php echo $lead['lead_id']; ?>" class="dn">
				<textarea name="txt_payment_options_<?php echo $lead['lead_id']; ?>" id="txt_payment_options_<?php echo $lead['lead_id']; ?>" onkeyup="countSMSCharacter(this,'#payment_options_sms_char_count_<?php echo $lead['lead_id']; ?>',0)" id="txt_payment_options_<?php echo $lead['lead_id']; ?>" class="col-lg-12" rows="5" ><?php echo $payment_options_template; ?></textarea><br clear="all"><br />
				<span id="payment_options_sms_char_count_<?php echo $lead['lead_id']; ?>"></span> Characters	
				<button value="1" type="button" name="save" class="btn btn-success btn-xs pull-right" style="margin-left:5px;" onclick="send_payment_options_sms(<?php echo $lead['lead_id']; ?>);"><i class="icon-location-arrow"></i> Send</button>
				<button type="button" class="btn btn-primary btn-xs pull-right" onclick="countSMSCharacter('#txt_payment_options_<?php echo $lead['lead_id']; ?>','#payment_options_sms_char_count_<?php echo $lead['lead_id']; ?>',0)"><i class="icon-keyboard"></i> Calculate</button>
			</div>
				</td>
				<td colspan="8">
						<div id="lead_assingment_detail_<?php echo $lead['lead_id']; ?>">
						</div>
				</td>
				<!-- <td id="lead_assingment_detail_<?php echo $lead['lead_id']; ?>" colspan="7"></td> -->
			</tr>
</tr> 
<?php } ?>
									