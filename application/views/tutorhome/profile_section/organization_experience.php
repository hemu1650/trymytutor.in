<section class="panel">
							<header class="panel-heading">
							<i class="fa fa-star" aria-hidden="true"></i> Organization Experience
								<div class="btn-group clearfix pull-right dn">
										<button id="btn_add_orgn_experience" class="btn green btn-success ">
												Add New <i class="fa fa-plus"></i>
										</button>
								</div>
							</header>
							<div class="panel-body">
								<form name"add_organization_experience" id="add_organization_experience" action="" method="post">
								<table class="table  table-hover table-bordered" id="table_organization_experience">
									<thead>
										<tr>
											<th>Organization Name</th>
											<th>Designation</th>
											<th class="col-lg-1">Actions</th>
										</tr>
									</thead>
									<tbody>
										<tr class="dn">
											<td></td>
										</tr>
										<?php 
										$exp_ctr = 0;
										foreach($organization_experience as $oexperience){ 
										?>
										<tr>
											<td class="dn"><span class="teaching_organization_id"><?php echo $oexperience['organization_experience_id']; ?></span></td>
											<td class="dn"><span class="disp_orgn_index"><?php echo $exp_ctr; ?></span></td>
											<td><span class="disp_organization_name"><?php echo $oexperience['organization_name']; ?></span></td>
											<td><span class="disp_designation"><?php echo $oexperience['designation']; ?></span></td>
											<td class="col-lg-1" >
												<button class="btn btn-info btn-xs edit_orgn_exp_button" value="<?php echo $oexperience['organization_experience_id']; ?>"><i class="fa fa-edit"></i></button>
												<button class="btn btn-danger btn-xs" type="button" onClick="delete_orgn_experience(this,<?php echo $oexperience['organization_experience_id']; ?>);" ><i class="fa fa-trash-o"></i></button>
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