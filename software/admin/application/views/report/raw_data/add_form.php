<section id="main-content">
    <section class="wrapper">
    	<div class="row">
			<div class="col-lg-12">
				<div class="alert alert-success fade in dn" >
					<button type="button" class="close close-sm" data-dismiss="alert">
					  <i class="icon-remove"></i>
					</button>
					<strong>Well done!</strong> Raw data added successfully.
				</div>
			  <section class="panel">
			      <header class="panel-heading">
			          Add Raw Record
			      </header>
			      <div class="panel-body">
			          <div class=" form">
			              <form class="cmxform form-horizontal tasi-form" id="rawdataform" name="rawdataform" method="post" action="save">
			                  <div class="form-group ">
			                      <label for="cname" class="control-label col-lg-2">Name (required)</label>
			                      <div class="col-lg-10">
			                          <input class=" form-control" id="rawname" name="rawname" minlength="2" type="text"  />
			                      </div>
			                  </div>
			                  <div class="form-group ">
			                      <label for="cmobile-number" class="control-label col-lg-2">Mobile Number (required)</label>
			                      <div class="col-lg-10">
			                          <input class="form-control " id="rawmobile" type="text" name="rawmobile"  />
			                      </div>
			                  </div>               
			                  <div class="form-group ">
			                      <label for="ccomment" class="control-label col-lg-2">Subject (required)</label>
			                      <div class="col-lg-10">
			                          <textarea class="form-control " id="rawsubject" name="rawsubject" ></textarea>
			                      </div>
			                  </div>
			                  <div class="form-group ">
			                      <label for="ccomment" class="control-label col-lg-2">Area (required)</label>
			                      <div class="col-lg-10">
			                          <textarea class="form-control " id="rawarea" name="rawarea" ></textarea>
			                      </div>
			                  </div>
			                  <div class="form-group ">
			                      <label for="curl" class="control-label col-lg-2">Passing Year Of 12th (required)</label>
			                      <div class="col-lg-10">
			                          <input class="form-control " id="rawpassingyear12" type="text" name="rawpassingyear12" />
			                      </div>
			                  </div>
			                  <div class="form-group ">
			                      <label for="ccomment" class="control-label col-lg-2">Qualification (required)</label>
			                      <div class="col-lg-10">
			                          <textarea class="form-control " id="rawqualification" name="rawqualification" ></textarea>
			                      </div>
			                  </div>
			                  <div class="form-group ">
			                      <label for="curl" class="control-label col-lg-2">Charge (required)</label>
			                      <div class="col-lg-10">
			                          <input class="form-control " id="rawcharge" type="text" name="rawcharge" />
			                      </div>
			                  </div>
			                  <div class="form-group ">
			                      <label for="cemail" class="control-label col-lg-2">E-Mail (optional)</label>
			                      <div class="col-lg-10">
			                          <input class="form-control " id="rawemail" type="text" name="rawemail"  />
			                      </div>
			                  </div>
			                  <div class="form-group">
			                      <div class="col-lg-offset-2 col-lg-10">
			                          <button class="btn btn-danger" type="submit" >Save</button>
			                          <button class="btn btn-default" type="button">Cancel</button>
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