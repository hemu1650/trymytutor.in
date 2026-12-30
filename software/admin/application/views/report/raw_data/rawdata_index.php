	<section id="main-content">
	  <section class="wrapper">
	      <!-- page index start-->
	      <section class="panel" id="rawdata_index">
	          <header class="panel-heading">
	              Raw Tutor Data
	          </header>
	          <div class="panel-body">
	              <div class="adv-table editable-table ">
	                  <div class="clearfix">
	                      <div class="btn-group">
	                          <a href="<?php echo base_url(); ?>rawdatas/add">
	                          	<button id="editable-sample_new" class="btn green">
	                              Add New <i class="icon-plus"></i>
	                          	</button>
	                      	  </a>
	                      </div>
	                      <div class="btn-group pull-right">
	                          <button class="btn dropdown-toggle" data-toggle="dropdown">Tools <i class="icon-angle-down"></i>
	                          </button>
	                          <ul class="dropdown-menu pull-right">
	                              <li><a href="#">Print</a></li>
	                              <li><a href="#">Save as PDF</a></li>
	                              <li><a href="#">Export to Excel</a></li>
	                          </ul>
	                      </div>
	                  </div>
	                  <div class="space15"></div>
	                  <table class="table table-striped table-hover table-bordered" id="editable-sample">
	                      <thead>
	                      <tr>
	                          <th style="width:200px;">Name</th>
	                          <th style="width:120px;">Mobile Number</th>
	                          <th style="width:200px;">Subject</th>
	                          <th style="width:200px;">Area</th>
	                          <th style="width:200px;">Qualification</th>
	                          <th style="width:80px;">Rate</th>
	                          <th style="width:80px;">Action</th>
	                      </tr>
	                      </thead>
	                      <tbody>
	                      <?php foreach($rawrecords as $record) { ?> 
	                      <tr class="">
	                          <td><?php echo $record->name; ?></td>
	                          <td><?php echo $record->mobile_number; ?></td>
	                          <td><?php echo $record->subject_detail; ?></td>
	                          <td ><?php echo $record->area; ?></td>
	                          <td ><?php echo $record->qualification; ?></td>
	                          <td><?php echo $record->hourly_rate; ?></td>
	                          <td>
                                  <button class="btn btn-primary btn-xs"><i class="icon-pencil"></i></button>
                                  <button class="btn btn-danger btn-xs"><i class="icon-trash "></i></button>
                              </td>
	                      </tr>
	                      <?php } ?>
	                    
	                      </tbody>
	                  </table>
	              </div>
	          </div>
	      </section>
	      <!-- page index end-->
	  </section>
	</section>