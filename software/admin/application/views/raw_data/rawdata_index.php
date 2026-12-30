<div id="contentholder">
  <section id="main-content">
    <section class="wrapper">
      <div class="row">
        <div class="col-lg-12">
          <section class="panel">
            <header class="panel-heading" style="border-bottom:1px solid #808080;">
              Raw Data Listing
              <a href="<?php echo base_url(); ?>rawdatas/add" class="pull-right btn btn-sm btn-primary">
                <i class="icon-plus"></i> Add Raw Data
              </a>
            </header>
            <div class="panel-body">
              <div class="adv-table">
                <table class="table table-bordered table-striped table-hover">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Name</th>
                      <th>Mobile Number</th>
                      <th>Email</th>
                      <th>Subject Detail</th>
                      <th>Area</th>
                      <th>Qualification</th>
                      <th>12th Passing Year</th>
                      <th>Hourly Rate</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (!empty($rawrecords)) {
                      foreach ($rawrecords as $row) { ?>
                      <tr>
                        <td><?php echo $row->id; ?></td>
                        <td><?php echo htmlspecialchars((string)$row->name); ?></td>
                        <td><?php echo htmlspecialchars((string)$row->mobile_number); ?></td>
                        <td><?php echo htmlspecialchars((string)$row->email); ?></td>
                        <td><?php echo htmlspecialchars((string)$row->subject_detail); ?></td>
                        <td><?php echo htmlspecialchars((string)$row->area); ?></td>
                        <td><?php echo htmlspecialchars((string)$row->qualification); ?></td>
                        <td><?php echo htmlspecialchars((string)$row->{"12th_passing_year"}); ?></td>
                        <td><?php echo htmlspecialchars((string)$row->hourly_rate); ?></td>
                      </tr>
                    <?php }
                    } else { ?>
                      <tr>
                        <td colspan="9" class="text-center">No raw data records found.</td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </section>
        </div>
      </div>
    </section>
  </section>
</div>
