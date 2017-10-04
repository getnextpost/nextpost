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
        $AuthUser = $this->getVariable("AuthUser");

        if (!$AuthUser || !$AuthUser->isExpired()) {
            header("Location: ".APPURL."/login");
            exit;
        }

        $this->view("expired");
    }
}