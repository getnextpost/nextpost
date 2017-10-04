<?php
/**
 * Apis Controller
 */
class ApisController extends Controller
{
    /**
     * Process
     */
    public function process()
    {
        if (!$this->getVariable("AuthUser") || !$this->getVariable("AuthUser")->isAdmin()){
            header("Location: ".APPURL);
            exit;
        } else if ($this->getVariable("AuthUser")->isExpired()) {
            header("Location: ".APPURL."/expired");
            exit;
        }

        
        $this->setVariable("GeneralSettings", Controller::model("GeneralData", "general-settings"));

        if (Input::post("action") == "save" && $this->save()) {
            $this->setVariable("FormSuccess", true);
        }

        $this->view("apis");
    }


    /**
     * Save changes
     * @return boolean 
     */
    public function save()
    {
        if (
            !is_null(Input::post("dropbox-api-key"))
        ) {
            $GeneralSettings = $this->getVariable("GeneralSettings");
            $GeneralSettings->set("data.dropbox_api_key", Input::post("dropbox-api-key"))
                            ->save();
            return true;
        }

        return false;
    }
}