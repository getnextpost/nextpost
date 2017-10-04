<?php 
namespace Payments;


/**
 * Gateway
 *
 * This class has only one method
 * and it's being used to choose proper payment gateway
 */
class Gateway
{
    /**
     * Gateway
     * @param [type] $gateway [description]
     */
    public static function choose($gateway = null)
    {
        switch ($gateway) {
            case "stripe":
                return new Stripe;
                break;

            case "paypal":
                return new Paypal;
                break;

            default: 
                return false;
                break;
        }
    }
}
