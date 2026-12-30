<section class="panel">
	<header class="panel-heading">
		Tutoring Experience
		<div class="btn-group clearfix pull-right dn">
			<button id="btn_add_experience" class="btn green btn-success ">
					Add New <i class="fa fa-plus"></i>
			</button>
		</div>
	</header>
	<div class="panel-body">
		<form name"add_tutoring_experience" id="add_tutoring_experience" action="" method="post">
		<input type="hidden" name="hd_tutor_id" id="hd_tutor_id" value="<?php echo $tutor_id; ?>">
		<table class="table  table-hover table-bordered" id="table_teaching_experience">
			<thead>
				<tr>
					<th>Subject and class</th>
					<th>School</th>
					<th>Location</th>
					<th>Remarks</th>
					<th class="col-lg-1">Actions</th>
				</tr>
			</thead>
			<tbody>
				<tr class="dn">
					<td></td>
				</tr>
				<?php 
				$exp_ctr = 0;
				foreach($tutoring_experience as $texperience){ 
				?>
				<tr>
					<td class="dn"><span class="teaching_experince_id"><?php echo $texperience['teaching_experience_id']; ?></span></td>
					<td class="dn"><span class="disp_exp_index"><?php echo $exp_ctr; ?></span></td>
					<td><span class="disp_subject_class"><?php echo $texperience['subject_class']; ?></span></td>
					<td><span class="disp_school"><?php echo $texperience['school']; ?></span></td>
					<td><span class="disp_location"><?php echo $texperience['location']; ?></span></td>
					<td><span class="disp_remarks"><?php echo $texperience['remarks']; ?></span></td>
					<td >
						<button class="btn btn-info btn-xs edit_exp_button" value="<?php echo $texperience['teaching_experience_id']; ?>"><i class="fa fa-edit"></i></button>
						<button class="btn btn-danger btn-xs" type="button" onClick="delete_tutoring_experience(this,<?php echo $texperience['teaching_experience_id']; ?>)"><i class="fa fa-trash"></i></button>
					</td>
				</tr>
				<?php $exp_ctr++; 
			} ?>                             
			</tbody>
		</table>
		 </form>
	</div>
</section>
<script type="text/javascript">
initTutor();
</script>