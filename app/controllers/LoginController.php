<?php
/**
 * Login Controller
 */
class LoginController extends Controller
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

        $this->login();
        $this->view("login", "site");
    }


    /**
     * Login
     * @return void
     */
    private function login()
    {
        if (Input::post("username") && Input::post("password")) {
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

        return $this;
    }
}