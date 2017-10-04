<?php
/**
 * TrialPackage Controller
 */
class TrialPackageController extends Controller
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

        $TrialPackage = Controller::model("GeneralData", "free-trial");

        $this->setVariable("Settings", Controller::model("GeneralData", "site-settings"))
             ->setVariable("TrialPackage", $TrialPackage);
        
        $this->save();
        $this->view("trial-package");
    }



    public function save()
    {
        if (Input::post("action") == "save") {
            if (Input::post("size-unlimited")) {
                $size = -1;
            } else {
                $size = (int)Input::post("size");
                if ($size < 0) {
                    $size = 0;
                }
            }

            if (Input::post("accounts-unlimited")) {
                $accounts = -1;
            } else {
                $accounts = (int)Input::post("accounts");
                if ($accounts < 0) {
                    $accounts = 0;
                }
            }

            $TrialPackage = $this->getVariable("TrialPackage");
            $TrialPackage->set("data", json_encode([
                "size" => $size,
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

            $this->setVariable("FormSuccess", true);
        }
    }
}