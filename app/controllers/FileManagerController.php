<?php
/**
 * FileManager Controller
 */
class FileManagerController extends Controller
{
    /**
     * Process
     */
    public function process()
    {
        if (!$this->getVariable("AuthUser")){
            header("Location: ".APPURL."/login");
            exit;
        } else if ($this->getVariable("AuthUser")->isExpired()) {
            header("Location: ".APPURL."/expired");
            exit;
        }

        $this->connect();
    }



    /**
     * Connect to file manager
     * @return void
     */
    private function connect()
    {
        require_once APPPATH."/vendor/elFinder/autoload.php";


        /**
         * Access control function for elFinder File Manager
         */
        function elfinder_access_control($attr, $path, $data, $volume)
        {
            return strpos(basename($path), '.') === 0 || strtolower(pathinfo($path, PATHINFO_EXTENSION)) == "php"       // if file/folder begins with '.' (dot)
                ? !($attr == 'read' || $attr == 'write')    // set read+write to false, other (locked+hidden) set to true
                :  null;                                    // else elFinder decide it itself
        }



        /**
         * File manager configurations
         */
        $path_to_users_directory = ROOTPATH."/assets/uploads/"
                                 . $this->getVariable("AuthUser")->get("id")
                                 . "/";

        if (!file_exists($path_to_users_directory)) {
            mkdir($path_to_users_directory);
        } 

        $user_dir_url = APPURL."/assets/uploads/"
                      . $this->getVariable("AuthUser")->get("id")
                      . "/";

        $options = array(
            "roots" => array(
                array(
                    "driver" => "LocalFileSystem",
                    "alias" => "My Files",
                    "path" => $path_to_users_directory,
                    "URL" => $user_dir_url,
                    "uploadDeny" => array("all"),
                    "uploadAllow" => array("image/png", "image/jpeg", "video/mp4"),
                    "uploadOrder" => array("deny", "allow"),
                    "accessControl" => "elfinder_access_control"
                )
            )
        );


        //elFinder::$netDrivers['ftp'] = 'FTP';
        $connector = new elFinderConnector(new elFinder($options));
        $connector->run();
    }
}
