<?php
error_reporting(E_ALL);
$files = glob("avatar/*.{png,jpg,jpeg,JPG,}", GLOB_BRACE);

foreach ($files as $file) 
{
	ini_set("gd.jpeg_ignore_warning", 1);
	@ini_set('default_charset', 'UTF-8');
  // get the image size
  $imagesize = getimagesize($file);
  $width_orig = $imagesize[0];
  $height_orig = $imagesize[1];

  echo "<pre>";
  echo $file;
  //print_r($imagesize);


  $dst_w = 300;

	if($width_orig > 300 && $imagesize['mime'] == 'image/jpeg') {
	  if($width_orig != $dst_w)
	  {

	    $dst_h_multiplier = $dst_w / $width_orig;
	    $dst_h = $dst_h_multiplier * $height_orig;

	    $dst = imagecreatetruecolor($dst_w, $dst_h);
	    $image = imagecreatefromjpeg($file);
	    imagecopyresampled($dst, $image, 0, 0, 0, 0, $dst_w, $dst_h ,$width_orig, $height_orig);

	    imagejpeg($dst,'avatarb'.str_replace('avatar', '',$file),100);  
	    echo "changed";
	  }
	}else if($imagesize['mime'] == 'image/jpeg'){
		$dst = imagecreatetruecolor($width_orig, $height_orig);
	    $image = imagecreatefromjpeg($file);
	    imagecopyresampled($dst, $image, 0, 0, 0, 0, $width_orig, $height_orig ,$width_orig, $height_orig);

	    imagejpeg($dst,'avatarb'.str_replace('avatar', '',$file),100);  
	    echo "copied";
	}

	if($width_orig > 300 && $imagesize['mime'] == 'image/png') {
	  if($width_orig != $dst_w)
	  {

	    $dst_h_multiplier = $dst_w / $width_orig;
	    $dst_h = $dst_h_multiplier * $height_orig;

	    $dst = imagecreatetruecolor($dst_w, $dst_h);
	    $image = imagecreatefrompng($file);
	    imagecopyresampled($dst, $image, 0, 0, 0, 0, $dst_w, $dst_h ,$width_orig, $height_orig);

	    imagepng($dst,'avatarb'.str_replace('avatar', '',$file),9);  
	    echo "changed";
	  }
	}else if($imagesize['mime'] == 'image/png'){
		$dst = imagecreatetruecolor($width_orig, $height_orig);
	    $image = imagecreatefrompng($file);
	    imagecopyresampled($dst, $image, 0, 0, 0, 0, $width_orig, $height_orig ,$width_orig, $height_orig);

	    imagepng($dst,'avatarb'.str_replace('avatar', '',$file),9);  
	    echo "copied";
	}


}



?>