<?php 
namespace PaymentGateway;

use PayPal\Rest\ApiContext;
use PayPal\Auth\OAuthTokenCredential;

use PayPal\Api\Payer;
use PayPal\Api\Item;
use PayPal\Api\ItemList;
use PayPal\Api\Details;
use PayPal\Api\Amount;
use PayPal\Api\Transaction;
use PayPal\Api\RedirectUrls;
use PayPal\Api\Payment;

use PayPal\Api\PaymentExecution;



/**
 * Paypal Payment Gateway
 */
class PaypalPaymentGateway
{   
    /**
     * Order
     * @var OrderModel
     */
    private $order;

    /**
     * PayPal Api context
     * @var ApiContext
     */
    private $api_context;

    /**
     * summary
     */
    public function __construct($order = null)
    {
        $this->setOrder($order);
        $this->apiContext();
    }


    /**
     * Set order
     * @param OrderModel $order 
     */
    public function setOrder($order)
    {
        if (is_a($order, "OrderModel")) {
            $this->order = $order;
        }

        return $this;
    }


    /**
     * Get Order
     * @return OrderModel 
     */
    public function getOrder()
    {
        return $this->order;
    }


    /**
     * Get Create API Context
     * @return ApiContext
     */
    public function apiContext()
    {
        if (!$this->api_context) {
            $integrations = \Controller::model("GeneralData", "integrations");

            $this->api_context = new ApiContext(
                new OAuthTokenCredential($integrations->get("data.paypal.client_id"), 
                                         $integrations->get("data.paypal.client_secret"))
            );

            $this->api_context->setConfig(
                array(
                    "mode" => "live"
                )
            );
        }

        return $this->api_context;
    }



    /**
     * Make Order
     *
     * Redirects the user to the PayPal payment page
     */
    public function makeOrder()
    {
        $Payer = new Payer();
        $Payer->setPaymentMethod("paypal");

        $settings = \Controller::model("GeneralData", "site-settings");
        $Order = $this->getOrder();


        $Item = new Item();
        $Item->setName(htmlchars($Order->get("data.package_title")))
             ->setDescription($Order->get("data.subscription_length") == "m" ? 
                              "Monthly Subscription" : "Annual Subscription")
             ->setCurrency($settings->get("data.currency"))
             ->setQuantity(1)
             ->setPrice($Order->get("total"));


        $ItemList = new ItemList();
        $ItemList->setItems(array($Item));


        $Details = new Details();
        $Details->setSubtotal($Order->get("total"));


        $Amount = new Amount();
        $Amount->setCurrency($settings->get("data.currency"))
               ->setTotal($Order->get("total"))
               ->setDetails($Details);


        $Transaction = new Transaction();
        $Transaction->setAmount($Amount)
                    ->setItemList($ItemList)
                    ->setDescription("Payment for Order #".$Order->get("id"))
                    ->setInvoiceNumber(uniqid())
                    ->setCustom(
                        json_encode(
                            array(
                                "order_id" => $Order->get("id")
                            )
                        )
                    );


        $RedirectUrls = new RedirectUrls();
        $RedirectUrls->setReturnUrl(APPURL."/checkout/".$Order->get("id")."-".sha1($Order->get("id").NP_SALT))
                     ->setCancelUrl(APPURL."/checkout/".$Order->get("id")."-".sha1($Order->get("id").NP_SALT));


        $Payment = new Payment();
        $Payment->setIntent("sale")
                ->setPayer($Payer)
                ->setRedirectUrls($RedirectUrls)
                ->setTransactions(array($Transaction));

        try {
            $Payment->create($this->apiContext());

            header("Location: ".$Payment->getApprovalLink());
            exit;
        } catch (Exception $e) {
            if ($Order->get("status") == "PaymentProcessing") {
                $Order->delete();
            }

            header("Location: ".APPURL."/checkout/error");
            exit;
        }
    }


    /**
     * Pay 
     * @return boolean [description]
     */
    public function pay($paymentId = null)
    {
        if ($paymentId) {
            $Order = $this->getOrder();
            $Payment = Payment::get($paymentId, $this->apiContext());
            $payment_custom_data = json_decode($Payment->transactions[0]->custom);

            if($payment_custom_data->order_id == $Order->get("id")){
                if($Order->get("payment_id")){
                    // Payment already accepted successfully
                    return true;
                }else{
                    $Execution = new PaymentExecution();
                    $Execution->setPayerId($Payment->payer->payer_info->payer_id);

                    try {
                        $PaymentResult = $Payment->execute($Execution, $this->apiContext());

                        if($PaymentResult->state == "approved"){
                            if ($Order->get("status") == "PaymentProcessing") {
                                // Updating user data...
                                $User = \Controller::model("User", $Order->get("user_id"));
                                $order_data = json_decode($Order->get("data"));


                                $delta = 0;
                                switch ($order_data->subscription_length) {
                                    case "m":
                                        $delta = 30 * 24 * 60 *60;
                                        break;
                                    
                                    case "y":
                                        $delta = 365 * 24 * 60 *60;
                                        break;
                                }

                                $start_time = strtotime($User->get("expire_date"));
                                if ($start_time < time()) {
                                    $start_time = time();
                                }


                                $User->set("expire_date", 
                                           date("Y-m-d H:i:s", $start_time + $delta))
                                     ->set("settings", json_encode($order_data->package_settings))
                                     ->set("package_id", $order_data->package_id)
                                     ->save();



                                // Updating order...
                                $Order->set("status","Paid")
                                      ->set("payment_id", $Payment->id)
                                      ->set("paid", $Payment->transactions[0]->amount->total)
                                      ->update();
                            }

                            return true;
                        }else{
                            // Couldn't pay, removing order...
                            $Order->remove();
                        }
                    } catch (Exception $e) {
                        // Couldn't pay, removing order...
                        $Order->remove();
                    }
                }
            }
        }

        return false;
    }
}
