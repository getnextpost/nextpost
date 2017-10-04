<?php
/**
 * SavedPosts Controller
 */
class SavedPostsController extends Controller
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

        $Posts = Controller::model("Posts");
            $Posts->setPageSize(20)
                  ->setPage(Input::get("page"))
                  ->where(TABLE_PREFIX.TABLE_POSTS.".user_id", "=", $this->getVariable("AuthUser")->get("id"))
                  ->where(TABLE_PREFIX.TABLE_POSTS.".status", "=", "saved")
                  ->orderBy(TABLE_PREFIX.TABLE_POSTS.".create_date","DESC")
                  ->fetchData();

        $this->setVariable("Posts", $Posts);


        $Accounts = Controller::model("Accounts");
        $Accounts->where("user_id", "=", $this->getVariable("AuthUser")->get("id"))
                 ->fetchData();
        $this->setVariable("Accounts", $Accounts);


        // Emojione Client
        $Emojione = new \Emojione\Client(new \Emojione\Ruleset());
        $this->setVariable("Emojione", $Emojione);
    
        if (Input::post("action") == "remove") {
            $this->removePost();
        }

        $this->view("saved-posts");
    }


    /**
     * Remove Accoutn
     * @return void
     */
    public function removePost()
    {
        if (Input::post("id")) {
            $Response = new stdClass;

            $Post = Controller::model("Post", Input::post("id"));

            if (
              $Post->isAvailable() &&
              $Post->get("user_id") == $this->getVariable("AuthUser")->get("id") &&
              $Post->get("status") == "saved"
            ) {
                $Post->delete();
                $Response->result = 1;
            } else {
                $Response->result = 101;
                $Response->msg = "Invalid post ID!";
            }

            echo Input::get("callback") ? 
                    Input::get("callback")."(".json_encode($Response).")" : 
                        json_encode($Response);
            exit;
        }
    }
}