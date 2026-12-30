<table>
	<tr>
	    <th>Name</th>
	    <th>Mobile</th>
	    <th>Hourly Rate</th>
	</tr>
	<?php foreach ($tutors as $tutor) {
	?>
	<tr>
		<td><a href='<?php echo base_url()."tutors/display_profile?id=".$tutor["tutor_id"]; ?>' target="_blank"><?php echo $tutor['name']; ?></a></td>
		<td><?php echo $tutor['mobile']; ?></td>
		<td><?php echo $tutor['hourly_rate']; ?></td>
	</tr>	
	<?php
	} ?>
</table>
		
		


