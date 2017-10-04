<?php
/**
 * Renew Controller
 */
class RenewController extends Controller
{
    /**
     * Process
     */
    public function process()
    {
        if (!$this->getVariable("AuthUser") || !$this->getVariable("AuthUser")->isExpired()) {
            header("Location: ".APPURL);
            exit;
        }

        $this->setVariable(
            "PaymentSettings", 
            Controller::model("GeneralData", "payment-settings")
        );


        $Route = $this->getVariable("Route");
        if (isset($Route["params"]["id"]) && $Route["params"]["id"] > 0) {
            $Package = Controller::model("Package", $Route["params"]["id"]);

            if ($Package->isAvailable()) {
                $this->pay($Package);
            } else {
                header("Location: ".APPURL."/renew");
                exit;
            }
        }

        $Packages = Controller::model("Packages");
            $Packages->orderBy("price","ASC")
                     ->fetchData();
        $this->setVariable("Packages", $Packages);

        $this->view("renew");
    }



    /**
     * Go to payment gateway
     */
    public function pay($Package)
    {
        if ($Package->isPayable()) {
            $Order = Controller::model("Order");
            $Order->set("user_id", $this->getVariable("AuthUser")->get("id"))
                  ->set("status", "Created")
                  ->set("total", $Package->get("price"))
                  ->set("currency", $this->getVariable("PaymentSettings")
                                         ->get("data.currency"))
                  ->set("package_id", $Package->get("id"))
                  ->save();

            // Configure PayPal
            $config = new stdClass;
            $config->business = $this->getVariable("PaymentSettings")
                                     ->get("data.paypal_email");
            $config->cmd = "_xclick";
            $config->currency_code = $this->getVariable("PaymentSettings")
                                          ->get("data.currency");
            $config->no_note = 1;
            $config->lc = "EN";
            $config->return = APPURL . "/renew/success/";
            $config->cancel_return = APPURL . "/renew/failure";
            $config->invoice = uniqid();
            $config->item_name = $Package->get("title")." Package";
            $config->amount = $Package->get("price");
            $config->quantity = 1;
            $config->disp_tot = 'Y';
            $config->rm = 2;
            $config->notify_url = APPURL
                            . "/paypal-callback/"
                            . $Order->get("id") . "."
                            . sha1(SALT . $Order->get("id"));

            $url = "https://www.paypal.com/cgi-bin/webscr?"
            /*$url = "https://www.sandbox.paypal.com/cgi-bin/webscr?"*/
                 . http_build_query($config);

            header("Location: ".$url);
            exit;
        }
    }
}