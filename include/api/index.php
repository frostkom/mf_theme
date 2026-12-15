<?php

if(!defined('ABSPATH'))
{
	$folder = str_replace("/wp-content/themes/mf_theme/include/api", "/", dirname(__FILE__));
	require_once($folder."wp-load.php");
}

if(!isset($obj_theme))
{
	$obj_theme = new mf_theme();
}

$json_output = [];

$type = check_var('type', 'char');
$value = check_var('value', 'char');

switch($type)
{
	case 'load_more':
		$json_output['success'] = true;
		$json_output['response'] = $obj_theme->get_more_posts(array('limit_start' => $value));
	break;
}

wp_send_json($json_output);