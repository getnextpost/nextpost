<?php
/**
 * Define database credentials
 */
define("DB_HOST", "NP_DB_HOST"); // Server address  
define("DB_NAME", "NP_DB_NAME"); // Database name  
define("DB_USER", "NP_DB_USER"); // User with an access to DB
define("DB_PASS", "NP_DB_PASS"); // User password to access database
define("DB_ENCODING", "utf8"); // DB connnection charset


/**
 * Define DB tables
 */
define("TABLE_PREFIX", "NP_TABLE_PREFIX");

// Set table names without prefix
define("TABLE_USERS", "users");
define("TABLE_ACCOUNTS", "accounts");
define("TABLE_PACKAGES", "packages");
define("TABLE_POSTS", "posts");
define("TABLE_GENERAL_DATA", "general_data");
define("TABLE_ORDERS", "orders");
