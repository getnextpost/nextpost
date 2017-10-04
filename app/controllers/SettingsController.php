<?php
/**
 * Settings Controller
 */
class SettingsController extends Controller
{
    /**
     * Process
     */
    public function process()
    {
        if (!$this->getVariable("AuthUser") || !$this->getVariable("AuthUser")->isAdmin()){
            header("Location: ".APPURL."/login");
            exit;
        } else if ($this->getVariable("AuthUser")->isExpired()) {
            header("Location: ".APPURL."/expired");
            exit;
        }

        require_once(APPPATH.'/inc/currencies.inc.php');
        $this->setVariable("Settings", Controller::model("GeneralData", "site-settings"))
             ->setVariable("Currencies", $Currencies);

        $this->save();
        $this->view("settings");
    }


    /**
     * Save changes
     * @return boolean 
     */
    public function save()
    {
        if (Input::post("action") == "save") {
            $Settings = $this->getVariable("Settings");
            $do_save= false;
            
            if (!is_null(Input::post("site-name"))) {
                $Settings->set("data.site_name", Input::post("site-name"));
                $do_save = true;
            }

            if (!is_null(Input::post("site-description"))) {
                $Settings->set("data.site_description", Input::post("site-description"));
                $do_save = true;
            }

            if (!is_null(Input::post("site-keywords"))) {
                $Settings->set("data.site_keywords", Input::post("site-keywords"));
                $do_save = true;
            }

            if (!is_null(Input::post("original-logo"))) {
                $Settings->set("data.original_logo", Input::post("original-logo"));
                $do_save = true;
            }

            if (!is_null(Input::post("white-logo"))) {
                $Settings->set("data.white_logo", Input::post("white-logo"));
                $do_save = true;
            }

            if (!is_null(Input::post("logomark"))) {
                $Settings->set("data.logomark", Input::post("logomark"));
                $do_save = true;
            }

            if (!is_null(Input::post("currency"))) {
                $currency = Input::post("currency");
                $Currencies = $this->getVariable("Currencies");
                if (!isset($Currencies[$currency])) {
                    $currency = "USD";
                }
                $Settings->set("data.currency", $currency);
                $do_save = true;
            }

            if ($do_save) {
                $Settings->save();
                $this->setVariable("FormSuccess", true);
            }
        }

        return $this;
    }
}