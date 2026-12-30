<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

$active_group = 'default';
$active_record = TRUE;
$city_name = explode(".",$_SERVER['SERVER_NAME']);
$db_name = 'delhi_software';
//if(count($city_name) > 2 )
//	$db_name = $city_name[0].'_software';
//else 
//	$db_name = 'delhi_software';

$db_name = "delhi_software";

if (isset($_SERVER['HTTP_HOST']) && ($_SERVER['HTTP_HOST'] == 'localhost' || $_SERVER['HTTP_HOST'] == '127.0.0.1')) {
	$db['default']['hostname'] = 'localhost';
	$db['default']['username'] = 'root';
	$db['default']['password'] = '';
	$db['default']['database'] = 'trymytutor_delhi';
} else {
	$db['default']['hostname'] = 'localhost';
	$db['default']['username'] = 'u254765578_dehli_user';
	$db['default']['password'] = '3ELi|Ln~Vx>';
	$db['default']['database'] = 'u254765578_delhi_software';
}

$db['default']['dbdriver'] = 'mysqli';
$db['default']['dbprefix'] = '';
$db['default']['pconnect'] = TRUE;
$db['default']['db_debug'] = TRUE;
$db['default']['cache_on'] = FALSE;
$db['default']['cachedir'] = '';
$db['default']['char_set'] = 'utf8';
$db['default']['dbcollat'] = 'utf8_general_ci';
$db['default']['swap_pre'] = '';
$db['default']['autoinit'] = TRUE;
$db['default']['stricton'] = FALSE;

$db['webdb']['hostname'] = 'localhost'; /* '203.124.112.192'; */
$db['webdb']['username'] = 'root';
$db['webdb']['password'] = 'Sandeep#123';
$db['webdb']['database'] = 'trymytutor';
$db['webdb']['dbdriver'] = 'mysql';
$db['webdb']['dbprefix'] = '';
$db['webdb']['pconnect'] = TRUE;
$db['webdb']['db_debug'] = TRUE;
$db['webdb']['cache_on'] = FALSE;
$db['webdb']['cachedir'] = '';
$db['webdb']['char_set'] = 'utf8';
$db['webdb']['dbcollat'] = 'utf8_general_ci';
$db['webdb']['swap_pre'] = '';
$db['webdb']['autoinit'] = TRUE;
$db['webdb']['stricton'] = FALSE;

$db['examdb']['hostname'] = 'localhost'; /* '203.124.112.192'; */
$db['examdb']['username'] = 'root';
$db['examdb']['password'] = 'Sandeep#123';
$db['examdb']['database'] = 'teaching_test';
$db['examdb']['dbdriver'] = 'mysql';
$db['examdb']['dbprefix'] = '';
$db['examdb']['pconnect'] = TRUE;
$db['examdb']['db_debug'] = TRUE;
$db['examdb']['cache_on'] = FALSE;
$db['examdb']['cachedir'] = '';
$db['examdb']['char_set'] = 'utf8';
$db['examdb']['dbcollat'] = 'utf8_general_ci';
$db['examdb']['swap_pre'] = '';
$db['examdb']['autoinit'] = TRUE;
$db['examdb']['stricton'] = FALSE;


/* End of file database.php */
/* Location: ./application/config/database.php */
