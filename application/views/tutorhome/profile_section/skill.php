<section class="panel">
					<div>
							<header class="panel-heading" style="border-bottom:1px solid #808080;"><i class="fa fa-star" aria-hidden="true"></i> 
									Subject
									<span class="tools pull-right">
										<a class="fa fa-chevron-down" href="javascript:;" onclick=""></a>
								</span>
							</header>
							<form action="update_skills" name="frm_select_skill" id="frm_select_skill" method="post" role="form"> 
								<input type="hidden" name="hd_tutor_id" id="hd_tutor_id" value="<?php echo $tutor_id; ?>">
								<?php
									$skill_list_html = '';
									foreach($selected_skills as $select_skill){
											$skill_id_list[] = $select_skill['skill_id'];
											$skill_list_html .= '<div class="col-lg-4"><i class="fa fa-check-square-o btn-xs btn-success btn "></i> '.$select_skill['skill_name'].'</div>';
									}
								?>
								<div class="panel-body" id="div_skill_list">
									<?php echo $skill_list_html; ?>
										<br clear="all">
										<button id="update-tutor-skill" class="btn btn-info pull-right" type="button" onclick="tmt_toggle('#div_skill_list','#div_skill_checkbox',this,'#edit-button-set');"><i class="fa fa-edit"></i> Edit</button>
								</div>
								<div class="panel-body dn" id="div_skill_checkbox">
								 
									<?php
										$categories = array();
										foreach ($category_list as $key => $value) {
												$categories[$value['skill_category_id']] = $value['skill_category_name'];
										}
										$subcategories = array();
										foreach ($subcategory_list as $key => $value) {
												$subcategories[$value['skill_subcategory_id']] = $value['skill_subcategory_name'];
										}
										$results = array();
										foreach($skills as $key => $skill){
												$results[$skill['skill_category_id']][$skill['skill_subcategory_id']][] = $skill;
										}

										foreach($results as $key =>  $result){
											if(count($result) > 2) {
													?>
													<div class="skill_category div_toggle skill_list_items horizontal-bar" style="display:block;"><b> + <?php echo $categories[$key]; ?></b></div>
													<div class="skill_list_items">
													<?php
													foreach ($result as $key => $subcategory) {
															?>
															<div class="skill_subcategory" class=" skill_list_items" style="display:block;"><b>&nbsp;&nbsp;&nbsp;+ <?php echo $subcategories[$key]; ?></b></div>
															<div class="skill_list_items " style="margin-left:12px;">
																	<label class="checkboxes"><input type="checkbox" name="checkbox_all" class="check_all" > Select all</label><br clear="all">
																	<?php
																	foreach ($subcategory as $key => $skill) {
																	?>
																			<label class="checkboxes col-lg-4">
																					<input type="checkbox" value="<?php echo $skill['skill_id']; ?>" name="skills[]" class="skill_checkbox"  <?php if(!empty($selected_skills)) { if(in_array($skill['skill_id'],$skill_id_list)){ echo "checked"; } } ?> >
																					<input type="hidden" name="hd_skill_name[]" class="hd_skill_name" value="<?php echo $skill['skill_name']; ?>" ><?php echo $skill['skill_name']; ?>
																			</label>
																	<?php
																	}
																	?>
															</div>
															<br clear="all">
															<?php
													} ?>
													</div>
													<?php
											} else {
													?>
													<div class="skill_category div_toggle skill_list_items horizontal-bar" style="display:block;"><b> + <?php echo $categories[$key]; ?></b></div>
													<div class="skill_list_items">
													<label class="checkboxes"><input type="checkbox" name="checkbox_all" class="check_all" > Select all</label><br clear="all">
													<?php
													foreach($result[0] as $key => $skill){
															?>
															<label class="checkboxes col-lg-4">
																	<input type="checkbox" value="<?php echo $skill['skill_id']; ?>" name="skills[]" class="skill_checkbox" <?php if(!empty($selected_skills)) { if(in_array($skill['skill_id'],$skill_id_list)){ echo "checked"; } } ?> >
																	<input type="hidden" name="hd_skill_name[]" class="hd_skill_name" value="<?php echo $skill['skill_name']; ?>" >
																	<?php echo $skill['skill_name']; ?>
															</label>
															<?php
													} ?>
													<br clear="all">
													</div>
													<?php
											}
										}                                      
									?>
								
								<div class="form-group">
									<div class="col-lg-offset-4 col-lg-12">
										<button id="save-tutor-skill-info" class="btn btn-success margin5" type="submit" onclick="tmt_toggle('')"><i class="fa fa-save"></i> Save</button>
										<button id="cancel-tutor-general-info" class="btn btn-danger  margin5" type="button" onclick="tmt_toggle('#div_skill_checkbox','#div_skill_list','','#update-tutor-skill');"><i class="fa fa-times"></i> Cancel</button>                                        
									</div>
								</div>
							</form>
							</div>
						</section>
<script type="text/javascript">
initTutor();
</script>