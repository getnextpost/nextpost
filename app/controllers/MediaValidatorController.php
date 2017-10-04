<?php
/**
 * MediaValidator Controller
 */
class MediaValidatorController extends Controller
{
    /**
     * Output response
     * @var stdClass
     */
    private $response;

    /**
     * Url to validate
     * @var string
     */
    private $url;



    /**
     * Process
     */
    public function process()
    {  
        $this->response = new stdClass;

        if ($this->getVariable("AuthUser") && !$this->getVariable("AuthUser")->isExpired()){
            if (Input::get("url")) {
                $this->response->result = 1;
                $this->url = Input::get("url");

                if (strpos($this->url, APPURL) === 0) {
                    // Local file
                    $this->validateLocalFile();
                } else if (strpos($this->url, "https://dl.dropboxusercontent.com/") === 0) {
                    // Dropbox
                    $this->validateDropboxFile();
                } else if (strpos($this->url, "livefilestore.com/") !== false) {
                    // OneDrive
                    $this->validateOneDriveFile();
                } else if (strpos($this->url, "https://www.googleapis.com/drive/v3/files/") === 0) {
                    // Google Drive
                    $this->validateGoogleDriveFile();
                } else if (preg_match("/https?:\/\/(www\.)?instagram.com\/p\/([a-z0-9\-_]+)/i", $this->url)) {
                    // Instagram Grab
                    $this->grabFromInstagram();
                } else {
                    // Validate Other URL
                    $this->validateGeneralUrl();
                }
            } else {
                $this->response->result = 102;
                $this->response->msg = "url is required";
            }
        } else {
            $this->response->result = 101;
            $this->response->msg = "Unauthorized user";
        }


        echo Input::get("callback") ? Input::get("callback")."(".json_encode($this->response).")" 
                                    : json_encode($this->response);
        exit;
    }



    /**
     * Validate local file
     * @param  string $url url to validate
     * @return self      
     */
    private function validateLocalFile()
    {   
        $ext = strtolower(pathinfo(str_replace(APPURL, ROOTPATH, $this->url), PATHINFO_EXTENSION));

        $this->response->url = $this->url;

        switch ($ext) {
            case "jpeg":
            case "jpg":
                $this->response->valid = 1;
                $this->response->type = "image";
                break;

            case "png":
                $this->response->valid = 1;
                $this->response->type = "image";
                break;

            case "mp4":
                $this->response->valid = 1;
                $this->response->type = "video";
                break;
            
            default:
                $this->response->valid = 0;
                $this->response->type = null;
                break;
        }

        return $this;
    }



    /**
     * Validate and grab file from Dropbox
     * @return self
     */
    private function validateDropboxFile()
    {
        if ($headers = @get_headers(urldecode($this->url), 1)) {
            $content_type = isset($headers["Content-Type"]) 
                          ? $headers["Content-Type"]
                          : null;

            switch ($content_type) {
                case "image/jpeg":
                case "image/jpg":
                    $this->response->valid = 1;
                    $this->response->type = "image";
                    $ext = "jpg";
                    break;

                case "image/png":
                    $this->response->valid = 1;
                    $this->response->type = "image";
                    $ext = "png";
                    break;

                case "video/mp4":
                    $this->response->valid = 1;
                    $this->response->type = "video";
                    $ext = "mp4";
                    break;
                
                default:
                    $this->response->valid = 0;
                    $this->response->type = null;
                    break;
            }


            if ($this->response->valid) {
                $dir = ROOTPATH
                     . "/assets/uploads/"
                     . $this->getVariable("AuthUser")->get("id")
                     . "/dropbox";

                if (!file_exists($dir)) {
                    mkdir($dir, 0755);
                }

                $filename = uniqid("dropbox-") . "." . $ext;
                file_put_contents($dir . "/". $filename, file_get_contents($this->url));
                $this->response->url = APPURL 
                                     . "/assets/uploads/" 
                                     . $this->getVariable("AuthUser")->get("id")
                                     . "/dropbox/"
                                     . $filename;
            }
        }

        return $this;
    }



    /**
     * Validate and grab file from OneDrive
     * @return self
     */
    private function validateOneDriveFile()
    {
        if ($headers = @get_headers(urldecode($this->url), 1)) {
            $content_type = isset($headers["Content-Type"]) 
                          ? $headers["Content-Type"]
                          : null;

            switch ($content_type) {
                case "image/jpeg":
                case "image/jpg":
                    $this->response->valid = 1;
                    $this->response->type = "image";
                    $ext = "jpg";
                    break;

                case "image/png":
                    $this->response->valid = 1;
                    $this->response->type = "image";
                    $ext = "png";
                    break;

                case "video/mp4":
                    $this->response->valid = 1;
                    $this->response->type = "video";
                    $ext = "mp4";
                    break;
                
                default:
                    $this->response->valid = 0;
                    $this->response->type = null;
                    break;
            }


            if ($this->response->valid) {
                $dir = ROOTPATH
                     . "/assets/uploads/"
                     . $this->getVariable("AuthUser")->get("id")
                     . "/onedrive";

                if (!file_exists($dir)) {
                    mkdir($dir, 0755);
                }

                $filename = uniqid("onedrive-") . "." . $ext;
                file_put_contents($dir . "/". $filename, file_get_contents($this->url));
                $this->response->url = APPURL 
                                     . "/assets/uploads/" 
                                     . $this->getVariable("AuthUser")->get("id")
                                     . "/onedrive/"
                                     . $filename;
            }
        }

        return $this;
    }



    /**
     * Validate and grab file from Google Drive
     * @return self
     */
    private function validateGoogleDriveFile()
    {
        $url = parse_url($this->url);

        $query_string = $url['query'];
        parse_str($query_string, $query_string);
        $query_string = json_decode(json_encode($query_string));

        $url = $url['scheme'] . '://' . $url['host'] . $url['path'];

        switch ($query_string->ext) {
            case "jpeg":
            case "jpg":
                $this->response->valid = 1;
                $this->response->type = "image";
                $ext = "jpg";
                break;

            case "png":
                $this->response->valid = 1;
                $this->response->type = "image";
                $ext = "png";
                break;

            case "mp4":
                $this->response->valid = 1;
                $this->response->type = "video";
                $ext = "mp4";
                break;
            
            default:
                $this->response->valid = 0;
                $this->response->type = null;
                break;
        }

        if ($this->response->valid) {
            $dir = ROOTPATH
                 . "/assets/uploads/"
                 . $this->getVariable("AuthUser")->get("id")
                 . "/google-drive";

            if (!file_exists($dir)) {
                mkdir($dir, 0755);
            }

            $filename = uniqid("google-drive-") . "." . $ext;
            $fp = fopen ($dir . "/". $filename, 'w+');

            set_time_limit(0);
            $ch = curl_init($url."?alt=media&access_token=".$query_string->token);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer ' . $query_string->token));
            curl_setopt($ch, CURLOPT_TIMEOUT, 50);
            curl_setopt($ch, CURLOPT_FILE, $fp); 
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            $data = curl_exec ($ch);
            curl_close($ch);

            fputs($fp, $data);
            fclose($fp);


            $this->response->url = APPURL 
                                 . "/assets/uploads/" 
                                 . $this->getVariable("AuthUser")->get("id")
                                 . "/google-drive/"
                                 . $filename;
        }


        return $this;
    }    



    /**
     * Grab Media from Instagrm URL or Embed code
     * @return [type] [description]
     */
    private function grabFromInstagram()
    {
        preg_match("/https?:\/\/(www\.)?instagram.com\/p\/([a-z0-9\-_]+)/i", $this->url, $match);

        if (class_exists("DomDocument")) {
            $doc = new DomDocument();
            @$doc->loadHTML(file_get_contents($match[0]));
            $xpath = new DOMXPath($doc);
            $query = '//*/meta[starts-with(@property, \'og:\')]';
            $metas = $xpath->query($query);
            
            $meta_tags = array();
            foreach ($metas as $meta) {
                $property = $meta->getAttribute('property');
                $content = $meta->getAttribute('content');
                $meta_tags[$property] = $content;
            }


            if (isset($meta_tags["og:type"])) {
                switch ($meta_tags["og:type"]) {
                    case "instapp:photo":
                        $this->response->valid = 1;
                        $this->response->type = "image";
                        $file = $meta_tags["og:image"];
                        break;

                    case "video":
                        $this->response->valid = 1;
                        $this->response->type = "video";
                        $file = $meta_tags["og:video"];
                        break;
                    
                    default:
                        $this->response->valid = 0;
                        $this->response->type = null;
                        break;
                }


                if ($this->response->valid) {
                    $dir = ROOTPATH
                         . "/assets/uploads/"
                         . $this->getVariable("AuthUser")->get("id")
                         . "/instagram";

                    if (!file_exists($dir)) {
                        mkdir($dir, 0755);
                    }

                    $filename = basename($file);
                    if (!file_exists($dir . "/". $filename)) {
                        file_put_contents($dir . "/". $filename, file_get_contents($file));
                    }

                    $this->response->url = APPURL 
                                         . "/assets/uploads/" 
                                         . $this->getVariable("AuthUser")->get("id")
                                         . "/instagram/"
                                         . $filename;
                }
            }
        }

        return $this; 
    }



    /**
     * Validate media from undefined URL
     * @return self 
     */
    private function validateGeneralUrl()
    {
        if ($headers = @get_headers(urldecode($this->url), 1)) {
            $this->response->url = $this->url;
            $content_type = isset($headers["Content-Type"]) 
                          ? $headers["Content-Type"]
                          : null;

            switch ($content_type) {
                case "image/jpeg":
                case "image/jpg":
                    $this->response->valid = 1;
                    $this->response->type = "image";
                    $ext = "jpg";
                    break;

                case "image/png":
                    $this->response->valid = 1;
                    $this->response->type = "image";
                    $ext = "png";
                    break;

                case "video/mp4":
                    $this->response->valid = 1;
                    $this->response->type = "video";
                    $ext = "mp4";
                    break;
                
                default:
                    $this->response->valid = 0;
                    $this->response->type = null;
                    break;
            }
        }

        return $this;
    }
}