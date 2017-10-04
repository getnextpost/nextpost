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

        $this->setVariable("Settings", Controller::model("GeneralData", "site-settings"))
             ->setVariable("Package", $Package);
        
        $this->save();
        $this->view("package");
    }



    public function save()
    {
        if (Input::post("action") == "save" && Input::post("title")) {
            $monthly_price = (double)Input::post("monthly-price");
            if ($monthly_price < 0) {
                $monthly_price = 0;
            }

            $annual_price = (double)Input::post("annual-price");
            if ($annual_price < 0) {
                $annual_price = 0;
            }

            if (Input::post("accounts-unlimited")) {
                $accounts = -1;
            } else {
                $accounts = (int)Input::post("accounts");
                if ($accounts < 0) {
                    $accounts = 0;
                }
            }

            $Package = $this->getVariable("Package");
            $Package->set("title", Input::post("title"))
                    ->set("monthly_price", $monthly_price)
                    ->set("annual_price", $annual_price)
                    ->set("settings", json_encode([
                        "max_accounts" => $accounts,
                        "file_pickers" => [
                            "dropbox" => (boolean)Input::post("dropbox"),
                            "onedrive" => (boolean)Input::post("onedrive"),
                        ],
                        "post_types" => [
                            "timeline_photo" => (boolean)Input::post("timeline-photo"),
                            "timeline_video" => (boolean)Input::post("timeline-video"),
                            "story_photo" => (boolean)Input::post("story-photo")
                        ]
                    ]))->save();



            $Route = $this->getVariable("Route");
            if (isset($Route["params"]["id"])) {
                $this->setVariable("FormSuccess", true);
            } else {
                header("Location: ".APPURL."/packages");
                exit;
            }
        }
    }
}