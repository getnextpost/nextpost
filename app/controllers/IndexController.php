<?php
/**
 * Index Controller
 */
class IndexController extends Controller
{
    /**
     * Process
     */
    public function process()
    {   
        $Packages = Controller::model("Packages");
        $Packages->orderBy("id","ASC")
                     ->fetchData();

        $this->setVariable("TrialPackage", Controller::model("GeneralData", "free-trial"))
             ->setVariable("Settings", Controller::model("GeneralData", "site-settings"))
             ->setVariable("Packages", $Packages);

        $this->view("index", "site");
    }
}