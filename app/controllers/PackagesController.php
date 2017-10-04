<?php
/**
 * Packages Controller
 */
class PackagesController extends Controller
{
    /**
     * Process
     */
    public function process()
    {
        if (!$this->getVariable("AuthUser") || !$this->getVariable("AuthUser")->isAdmin()){
            header("Location: ".APPURL."/packages");
            exit;
        } else if ($this->getVariable("AuthUser")->isExpired()) {
            header("Location: ".APPURL."/expired");
            exit;
        }

        $Packages = Controller::model("Packages");
            $Packages->orderBy("id","ASC")
                     ->fetchData();
        $this->setVariable("Packages", $Packages)
             ->setVariable("Settings", Controller::model("GeneralData", "site-settings"));

        
        $this->removePackage();
        $this->view("packages");
    }



    public function removePackage()
    {
        if (Input::post("action") == "remove") {
            $Response = new stdClass;
            $Package = Controller::model("Package", Input::post("id"));

            if ($Package->isAvailable() && $Package->get("type") != 1) {
                $Package->delete();
                $Response->result = 1;
            }

            echo Input::get("callback") ? 
                    Input::get("callback")."(".json_encode($Response).")" : 
                        json_encode($Response);
            exit;
        }
    }
}