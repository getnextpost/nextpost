<?php 
// Default timezone
date_default_timezone_set("UTC"); 

// Defaullt multibyte encoding
mb_internal_encoding("UTF-8"); 

// ROOTPATH
define("ROOTPATH", dirname(__FILE__)."/..");

require_once ROOTPATH."/install/app/helpers/common.helper.php";
require_once ROOTPATH."/install/app/helpers/password.helper.php";
require_once ROOTPATH."/install/app/vendor/RandomCompat/random.php";
require_once ROOTPATH."/install/app/core/Autoloader.php";

$loader = new Autoloader;
$loader->register();
$loader->addBaseDir(ROOTPATH.'/install/app/core');
$loader->addBaseDir(ROOTPATH.'/install/app/vendor');
