<?php defined('BASEPATH') OR exit('No direct script access allowed');
$autoload['packages'] = array();
$autoload['libraries'] = array('database', 'session', 'csvimport', 'email', 'upload');
$autoload['drivers'] = array();
$autoload['helper'] = array('url', 'file', 'form', 'cookie');
$autoload['config'] = array();
$autoload['language'] = array();
$autoload['model'] = array('core_model'=>'core_layout', 'datatable_model'=>'dt_model');