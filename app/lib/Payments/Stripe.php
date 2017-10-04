<?php 
namespace Payments;



/**
 * Stripe Payment Gateway
 */
class Stripe extends AbstractGateway
{   
    /**
     * Init.
     */
    public function __construct()
    {
    }


    /**
     * Place Order
     *
     * Generate payment page url here and return it
     * @return string URL of the payment page
     */
    public function placeOrder($params = [])
    {
        $Order = $this->getOrder();
        if (!$Order) {
            throw new \Exception('Set order before calling AbstractGateway::placeOrder()');
        }

        if ($Order->get("status") != "payment_processing") {
            throw new \Exception('Order status must be payment_processing to place it');
        }

        if (empty($params["token"])) {
            throw new \Exception('Token is required');
        }
        $token = $params["token"];


        $integrations = \Controller::model("GeneralData", "integrations");
        \Stripe\Stripe::setApiKey($integrations->get("data.stripe.secret_key"));

        try {
            $Charge = \Stripe\Charge::create([
                "amount" => round($Order->get("total"), 2) * 100,
                "currency" => $Order->get("currency"),
                "source" => $token,
                "description" => "Payment for Order #".$Order->get("id"),
                "metadata" => [
                    "order_id" => $Order->get("id")
                ]
            ]);

            $resp = json_decode($Charge->getLastResponse()->body);

            if (isset($resp->id)) {
                // Payment finished,
                // Finish order processing
                $Order->finishProcessing();

                // Updating order...
                $Order->set("status","paid")
                      ->set("payment_id", $resp->id)
                      ->set("paid", $resp->amount / 100)
                      ->update();

                try {
                    // Send notification emails to admins
                    \Email::sendNotification("new-payment", ["order" => $Order]);
                } catch (\Exception $e) {
                    // Failed to send notification email to admins
                    // Do nothing here, it's not critical error
                }

                $url = APPURL."/checkout/"
                     . $Order->get("id") . "." .sha1($Order->get("id").NP_SALT)
                     . "?paymentId=".$Order->get("payment_id");
            } else {
                $Order->delete();
                $url = APPURL."/checkout/error";
            }
        } catch (\Exception $e) {
            $Order->delete();
            $url = APPURL."/checkout/error";
        }

        return $url;
    }


    /**
     * Payment callback 
     * @return boolean [description]
     */
    public function callback($params = [])
    {
        // Payment processing has already been finished
        // Order processing has already been finished
        // Just check paymentId for URL validation

        if (empty($params["paymentId"])) {
            throw new \Exception(__('System detected logical error').": invalid_payment_id");
        }

        $paymentId = $params["paymentId"];

        $Order = $this->getOrder();
        if (!$Order) {
            throw new \Exception('Set order before calling AbstractGateway::placeOrder()');
        }

        if ($Order->get("payment_id") != $paymentId) {
            throw new \Exception(__("Couldn't get payment information")); 
        }

        return true;
    }
}
