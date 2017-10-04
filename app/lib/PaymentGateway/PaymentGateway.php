<?php 
namespace PaymentGateway;


/**
 * Payment Gate
 */
class PaymentGateway
{
    /**
     * Gateway
     * @param [type] $gateway [description]
     */
    public static function gateway($gateway = null)
    {
        switch ($gateway) {
            case "paypal":
                return new PaypalPaymentGateway;
                break;
        }
    }
}
