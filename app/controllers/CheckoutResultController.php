<?php
/**
 * CheckoutResult Controller
 */
class CheckoutResultController extends Controller
{
    /**
     * Process
     */
    public function process()
    {
        $Route = $this->getVariable("Route");

        if (isset($Route["params"]["oid"], $Route["params"]["oidhash"])) {
            if (!$this->getVariable("AuthUser")) {
                header("Location: ".APPURL."/login");
                exit;
            }

            $Order = Controller::model("Order", $Route["params"]["oid"]);

            if ($Order->isAvailable() && 
                $Order->get("user_id") == $this->getVariable("AuthUser")->get("id") && 
                $Route["params"]["oidhash"] == sha1($Order->get("id").NP_SALT)) 
            {
                $PaymentGateway = PaymentGateway\PaymentGateway::gateway($Order->get("payment_gateway"));
                $PaymentGateway->setOrder($Order);

                try {
                    $payment_result = $PaymentGateway->pay(Input::get("paymentId"));
                } catch (Exception $e) {
                    //
                }

                if (!empty($payment_result)) {
                    $this->setVariable("Success", true);
                }
            }
        }

        $this->getVariable("AuthUser")->refresh();
        $this->view("checkout-result");
    }
}
