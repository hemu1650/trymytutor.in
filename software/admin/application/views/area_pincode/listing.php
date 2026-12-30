<?php //echo "<pre>"; print_r($zones); die; ?>
<div id="contentholder">
  <section id="main-content">
    <section class="wrapper">
      <section>
        <div class="row col-lg-12">
          <section class="panel">
            <header class="panel-heading" style="border-bottom:1px solid #808080;">
              Area Listing
            </header>
            <div class="panel-body">
            <h3>Bulk Area Add</h3>
              <!-- Form for adding bulk areas -->
              <form name"frm_manage_areas_bulk" id="frm_manage_areas_bulk" action="" method="post">
              <table class="table  table-hover table-bordered" id="table_area_pincode_detail_bulk">
                <tbody>
                      <tr class="dn">
                        <td></td>
                      </tr>
                      <tr>
                        <td><input type="text" class="form-control small" name="area_name_bulk" id="area_name_bulk" value="" placeholder="Enter comma separated multiple area names" required="required"></td>
                        <td>
                          <select class="form-control small" name="zone_bulk" id="zone_bulk" required>
                            <option value="">Please Select Zone</option>
                          <?php 
                          foreach($zones as $key => $zone ){ 
                          ?>
                          <option value="<?php echo $key; ?>"><?php echo $zone; ?></option>
                          <?php } ?>
                          </select>
                        </td>
                        <td>
                          <select class="form-control small" name="city_bulk" id="city_bulk" required>
                            <option value="">Please Select city</option>
                          <?php   
                            foreach($cities as $key => $city ){ ?>
                            <option value="<?php echo $key; ?>" ><?php echo $city; ?></option>
                          <?php } ?>
                          </select>
                        </td>
                        <td style="width:80px;">
                          <button class="btn btn-success btn-xs" type="submit" id="btn_area_save" ><i class="icon-save"></i></button>&nbsp;
                        </td>
                    </tr>
                  </tbody>

              </table>
              </form>
              <div class="btn-group clearfix pull-right">
                  <button id="btn_add_area" class="btn green btn-success ">
                      Add New <i class="icon-plus"></i>
                  </button>
              </div>
              <br clear="all">
              <br/>
              <div class="alert alert-success fade in dn" >
                  <button type="button" class="close close-sm" data-dismiss="alert">
                      <i class="icon-remove"></i>
                  </button>
                  <strong>Well done!</strong> Area Saved Successfully.
              </div>

              <form name"frm_manage_areas" id="frm_manage_areas" action="" method="post">
              <table class="table  table-hover table-bordered" id="table_area_pincode_detail">
                  <thead>
                    <tr>
                        <th>Id</th>
                        <th>Area Name</th>
                        <th>Pincode</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                        <th>Zone</th>
                        <th>City</th>
                        <th style="max-width:8%;">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr class="dn">
                      <td></td>
                    </tr>
                    <?php 
                    $exp_ctr = 0;

                    foreach($areas as $area){ 
                    ?>
                    <tr>
                        <td class="dn"><span class="area_id"><?php echo $area['area_id']; ?></span></td>
                        <td class="dn"><span class="area_index"><?php echo $exp_ctr; ?></span></td>
                        <td><span class="disp_area_id"><?php echo $area['area_id']; ?></span></td>
                        <td><span class="disp_area_name"><?php echo $area['area_name']; ?></span></td>
                        <td><span class="disp_pincode"><?php echo $area['pincode']; ?></span></td>
                        <td><span class="disp_latitude"><?php echo $area['latitude']; ?></span></td>
                        <td><span class="disp_longitude"><?php echo $area['longitude']; ?></span></td>
                        <td><span><?php echo $zones[$area['zone_id']]; ?></span>
                            <input type="hidden" class="disp_zone_id" value="<?php echo  $area['zone_id']; ?>">
                        </td>
                        <td><span><?php echo $cities[$area['city_id']]; ?></span>
                          <input type="hidden" class="disp_city_id" value="<?php echo  $area['city_id']; ?>">
                        </td>
                        <td >
                          <button class="btn btn-info btn-xs edit_area_button" value="<?php echo $area['area_id']; ?>"><i class="icon-edit"></i></button>
                          <button class="btn btn-danger btn-xs delete_area_button" value="<?php echo $area['area_id']; ?>"><i class="icon-trash"></i></button>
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
  $("#btn_add_area").click(function(e){
    blockUI();
      var selected_table = '#table_area_pincode_detail > tbody > tr:first';
      var area_id ='';
      var area_name ='';
      var pincode = '';
      var zone_id = '';
      var city_id ='';      
      $.ajax({
          type: "POST",
          url: getBaseUrl()+"areapincodes/manage_areas",
          data: {area_id:area_id,area_name:area_name,pincode:pincode,zone_id:zone_id,city_id:city_id},
          success: function(data){
              add_row_in_table(selected_table,data);
              unBlockUI();
          }
      });
  });

  $("#btn_add_area_bulk").click(function(e){
      $("#frm_manage_areas_bulk").show();
  });


  $("#frm_manage_areas").validate({
      submitHandler:function(form){
          var areas_data = $(form).serialize();
          blockUI();
          $.ajax({
              type: "POST",
              url: getBaseUrl()+"areapincodes/save_areas",
              data: areas_data,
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

  $("#frm_manage_areas_bulk").validate({
      submitHandler:function(form){
          var areas_data = $(form).serialize();
          blockUI();
          $.ajax({
              type: "POST",
              url: getBaseUrl()+"areapincodes/save_areas_bulk",
              data: areas_data,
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

  $(".edit_area_button").click(function(){
    $(this).parent().parent().remove();
    var selected_table = '#table_area_pincode_detail > tbody > tr';
    var index =$(this).parent().parent().find(".area_index").html();
    var area_id = $(this).parent().parent().find(".disp_area_id").html();
    var area_name = $(this).parent().parent().find(".disp_area_name").html();
    var pincode =$(this).parent().parent().find(".disp_pincode").html();
    var zone_id = $(this).parent().parent().find(".disp_zone_id").val();
    var city_id = $(this).parent().parent().find(".disp_city_id").val();
    var latitude = $(this).parent().parent().find(".disp_latitude").html();
    var longitude = $(this).parent().parent().find(".disp_longitude").html();
    blockUI();
    $.ajax({
        type: "POST",
        url: getBaseUrl()+"areapincodes/manage_areas",
        data: {area_id:area_id,area_name:area_name,pincode:pincode,zone_id:zone_id,city_id:city_id,latitude:latitude,longitude:longitude},
        success: function(data){
            add_row_in_table(selected_table,data,index);
            unBlockUI();
        }
    });
    return false;
  });
  $(".delete_area_button").click(function(){
      blockUI();
      $(this).parent().parent().remove();
      
      $.ajax({
          type: "POST",
          url: getBaseUrl()+"areapincodes/delete_area",
          data: {area_id:$(this).val()},
          success: function(data){
              unBlockUI();
              $("#contentholder").html(data);
          }
      });
      return false;
  });
});
</script>