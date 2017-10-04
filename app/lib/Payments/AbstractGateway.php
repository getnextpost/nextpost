<?php 
namespace Payments;

/**
 * Abstract Payment Gateway
 * All payment gateways must extend this class
 */
abstract class AbstractGateway 
{
    /**
     * Order
     * @var OrderModel
     */
    private $order;


    /**
     * Set order
     * @param OrderModel $order 
     */
    public function setOrder($order)
    {
        if (!is_a($order, "\OrderModel")) {
            throw new \Exception("Order must be instance of OrderModel");
        }

        if (!$order->isAvailable()) {
            throw new \Exception("Order is not available!");
        }

        $this->order = $order;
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
     * First connection with payment gateway
     *
     * For external payment gateways (ex: paypal)
     * Generate payment page url here and return it
     *
     * For inline payments (ex: credit card)
     * Process payment, comlete order processing, generate the URL for result page and return it
     * 
     * @return string URL of the page
     */
    abstract public function placeOrder($params = []);


    /**
     * Complete the processing of Order
     * Must be called on checkout result page
     *
     * For credit
     * @param  array    $params [description]
     * @return function         [description]
     */
    abstract public function callback($params = []);
}
