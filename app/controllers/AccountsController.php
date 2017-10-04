<?php
/**
 * Accounts Controller
 */
class AccountsController extends Controller
{
    /**
     * Process
     */
    public function process()
    {
        if (!$this->getVariable("AuthUser")){
            header("Location: ".APPURL."/login");
            exit;
        } else if ($this->getVariable("AuthUser")->isExpired()) {
            header("Location: ".APPURL."/expired");
            exit;
        }


        $Accounts = Controller::model("Accounts");
            $Accounts->setPageSize(6)
                     ->setPage(Input::get("page"))
                     ->where("user_id", "=", $this->getVariable("AuthUser")->get("id"))
                     ->orderBy("id","DESC")
                     ->fetchData();

        $this->setVariable("Accounts", $Accounts);
        
        if (Input::post("action") == "new") {
            $this->newAccount();
        } else if (Input::post("action") == "remove") {
            $this->removeAccount();
        }

        $this->view("accounts");
    }


    /**
     * New account
     * @return void 
     */
    public function newAccount()
    {
        if (
            Input::post("username") && 
            Input::post("password") &&

            (
                $this->getVariable("AuthUser")->get("settings.max_accounts") == -1 ||
                $this->getVariable("AuthUser")->get("settings.max_accounts") > $this->getVariable("Accounts")->getTotalCount()
            )
        ) {
            $Response = new stdClass;

            $username_is_exists = false;
            foreach ($this->getVariable("Accounts")->getData() as $a) {
                if ($a->username == strtolower(Input::post("username"))) {
                    $username_is_exists = true;
                    break;
                }
            }

            if (!$username_is_exists) {
                $Instagram = new \InstagramAPI\Instagram($this->getVariable("AuthUser")->get("id"));
                $Instagram->setUser(Input::post("username"), Input::post("password"));

                try {
                    $Instagram->login();
                } catch (Exception $e) {
                    $Response->result = 102;
                    $Response->msg = __("Login credentials didn't match!");
                    $login_failed = true;
                }


                if (empty($login_failed)) {
                    $Account = Controller::model("Account");
                    $Account
                        ->set("user_id", $this->getVariable("AuthUser")->get("id"))
                        ->set("instagram_id", $Instagram->username_id)
                        ->set("username", Input::post("username"))
                        ->set(
                            "password", 
                            Defuse\Crypto\Crypto::encrypt(
                                Input::post("password"), 
                                Defuse\Crypto\Key::loadFromAsciiSafeString(CRYPTO_KEY)
                            )
                        )->save();
                    $Response->result = 1;
                }
            } else {
                $Response->result = 101;
                $Response->msg = __("Account is already exists!");
            }



            echo Input::get("callback") ? 
                    Input::get("callback")."(".json_encode($Response).")" : 
                        json_encode($Response);
            exit;
        }
    }


    /**
     * Remove Accoutn
     * @return void
     */
    public function removeAccount()
    {
        if (Input::post("id")) {
            $Response = new stdClass;

            $Account = false;
            foreach ($this->getVariable("Accounts")->getDataAs("Account") as $a) {
                if ($a->get("id") == Input::post("id")) {
                    $Account = $a;
                    break;
                }
            }

            if ($Account) {
                // Delete instagram session data
                delete(APPPATH . "/vendor/Instagram/data/" 
                               . $this->getVariable("AuthUser")->get("id") 
                               . "/" 
                               . $Account->get("username"));

                $Account->delete();
                $Response->result = 1;
            } else {
                $Response->result = 101;
                $Response->msg = __("Account doesn't exists!");
            }

            echo Input::get("callback") ? 
                    Input::get("callback")."(".json_encode($Response).")" : 
                        json_encode($Response);
            exit;
        }
    }
}