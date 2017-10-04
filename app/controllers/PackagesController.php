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
            $Packages->setPageSize(20)
                     ->setPage(Input::get("page"))
                     ->orderBy("id","ASC")
                     ->fetchData();
        $this->setVariable("Packages", $Packages)
             ->setVariable("PaymentSettings", Controller::model("GeneralData", "payment-settings"));


        if (Input::post("action") == "remove") {
            $this->removePackage();
        }
        
        $this->view("packages");
    }



    public function removePackage()
    {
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