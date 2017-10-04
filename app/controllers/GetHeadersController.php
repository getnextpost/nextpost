<?php
/**
 * GetHeaders Controller
 */
class GetHeadersController extends Controller
{
    /**
     * Process
     */
    public function process()
    {  
       $this->getHeaders();
    }


    public function getHeaders()
    {
        $Response = new stdClass;
        $Response->result = 0;

        if (Input::get("url")) {
            if ($headers = @get_headers(urldecode(Input::get("url")), 1)) {
                $Response->result = 1;
                $Response->headers = $headers;
            }
        }

        echo Input::get("callback") ? Input::get("callback")."(".json_encode($Response).")" 
                                    : json_encode($Response);
        exit;
    }
}