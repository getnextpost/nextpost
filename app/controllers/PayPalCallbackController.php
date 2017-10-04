<?php
/**
 * PayPalCallback Controller
 */
class PayPalCallbackController extends Controller
{
    /**
     * Process
     */
    public function process()
    {
        $Route = $this->getVariable("Route");

        if ($_POST) {
            $Order = Controller::model("Order", $Route["params"]["id"]);

            if (
                $Order->isAvailable() && 
                !$Order->get("txn_id") && 
                sha1(SALT.$Route["params"]["id"]) == $Route["params"]["hash"]
            ) {
                /*$Curl = new Curl\Curl;
                $Curl->post(
                    "https://www.paypal.com/cgi-bin/webscr",
                    array_merge(
                        array("cmd"=>"_notify-validate"),
                        $_POST
                    )
                );
                $Curl->setOpt(CURLOPT_CAINFO, __DIR__ . "/cert/cacert.pem");
                if (!$Curl->error && $Curl->response == "VERIFIED") {
                }*/


                if (Input::post("payment_status") == "Completed") {
                    $Order->set("txn_id", Input::post("txn_id"))
                          ->set("status", "Paid")
                          ->set("paid", Input::post("mc_gross"))
                          ->set("date", date("Y-m-d H:i:s"))
                          ->save();

                    $Package = Controller::model("Package", $Order->get("package_id"));
                    $User = Controller::model("User", $Order->get("user_id"));

                    if ($Package->get("size") == -1) {
                        $expire_date = "2099-12-31 23:59:59";
                    } else if ($Package->get("size") > 0) {
                        $expire_date = date("Y-m-d H:i:s", time() + 86400 * $Package->get("size"));
                    } else {
                        $expire_date = null;
                    }

                    if ($expire_date) {
                        $User->set("package_id", $Package->get("id"))
                             ->set("expire_date", $expire_date)
                             ->save();
                    }
                }
            }
        }

        header("HTTP/1.1 200 OK");
    }
}