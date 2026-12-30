<div id="contentholder">
  <section id="main-content">
    <section class="wrapper">
      <section>
        <div class="row col-lg-12">
          <section class="panel">
            <header class="panel-heading" style="border-bottom:1px solid #808080;">
              Schools Listing
            </header>
            <div class="panel-body">
              <div class="btn-group clearfix pull-right">
                  <button id="btn_add_school" class="btn green btn-success ">
                      Add New <i class="icon-plus"></i>
                  </button>
              </div>
              <br clear="all">
              <br/>
              <div class="alert alert-success fade in dn" >
                  <button type="button" class="close close-sm" data-dismiss="alert">
                      <i class="icon-remove"></i>
                  </button>
                  <strong>Well done!</strong> School Saved Successfully.
              </div>
              <form name"frm_manage_schools" id="frm_manage_schools" action="" method="post">
              <table class="table  table-hover table-bordered" id="table_school">
                  <thead>
                    <tr>
                        <th class="col-lg-1">Id</th>
                        <th>School Name</th>
                        <th>Branch</th>
                        <th>Principal Name</th>
                        <th>Pincode</th>
                        <th>Postal Address</th>
                        <th>Phone No</th>
                        <th>Email Id</th>
                        <th>Website</th>
                        <th class="col-lg-1">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr class="dn">
                      <td></td>
                    </tr>
                    <?php 
                    $exp_ctr = 0;
                    foreach($schools as $school){ 
                    ?>
                    <tr>
                        <td class="dn"><span class="school_id"><?php echo $school['school_id']; ?></span></td>
                        <td class="dn"><span class="school_index"><?php echo $exp_ctr; ?></span></td>
                        <td class="col-lg-1"><span class="disp_school_id "><?php echo $school['school_id']; ?></span></td>
                        <td  class="col-lg-1"><span class="disp_school_name"><?php echo $school['school_name']; ?></span></td>
                        <td  class="col-lg-1"><span class="disp_branch_name"><?php echo $school['branch']; ?></span></td>
                         <td  class="col-lg-1"><span class="disp_principal_name"><?php echo $school['principal_name']; ?></span></td>
                         <td  class="col-lg-1"><span class="disp_pincode"><?php echo $school['pincode']; ?></span></td>
                        <td  class="col-lg-1"><span class="disp_postal_address"><?php echo $school['postal_address']; ?></span></td>
                        <td  class="col-lg-1"><span class="disp_phone_no"><?php echo $school['phone_no']; ?></span></td>
                        <td  class="col-lg-1"><span class="disp_email_id"><?php echo wordwrap($school['email_id'],12,'<br />',true); ?></span></td>
                        <td  class="col-lg-1"><span class="disp_website"><?php echo wordwrap($school['website'],12,'<br />',true); ?></span></td>
                        <td >
                          <button class="btn btn-info btn-xs edit_school_button" value="<?php echo $school['school_id']; ?>"><i class="icon-edit"></i></button>
                          <button class="btn btn-danger btn-xs delete_school_button" value="<?php echo $school['school_id']; ?>"><i class="icon-trash"></i></button>
                        </td>
                    </tr>
                    <?php 
                      $exp_ctr++; } ?>
                  </tbody>
              </table>
               </form>
            </div>
        </section>
        </div>
      </section>
    </section>
  </section>
</div>
<script type="text/javascript">
$(document).ready(function(){
  $("#btn_add_school").click(function(e){
    blockUI();
      var selected_table = '#table_school > tbody > tr:first';
      var school_id ='';
      var school_name ='';  
      $.ajax({
          type: "POST",
          url: getBaseUrl()+"schools/manageSchools",
          data: {school_id:school_id,school_name:school_name,postal_address:"",pincode:""},
          success: function(data){
              add_row_in_table(selected_table,data);
              unBlockUI();
          }
      });
  });
  $("#frm_manage_schools").validate({
      submitHandler:function(form){
          var category_data = $(form).serialize();
          blockUI();
          $.ajax({
              type: "POST",
              url: getBaseUrl()+"schools/saveSchools",
              data: category_data,
              success: function(data){
                    unBlockUI();
                    $("#contentholder").html(data);
                    $(".alert-success").show();
                    setTimeout(function() {
                        $(".alert-success").hide();
                    }, 3000);
                  
              }
          });
          return false;
      }
  });
  $(".edit_school_button").click(function(){
    $(this).parent().parent().remove();
    var selected_table = '#table_school > tbody > tr';
    var index =$(this).parent().parent().find(".school_index").html();
    var school_id = $(this).parent().parent().find(".disp_school_id").html();
    var school_name = $(this).parent().parent().find(".disp_school_name").html();
    var branch_name = $(this).parent().parent().find(".disp_branch_name").html();
    var principal_name = $(this).parent().parent().find(".disp_principal_name").html();
    var pincode = $(this).parent().parent().find(".disp_pincode").html();
    var postal_address = $(this).parent().parent().find(".disp_postal_address").html();
    var phone_no = $(this).parent().parent().find(".disp_phone_no").html();
    var str_email = $(this).parent().parent().find(".disp_email_id").html();   
    var email_id = str_email.replace(/(<([^>]+)>)/ig,""); 
    var str_web = $(this).parent().parent().find(".disp_website").html();
    var website = str_web.replace(/(<([^>]+)>)/ig,"");     
    
    blockUI();
    $.ajax({
        type: "POST",
        url: getBaseUrl()+"schools/manageSchools",
        data: {school_id:school_id,school_name:school_name,postal_address:postal_address,pincode:pincode,branch_name:branch_name,principal_name:principal_name,phone_no:phone_no,
          email_id:email_id,website:website},
        success: function(data){
            add_row_in_table(selected_table,data,index);
            unBlockUI();
        }
    });
    return false;
  });
  $(".delete_school_button").click(function(){
      if(confirm("Are you sure delete?")){
        blockUI();
        $(this).parent().parent().remove();
        $.ajax({
            type: "POST",
            url: getBaseUrl()+"schools/deleteSchools",
            data: {school_id:$(this).val()},
            success: function(data){
                unBlockUI();
                $("#contentholder").html(data);
            }
        });
        return false;
      } else {
        return false;
      }
  });
});
</script>