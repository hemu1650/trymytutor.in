<section class="panel">
							<header class="panel-heading" >
								<i class="fa fa-star" aria-hidden="true"></i> Education Qualification
								<div class="btn-group clearfix pull-right dn">
										<button id="btn_add_education_qualification" class="btn green btn-success ">
												Add New <i class="fa fa-plus"></i>
										</button>
								</div>
							</header>
							<div class="panel-body">
								<form name"add_education_detail" id="add_education_detail" action="" method="post">
								<table class="table  table-hover table-bordered" id="table_education_detail">
										<thead>
											<tr>
													<th>Degree</th>
													<th>Specialization/ Major</th>
													<th>University</th>
													<th>Passout Year</th>
													<th class="col-lg-1">Actions</th>
											</tr>
										</thead>
										<tbody>
											<tr class="dn">
												<td></td>
											</tr>
											<?php 
											$exp_ctr = 0;
											foreach($education_details as $detail){ 
											?>
											<tr>
													<td class="dn"><span class="education_detail_id"><?php echo $detail['education_id']; ?></span></td>
													<td class="dn"><span class="disp_orgn_index"><?php echo $exp_ctr; ?></span></td>
													<td><span class="disp_degree"><?php echo $detail['degree']; ?></span></td>
													<td><span class="disp_specialization"><?php echo $detail['specialization']; ?></span></td>
													<td><span class="disp_university"><?php echo $detail['university']; ?></span></td>
													<td><span class="disp_passout_year"><?php echo $detail['passout_year']; ?></span></td>
													<td >
														<button class="btn btn-info btn-xs edit_education_detail_button" value="<?php echo $detail['education_id']; ?>"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>
														<button class="btn btn-danger btn-xs" type="button" onClick="delete_education_detail(this,<?php echo $detail['education_id']; ?>);"><i class="fa fa-trash-o"></i></button>
													</td>
											</tr>
											<?php 
												$exp_ctr++; } ?>
										</tbody>
								</table>
								 </form>
							</div>
						</section>
<script type="text/javascript">
initTutor();
</script>