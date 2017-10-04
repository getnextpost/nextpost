<?php
/**
 * Index Controller
 */
class IndexController extends Controller
{
    /**
     * Process
     */
    public function process()
    {
        if ($this->getVariable("AuthUser")) {
            header("Location: ".APPURL."/post");
            exit;
        }


        if (Input::post("username") && Input::post("password")) {
            $this->login();
        }

        $this->view("index");
    }


    /**
     * Login
     * @return void
     */
    private function login()
    {
        $User = Controller::model("User", Input::post("username"));

        if (
            $User->isAvailable() &&
            $User->get("is_active") == 1 &&
            password_verify(Input::Post("password"), $User->get("password"))
        ) {
            setcookie("nplh", $User->get("id").".".md5($User->get("password")), 0, "/");
            header("Location: ".APPURL."/post");
            exit;
        }
    }
}