<div id="contentholder">
	<section id="main-content" class="login-wrap">
		<section class="wrapper">
			<section class="panel">
				<header class="panel-heading" style="border-bottom:1px solid #808080;">
					Payment Collection Report
				</header>
				<div class="panel-body">
					<div>
						<table class="display table table-bordered"> 
							<th>
								Tutor Name
							</th>
							<th>
								Payment Mode
							</th>
							<th>
								Payment Amount
							</th>
							<th>
								Payment Date
							</th>
							<th>
								Payment Remarks
							</th>
							<?php foreach($payments as $payment){
							?>
							<tr>
								<td>
									<?php echo $payment['name']; ?>
								</td>
								<td>	
									<?php 	if($payment['payment_mode'] == 1 ) echo "Cash";
											else if($payment['payment_mode'] == 2 ) echo "Delhivery";
											else if($payment['payment_mode'] == 3 ) echo "Cheque"; 
											else if($payment['payment_mode'] == 4) echo "NEFT"; 
											else if($payment['payment_mode'] == 5 ) echo "Bank Transfer"; 
									?>
								</td>
								<td>	
									<?php echo $payment['payment_amount']; ?>
								</td>
								<td>	
									<?php echo date("d-M-Y",$payment['payment_date']); ?>
								</td>
								<td>	
									<?php echo $payment['payment_remarks']; ?>
								</td>
							</tr>
							<?php
								} ?>
						</table>
					</div>
				</div>
			</section>
		</section>
	</section>
</div>