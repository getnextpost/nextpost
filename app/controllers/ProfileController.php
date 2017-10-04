<?php
/**
 * Profile Controller
 */
class ProfileController extends Controller
{
    /**
     * Process
     */
    public function process()
    {
        $AuthUser = $this->getVariable("AuthUser");
        $Route = $this->getVariable("Route");

        // Auth
        if (!$AuthUser){
            header("Location: ".APPURL."/login");
            exit;
        } else if ($AuthUser->isExpired()) {
            header("Location: ".APPURL."/expired");
            exit;
        }

        // Get Package
        $Package = Controller::model("Package", $AuthUser->get("package_id"));

        $this->setVariable("TimeZones", getTimezones())
             ->setVariable("Package", $Package);

        if (Input::post("action") == "save") {
            $this->save();
        }
        $this->view("profile");
    }


    /**
     * Save changes
     * @return void 
     */
    private function save()
    {
        $this->resp->result = 0;
        $AuthUser = $this->getVariable("AuthUser");

        // Check required fields
        $required_fields = ["email", "firstname", "lastname"];

        foreach ($required_fields as $field) {
            if (!Input::post($field)) {
                $this->resp->msg = __("Missing some of required data.");
                $this->jsonecho();
            }
        }

        // Check email
        if (!filter_var(Input::post("email"), FILTER_VALIDATE_EMAIL)) {
            $this->resp->msg = __("Email is not valid.");
            $this->jsonecho();
        }

        $u = Controller::model("User", Input::post("email"));
        if ($u->isAvailable() && $u->get("id") != $AuthUser->get("id")) {
            $this->resp->msg = __("Email is not available.");
            $this->jsonecho();
        }

        // Check pass.
        if (mb_strlen(Input::post("password")) > 0) {
            if (mb_strlen(Input::post("password")) < 6) {
                $this->resp->msg = __("Password must be at least 6 character length!");
                $this->jsonecho();
            } 

            if (Input::post("password-confirm") != Input::post("password")) {
                $this->resp->msg = __("Password confirmation didn't match!");
                $this->jsonecho();
            }
        }


        // Start setting data
        $AuthUser->set("firstname", Input::post("firstname"))
                 ->set("lastname", Input::post("lastname"))
                 ->set("email", Input::post("email"));


        // Preferences
        $preferences = [];
        $preferences["timezone"] = Input::post("timezone");
        if (!in_array($preferences["timezone"], DateTimeZone::listIdentifiers())) {
            $preferences["timezone"] = "UTC";
        } 

        $valid_date_formats = [
            "Y-m-d", "d-m-Y", "d/m/Y", "m/d/Y",
            "d F, Y", "F d, Y", "d M, Y", "M d, Y"
        ];
        $preferences["dateformat"] = Input::post("date-format");
        if (!in_array($preferences["dateformat"], $valid_date_formats)) {
            $preferences["dateformat"] = $valid_date_formats[0];
        }

        $preferences["timeformat"] = Input::post("time-format") == "24"
                                ? "24" : "12";

        $language = Config::get("default_applang");
        foreach (Config::get("applangs") as $al) {
            if ($al["code"] == Input::post("language")) {
                $language = Input::post("language");
                break;
            }
        }
        $preferences["language"] = $language;

        $AuthUser->set("preferences", json_encode($preferences));

        if (mb_strlen(Input::post("password")) > 0) {
            $passhash = password_hash(Input::post("password"), PASSWORD_DEFAULT);
            $AuthUser->set("password", $passhash);
        }


        $AuthUser->save();


        // update cookies
        setcookie("nplh", $AuthUser->get("id").".".md5($AuthUser->get("password")), 0, "/");


        $this->resp->result = 1;
        $this->resp->msg = __("Changes saved!");
        $this->jsonecho();
    }
}