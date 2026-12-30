<div id="contentholder">
  <section id="main-content">
    <section class="wrapper">
      <div class="row">
        <div class="col-lg-12">
          <section class="panel">
            <header class="panel-heading" style="border-bottom:1px solid #808080;">
              Add Raw Data
              <a href="<?php echo base_url(); ?>rawdatas" class="pull-right btn btn-sm btn-default">
                <i class="icon-arrow-left"></i> Back to List
              </a>
            </header>
            <div class="panel-body">
              <div class="alert alert-success dn" id="rawdata_success_alert">
                <strong>Saved!</strong> Raw data saved successfully.
              </div>
              <form name="frm_add_rawdata" id="frm_add_rawdata" method="post" action="" class="form-horizontal">
                <div class="form-group">
                  <label class="col-lg-2 control-label">Name</label>
                  <div class="col-lg-6">
                    <input type="text" name="rawname" id="rawname" class="form-control" required placeholder="Enter Name">
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-lg-2 control-label">Mobile Number</label>
                  <div class="col-lg-6">
                    <input type="text" name="rawmobile" id="rawmobile" class="form-control" required placeholder="Enter Mobile Number">
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-lg-2 control-label">Email</label>
                  <div class="col-lg-6">
                    <input type="email" name="rawemail" id="rawemail" class="form-control" placeholder="Enter Email">
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-lg-2 control-label">Subject Detail</label>
                  <div class="col-lg-6">
                    <textarea name="rawsubject" id="rawsubject" class="form-control" rows="2" placeholder="Enter Subject Detail"></textarea>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-lg-2 control-label">Area</label>
                  <div class="col-lg-6">
                    <input type="text" name="rawarea" id="rawarea" class="form-control" placeholder="Enter Area">
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-lg-2 control-label">Qualification</label>
                  <div class="col-lg-6">
                    <input type="text" name="rawqualification" id="rawqualification" class="form-control" placeholder="Enter Qualification">
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-lg-2 control-label">12th Passing Year</label>
                  <div class="col-lg-6">
                    <input type="number" name="rawpassingyear12" id="rawpassingyear12" class="form-control" placeholder="e.g. 2018">
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-lg-2 control-label">Hourly Rate</label>
                  <div class="col-lg-6">
                    <input type="number" name="rawcharge" id="rawcharge" class="form-control" placeholder="e.g. 500">
                  </div>
                </div>
                <div class="form-group">
                  <div class="col-lg-offset-2 col-lg-6">
                    <button type="submit" class="btn btn-success"><i class="icon-save"></i> Save Raw Data</button>
                  </div>
                </div>
              </form>
            </div>
          </section>
        </div>
      </div>
    </section>
  </section>
</div>
<script type="text/javascript">
$(document).ready(function(){
  $("#frm_add_rawdata").submit(function(e){
    e.preventDefault();
    blockUI();
    $.ajax({
      type: "POST",
      url: getBaseUrl() + "rawdatas/save",
      data: $(this).serialize(),
      success: function(resp){
        unBlockUI();
        if (parseInt(resp) > 0) {
          $("#rawdata_success_alert").show();
          setTimeout(function(){ window.location.href = getBaseUrl() + "rawdatas"; }, 800);
        } else {
          alert("Could not save record.");
        }
      },
      error: function(){
        unBlockUI();
        alert("Error saving raw data.");
      }
    });
  });
});
</script>
