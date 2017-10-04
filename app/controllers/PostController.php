<?php
/**
 * Post Controller
 */
class PostController extends Controller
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

        $Route = $this->getVariable("Route");
        if (isset($Route["params"]["id"])) {
            $Post = Controller::model("Post", $Route["params"]["id"]);

            if (
                !$Post->isAvailable() || // Post is not available
                $Post->get("status") != "saved" ||  // Post is already scheduled, published or failed
                $Post->get("user_id") != $this->getVariable("AuthUser")->get("id")
            ) {
                header("Location: ".APPURL."/post");
                exit;
            }
        } else {
            $Post = Controller::model("Post");
        }
        $this->setVariable("Post", $Post);

        $Accounts = Controller::model("Accounts");
            $Accounts->where("user_id", "=", $this->getVariable("AuthUser")->get("id"))
                     ->orderBy("username","DESC")
                     ->fetchData();
        $this->setVariable("Accounts", $Accounts)
             ->setVariable("FFMPEG", isFFMPEGInstalled());

        $this->setVariable("Integrations", Controller::model("GeneralData", "integrations"));

        if (in_array(Input::post("action"), array("post", "schedule", "save"))) {
            $this->post();
        }

        $this->view("post");
    }


    /**
     * Save OR Publish OR Schedule post
     */
    public function post()
    {
        $Response = new stdClass;
        $valid = true;

        // Check if an array of account ids has been sent 
        $account_ids = Input::post("accounts");
        if (!is_array($account_ids)) {
            $account_ids = array($account_ids);
        }


        if (Input::post("action") == "save") {
            // Check required data
            if (!Input::post("title")) {
                $Response->result = 101;
                $Response->msg = "Post title is required!";
                $valid = false;
            }
        } else if (in_array(Input::post("action"), array("post", "schedule"))) {
            // Check reuired data
            if (!Input::post("media_url") || empty(Input::post("accounts"))) {
                $Response->result = 102;
                $Response->msg = "Media URL and Account IDs are required!";
                $valid = false;
            }

            // Validate media URL
            if (!filter_var(Input::post("media_url"), FILTER_VALIDATE_URL)) {
                $Response->result = 103;
                $Response->msg = "Media URL is not valid!";
                $valid = false;   
            }

            // Validate account IDs
            $a = array(); // Unique account ids
            foreach ($account_ids as $id) {
                $id = (int)$id;
                if ($id > 0 && !in_array($id, $a)) {
                    $a[] = $id;
                }
            }

            $Accounts = Controller::model("Accounts");
            $Accounts->where("user_id", "=", $this->getVariable("AuthUser")->get("id"))
                     ->whereIn("id", $a)
                     ->fetchData();

            $account_ids = array(); // Valid account ids
            foreach ($Accounts->getData() as $account) {
                if ($account->user_id == $this->getVariable("AuthUser")->get("id")) {
                    $account_ids[] = $account->id;
                }
            }

            if (empty($account_ids)) {
                $Response->result = 104;
                $Response->msg = "Account IDs are not valid!";
                $valid = false;
            }
        } else {
            $valid = false;
            $Response->msg = "Action is not defined!";
            $Response->result = 105;
        }


        if ($valid) {
            $Post = $this->getVariable("Post");

            /// Check post type
            $type = Input::post("type");
            if (!in_array($type, array("photo", "story", "video"))) {
                $type = "photo";
            }

            // Check schedule date
            $schedule_date = date("Y-m-d H:i:s");
            $schedule_date = new DateTime($schedule_date);
            if (Input::post("is_scheduled") && isValidDate(Input::post("schedule_date"), "Y-m-d H:i")) {
                $schedule_date = Input::post("schedule_date");
                $schedule_date = new DateTime($schedule_date, new DateTimeZone($this->getVariable("AuthUser")->get("time_zone")));
                $schedule_date->setTimezone(new DateTimeZone("UTC"));
            }

            // Define status
            switch (Input::post("action")) {
                case "post":
                    $status = "publishing";
                    break;

                case "schedule":
                    $status = "scheduled";
                    break;

                case "save":
                    $status = "saved";
                    break;
                
                default:
                    $status = "saved";
                    break;
            }


            // Emojione Client
            $Emojione = new \Emojione\Client(new \Emojione\Ruleset());

            // Save post
            $Post->set("status", $status)
                 ->set("user_id", $this->getVariable("AuthUser")->get("id"))
                 ->set("type", $type)
                 ->set("title", Input::post("title"))
                 ->set("caption", $Emojione->toShort(Input::post("caption")))
                 ->set("media_url", Input::post("media_url"))
                 ->set("accounts", implode(",", $account_ids))
                 ->set("is_scheduled", Input::post("is_scheduled") ? 1 : 0)
                 ->set("schedule_date", $schedule_date->format("Y-m-d H:i:s"))
                 ->save();


            if ($Post->get("status") == "publishing") {
                // Publish post to Instagram
                $i = new InstagramController;
                $r = $i->publish($Post);

                if ($r) {
                    if ($r["status"] == "published") {
                        $Response->result = 1;
                    } else if ($r["status"] == "failed_partially") {
                        $Response->result = 2;
                    } else if ($r["status"] == "failed") {
                        $Response->result = 106;
                        $Response->msg = $r["data"]["msg"];
                    } else {
                        $Response->result = 107;
                        $Response->msg = "Oops! Unknown error occured!";
                    }
                } else {
                    $Response->result = 108;
                    $Response->msg = "Oops! Unknown error occured!";
                }
            } else {
                $Response->result = 1;
            }
        }

        // Print result
        echo Input::get("callback") ? Input::get("callback")."(".json_encode($Response).")" 
                                    : json_encode($Response);
        exit;
    }
}
