<?php 
require_once 'init.php';

$Response = new stdClass;

if (Input::post("action") == "install") {
    $required_fields = array(
        "key",
        "db_host", "db_name", "db_username"
    );

    if (Input::post("upgrade")) {
        $required_fields[] = "crypto_key";
    } else {
        $required_fields[] = "user_firstname";
        $required_fields[] = "user_email";
        $required_fields[] = "user_password";
        $required_fields[] = "user_timezone";
    }
    $submitable = true;

    foreach ($required_fields as $f) {
        if (!Input::post($f)) {
            $submitable = false;
        }
    }

    if ($submitable) {

        if (!Input::post("upgrade")) {
            if (
                !filter_var(Input::post("user_email"), FILTER_VALIDATE_EMAIL) ||
                !mb_strlen(Input::post("user_password")) >= 6
            ) {
                $submitable = false;
            }
        }

        if ($submitable) {
            $product_id = "19456996";
            $license_key = Input::post("key");
            $postcode_endpoint = "http://api.thepostcode.co";

            // Validate License Key
            $validation_url = $postcode_endpoint
                            . "/license/validate?" 
                            . http_build_query(array(
                                "id" => $product_id,
                                "key" => $license_key));
            $license_validation_result = @file_get_contents($validation_url);
            $license_validation_result = @json_decode($license_validation_result);

            if (isset($license_validation_result->result)) {
                if ($license_validation_result->result == 1) {
                    // Licence key is valid
                    $licence_is_valid = true;
                } else {
                    // Licence key is not valid
                    $licence_is_valid = false;
                }
            } else {
                // Couldn't connect to Post Code API.
                // Bypass validation
                $licence_is_valid = true;
            }


            if ($licence_is_valid) {
                // Data Source Name
                $dsn = 'mysql:host=' 
                     . Input::post("db_host") 
                     . ';dbname=' . Input::post("db_name")
                     . ';charset=utf8';
                $options = array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION);

                try{
                    $connection = new PDO($dsn, Input::post("db_username"), Input::post("db_password"), $options);
                    
                    $dbconfig_file_path = "../app/config/db.config.php";
                    $config_file_path = "../app/config/config.php";
                    $sql_file_path = "app/inc/db.sql";
                    $index_file_path = "../index.php";
                    $upgrade_sqls = array(
                        "1.0" => "app/inc/upgrade-1.0.sql"
                    );


                    $SQL = "";
                    if (Input::post("upgrade")) {
                        foreach ($upgrade_sqls as $version => $file) {
                            if ($version >= Input::post("upgrade")) {
                                if (is_file($file)) {
                                    $SQL .= file_get_contents($file);
                                } else {
                                    $sql_file_not_found = true;
                                    break;
                                }
                            }
                        }
                    } else {
                        if (is_file($sql_file_path)) {
                            $SQL .= file_get_contents($sql_file_path);
                        } else {
                            $sql_file_not_found = true;
                        }
                    }


                    if (empty($sql_file_not_found)) {
                        require_once $dbconfig_file_path;

                        if (DB_HOST == "NP_DB_HOST") {
                            # Install DB
                            $SQL = str_replace(
                                array(
                                    "TABLE_ACCOUNTS",
                                    "TABLE_GENERAL_DATA",
                                    "TABLE_ORDERS",
                                    "TABLE_PACKAGES",
                                    "TABLE_POSTS",
                                    "TABLE_USERS",

                                    "'ADMIN_EMAIL'",
                                    "'ADMIN_PASSWORD'",
                                    "'ADMIN_FIRSTNAME'",
                                    "'ADMIN_LASTNAME'",
                                    "'ADMIN_TIMEZONE'",
                                    "'ADMIN_DATE'",
                                ), 
                                array(
                                    Input::post("db_table_prefix") . TABLE_ACCOUNTS,
                                    Input::post("db_table_prefix") . TABLE_GENERAL_DATA,
                                    Input::post("db_table_prefix") . TABLE_ORDERS,
                                    Input::post("db_table_prefix") . TABLE_PACKAGES,
                                    Input::post("db_table_prefix") . TABLE_POSTS,
                                    Input::post("db_table_prefix") . TABLE_USERS,

                                    ":ADMIN_EMAIL",
                                    ":ADMIN_PASSWORD",
                                    ":ADMIN_FIRSTNAME",
                                    ":ADMIN_LASTNAME", 
                                    ":ADMIN_TIMEZONE",
                                    ":ADMIN_DATE"
                                ), 
                                $SQL
                            );
                            $smtp = $connection->prepare($SQL);

                            if (Input::post("upgrade")) {
                                $smtp->execute();
                            } else {
                                $smtp->execute(array(
                                    ":ADMIN_EMAIL" => Input::post("user_email"),
                                    ":ADMIN_PASSWORD" => password_hash(Input::post("user_password"), PASSWORD_DEFAULT),
                                    ":ADMIN_FIRSTNAME" => Input::post("user_firstname"),
                                    ":ADMIN_LASTNAME" => Input::post("user_lastname"),
                                    ":ADMIN_TIMEZONE" => Input::post("user_timezone"),
                                    ":ADMIN_DATE" => date("Y-m-d H:i:s")
                                ));
                            }

                            # Update DB Configuration file
                            $dbconfig = file_get_contents($dbconfig_file_path);
                            $dbconfig = str_replace(
                                array(
                                    "NP_DB_HOST",
                                    "NP_DB_NAME",
                                    "NP_DB_USER",
                                    "NP_DB_PASS",
                                    "NP_TABLE_PREFIX",
                                ),
                                array(
                                    Input::post("db_host"),
                                    Input::post("db_name"),
                                    Input::post("db_username"),
                                    Input::post("db_password"),
                                    Input::post("db_table_prefix"),
                                ),
                                $dbconfig
                            );
                            file_put_contents($dbconfig_file_path, $dbconfig);

                            # Update main configuation file
                            if (Input::post("upgrade")) {
                                $crypto_key = Input::post("crypto_key");
                            } else {
                                $key = Defuse\Crypto\Key::createNewRandomKey();
                                $crypto_key = $key->saveToAsciiSafeString();
                            }

                            $config = file_get_contents($config_file_path);
                            $config = str_replace(array("NP_CRYPTO_KEY", "NP_RANDOM_SALT"), 
                                                  array($crypto_key, generate_token(16)), 
                                                  $config);
                            file_put_contents($config_file_path, $config);

                            # Update index
                            $index = file_get_contents($index_file_path);
                            $index = preg_replace('/installation/', 'production', $index, 1);
                            file_put_contents($index_file_path, $index); 

                            # Active license
                            $activation_url = $postcode_endpoint
                                            . "/license/activate?" 
                                            . http_build_query(array(
                                                "id" => $product_id,
                                                "key" => $license_key,
                                                "ip" => $_SERVER["SERVER_ADDR"]));
                            $license_activation_result = @file_get_contents($activation_url);

                            $Response->result = 1;
                            if (Input::post("upgrade")) {
                                $Response->msg = "Application upgraded successfully!";
                            } else {
                                $Response->msg = "Application installed successfully!";
                            }
                        } else {
                            $Response->result = 107;
                            $Response->msg = "Something went wrong! It seems that application is already installed!";    
                        }
                    } else {
                        $Response->result = 106;
                        $Response->msg = "Some of SQL files didn't not found in install folder!";
                    }
                }catch(PDOException $e){
                    $Response->result = 105;
                    $Response->msg = "Invalid Database Credentials!";    
                }
            } else {
                $Response->result = 104;
                $Response->msg = "License key is not valid!";
            }
        } else {
            $Response->result = 103;
            $Response->msg = "Invalid inputs!";
        }
    } else {
        $Response->result = 102;
        $Response->msg = "Fill required fields!";
    }
} else {
    $Response->result = 101;
    $Response->msg = "Action required!";
}


// Print result
echo Input::get("callback") ? Input::get("callback")."(".json_encode($Response).")" 
                            : json_encode($Response);
exit;
