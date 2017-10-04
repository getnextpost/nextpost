<?php
/**
 * PaymentSettings Controller
 */
class PaymentSettingsController extends Controller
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

        require_once APPPATH."/inc/paypal-currencies.inc.php";
        $this->setVariable("PaymentSettings", Controller::model("GeneralData", "payment-settings"))
             ->setVariable("PayPalCurrencies", $PayPalCurrencies);

        if (Input::post("action") == "save" && $this->save()) {
            $this->setVariable("FormSuccess", true);
        }

        $this->view("payment-settings");
    }


    /**
     * Save changes
     * @return boolean 
     */
    public function save()
    {
        $PayPalCurrencies = $this->getVariable("PayPalCurrencies");
        if (
            Input::post("currency") && 
            Input::post("paypal-email") &&
            filter_var(Input::post("paypal-email"), FILTER_VALIDATE_EMAIL) && 
            isset($PayPalCurrencies[Input::post("currency")])
        ) {
            $PaymentSettings = $this->getVariable("PaymentSettings");
            $PaymentSettings->set("data.paypal_email", Input::post("paypal-email"))
                            ->set("data.currency", Input::post("currency"))
                            ->save();
            return true;
        }

        return false;
    }
}