<?php
/**
 * Statistics Controller
 */
class StatisticsController extends Controller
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
        
        $start = new \Moment\Moment(date("Y-m-d H:i:s", time()-86400*30), date_default_timezone_get());
        $end = new \Moment\Moment("now", date_default_timezone_get());
        if (Input::get("d")) {
            $dates = explode("/", Input::get("d"), 2);
            if (isValidDate(trim($dates[0]), "Y-m-d")) {
                $start = new \Moment\Moment(trim($dates[0]), $this->getVariable("AuthUser")->get("time_zone"));
                    $start->setTimezone(date_default_timezone_get());
                
                if (count($dates) == 2 && isValidDate(trim($dates[1]), "Y-m-d")) {
                    $end = new \Moment\Moment(trim($dates[1]), $this->getVariable("AuthUser")->get("time_zone"));
                        $end->setTimezone(date_default_timezone_get());
                } else {
                    $end = $start;
                }
            }
        }

        $this->setVariable("start", $start)
             ->setVariable("end", $end);

        $Total = Controller::model("Posts");
            $Total->where(TABLE_PREFIX.TABLE_POSTS.".user_id", "=", $this->getVariable("AuthUser")->get("id"))
                  ->whereBetween(
                      TABLE_PREFIX.TABLE_POSTS.".create_date",
                      $start->format("Y-m-d")." 00:00:00",
                      $end->format("Y-m-d")." 23:59:59")
                  ->fetchData();
        $this->setVariable("Total", $Total);

        $InProgress = Controller::model("Posts");
            $InProgress->where(TABLE_PREFIX.TABLE_POSTS.".user_id", "=", $this->getVariable("AuthUser")->get("id"))
                       ->where(TABLE_PREFIX.TABLE_POSTS.".is_scheduled", "=", "1")
                       ->whereIn(TABLE_PREFIX.TABLE_POSTS.".status", array("scheduled", "publishing"))
                       ->whereBetween(
                            TABLE_PREFIX.TABLE_POSTS.".schedule_date",
                            $start->format("Y-m-d")." 00:00:00",
                            $end->format("Y-m-d")." 23:59:59")
                       ->fetchData();
        $this->setVariable("InProgress", $InProgress);

        $Completed = Controller::model("Posts");
            $Completed->where(TABLE_PREFIX.TABLE_POSTS.".user_id", "=", $this->getVariable("AuthUser")->get("id"))
                      ->whereIn(TABLE_PREFIX.TABLE_POSTS.".status", array("published", "failed", "failed_partially"))
                      ->whereBetween(
                            TABLE_PREFIX.TABLE_POSTS.".publish_date",
                            $start->format("Y-m-d")." 00:00:00",
                            $end->format("Y-m-d")." 23:59:59")
                      ->fetchData();
        $this->setVariable("Completed", $Completed);

        $Saved = Controller::model("Posts");
            $Saved->where(TABLE_PREFIX.TABLE_POSTS.".user_id", "=", $this->getVariable("AuthUser")->get("id"))
                      ->whereIn(TABLE_PREFIX.TABLE_POSTS.".status", array("saved"))
                      ->whereBetween(
                          TABLE_PREFIX.TABLE_POSTS.".create_date",
                          $start->format("Y-m-d")." 00:00:00",
                          $end->format("Y-m-d")." 23:59:59")
                      ->fetchData();
        $this->setVariable("Saved", $Saved);

        $this->view("statistics");
    }
}