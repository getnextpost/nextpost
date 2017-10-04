<?php 
require_once APPPATH.'/config/db.config.php';
require_once APPPATH.'/config/i18n.config.php';
require_once APPPATH.'/config/common.config.php';

Config::set("applangs", $applangs);
Config::set("default_applang", $default_applang);


// ASCII Secure random crypto key
define("CRYPTO_KEY", "NP_CRYPTO_KEY");

// General purpose salt
define("NP_SALT", "NP_RANDOM_SALT");
