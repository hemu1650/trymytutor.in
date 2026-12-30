<?php
ini_set('max_execution_time', 300);
?>
<div id="contentholder">
  <section id="main-content">
    <section class="wrapper">
      <section>
		<form name="dataScraping" method="POST" action="schoolsDataScrap">
			<input type="hidden" name="clsdatascraping_action" value="DataScrapingOfSchool">
			<table>
				<tr>
					<td>Start : </td>
					<td>
						<input type="text" name="clsdatascraping_start" value="<?php echo $dataScrapingStart; ?>">
						For E.G.(2778002)
					</td>
				</tr>
				<tr>
					<td>End : </td>
					<td>
						<input type="text" name="clsdatascraping_end" value="<?php echo $dataScrapingEnd; ?>">
						For E.G.(2778002)
					</td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td>
						<input type="submit" name="submit" value="Submit">
					</td>
				</tr>
			</table>
		</form>
		
		<?php
			if(is_array($arrScrappedData) && count($arrScrappedData))
			{
				?>
					<table border="1" align="center">
						<tr>
							<td colspan="3" align="center">Scrapped Data</td>
						</tr>
						<tr>
							<td>School Name</td>
							<td>Postal Address</td>
							<td>Pincode</td>
						</tr>
				<?php
				foreach($arrScrappedData as $scrapedData)
				{
					?>
						<tr>
							<td><?php echo $scrapedData['school_name']; ?></td>
							<td><?php echo $scrapedData['postal_address']; ?></td>
							<td><?php echo $scrapedData['pincode']; ?></td>
						</tr>
					<?php
				}
				?>
					</table>
				<?php
			}
		?>
		</section>
	</section>
</section>
</div>