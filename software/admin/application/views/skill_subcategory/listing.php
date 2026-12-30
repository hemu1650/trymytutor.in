<div id="contentholder">
  <section id="main-content">
    <section class="wrapper">
      <section>
        <div class="row col-lg-12">
          <section class="panel">
            <header class="panel-heading" style="border-bottom:1px solid #808080;">
              Category Listing
            </header>
            <div class="panel-body">
              <div class="btn-group clearfix pull-right">
                  <button id="btn_add_subcategories" class="btn green btn-success ">
                      Add New <i class="icon-plus"></i>
                  </button>
              </div>
              <br clear="all">
              <br/>
              <div class="alert alert-success fade in dn" >
                  <button type="button" class="close close-sm" data-dismiss="alert">
                      <i class="icon-remove"></i>
                  </button>
                  <strong>Well done!</strong> Sub Category Saved Successfully.
              </div>
              <form name"frm_manage_subcategories" id="frm_manage_subcategories" action="" method="post">
              <table class="table  table-hover table-bordered" id="table_subcategories_detail">
                  <thead>
                    <tr>
                        <th>Id</th>
                        <th>Sub Category Name</th>
                        <th>Category Name</th>
                        <th style="max-width:8%;">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr class="dn">
                      <td></td>
                    </tr>
                    <?php 
                    $exp_ctr = 0;
                    foreach($subcategories as $subcategory){ 
                    ?>
                    <tr>
                        <td class="dn"><span class="subcategory_id"><?php echo $subcategory['skill_subcategory_id']; ?></span></td>
                        <td class="dn"><span class="subcategory_index"><?php echo $exp_ctr; ?></span></td>
                        <td class="col-lg-1"><span class="disp_subcategory_id "><?php echo $subcategory['skill_subcategory_id']; ?></span></td>
                        <td><span class="disp_subcategory_name"><?php echo $subcategory['skill_subcategory_name']; ?></span></td>
                        <td><span class=""><?php echo $categories[$subcategory['skill_category_id']]; ?></span>
                            <input type="hidden" name="hd_category_id" class="disp_category_id"  value="<?php echo $subcategory['skill_category_id']; ?>" > 
                        </td>
                        <td >
                          <button class="btn btn-info btn-xs edit_subcategory_button" value="<?php echo $subcategory['skill_subcategory_id']; ?>"><i class="icon-edit"></i></button>
                          <button class="btn btn-danger btn-xs delete_subcategory_button" value="<?php echo $subcategory['skill_subcategory_id']; ?>"><i class="icon-trash"></i></button>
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
  $("#btn_add_subcategories").click(function(e){
    blockUI();
      var selected_table = '#table_subcategories_detail > tbody > tr:first';
      var category_id ='';
      var subcategory_id ='';
      var subcategory_name ='';  
      $.ajax({
          type: "POST",
          url: getBaseUrl()+"skillsubcategories/manage_subcategories",
          data: {category_id:category_id,subcategory_id:subcategory_id,subcategory_name:subcategory_name},
          success: function(data){
              add_row_in_table(selected_table,data);
              unBlockUI();
          }
      });
  });
  $("#frm_manage_subcategories").validate({
      submitHandler:function(form){
          var subcategory_data = $(form).serialize();
          blockUI();
          $.ajax({
              type: "POST",
              url: getBaseUrl()+"skillsubcategories/save_subcategories",
              data: subcategory_data,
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
  $(".edit_subcategory_button").click(function(){
    $(this).parent().parent().remove();
    var selected_table = '#table_subcategories_detail > tbody > tr';
    var index =$(this).parent().parent().find(".subcategory_index").html();
    var category_id = $(this).parent().parent().find(".disp_category_id").val();
    var subcategory_id = $(this).parent().parent().find(".subcategory_id").html();
    var subcategory_name = $(this).parent().parent().find(".disp_subcategory_name").html();
    blockUI();
    $.ajax({
        type: "POST",
        url: getBaseUrl()+"skillsubcategories/manage_subcategories",
        data: {category_id:category_id,subcategory_id:subcategory_id,subcategory_name:subcategory_name},
        success: function(data){
            add_row_in_table(selected_table,data,index);
            unBlockUI();
        }
    });
    return false;
  });
  $(".delete_subcategory_button").click(function(){
    if(confirm('Are you sure?')){
        blockUI();
        $(this).parent().parent().remove();
        
        $.ajax({
            type: "POST",
            url: getBaseUrl()+"skillsubcategories/delete_subcategories",
            data: {subcategory_id:$(this).val()},
            success: function(data){
                unBlockUI();
                alert("Deleted Successfully");
                $("#contentholder").html(data);
            }
        });
    }
      return false;
  });
});
</script>