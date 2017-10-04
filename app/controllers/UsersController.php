<?php
/**
 * Users Controller
 */
class UsersController extends Controller
{
    /**
     * Process
     */
    public function process()
    {
        if (!$this->getVariable("AuthUser") || !$this->getVariable("AuthUser")->isAdmin()){
            header("Location: ".APPURL."/login");
            exit;
        } else if ($this->getVariable("AuthUser")->isExpired()) {
            header("Location: ".APPURL."/expired");
            exit;
        }

        $Users = Controller::model("Users");
            $Users->setPageSize(20)
                  ->setPage(Input::get("page"))
                  ->orderBy("id","DESC")
                  ->fetchData();
        $this->setVariable("Users", $Users);


        if (Input::post("action") == "remove") {
            $this->removeUser();
        }
        
        $this->view("users");
    }



    public function removeUser()
    {
        $Response = new stdClass;
        $User = Controller::model("User", Input::post("id"));

        if (
            $User->isAvailable() && 
            $this->getVariable("AuthUser")->canEdit($User) && 
            $User->get("id") != $this->getVariable("AuthUser")->get("id")
        ) {
            $User->delete();
            $Response->result = 1;
        }

        echo Input::get("callback") ? 
                Input::get("callback")."(".json_encode($Response).")" : 
                    json_encode($Response);
        exit;
    }
}