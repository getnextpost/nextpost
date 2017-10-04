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

        $access = false;
        if (
            $AuthUser &&
            (
                $AuthUser->isAdmin() || 
                (isset($Route["params"]["id"]) && $AuthUser->get("id") == $Route["params"]["id"])
            )
        ) {
            $access = true;
        }
        if (!$access){
            header("Location: ".APPURL."/users");
            exit;
        } else if ($this->getVariable("AuthUser")->isExpired()) {
            header("Location: ".APPURL."/expired");
            exit;
        }

        $User = Controller::model("User");
        if (isset($Route["params"]["id"])) {
            $User->select($Route["params"]["id"]);

            if (!$User->isAvailable() || !$AuthUser->canEdit($User)) {
                header("Location: ".APPURL."/users");
                exit;
            }
        }

        $TimeZones = getTimezones();

        $this->setVariable("User", $User)
             ->setVariable("TimeZones", $TimeZones);

        if (Input::post("action") == "save") {
            $this->save();
        }
        
        $Packages = Controller::model("Packages");
            $Packages->fetchData();
        $this->setVariable("Packages", $Packages);
        $this->view("user");
    }



    public function save()
    {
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


        $errors = array();

        if ($required_ok) {
            if (!filter_var(Input::post("email"), FILTER_VALIDATE_EMAIL)) {
                $errors[] = array("error", $this->getVariable("Lang")->paragraphs->invalidEmail);
            } else {
                $u = Controller::model("User", Input::post("email"));
                if ($u->isAvailable() && $u->get("id") != $User->get("id")) {
                    $errors[] = array("error", $this->getVariable("Lang")->paragraphs->emailNotExist);
                }
            }

            if (!$User->isAvailable() || mb_strlen(Input::post("password")) > 0) {
                if (mb_strlen(Input::post("password")) < 6) {
                    $errors[] = array("error", $this->getVariable("Lang")->paragraphs->invalidPassword);
                } else if (Input::post("password-repeat") != Input::post("password")) {
                    $errors[] = array("error", $this->getVariable("Lang")->paragraphs->repeatPasswordDidNotMatch);
                }
            }


            if (!$AuthUser->canEdit($User) || !$AuthUser->isAdmin()) {
                $package_id = $User->get("package_id");
            } else {
                $Package = Controller::model("Package", Input::post("package"));
                if (!$Package->isAvailable()) {
                    $errors[] = array("error", $this->getVariable("Lang")->paragraphs->invalidPackage);
                } else {
                    $package_id = $Package->get("id");
                }
            }


            if (count($errors) < 1) {
                if (
                    $AuthUser->get("id") == $User->get("id") || 
                    !$AuthUser->canEdit($User) || 
                    !$AuthUser->isAdmin()
                ) {
                    $account_type = $User->get("account_type");
                } else {
                    $account_type = Input::post("account-type");
                }

                if (!in_array($account_type, array("member", "admin", "developer"))) {
                    $account_type = "member"; 
                }

                if ($AuthUser->isAdmin() && $AuthUser->canEdit($User)) {
                    $d = new DateTime(Input::post("expire-date"), new DateTimeZone($AuthUser->get("time_zone")));
                    $d->setTimezone(new DateTimeZone(date_default_timezone_get()));
                    $User->set("expire_date", $d->format("Y-m-d H:i:s"));
                }

                $User->set("account_type", $account_type)
                     ->set("email", Input::post("email"))
                     ->set("firstname", Input::post("firstname"))
                     ->set("lastname", Input::post("lastname"))
                     ->set("package_id", $package_id)
                     ->set(
                        "time_zone", 
                        in_array(Input::post("timezone"), DateTimeZone::listIdentifiers()) ? 
                            Input::post("timezone") : "UTC"
                        )
                     ->set("is_active", Input::post("status") == 1 ? 1 : 0);

                if (!$User->isAvailable() || mb_strlen(Input::post("password")) > 0) {
                    $User->set("password", password_hash(Input::post("password"), PASSWORD_DEFAULT));
                }
                
                $User->save();

                $Route = $this->getVariable("Route");
                if (isset($Route["params"]["id"])) {
                    if ($User->get("id") == $AuthUser->get("id")) {
                        setcookie("nplh", $AuthUser->get("id").".".md5($User->get("password")), 0, "/");
                    }

                    $this->setVariable("FormResult", array(
                        array("success", $this->getVariable("Lang")->paragraphs->changesSaved)
                    ));
                } else {
                    header("Location: ".APPURL."/users");
                    exit;
                }
            } else {
                $this->setVariable("FormResult", $errors);    
            }
        } else {
            $errors[] = array("error", $this->getVariable("Lang")->paragraphs->fillRequiredFields);
            $this->setVariable("FormResult", $errors);
        }
    }
}