<?php
/**
 * Signup Controller
 */
class SignupController extends Controller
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

        $this->setVariable("TimeZones", getTimezones())
             ->setVariable("Package", 
                           Controller::model("Package", Input::get("package")));

        $this->signup();
        $this->view("signup", "site");
    }


    /**
     * Signup
     * @return void
     */
    private function signup()
    {
        if (Input::post("action") == "signup") {
            $errors = [];

            $required_fields  = [
                "firstname", "lastname", "email", 
                "password", "password-confirm", "timezone"
            ];

            $required_ok = true;
            foreach ($required_fields as $field) {
                if (!Input::post($field)) {
                    $required_ok = false;
                }
            }

            if (!$required_ok) {
                $errors[] = __("All fields are required");
            }


            if (empty($errors)) {
                if (!filter_var(Input::post("email"), FILTER_VALIDATE_EMAIL)) {
                    $errors[] = __("Email is not valid!");
                } else {
                    $User = Controller::model("User", Input::post("email"));
                    if ($User->isAvailable()) {
                        $errors[] = __("Email is not available!");
                    }
                }

                if (mb_strlen(Input::post("password")) < 6) {
                    $errors[] = __("Password must be at least 6 character length!");
                } else if (Input::post("password-confirm") != Input::post("password")) {
                    $errors[] = __("Password confirmation didn't match!");
                }


                if (empty($errors)) {
                    $timezone = Input::post("timezone");
                    if (!in_array(Input::post("timezone"), DateTimeZone::listIdentifiers())) {
                        $timezone = "UTC";
                    }

                    $trial = Controller::model("GeneralData", "free-trial");
                    $trial_size = (int)$trial->get("data.size");
                    if ($trial_size < 0) {
                        $trial_size = 0;
                    }
                    $expire_date = date("Y-m-d H:i:s", time() + $trial_size*86400);

                    $User->set("email", strtolower(Input::post("email")))
                         ->set("password", 
                               password_hash(Input::post("password"), PASSWORD_DEFAULT))
                         ->set("firstname", Input::post("firstname"))
                         ->set("lastname", Input::post("lastname"))
                         ->set("settings", $trial->get("data"))
                         ->set("time_zone", $timezone)
                         ->set("is_active", 1)
                         ->set("expire_date", $expire_date)
                         ->save();


                    if ($this->getVariable("Package")->isAvailable()) {
                        $continue = APPURL
                                  . "/renew?package="
                                  . $this->getVariable("Package")->get("id");
                    } else {
                        $continue = APPURL . "/post";
                    }

                    // Logging in
                    setcookie("nplh", $User->get("id").".".md5($User->get("password")), 0, "/");

                    header("Location: ".$continue);
                    exit;
                }
            }

            $this->setVariable("FormErrors", $errors);
        }

        return $this;
    }
}