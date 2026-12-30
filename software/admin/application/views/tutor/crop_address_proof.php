
  <title>Crop Image</title>
  <link rel='stylesheet' href='<?php echo base_url(); ?>css/crop/style.css' type='text/css' />
  <link rel='stylesheet' href='<?php echo base_url(); ?>css/crop/jquery.Jcrop.css' type='text/css' />
  <script src='<?php echo base_url(); ?>/js/crop/jquery.min.js'></script>
  <script src='<?php echo base_url(); ?>/js/crop/jquery.Jcrop.js'></script>
  <section class="main-content">
  	<section class="wrapper">
    <div class="row" >
    <section class="panel col-md-12 col-lg-12">
    <?php echo form_open('tutors/doCroppingAddressProof'); ?>
    <br clear="all">
        <br>
        <img style='margin:0 auto;' src='<?php echo base_url().'address_proof/'.$upload_data['raw_name'].$upload_data['file_ext']; ?>' id='cropbox'>
        <input type='hidden' id='x' name='x' />
        <input type='hidden' id='y' name='y' />
        <input type='hidden' id='w' name='w' />
        <input type='hidden' id='h' name='h' />
        <input type='hidden' id='source_image' name='source_image' value='<?php echo $upload_data["full_path"]; ?>' />
        <input type='hidden' id='source_path' name='source_path' value='<?php echo $upload_data["file_path"]; ?>' />
        <input type='hidden' id='hd_tutor_id' name='hd_tutor_id' value='<?php echo $tutor_id; ?>' />
        <input type='hidden' id='hd_address_proof_name' name='hd_address_proof_name' value='<?php echo $picture_name; ?>' />
        <br clear="all">
        <br>
        <button class='btn btn-success' type='submit'>Save</button>
     		<br clear="all">
        <br>
    <?php echo form_close(); ?>
    </section>
    </div>
    </section>
  </section>
  <script type='text/javascript'>
   
    $(function(){
   
      $('#cropbox').Jcrop({
        aspectRatio: 1,
        minSize: [ 120, 120 ],
        onSelect: updateCoords
      });
   
    });
   
    function updateCoords(c)
    {
      $('#x').val(c.x);
      $('#y').val(c.y);
      $('#w').val(c.w);
      $('#h').val(c.h);
    };
   
    function checkCoords()
    {
      if (parseInt($('#w').val())) return true;
      alert('Please select a crop region then press submit.');
      return false;
    };
   
  </script>