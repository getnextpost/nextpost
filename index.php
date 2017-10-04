<?php
define("VERSION", "2.0.01");
define("APP_VERSION", "2.0");
define("ENVIRONMENT", "installation"); // [development|production|installation]

// Path to root directory of app.
define("ROOTPATH", dirname(__FILE__));

// Path to app folder.
define("APPPATH", ROOTPATH."/app");


// Check if SSL enabled
$ssl = isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] && $_SERVER["HTTPS"] != "off" 
     ? true 
     : false;
define("SSL_ENABLED", $ssl);

// Define APPURL
$app_url = (SSL_ENABLED ? "https" : "http")
         . "://"
         . $_SERVER["SERVER_NAME"]
         . (dirname($_SERVER["SCRIPT_NAME"]) == DIRECTORY_SEPARATOR ? "" : "/")
         . trim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/");
define("APPURL", $app_url);


/**
 * Check ENVIRONMENT
 */
error_reporting(E_ALL);
if (ENVIRONMENT == "installation") {
    header("Location: ".APPURL."/install");
    exit;
} else if (ENVIRONMENT == "development") {
    ini_set('display_errors', 1);
} else if (ENVIRONMENT == "production") {
    ini_set('display_errors', 0);
} else {
    header('HTTP/1.1 503 Service Unavailable.', true, 503);
    echo 'Environment is invalid. Please contact developer for more information.';
    exit;
}



require_once APPPATH.'/autoload.php';
require_once APPPATH.'/config/config.php';
require_once APPPATH."/helpers/common.helper.php";
require_once APPPATH."/helpers/password.helper.php";


// Start routing.
$Router = new AltoRouter();
    $bp = trim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/");
    $Router->setBasePath($bp ? "/".$bp : "");
    
    // Index (Landing Page)
    $Router->map("GET|POST", "/", "Index");
    $Router->map("GET|POST", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/?", "Index");

    // Login
    $Router->map("GET|POST", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/login/?", "Login");

    // Signup
    $Router->map("GET|POST", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/signup/?", "Signup");

    // Logout
    $Router->map("GET", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/logout/?", "Logout");

    // Post
    $Router->map("GET|POST", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/post/[i:id]?/?", "Post");

    // Saved Posts
    $Router->map("GET|POST", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/saved-posts/?", "SavedPosts");

    // Scheduled Posts
    $Router->map("GET|POST", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/scheduled-posts/?", "ScheduledPosts");

    // Instagram Accounts
    $Router->map("GET|POST", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/accounts/?", "Accounts");

    // General Settings
    $Router->map("GET|POST", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/settings/?", "Settings");

    // API keys
    $Router->map("GET|POST", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/integrations/?", "Integrations");

    // Packages
    $Router->map("GET|POST", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/packages/?", "Packages");

    // Free Trial Package
    $Router->map("GET|POST", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/packages/trial/?", "TrialPackage");

    // New Package
    $Router->map("GET|POST", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/packages/new/?", "Package");

    // Edit Package
    $Router->map("GET|POST", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/packages/[i:id]/?", "Package");

    // Users
    $Router->map("GET|POST", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/users/?", "Users");

    // New User
    $Router->map("GET|POST", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/users/new/?", "User");

    // Edit User
    $Router->map("GET|POST", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/users/[i:id]/?", "User");

    // File Manager (Connector for inline)
    $Router->map("GET|POST", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/file-manager/connector/?", "FileManager");

    // Statistics
    $Router->map("GET|POST", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/statistics/?", "Statistics");

    // Expired
    $Router->map("GET", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/expired/?", "Expired");


    // Renew
    $Router->map("GET|POST", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/renew/?", "Renew");
    $Router->map("GET|POST", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/renew/pay/[i:id]/?", "Renew");

    
    # Checkout Results
    $Router->map("GET|POST", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/checkout/[i:oid]-[a:oidhash]/?", "CheckoutResult");
    $Router->map("GET|POST", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/checkout/error/?", "CheckoutResult");


    // Validate Post Media
    $Router->map("GET|POST", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/media-validator/?", "MediaValidator");

    // Cron
    $Router->map("GET", "/["
           . implode("|", array_keys(Config::get("applangs")))
           . ":lang]?/cron/?", "Cron");


$App = new App;
$App->setRouter($Router)->process();
