<style type="text/css">
/* For modal stretchening issues*/ 
body.modal-open {
overflow-y: scroll;
margin: 0;
}

.modal {
overflow: hidden;
}
</style>
<div id="contentholder">
	<section id="main-content" class="login-wrap">
		<section class="wrapper">
					<section class="panel">
						<header class="panel-heading" style="border-bottom:1px solid #808080;">
							New Lead Listing
						</header>
						<div class="panel-body">
							<div>
								<form name="frm_add_leads" id="frm_add_leads" method="post" action="">
								<div>
									<div class="col-lg-6 fl">
											<label class="col-lg-3 col-sm-2 control-label" for="name">Name</label>
											<div>
													<div class="col-lg-5"><input type="text"  name="lead_from" class="form-control" value="" id="add_lead_from"></div>
													<div class="col-lg-4"><input type="text"  name="mobile_number" class="form-control" value="" id="add_mobile_number" placeholder="mobile number"></div>
											</div>
											<br clear="all"><br/>
											<label class="control-label col-lg-3">Locality</label>
											<div class="col-lg-9"><input type="text" name="lead_pincodes" id="lead_pincodes"  class="form-control"></div>
											<br clear="all"><br/>
											<label class="col-lg-3 col-sm-2 control-label" for="address">Address</label>
											<div class="col-lg-9">
													<textarea name="address" id="add_address" rows="1" class="form-control"></textarea>
											</div>
											<br clear="all"><br/>
											<label class="col-lg-3 col-sm-2 control-label" for="time">Demo Time</label>                       
											<div class="col-lg-9">
													<div  class="input-group date tmt_date_time_picker">
															<input type="text" class="form-control" readonly="" id="add_demo_time" name="demo_time" size="16">
															<div class="input-group-btn">
																	<button type="button" class="btn btn-info date-set"><i class="icon-calendar"></i></button>
															</div>
													</div>
											</div>   
											<br clear="all"><br/>
											<label class="col-lg-3 col-sm-2 control-label" for="time">Preffered Class Time</label>                       
											<div class="col-lg-9">
													<input type="text" class="form-control"  id="add_regular_class_time" name="regular_class_time" size="16">
											</div>
											<br clear="all"><br/>
												<label class="col-lg-3 col-sm-2 control-label" for="Landline">Land Line</label>
												<div class="col-lg-9">
														<input type="text"  name="landline" id="add_landline" class="form-control" value="">
												</div> 
												<br clear="all"><br/>
												<div>
														<label class="col-lg-3 col-sm-2 control-label" for="Landline">Alternate</label>
														<div class="col-lg-5"><input type="text" name="alternate_name" id="add_alternate_name" class="form-control" value="" ></div>
														<div class="col-lg-4"><input type="text" name="alternate_mobile" id="add_alternate_mobile" class="form-control" value="" placeholder="Alternate Number"></div>
												</div>
											</div>   
									</div>
									<div class="col-lg-6 fl">
											<label class="col-lg-3 col-sm-2 control-label" for="">Class</label>
											<div>
												<div class="col-lg-4">
														<input type="text"  name="class" id="add_lead_class" class="form-control" value="" autocomplete="off">
												</div>
												<div class="col-lg-2">
														<input type="text"  name="edu_board" placeholder="board" id="add_edu_board" class="form-control" value="" autocomplete="off">
												</div>
												<div class="col-lg-3"><input type="radio" name="student_gender" id="add_student_gender_boy" value="M" > Boy <input type="radio" name="student_gender" id="add_student_gender_girl" value="F"> Girl &nbsp;<input type="radio" name="student_gender" value="" > Any</div> 
											</div>
											<br clear="all"><br/>
											<label class="col-lg-3 col-sm-2 control-label" for="Subject">Subject</label>
											<div class="col-lg-9">
													<input type="text"  name="subject" id="lead_subject" class="form-control" value="">
											</div>
											<br clear="all"><br/>
											<label class="col-lg-3 col-sm-2 control-label" for="School">School</label>
											<div class="col-lg-9">
													<input type="text"  name="school" id="lead_school" class="form-control" value="">
											</div>
											<br clear="all"><br/>
											<label class="col-lg-3 col-sm-2 control-label" for="rate">Rate</label>
											<div>
													<div class="col-lg-5"><input type="text" id="add_lead_hourly_rate" name="rate" class="form-control" value=""></div>
													<div class="col-lg-4"><b>Preffered</b> : <input type="radio" name="preffered_gender" id="add_preferred_gendr_male" value="M" > Male <input type="radio"  id="add_preferred_gendr_female" name="preffered_gender" value="F"> Female &nbsp;<input type="radio" name="preffered_gender" value=""> Any</div>
													<!-- <div class="col-lg-">
													<label><input type="checkbox" onclick="$('.optional_lead_fields').toggle();">Optional</label>
											</div> -->
											</div>
											<br clear="all"><br/>
											<label class="control-label col-lg-3">Source</label>
											<div class="col-lg-5">
												<select name="lead_source" id="lead_source_add"  class="form-control">
													<option value="0">Select</option>
													<option value="1">Trymytutor Website (1)</option>
													<option value="2">Just Dial (2)</option>
													<option value="3">Google Ads (3)</option>
													<option value="4">Facebook (4)</option>
													<option value="5">Refer By Friend (5)</option>
													<option value="6">Refer By Tutor (6)</option>
													<option value="1001">Other (1001)</option>
												</select>
											</div>             
											<div class="col-lg-4">
												<input type="text" name="other_refrence" id="other_refrence_add"  value="" class="dn form-control">
											</div>  
											<br clear="all"><br/>
											<div class="optional_lead_fields">
												<label class="col-lg-3 col-sm-2 control-label" for="remarks">Remarks</label>
												<div>
														<div class="col-lg-9">
															<textarea name="remarks" id="add_remarks"  rows="1" class="form-control" maxlength="500"></textarea>
														</div>
												</div>
											</div>
											<br clear="all"><br/>
											<label class="col-lg-3 col-sm-2 control-label" for="time">Lead Create Time</label>                       
											<div class="col-lg-9">
													<div  class="input-group date tmt_date_time_picker">
													<div class="input-group-btn">
																	<button type="button" class="btn btn-info date-set"><i class="icon-calendar"></i></button>
															</div>
															<input type="text" class="form-control" readonly="" id="lead_create_time" name="lead_create_time" size="16">
															
													</div>
											</div>  
									 </div>
								</div>
								<div class="pull-right" style="margin-top:15px;" >
									<button class="btn btn-success" name="save" type="submit" value="1"><i class="icon-save"></i> Save</button>
									<button class="btn btn-warning" name="btn_save_search" id="btn_save_search" type="submit" value="2"><i class="icon-search"></i> Save & Search1</button>
									<button onclick="$('#frm_search_tutor')[0].reset();" value="Reset" class="btn btn-primary" type="reset"><i class="icon-undo"></i> Reset</button>
								</div>
								</form>
							</div>                
							<br clear="all">
							<div class="alert alert-success dn" >                
									<button type="button" class="close close-sm" data-dismiss="alert">
											<i class="icon-remove"></i>
									</button>
									<strong>Well done!</strong> Lead Saved Successfully.
									<br />
							</div> 
							<br clear="all">
							<?php $pages = ceil($total_leads/$per_page_record); ?>
							<!-- lead search form -->
							<form action="" method="post" name="frm_new_lead_search" id="frm_new_lead_search">
								<input type="hidden" name="lead_search_page_no" id="lead_search_page_no" value="1"> 
								<input type="hidden" name="lead_total_pages" id="lead_total_pages" value="<?php echo $pages; ?>"> 
								<label class="control-label pull-left">Start </label>
								<div class="col-lg-2">
										<div  class="input-group date tmt_date_time_picker">
												<input type="text" class="form-control" readonly="" name="lead_search_start" size="16" value="">
												<div class="input-group-btn">
														<!-- <button type="button" class="btn btn-danger date-reset"><i class="icon-remove"></i></button> -->
														<button type="button" class="btn btn-info date-set"><i class="icon-calendar"></i></button>
												</div>
										</div>
								</div>   
								<label class="control-label pull-left">End </label>
								<div class="col-lg-2">
										<div  class="input-group date tmt_date_time_picker">
												<input type="text" class="form-control" readonly="" name="lead_search_end" size="16" value="">
												<div class="input-group-btn">
														<!-- <button type="button" class="btn btn-danger date-reset"><i class="icon-remove"></i></button> -->
														<button type="button" class="btn btn-info date-set"><i class="icon-calendar"></i></button>
												</div>
										</div>
								</div> 
								<div class="col-lg-2">
									<select class="form-control" name="lead_search_custom_field" id="lead_search_custom_field">
										<option value="all">All</option>
										<option value="lead_from">Name</option>
										<option value="mobile">Mobile Number</option>
										<option value="lead_class">Class</option>
										<option value="subject">Subject</option>
										<option value="pincodes">Area</option>
										<option value="source_id">Source</option>
									</select>
								</div> 
								<div class="col-lg-1">
									<select class="form-control" name="lead_search_custom_likewise" id="lead_search_custom_likewise">
										<option value="like">Like</option>
										<option value="start_with">Start from</option>
										<option value="ends_with">Ends with</option>
									</select>
								</div> 
								<div class="col-lg-2">
									<input type="text" class="form-control" name="lead_search_custom_value" id="lead_search_custom_value" value="<?php if(!empty($search_with_mobile)) echo $search_with_mobile; ?>" placeholder="Search Criteria" >
								</div> 
								<div class="col-lg-2">
									<select class="form-control" name="lead_search_custom_order_by" id="lead_search_custom_order_by">
										<option value="created_date">Lead Date</option>
										<option value="demo_time">Demo Time</option>                    
									</select>
								</div> 
								<br clear="all">
								<br/>
								<div class="col-lg-2">
									<select class="form-control" name="lead_search_custom_order_type" id="lead_search_custom_order_type">
										<option value="DESC">Descending</option>
										<option value="ASC">Ascending</option>
									</select>
								</div> 
								<button value="1" type="submit" id="btn_lead_search" onclick="new_leads_pager(1);" name="btn_lead_search" class="btn btn-warning"><i class="icon-search"></i> Search</button>
								<!-- <button type="reset" class="btn btn-primary" value="Reset" onclick="reset_search();"><i class="icon-undo"></i> Reset</button> -->
								<button type="reset" class="btn btn-info" value="Reset" onclick="$('#frm_new_lead_search').submit();"><i class="icon-refresh"></i> Refresh</button>
							</form>  
							<!-- lead search form end -->
							<form name"lead_bulk_delete" id="lead_bulk_delete" action="" method="post">
							<table class="display table table-bordered" id="table_lead_listing">
									<thead>
											<tr>
												<div class="row">
													<div class="col-lg-6">  
														<!-- <div class="dataTables_info" id="editable-sample_info">Showing 1 to 5 of 12 entries</div> -->
													</div>
													<div class="col-lg-12">
														<div class="dataTables_paginate paging_bootstrap pagination">
															<ul>
																<li class=""><a href="#" onclick="new_leads_pager(1)"><- First</a></li>
																<?php for($i =1; $i<=$pages ; $i++){  ?>
																<li class="lead_page_block lead_page_no_block_<?php echo $i; ?> <?php if($i>6) echo 'dn'; ?> "><a href="#frm_lead_search" onclick="new_leads_pager(<?php echo $i; ?>)"><?php echo $i; ?></a></li>
																<?php } ?>
																<li class=" "><a href="#" onclick="new_leads_pager(<?php echo $pages; ?>);">Last -></a></li>
																</li>
															</ul>
														</div>
													</div>
												</div>
											</tr>
											<tr>
												<!-- <th style="width:3px !important;"></th> -->
												<th id="head_lead_date" class="col-lg-1 sorting">Date <input type="hidden" name="lead_date_sorting_order" id="lead_date_sorting_order" value="asc"></th>
												<th>Lead From</th>
												<th>Mobile</th>
												<th>Subject</th>
												<th>Class</th>
												<th class="col-lg-2" >Pincodes</th>
												<th>Rate</th>
											<!-- id="head_demo_time" -->  
												<th class="sorting col-lg-2">Demo Time <input type="hidden" name="demo_time_order" id="demo_time_order" value="asc"></th>
												<th class="col-lg-1">Remarks</th>
												<th class="col-lg-1">Assign To</th>
												<th class="col-lg-1">Action</th>
											</tr>
									</thead>
									<tbody id="lead_listing_rows">
									<?php foreach($leads as $lead){ ?> 
										<?php 
												$status_color = "";
												if(!empty($lead['status_ids'])){
													$res = explode(",",$lead['status_ids']);
														if(in_array(15, $res)) { // Payment Done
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
													<a href="<?php echo base_url().'leads/index?search_mobile='.$lead['mobile']; ?>"  onClick="show_similar_leads(<?php echo $lead['mobile']; ?>);"><i class="icon-search"></i></a>
													<a href="#main-content" onClick="DuplicateLead(<?php echo $lead['lead_id']; ?>);" ><i class="icon-copy"></i></a>
												</td>
												</tr>
												
												<tr id="lead_extra_detail_<?php echo $lead['lead_id']; ?>" class="dn assignment_detail details" style="background:#EEEEEE !important;">
													<td colspan="3" style="width:200px;">
															<?php if($lead['remarks']) { ?>
																<span><b>Remarks</b>   : <?php echo $lead['remarks']; ?></span><br />
															<?php } ?>
															<?php if($lead['regular_class_time']) { ?>
																<span><b>Regular Class Time</b>   : <?php echo $lead['regular_class_time']; ?></span><br />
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
									</tbody>
							</table>
							<br clear="all">
							<div class="col-lg-12">
								<div class="dataTables_paginate paging_bootstrap pagination">
									<ul>
										<li class=""><a href="#" onclick="new_leads_pager(1)"><- First</a></li>
										<?php for($i =1; $i<=$pages ; $i++){  ?>
										<li class="lead_page_block lead_page_no_block_<?php echo $i; ?> <?php if($i>6) echo 'dn'; ?> "><a href="#frm_lead_search" onclick="new_leads_pager(<?php echo $i; ?>)"><?php echo $i; ?></a></li>
										<?php } ?>
										<li class=" "><a href="#" onclick="new_leads_pager(<?php echo $pages; ?>);">Last -></a></li>
										</li>
									</ul>
								</div>
							</div>
							<br clear="all">
						 <button type="submit" class="btn btn-sm btn-danger pull-right"><i class="icon-trash"></i> Bulk delete</button>
						</form>
						</div>
				</section>
		</section>
	</section>

</div>
<div aria-hidden="true" aria-labelledby="myModalLabel" role="dialog" tabindex="-1" id="addLead" class="modal fade" data-backdrop="static">
	<div class="modal-dialog" style="width:80%;">
			<div class="modal-content" style="height:600px;overflow:auto;">
					<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
							<button type="button" class="autoclose dn" data-dismiss="modal" aria-hidden="true">&times;</button>
							<h4 class="modal-title">Edit Lead</h4>
					</div>
					<div class="modal-body">

						<!-- <div class="" >
							<div class="btn-group clearfix " style="margin-bottom:10px;">
										<button id="btn_add_lead_assignment" class="btn green btn-success" type="button">
												Add New <i class="icon-plus"></i>
										</button>
							</div>
							<br clear="all" >
							<form name="frm_lead_assignment" id="frm_lead_assignment" action="" method="post">
								<input type="hidden" name="hd_lead_id" id="hd_lead_id" class="hd_lead_id" value="">
								<table class="table  table-hover table-bordered" id="table_lead_assignments">
									<tr>
											<th>Reply From</th>
											<th>Report</th>
											<th>Status</th>
											<th>Action</th>
									</tr>
								</table>
							</form>
						</div>
						<br clear="all"><br /> -->
						<form name="frm_update_new_leads" id="frm_update_new_leads" method="post" action="">
						<input type="hidden" name="hd_lead_id" id="hd_lead_id" value="" class="hd_lead_id">
						<div class="col-lg-6 fl">
								<label class="col-lg-3 col-sm-2 control-label" for="name">Name</label>
								<div class="col-lg-9">
										<div class="col-lg-7"><input type="text"  name="lead_from" id="lead_from" class="form-control" value=""></div>
										<div class="col-lg-5"><input type="text"  name="mobile_number" id="mobile_number" class="form-control" value="" placeholder="mobile number"></div>
								</div>
								<br clear="all"><br/>
								<label class="control-label col-lg-3">Pincode</label>
								<div class="col-lg-9"><input type="text" name="lead_pincodes" id="lead_pincodes_edit"  class="form-control"></div>
								<br clear="all"><br/>
								<label class="col-lg-3 col-sm-2 control-label" for="address">Address</label>
								<div class="col-lg-9">
										<textarea name="address" id="address" rows="1" class="form-control"></textarea>
								</div>
								<br clear="all"><br/>
								<label class="col-lg-3 col-sm-2 control-label" for="time">Time</label>                       
								<div class="col-lg-9">
										<div class="input-group date tmt_date_time_picker">
												<input type="text" class="form-control" readonly="" id="demo_time" name ="demo_time" size="16">
												<div class="input-group-btn">
														<button type="button" class="btn btn-info date-set"><i class="icon-calendar"></i></button>
												</div>
										</div>
								</div>   
								<br clear="all"><br/>
								<label class="col-lg-3 col-sm-2 control-label" for="time">Regular Class Time</label>                       
								<div class="col-lg-9">
										<div  class="input-group date tmt_date_time_picker">
												<input type="text" class="form-control" readonly="" id="regular_class_time" name="regular_class_time" size="16">
												<div class="input-group-btn">
														<button type="button" class="btn btn-info date-set"><i class="icon-calendar"></i></button>
												</div>
										</div>
								</div>   
								<div class="">
									<br clear="all"><br/>
									<label class="col-lg-3 col-sm-2 control-label" for="Landline">Land Line</label>
									<div class="col-lg-9">
											<input type="text"  name="landline" id="landline" class="form-control" value="">
									</div>        
								</div>       
								<div class="">
									<br clear="all"><br/>   
									<div>
											<label class="col-lg-3 col-sm-2 control-label" for="Landline">Alternate</label>
											<div class="col-lg-5"><input type="text" name="alternate_name" id="alternate_name" class="form-control" value="" ></div>
											<div class="col-lg-4"><input type="text" name="alternate_mobile" id="alternate_mobile" class="form-control" value="" placeholder="Alternate Number"></div>
									</div>
								</div>
								<br clear="all">
						</div>
						<div class="col-lg-6 fl">
							<label class="col-lg-2 col-sm-2 control-label" for="">Class</label>
							<div>
								<div class="col-lg-5">
										<input type="text"  name="class" id="class" class="form-control" value="" autocomplete="off">
								</div>
								<div class="col-lg-5"><input type="radio" name="student_gender" id="student_gender_male" value="M" > Boy <input type="radio" name="student_gender" value="F" id="student_gender_female"> Girl &nbsp;<input type="radio" name="student_gender"  value="" >Any</div> 
							</div> 
							<br clear="all"><br/>
							<label class="col-lg-2 col-sm-2 control-label " for="Subject">Subject</label>
							<div class="col-lg-9">
									<input type="text"  name="subject" id="lead_subject_edit" class="form-control" value="">
							</div>
							<br clear="all"><br/>
							<label class="col-lg-2 col-sm-2 control-label" for="School">School</label>
							<div class="col-lg-9">
									<input type="text"  name="school" id="lead_school_edit" class="form-control" value="">
							</div>
							<br clear="all"><br/>
							<label class="col-lg-2 col-sm-2 control-label" for="rate">Rate</label>
							<div>
									<div class="col-lg-5"><input type="text" name="rate" id="rate" class="form-control" value=""></div>
									<div class="col-lg-5"><input type="radio" name="preffered_gender" value="M" id="gender1" > Male &nbsp;<input type="radio" name="preffered_gender" value="F" id="gender2"> Female &nbsp; <input type="radio" name="preffered_gender" value="" > Any</div>
									<!-- <div class="col-lg-3">
									<label><input type="checkbox" onclick="$('.optional_lead_fields_edit').toggle();">Optional</label> 
									</div> -->
							</div>
							<br clear="all"><br/>
								<label class="control-label col-lg-2">Source</label>
								<div class="col-lg-5">
									<select name="lead_source" id="lead_source"   class="form-control">
										<option value="0">Select</option>
										<option value="1">Trymytutor Website</option>
										<option value="2">Just Dial</option>
										<option value="3">Google Ads</option>
										<option value="4">Facebook</option>
										<option value="5">Refer By Friend</option>
										<option value="6">Refer By Tutor</option>
										<option value="1001">Other</option>
									</select>
								</div>
								<div class="col-lg-4">
									<input type="text" name="other_refrence" id="other_refrence" value="" class="dn form-control">
								</div>     
							<br clear="all"><br/>
							<div class=" ">
								<label class="col-lg-2 col-sm-2 control-label" for="remarks">Remarks</label>
								<div>
										<div class="col-lg-9">
											<textarea name="remarks" id="lead_remarks" maxlength="500"  rows="1" class="form-control"></textarea>
										</div>
								</div>
							</div>
						 </div>
						 <br clear="all">
						 <div style="margin-top:15px;" class="col-lg-12">
								<button data-dismiss="modal" class="btn btn-danger btn-cancel pull-right" style="margin-left:10px;" type="button"><i class="icon-remove"></i>  Cancel</button>
								<button class="btn btn-success pull-right" style="margin-left:10px;" type="submit"><i class="icon-save"></i> Submit</button>
								<button style="margin-left:10px;" value="2" type="submit" id="btn_save_search" name="btn_save_search" class="btn btn-warning pull-right"><i class="icon-search"></i> Save &amp; Search</button>
								<button class="btn btn-info pull-right" type="button" onclick='$("#frm_leads input,#frm_leads textarea,#frm_leads select").removeAttr("readonly");'><i class="icon-edit"></i> Edit</button>
						 </div>
						 </form>
					</div>        
			</div>
	</div>
</div>

<script type="text/javascript">
$(document).ready(function(){
	lead_init();
});

</script>