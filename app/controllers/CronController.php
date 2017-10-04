<?php
/**
 * Cron Controller
 */
class CronController extends Controller
{
    /**
     * Process
     */
    public function process()
    {
        $published = 0;
        $failed = 0;
        $failed_partially = 0;

        $Posts = Controller::model("Posts");
            $Posts->whereIn(TABLE_PREFIX.TABLE_POSTS.".status", array("scheduled"))
                 ->where(TABLE_PREFIX.TABLE_POSTS.".is_scheduled", "=", "1")
                 ->where(TABLE_PREFIX.TABLE_POSTS.".schedule_date", "<=", date("Y-m-d H:i").":59")
                 ->fetchData();

        // EmojiOne Client
        $EmojiOne = new \EmojiOne\Client(new \EmojiOne\Ruleset());

        if ($Posts->getTotalCount() > 0) {
            foreach ($Posts->getDataAs("Post") as $Post) {
                $Post->set("status", "publishing")->save();

                // Publish post to Instagram
                $i = new InstagramController;
                $r = $i->publish($Post);

                if ($r) {
                    if ($r["status"] == "published") {
                        $published++;
                    } else if ($r["status"] == "failed_partially") {
                        $failed_partially++;
                    } else if ($r["status"] == "failed") {
                        $failed++;
                    } else {
                        $failed++;
                    }
                } else {
                    $failed++;
                }
            }
        }


        echo "Published:" . $published . "<br>"
           . "Failed: " . $failed . "<br>"
           . "Failed for some accounts only: " . $failed_partially . "<br>";
    }
}