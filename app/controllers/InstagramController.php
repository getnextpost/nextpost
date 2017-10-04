<?php
/**
 * Instagram Controller
 */
class InstagramController extends Controller
{
    /**
     * Publish to Instagram
     */
    public function publish($Post)
    {
        if ($Post->isAvailable() && $Post->get("status") == "publishing" && $Post->get("accounts")) {
            if (in_array($Post->get("type"), array("photo", "story", "video"))) {
                if (filter_var($Post->get("media_url"), FILTER_VALIDATE_URL)) {
                    $Accounts = Controller::model("Accounts");
                    $Accounts->whereIn("id", explode(",", $Post->get("accounts")))
                             ->fetchData();

                    // Emojione Client
                    $Emojione = new \Emojione\Client(new \Emojione\Ruleset());

                    // Instagram Client
                    $Instagram = new \InstagramAPI\Instagram($Post->get("user_id"));

                    $individual_responses = array();
                    foreach ($Accounts->getDataAs("Account") as $Account) {
                        $Instagram->setUser(
                            $Account->get("username"), 
                            \Defuse\Crypto\Crypto::decrypt(
                                $Account->get("password"), 
                                \Defuse\Crypto\Key::loadFromAsciiSafeString(CRYPTO_KEY)
                            )
                        );

                        /*$Instagram->verifyPeer(true);
                        $Instagram->verifyHost(2);*/

                        try {
                            $caption = $Emojione->shortnameToUnicode($Post->get("caption"));
                            $media_url = $Post->get("media_url");

                            if ($Post->get("type") == "photo") {
                                if (strpos($media_url, APPURL) === 0) {
                                    $img = new ImageAutoResizer(str_replace(APPURL, ROOTPATH, $media_url));
                                    $media_url = $img->getFile();
                                }

                                $response = $Instagram->uploadPhoto($media_url, $caption);
                            } else if ($Post->get("type") == "story") {
                                $media_url = $Post->get("media_url");
                                if (strpos($media_url, APPURL) === 0) {
                                    $img = new ImageAutoResizer(str_replace(APPURL, ROOTPATH, $media_url));
                                    $media_url = $img->getFile();
                                }

                                $response = $Instagram->uploadPhotoStory($media_url, $caption);
                            } else if ($Post->get("type") == "video") {
                                // Fix for transcode timeout error
                                try {
                                    $response = $Instagram->uploadVideo($media_url, $caption);
                                } catch (\Exception $e) {
                                    sleep(10);
                                    $response = $Instagram->uploadVideo($media_url, $caption);
                                }
                            }
                        } catch (Exception $e){
                            $response = $e->getMessage();
                        }

                        if (isset($response->status) && $response->status == "ok") {
                            $individual_responses[] = array(
                                "status" => "published",
                                "msg" => "Published successfully!",
                                "account" => $Account->get("username"),
                                "code" => isset($response->media->code) 
                                       ? $response->media->code : ""
                            );
                        } else {
                            $individual_responses[] = array(
                                "status" => "failed",
                                "msg" => $response,
                                "account" => $Account->get("username"),
                            );
                        }
                    }

                    if ($individual_responses) {
                        $status = "published";
                        $msg = "Published successfully!";
                        foreach ($individual_responses as $r) {
                            if ($r["status"] == "failed") {
                                if (count($individual_responses) == 1) {
                                    $status = "failed";
                                    $msg = $r["msg"];
                                } else {
                                    $status = "failed_partially";
                                    $msg = "Couldn't publish to the some of selected accounts!";
                                }

                                break;
                            }
                        }

                        $data = array("msg" => $msg);
                        if (
                            count($individual_responses) && 
                            ($status == "published" || $status == "failed_partially")
                        ) {
                            $data["individual_responses"] = $individual_responses;
                        }
                    } else {
                        $status = "failed";
                        $data = array("msg" => "Inaccessible accounts!");    
                    }
                } else {
                    $status = "failed";
                    $data = array("msg" => "Invalid media URL!");   
                }
            } else {
                $status = "failed";
                $data = array("msg" => "Post type is not valid!");
            }

            $Post->set("status", $status)
                 ->set("data", json_encode($data))
                 ->set("publish_date", date("Y-m-d H:i:s"))
                 ->save();

            return array(
                "status" => $status,
                "data" => $data
            );
        }

        return false;
    }
}