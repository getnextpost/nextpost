<?php
/**
 * User Controller
 */
class UserController extends Controller
{
    /**
     * Process
     */
    public function process()
    {
        $Route = $this->getVariable("Route");
        $AuthUser = $this->getVariable("AuthUser");


        if (!$AuthUser){
            header("Location: ".APPURL."/login");
            exit;
        } else if ($AuthUser->isExpired()) {
            header("Location: ".APPURL."/expired");
            exit;
        }


        $User = Controller::model("User");
        if (isset($Route["params"]["id"])) {
            $User->select($Route["params"]["id"]);
        }


        if (!$AuthUser->canEdit($User)) {
            header("Location: ".APPURL."/users");
            exit;
        }


        $Packages = Controller::model("Packages");
            $Packages->fetchData();

        $this->setVariable("User", $User)
             ->setVariable("TimeZones", getTimezones())
             ->setVariable("Packages", $Packages);

        
        $this->save();
        $this->view("user");
    }



    public function save()
    {
        if (Input::post("action") == "save") {
            $errors = [];
            $AuthUser = $this->getVariable("AuthUser");
            $User = $this->getVariable("User");

            $required_fields = array(
                "email", "firstname", "lastname", "timezone"
            );

            if (!$User->isAvailable()) {
                $required_fields[] = "password";
                $required_fields[] = "password-repeat";
            }

            $required_ok = true;
            foreach ($required_fields as $f) {
                if (!Input::post($f)) {
                    $required_ok = false;
                }
            }


            if (empty($errors)) {
                if (!filter_var(Input::post("email"), FILTER_VALIDATE_EMAIL)) {
                    $errors[] = array("error", __("Email is not valid!"));
                } else {
                    $u = Controller::model("User", Input::post("email"));
                    if ($u->isAvailable() && $u->get("id") != $User->get("id")) {
                        $errors[] = array("error", __("Email is not available!"));
                    }
                }

                if (mb_strlen(Input::post("password")) > 0) {
                    if (mb_strlen(Input::post("password")) < 6) {
                        $errors[] = array("error", __("Password must be at least 6 character length!"));
                    } else if (Input::post("password-repeat") != Input::post("password")) {
                        $errors[] = array("error", __("Password confirmation didn't match!"));
                    }
                }

                if (empty($errors)) {
                    $User->set("firstname", Input::post("firstname"))
                         ->set("lastname", Input::post("lastname"))
                         ->set("email", Input::post("email"))
                         ->set("time_zone", 
                               in_array(Input::post("timezone"), DateTimeZone::listIdentifiers()) ? 
                                   Input::post("timezone") : "UTC");


                    if (mb_strlen(Input::post("password")) > 0) {
                        $User->set("password", 
                                   password_hash(Input::post("password"), PASSWORD_DEFAULT));
                    }


                    if ($AuthUser->isAdmin()) {
                        if ($AuthUser->get("id") != $User->get("id")) {
                            // no one can change his/her account type and status
                            
                            // set account type
                            $account_type = Input::post("account-type");
                            if (!in_array($account_type, array("member", "admin", "developer"))) {
                                $account_type = "member"; 
                            }

                            $User->set("account_type", $account_type)
                                 ->set("is_active", Input::post("status") == 1 ? 1 : 0);
                        }


                        // Set/Change Package
                        $Package = Controller::model("Package", Input::post("package"));
                        if ($Package->isAvailable()) {
                            $User->set("package_id", $Package->get("id"))
                                 ->set("settings", $Package->get("settings"));
                        } else {
                            $TrialPackage = Controller::model("GeneralData", "free-trial");
                            $User->set("package_id", 0)
                                 ->set("settings", $TrialPackage->get("data"));
                        }


                        // Set/Change expire date
                        $d = new DateTime(Input::post("expire-date"), 
                                          new DateTimeZone($AuthUser->get("time_zone")));
                        $d->setTimezone(new DateTimeZone(date_default_timezone_get()));
                        $User->set("expire_date", $d->format("Y-m-d H:i:s"));
                    }
                
                    $User->save();

                    // update cookies
                    if ($User->get("id") == $AuthUser->get("id")) {
                        setcookie("nplh", $AuthUser->get("id").".".md5($User->get("password")), 0, "/");
                    }


                    $Route = $this->getVariable("Route");
                    if (isset($Route["params"]["id"])) {
                        $this->setVariable("FormResult", array(
                            array("success", __("Changes Saved!"))
                        ));
                    } else {
                        header("Location: ".APPURL."/users");
                        exit;
                    }
                } 
            } else {
                $errors[] = array("error", __("Please, fill required fields!"));
            }


            if (!empty($errors)) {
                $this->setVariable("FormResult", $errors);
            }
        }
    }
}