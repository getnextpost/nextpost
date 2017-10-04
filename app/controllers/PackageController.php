<?php
/**
 * Package Controller
 */
class PackageController extends Controller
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
        $Route = $this->getVariable("Route");

        $Package = Controller::model("Package");
        if (isset($Route["params"]["id"])) {
            $Package->select($Route["params"]["id"]);

            if (!$Package->isAvailable()) {
                header("Location: ".APPURL."/packages");
                exit;
            }
        }

        $this->setVariable("PaymentSettings", Controller::model("GeneralData", "payment-settings"))
             ->setVariable("Package", $Package);


        if (Input::post("action") == "save") {
            $this->save();
        }
        
        $this->view("package");
    }



    public function save()
    {
        if (Input::post("title") && Input::post("price") >= 0) {
            $size = Input::post("size");
            if (Input::post("size-unlimited")) {
                $size = -1;
            } else if ($size == "" || is_null($size) || $size < 0) {
                $size = null;
            }

            $accounts = Input::post("accounts");
            if (Input::post("accounts-unlimited")) {
                $accounts = -1;
            } else if ($accounts == "" || is_null($accounts) || $accounts < 0) {
                $accounts = null;
            }


            if (!is_null($size) && !is_null($accounts)) {
                $Route = $this->getVariable("Route");

                $Package = $this->getVariable("Package");
                $Package->set("title", Input::post("title"))
                        ->set("price", Input::post("price"))
                        ->set("size", Input::post("size-unlimited") ? -1 : (int)Input::post("size"))
                        ->set("settings.max_accounts", Input::post("accounts-unlimited") ? -1 : (int)Input::post("accounts"))
                        ->save();

                if (isset($Route["params"]["id"])) {
                    $this->setVariable("FormSuccess", true);
                } else {
                    header("Location: ".APPURL."/packages");
                    exit;
                }
            }
        }
    }
}