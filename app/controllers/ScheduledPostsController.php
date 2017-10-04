<?php
/**
 * ScheduledPosts Controller
 */
class ScheduledPostsController extends Controller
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

        $PostsInProgress = Controller::model("Posts");
            $PostsInProgress->setPageSize(10)
                            ->setPage(Input::get("pp"))
                            ->where(TABLE_PREFIX.TABLE_POSTS.".user_id", "=", $this->getVariable("AuthUser")->get("id"))
                            ->where(TABLE_PREFIX.TABLE_POSTS.".is_scheduled", "=", "1")
                            ->where(TABLE_PREFIX.TABLE_POSTS.".is_hidden", "=", "0")
                            ->whereIn(TABLE_PREFIX.TABLE_POSTS.".status", array("scheduled"))
                            ->orderBy(TABLE_PREFIX.TABLE_POSTS.".create_date","DESC")
                            ->fetchData();
        $this->setVariable("PostsInProgress", $PostsInProgress);


        $CompletedPosts = Controller::model("Posts");
            $CompletedPosts->setPageSize(10)
                           ->setPage(Input::get("cp"))
                           ->where(TABLE_PREFIX.TABLE_POSTS.".user_id", "=", $this->getVariable("AuthUser")->get("id"))
                           ->where(TABLE_PREFIX.TABLE_POSTS.".is_scheduled", "=", "1")
                           ->where(TABLE_PREFIX.TABLE_POSTS.".is_hidden", "=", "0")
                           ->whereIn(TABLE_PREFIX.TABLE_POSTS.".status", array("published", "failed", "failed_partially"))
                           ->orderBy(TABLE_PREFIX.TABLE_POSTS.".create_date","DESC")
                           ->fetchData();
        $this->setVariable("CompletedPosts", $CompletedPosts);


        $Accounts = Controller::model("Accounts");
        $Accounts->where("user_id", "=", $this->getVariable("AuthUser")->get("id"))
                 ->fetchData();
        $this->setVariable("Accounts", $Accounts);


        // Emojione Client
        $Emojione = new \Emojione\Client(new \Emojione\Ruleset());
        $this->setVariable("Emojione", $Emojione);
    
        if (Input::post("action") == "remove") {
            $this->removePost();
        } else if (Input::post("action") == "hide") {
            $this->hidePost();
        }

        $this->view("scheduled-posts");
    }


    /**
     * Remove Post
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
              in_array($Post->get("status"), array("scheduled"))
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


    /**
     * Hide Post
     * @return void
     */
    public function hidePost()
    {
        if (Input::post("id")) {
            $Response = new stdClass;

            $Post = Controller::model("Post", Input::post("id"));

            if (
              $Post->isAvailable() &&
              $Post->get("user_id") == $this->getVariable("AuthUser")->get("id") &&
              in_array($Post->get("status"), array("published", "failed", "failed_partially"))
            ) {
                $Post->set("is_hidden", 1)->save();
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