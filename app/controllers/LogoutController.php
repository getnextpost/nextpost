<?php
/**
 * Logout Controller
 */
class LogoutController extends Controller
{
    /**
     * Process
     */
    public function process()
    {
        $this->logout();
    }


    /**
     * Logout
     * @return void 
     */
    private function logout()
    {
        setcookie("nplh", null, time()-86400*365, "/");
        setcookie("nplrmm", null, time()-86400*365, "/");
        header("Location: ".APPURL);
        exit;
    }
}