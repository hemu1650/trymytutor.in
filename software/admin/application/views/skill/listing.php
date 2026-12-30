<div id="contentholder">
  <section id="main-content">
    <section class="wrapper">
      <section>
        <div class="row col-lg-12">
          <section class="panel">
            <header class="panel-heading" style="border-bottom:1px solid #808080;">
              Skill Listing
            </header>
            <div class="panel-body">
              <div class="btn-group clearfix pull-right">
                  <button id="btn_add_skills" class="btn green btn-success ">
                      Add New <i class="icon-plus"></i>
                  </button>
              </div>
              <br clear="all">
              <br/>
              <div class="alert alert-success fade in dn" >
                  <button type="button" class="close close-sm" data-dismiss="alert">
                      <i class="icon-remove"></i>
                  </button>
                  <strong>Well done!</strong> Skill Saved Successfully.
              </div>
              <form name"frm_manage_skills" id="frm_manage_skills" action="" method="post">
              <table class="table  table-hover table-bordered" id="table_skills_detail">
                  <thead>
                    <tr>
                        <th>Skill Id</th>
                        <th>Skill Name</th>
                        <th>Skill Category</th>
                        <th>Skill Sub-Category</th>
                        <th style="max-width:8%;">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr class="dn">
                      <td></td>
                    </tr>
                    <?php 
                    $exp_ctr = 0;

                    foreach($skills as $skill){ 
                    ?>
                    <tr>
                        <td class="dn"><span class="skill_id"><?php echo $skill['skill_id']; ?></span></td>
                        <td class="dn"><span class="skill_index"><?php echo $exp_ctr; ?></span></td>
                        <td><span class="disp_skill_id"><?php echo $skill['skill_id']; ?></span></td>
                        <td><span class="disp_skill_name"><?php echo $skill['skill_name']; ?></span></td>
                        <td><span><?php echo $categories[$skill['skill_category_id']]; ?></span>
                            <input type="hidden" class="disp_skill_category" value="<?php echo  $skill['skill_category_id']; ?>">
                        </td>
                        <td><span><?php echo $subcategories[$skill['skill_subcategory_id']]; ?></span>
                          <input type="hidden" class="disp_skill_subcategory" value="<?php echo  $skill['skill_subcategory_id']; ?>">
                        </td>
                        <td >
                          <button class="btn btn-info btn-xs edit_skill_button" value="<?php echo $skill['skill_id']; ?>"><i class="icon-edit"></i></button>
                          <button class="btn btn-danger btn-xs delete_skill_button" value="<?php echo $skill['skill_id']; ?>"><i class="icon-trash"></i></button>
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
  $("#btn_add_skills").click(function(e){
    blockUI();
      var selected_table = '#table_skills_detail > tbody > tr:first';
      var skill_id ='';
      var skill_name ='';
      var skill_category = '';
      var skill_subcategory ='';      
      $.ajax({
          type: "POST",
          url: getBaseUrl()+"skills/manage_skills",
          data: {skill_id:skill_id,skill_name:skill_name,skill_category:skill_category,skill_subcategory:skill_subcategory},
          success: function(data){
              add_row_in_table(selected_table,data);
              unBlockUI();
          }
      });
  });
  $("#frm_manage_skills").validate({
      submitHandler:function(form){
          var skill_data = $(form).serialize();
          blockUI();
          $.ajax({
              type: "POST",
              url: getBaseUrl()+"skills/save_skills",
              data: skill_data,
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
  $(".edit_skill_button").click(function(){
    $(this).parent().parent().remove();
    var selected_table = '#table_skills_detail > tbody > tr';
    var index =$(this).parent().parent().find(".skill_index").html();
    var skill_id = $(this).parent().parent().find(".disp_skill_id").html();
    var skill_name = $(this).parent().parent().find(".disp_skill_name").html();
    var skill_category_id =$(this).parent().parent().find(".disp_skill_category").val();
    var skill_subcategory_id = $(this).parent().parent().find(".disp_skill_subcategory").val();
    blockUI();
    $.ajax({
        type: "POST",
        url: getBaseUrl()+"skills/manage_skills",
        data: {skill_id:skill_id,skill_name:skill_name,skill_category:skill_category_id,skill_subcategory:skill_subcategory_id},
        success: function(data){
            add_row_in_table(selected_table,data,index);
            unBlockUI();
        }
    });
    return false;
  });
  $(".delete_skill_button").click(function(){
      blockUI();
      $(this).parent().parent().remove();
      
      $.ajax({
          type: "POST",
          url: getBaseUrl()+"skills/delete_skill",
          data: {skill_id:$(this).val()},
          success: function(data){
              unBlockUI();
              alert("Deleted Successfully");
              $("#contentholder").html(data);
          }
      });
      return false;
  });
});
</script>