<?php
/**
 * Expired Controller
 */
class ExpiredController extends Controller
{
    /**
     * Process
     */
    public function process()
    {
        if (!$this->getVariable("AuthUser") || !$this->getVariable("AuthUser")->isExpired()) {
            header("Location: ".APPURL."/login");
            exit;
        }

        $this->view("expired");
    }
}