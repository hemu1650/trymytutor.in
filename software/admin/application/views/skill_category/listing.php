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
                  <button id="btn_add_categories" class="btn green btn-success ">
                      Add New <i class="icon-plus"></i>
                  </button>
              </div>
              <br clear="all">
              <br/>
              <div class="alert alert-success fade in dn" >
                  <button type="button" class="close close-sm" data-dismiss="alert">
                      <i class="icon-remove"></i>
                  </button>
                  <strong>Well done!</strong> Category Saved Successfully.
              </div>
              <form name"frm_manage_categories" id="frm_manage_categories" action="" method="post">
              <table class="table  table-hover table-bordered" id="table_categories_detail">
                  <thead>
                    <tr>
                        <th>Id</th>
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
                    foreach($categories as $category){ 
                    ?>
                    <tr>
                        <td class="dn"><span class="category_id"><?php echo $category['skill_category_id']; ?></span></td>
                        <td class="dn"><span class="category_index"><?php echo $exp_ctr; ?></span></td>
                        <td class="col-lg-1"><span class="disp_category_id "><?php echo $category['skill_category_id']; ?></span></td>
                        <td><span class="disp_category_name"><?php echo $category['skill_category_name']; ?></span></td>
                        <td >
                          <button class="btn btn-info btn-xs edit_category_button" value="<?php echo $category['skill_category_id']; ?>"><i class="icon-edit"></i></button>
                          <button class="btn btn-danger btn-xs delete_category_button" value="<?php echo $category['skill_category_id']; ?>"><i class="icon-trash"></i></button>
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
  $("#btn_add_categories").click(function(e){
    blockUI();
      var selected_table = '#table_categories_detail > tbody > tr:first';
      var category_id ='';
      var category_name ='';  
      $.ajax({
          type: "POST",
          url: getBaseUrl()+"skillcategories/manage_categories",
          data: {category_id:category_id,category_name:category_name},
          success: function(data){
              add_row_in_table(selected_table,data);
              unBlockUI();
          }
      });
  });
  $("#frm_manage_categories").validate({
      submitHandler:function(form){
          var category_data = $(form).serialize();
          blockUI();
          $.ajax({
              type: "POST",
              url: getBaseUrl()+"skillcategories/save_categories",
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
  $(".edit_category_button").click(function(){
    $(this).parent().parent().remove();
    var selected_table = '#table_categories_detail > tbody > tr';
    var index =$(this).parent().parent().find(".category_index").html();
    var category_id = $(this).parent().parent().find(".disp_category_id").html();
    var category_name = $(this).parent().parent().find(".disp_category_name").html();
    blockUI();
    $.ajax({
        type: "POST",
        url: getBaseUrl()+"skillcategories/manage_categories",
        data: {category_id:category_id,category_name:category_name},
        success: function(data){
            add_row_in_table(selected_table,data,index);
            unBlockUI();
        }
    });
    return false;
  });
  $(".delete_category_button").click(function(){
      blockUI();
      $(this).parent().parent().remove();
      
      $.ajax({
          type: "POST",
          url: getBaseUrl()+"skillcategories/delete_category",
          data: {category_id:$(this).val()},
          success: function(data){
              unBlockUI();
              alert("Deleted Successfully")
              $("#contentholder").html(data);
          }
      });
      return false;
  });
});
</script>