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
        if (!$this->getVariable("AuthUser")) {
            header("Location: ".APPURL."/login");
            exit;
        }


        $Packages = Controller::model("Packages");
            $Packages->orderBy("id","ASC")
                     ->fetchData();

        $ActivePackage = Controller::model("Package", 
                                           $this->getVariable("AuthUser")
                                                ->get("package_id"));

        if ($ActivePackage->isAvailable()) {
            $SelectedPackage = $ActivePackage;
        } else {
            $SelectedPackage = Controller::model("Package", Input::get("package"));
        }

        $this->setVariable("Packages", $Packages)
             ->setVariable("ActivePackage", $ActivePackage)
             ->setVariable("SelectedPackage", $SelectedPackage)
             ->setVariable("Settings", 
                           Controller::model("GeneralData", "site-settings"));

        $Route = $this->getVariable("Route");
        if (isset($Route["params"]["id"])) {
            $this->pay();   
        } else {
            $this->view("renew");
        }
    }



    /**
     * Go to payment gateway
     */
    public function pay()
    {
        $Route = $this->getVariable("Route");
        $AuthUser = $this->getVariable("AuthUser");
        $ActivePackage = $this->getVariable("ActivePackage");

        if ($ActivePackage->isAvailable()) {
            $SelectedPackage = $ActivePackage;
        } else {
            $SelectedPackage = Controller::model("Package", $Route["params"]["id"]);
        }



        if ($SelectedPackage->isAvailable() && 
            $SelectedPackage->get("id") == $Route["params"]["id"] &&
            in_array(Input::get("l"), array("m","y"))) 
        {
            $data = new stdClass;
            $data->package_id = $SelectedPackage->get("id");
            $data->package_title = $SelectedPackage->get("title");
            $data->subscription_length = Input::get("l");

            if ($this->getVariable("AuthUser")->get("package_id") == $SelectedPackage->get("id")) {
                // User is not in neither trial mode or invalid/deleted package so user settings shouldn't be changed
                // updating with new package settings could have side effects like downgrading
                $data->package_settings = json_decode($this->getVariable("AuthUser")->get("settings"));
            } else {
                $data->package_settings = json_decode($SelectedPackage->get("settings"));
            }


            switch (Input::get("l")) {
                case "m":
                    $total = $SelectedPackage->get("monthly_price");
                    break;

                case "y":
                    $total = $SelectedPackage->get("annual_price");
                    break;
                
                default:
                    $total = 0;
                    break;
            }

            $Order = Controller::model("Order");
            $Order->set("user_id", $this->getVariable("AuthUser")->get("id"))
                  ->set("data", json_encode($data))
                  ->set("status", "PaymentProcessing")
                  ->set("payment_gateway", "paypal")
                  ->set("total", $total)
                  ->set("currency", $this->getVariable("Settings")
                                         ->get("data.currency"))
                  ->set("package_id", $SelectedPackage->get("id"))
                  ->save();

            $PaymentGateway = PaymentGateway\PaymentGateway::gateway($Order->get("payment_gateway"));
            $PaymentGateway->setOrder($Order)
                           ->makeOrder();
        } else {
            header("Location: ".APPURL."/renew");
            exit;
        }
    }
}