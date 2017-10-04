<?php
/**
 * Integrations Controller
 */
class IntegrationsController extends Controller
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

        
        $this->setVariable("Integrations", Controller::model("GeneralData", "integrations"));

        $this->save();
        $this->view("integrations");
    }


    /**
     * Save changes
     * @return boolean 
     */
    public function save()
    {
        if (Input::post("action") == "save") {
            $Integrations = $this->getVariable("Integrations");
            $do_save = false;

            // Google
            if (!is_null(Input::post("google-api-key")) && !is_null(Input::post("google-client-id"))) {
                $Integrations->set("data.google.api_key", Input::post("google-api-key"))
                             ->set("data.google.client_id", Input::post("google-client-id"));
                $do_save = true;
            }

            // Dropbox
            if (!is_null(Input::post("dropbox-api-key"))) {
                $Integrations->set("data.dropbox.api_key", Input::post("dropbox-api-key"));
                $do_save = true;
            }

            // OneDrive
            if (!is_null(Input::post("onedrive-client-id"))) {
                $Integrations->set("data.onedrive.client_id", Input::post("onedrive-client-id"));
                $do_save = true;
            }

            // PayPal
            if (!is_null(Input::post("paypal-client-id")) && !is_null(Input::post("paypal-client-secret"))) {
                $Integrations->set("data.paypal.client_id", Input::post("paypal-client-id"))
                             ->set("data.paypal.client_secret", Input::post("paypal-client-secret"));
                $do_save = true;
            }


            // Google Analytics
            if (!is_null(Input::post("google-analytics-property-id"))) {
                $Integrations->set("data.google.analytics_property_id", Input::post("google-analytics-property-id"));
                $do_save = true;
            }
            
            if ($do_save) {
                $Integrations->save();
                $this->setVariable("FormSuccess", true);
            }
        }

        return $this;
    }
}