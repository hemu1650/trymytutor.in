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
              Lead Listing
            </header>
            <div class="panel-body">
              <div>
                <form name="frm_add_leads" id="frm_add_leads" method="post" action="">
                <div>
                  <div class="col-lg-6 fl">
                      <label class="col-lg-3 col-sm-2 control-label" for="name">Name</label>
                      <div>
                          <div class="col-lg-5"><input type="text"  name="lead_from" class="form-control" value=""></div>
                          <div class="col-lg-4"><input type="text"  name="mobile_number" class="form-control" value="" placeholder="mobile number"></div>
                      </div>
                      <br clear="all"><br/>
                      <label class="control-label col-lg-3">Pincode</label>
                      <div class="col-lg-9"><input type="text" name="lead_pincodes" id="lead_pincodes"  class="form-control"></div>
                      <br clear="all"><br/>
                      <label class="col-lg-3 col-sm-2 control-label" for="address">Address</label>
                      <div class="col-lg-9">
                          <textarea name="address"  rows="1" class="form-control"></textarea>
                      </div>
                      <br clear="all"><br/>
                      <label class="col-lg-3 col-sm-2 control-label" for="time">Time</label>                       
                      <div class="col-lg-9">
                          <div  class="input-group date tmt_date_time_picker">
                              <input type="text" class="form-control" readonly="" name="demo_time" size="16">
                              <div class="input-group-btn">
                                  <!-- <button type="button" class="btn btn-danger date-reset"><i class="icon-remove"></i></button> -->
                                  <button type="button" class="btn btn-info date-set"><i class="icon-calendar"></i></button>
                              </div>
                          </div>
                      </div>   
                      <div class="optional_lead_fields">
                        <br clear="all"><br/>
                        <label class="col-lg-3 col-sm-2 control-label" for="Landline">Land Line</label>
                        <div class="col-lg-9">
                            <input type="text"  name="landline" class="form-control" value="">
                        </div>        
                      </div>   
                      <div class="optional_lead_fields">
                        <br clear="all"><br/>   
                        <div>
                            <label class="col-lg-3 col-sm-2 control-label" for="Landline">Alternate</label>
                            <div class="col-lg-5"><input type="text" name="alternate_name" class="form-control" value="" ></div>
                            <div class="col-lg-4"><input type="text" name="alternate_mobile" class="form-control" value="" placeholder="Alternate Number"></div>
                        </div>
                      </div>
                      <br clear="all">
                  </div>
                  <div class="col-lg-6 fl">
                      <label class="col-lg-3 col-sm-2 control-label" for="">Class</label>
                      <div>
                        <div class="col-lg-6">
                            <input type="text"  name="class" class="form-control" value="" autocomplete="off">
                        </div>
                        <div class="col-lg-3"><input type="radio" name="student_gender" value="M" > Boy <input type="radio" name="student_gender" value="F"> Girl &nbsp;</div> 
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
                          <div class="col-lg-4"><input type="text" name="rate" class="form-control" value=""></div>
                          <div class="col-lg-5"><b>Preffered</b> : <input type="radio" name="preffered_gender" value="M" > Male <input type="radio" name="preffered_gender" value="F"> Female &nbsp;</div>
                          <!-- <div class="col-lg-">
                          <label><input type="checkbox" onclick="$('.optional_lead_fields').toggle();">Optional</label>
                      </div> -->
                      </div>
                      <br clear="all"><br/>
                      <label class="control-label col-lg-3">Source</label>
                      <div class="col-lg-5">
                        <select name="lead_source" id="lead_source_add"  class="form-control">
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
                        <input type="text" name="other_refrence" id="other_refrence_add"  value="" class="dn form-control">
                      </div>  
                      <br clear="all"><br/>
                      <div class="optional_lead_fields">
                        <label class="col-lg-3 col-sm-2 control-label" for="remarks">Remarks</label>
                        <div>
                            <div class="col-lg-9">
                              <textarea name="remarks"  rows="1" class="form-control" maxlength="500"></textarea>
                            </div>
                        </div>
                      </div>
                   </div>
                </div>
                <div class="pull-right" style="margin-top:15px;" >
                  <button class="btn btn-success" type="submit"><i class="icon-save"></i> Save</button>
                  <button class="btn btn-warning" name="btn_save_search" id="btn_save_search" type="submit" value="1"><i class="icon-search"></i> Save & Search</button>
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
              <!-- lead search form -->
              <form action="" method="post" name="frm_lead_search" id="frm_lead_search">
                <input type="hidden" name="lead_search_page_no" id="lead_search_page_no" value="1"> 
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
                  <select class="form-control" name="lead_search_status" id="lead_search_status">
                    <option value="">Select Status</option>
                    <option value="1">Not Assigned</option>
                    <option value="2">Assigned</option>
                    <option value="3">Confirmed</option>
                    <option value="4">Not Confirmed</option>
                    <option value="5">Demo Given</option>
                    <option value="6">Followup of tutor</option>
                    <option value="7">Followup of Client</option>
                    <option value="8">Tutor No Busy/Not reachable/switched off</option>
                    <option value="9">Client Number No Busy/Not reachable/switched off</option>
                    <option value="10">Client Dont want tutor/hired another tutor</option>
                    <option value="11">Junk Lead</option>
                  </select>
                </div> 
                <div class="col-lg-2">
                  <select class="form-control" name="lead_search_custom_field" id="lead_search_custom_field">
                    <option value="">Select Search Parameter</option>
                    <option value="lead_from">Name</option>
                    <option value="mobile">Mobile Number</option>
                    <option value="lead_class">Class</option>
                    <option value="subject">Subject</option>
                    <option value="pincodes">Area</option>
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
                  <input type="text" class="form-control" name="lead_search_custom_value" id="lead_search_custom_value" placeholder="Search Criteria" >
                </div> 
                <br clear="all">
                <br />
                <div class="col-lg-2">
                  <select class="form-control" name="lead_search_custom_order_by" id="lead_search_custom_order_by">
                    <option value="created_date">Lead Date</option>
                    <option value="demo_time">Demo Time</option>                    
                  </select>
                </div> 
                <div class="col-lg-2">
                  <select class="form-control" name="lead_search_custom_order_type" id="lead_search_custom_order_type">
                    <option value="DESC">Descending</option>
                    <option value="ASC">Ascending</option>
                  </select>
                </div> 
                <button value="1" type="submit" id="btn_lead_search" name="btn_lead_search" class="btn btn-warning"><i class="icon-search"></i> Search</button>
                <button type="reset" class="btn btn-primary" value="Reset" onclick="reset_search();"><i class="icon-undo"></i> Reset</button>
                <button type="reset" class="btn btn-info" value="Reset" onclick="$('#frm_lead_search').submit();"><i class="icon-refresh"></i> Refresh</button>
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
                              <?php $pages = ceil($total_leads/$per_page_entries); ?>
                              
                              <ul>
                                <?php for($i =1; $i<=$pages ; $i++){  ?>
                                <li class="lead_page_block lead_page_no_block_<?php echo $i; ?>"><a href="#frm_lead_search" onclick="lead_pager(<?php echo $i; ?>)"><?php echo $i; ?></a></li>
                                <?php } ?>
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
                        <th class="col-lg-1">Action</th>
                      </tr>
                  </thead>
                  <tbody id="lead_listing_rows">
                  <?php foreach($leads as $lead){ ?> 
                    <?php 
                        $status_color = "";
                        if(!empty($lead['status_ids'])){
                          $res = explode(",",$lead['status_ids']);
                            if(in_array(3, $res)) { // Confirmed`
                                $status_color = "#ADFC9F";
                            } else if(in_array(2, $res)){ // Assgined 
                               $status_color = "#fdfc99";
                            } else if(in_array(11, $res)) { // Junk Lead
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
                                echo date("d-M-y",$lead['created_date']); 
                            ?></td>
                        <td  onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);" style=""><b><?php echo $lead['lead_from']; ?></b> <?php if($lead['source_id'] ==2){ ?> <span class="badge bg-primary pull-right">J</span><?php } ?></td>
                        <td onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);" ><?php echo $lead['mobile']; ?></td>
                        <td onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);"><?php echo $lead['subject']; ?></td>
                        <td onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);"><?php echo $lead['lead_class']; ?></td>
                        <td onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);"><?php echo $lead['pincodes']; ?></td>
                        <td onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);"><?php echo $lead['rate']; ?></td>
                        <td onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);"><?php if($lead['demo_time']) echo  date("d F y h:i A",$lead['demo_time']); ?> </td>
                        <td>
                          <a data-toggle="modal" id="btn_add_lead" class="btn btn-xs btn-info " onclick="edit_lead(<?php echo $lead['lead_id']; ?>,1)" href="#addLead"> <b>View</b> </a>
                          <label class="btn-xs btn-success"><input type="checkbox" name="lead_delete[]" value="<?php echo $lead['lead_id']; ?>" class="checkbox_bulklead_delete"></label>
                          <!-- <button value="2" type="button" class="btn btn-danger btn-xs delete_skill_button"  onClick="delete_lead(<?php echo $lead['lead_id']; ?>)" ><i class="icon-trash"></i></button> -->
                        </td>
                        </tr>
                        
                        <tr id="lead_extra_detail_<?php echo $lead['lead_id']; ?>" class="dn assignment_detail details" style="background:#EEEEEE !important;">
                          <td colspan="3" style="width:200px;">
                              <?php if($lead['remarks']) { ?>
                                <span><b>Remarks</b>   : <?php echo $lead['remarks']; ?></span><br />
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
             <button type="submit" class="btn btn-sm btn-danger pull-right"><i class="icon-trash"></i> Bulk delete</button>
            </form>
            </div>
        </section>
    </section>
  </section>

</div>
<div aria-hidden="true" aria-labelledby="myModalLabel" role="dialog" tabindex="-1" id="addLead" class="modal fade">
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
            <form name="frm_leads" id="frm_leads" method="post" action="">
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
                            <!-- <button type="button" class="btn btn-danger date-reset"><i class="icon-remove"></i></button> -->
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
              <label class="col-lg-3 col-sm-2 control-label" for="">Class</label>
              <div>
                <div class="col-lg-6">
                    <input type="text"  name="class" id="class" class="form-control" value="" autocomplete="off">
                </div>
                <div class="col-lg-3"><input type="radio" name="student_gender" value="M" > Boy <input type="radio" name="student_gender" value="F"> Girl &nbsp;</div> 
              </div> 
              <br clear="all"><br/>
              <label class="col-lg-3 col-sm-2 control-label " for="Subject">Subject</label>
              <div class="col-lg-9">
                  <input type="text"  name="subject" id="lead_subject_edit" class="form-control" value="">
              </div>
              <br clear="all"><br/>
              <label class="col-lg-3 col-sm-2 control-label" for="School">School</label>
              <div class="col-lg-9">
                  <input type="text"  name="school" id="lead_school_edit" class="form-control" value="">
              </div>
              <br clear="all"><br/>
              <label class="col-lg-3 col-sm-2 control-label" for="rate">Rate</label>
              <div>
                  <div class="col-lg-3"><input type="text" name="rate" id="rate" class="form-control" value=""></div>
                  <div class="col-lg-4"><input type="radio" name="preffered_gender" value="M" id="gender1" > Male &nbsp;<input type="radio" name="preffered_gender" value="F" id="gender2"> Female &nbsp;</div>
                  <!-- <div class="col-lg-3">
                  <label><input type="checkbox" onclick="$('.optional_lead_fields_edit').toggle();">Optional</label> 
                  </div> -->
              </div>
              <br clear="all"><br/>
                <label class="control-label col-lg-3">Source</label>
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
                <label class="col-lg-3 col-sm-2 control-label" for="remarks">Remarks</label>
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
                <button class="btn btn-info pull-right" type="button" onclick='$("#frm_leads input,#frm_leads textarea,#frm_leads select").removeAttr("readonly");'><i class="icon-edit"></i> Edit</button>
             </div>
             </form>
             <div style="margin-top:15px;" class="col-lg-12">
              <div class="col-lg-3">
                <textarea class="form-control" rows="1" cols="10" id="mobile_number_list_to_send_leads"></textarea>
              </div>
              <div class="col-lg-5">
                <div class="col-lg-9">
                  <textarea class="form-control" rows="1"cols="10" id="lead_message" ></textarea>
                </div>
                <div class="col-lg-3">
                  <button class="btn btn-success pull-right" type="submit"><i class="icon-location-arrow"></i>Send</button>
                </div>                
              </div>              
            </div>
            
          </div>        
      </div>
  </div>
</div>

<script type="text/javascript">
$(document).ready(function(){
  lead_init();
});

</script>