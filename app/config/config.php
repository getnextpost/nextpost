<?php 
require_once APPPATH.'/config/db.config.php';
require_once APPPATH.'/config/i18n.config.php';
require_once APPPATH.'/config/common.config.php';

Config::set("applangs", $applangs);
Config::set("default_applang", $default_applang);

Config::set("appname", "NextPost v".APP_VERSION." by PostCode");
Config::set("appdesc", "NextPost - Auto Post, Schedule & Manage your Instagram Multi Accounts");
Config::set("appkeywords", "nextpost, instagram, auto post, "
                         . "schedule, multiple accounts, social media");



// ASCII Secure random crypto key
define("CRYPTO_KEY", "NP_CRYPTO_KEY");

// General purpose salt
define("SALT", "v5:<XK2f8c5@*)?hAvvJ%PdfJhQtSc+s");
