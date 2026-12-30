<div class="form-group">
                                          <label class="control-label col-md-3">Default</label>
                                          <div class="col-md-4">
                                              <input type="file" class="default">
                                          </div>
                                      </div>

                                      <div class="row">
				<div class="col-lg-12">
				  <section class="panel">
				      	<header class="panel-heading">
				          Add New Tutor
						</header>
						<div class="panel-body">
						<div class=" form">
						  <form class="" id="frm_import_tutor_sheet" name="frm_import_tutor_sheet" method="post" action="doImport" enctype="multipart/form-data">
			      			<div class="form-group">
								<label class="control-label col-md-3">Upload an excel sheet</label>
								<div class="col-md-4">
								  <input type="file" class="default" name="choose_import_tutors">
								  <input type="submit" value="Import It!">
								</div>
                          	</div>
						  </form>
						</div>
						<br />
						<br />	
						<br />	
						<br />
						<div class=" form">
						  <form class="" id="frm_delete_all" name="frm_delete_all" method="post" action="deleteAllTutors">
			      			<div class="form-group">
								<label class="control-label col-md-3">Click this button to delete</label>
								<div class="col-md-4">
								  <input type="submit" value="Delete All Tutors!">
								</div>
                          	</div>
						  </form>
						</div>
						<br />
						<br />	
						<br />	
						<br />	
						<div class=" form">
						  <form class="" id=" " name="" method="post" action="repair_subjects">
			      			<div class="form-group">
								<label class="control-label col-md-3">Click to remove duplicate</label>
								<div class="col-md-4">
								  <input type="submit" value="Remove Duplicate subject!">
								</div>
                          	</div>
						  </form>
						</div>
						<br />	
						<br />	
						<div class=" form">
							<form class="" id=" " name="" method="post" action="<?php echo base_url(); ?>leads/exportAllLeadData">
								<div class="form-group">
									<label class="control-label col-md-3">Export all leads data</label>
									<div class="col-md-4">
										<input type="text" name="txt_export_lead_start_id" placeholder="Lead start id"><input type="text" placeholder="Lead end id" name="txt_export_lead_end_id" style="margin-left: 10px;"><input type="submit" value="Export lead data!" onclick="jQuery(this).submit();">
									</div>
								</div>
							</form>
						</div>
						<br />	
						<br />	
						<br />	
						<br />	
						<div class=" form">
							<form class="" id=" " name="" method="post" action="<?php echo base_url(); ?>leads/saveLeadDivideBetweenUser">
								<div class="form-group">
									<label class="control-label col-md-3">Divide lead between N Users</label>
									<div class="col-md-4">
										<input type="text" name="txt_divide_lead_users" value="<?php echo $div_between_user; ?>" placeholder="No of users"><input type="submit" value="Update" onclick="jQuery(this).submit();">
									</div>
								</div>
							</form>
						</div>
				    </div>
				  </section>
				</div>
				
			</div>
	    </section>
	</section>
</div>