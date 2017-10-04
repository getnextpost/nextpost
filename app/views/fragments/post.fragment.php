        <div id="post">
            <form action="javascript:void(0)" 
                data-url="<?= APPURL."/post".($Post->isAvailable() ? "/".$Post->get("id") : "") ?>" 
                data-domain="<?= APPURL ?>"
                data-headers="<?= APPURL."/get-headers" ?>">
                <input type="hidden" name="type" value="photo">
                <input type="hidden" name="title" value="<?= htmlchars($Post->get("title")) ?>">

                <div class="container-1200">
                    <div class="row clearfix">
                        <div class="left-section">
                            <div class="wrapper">
                                <div class="section active">
                                    <div class="header clearfix" data-diff="0">
                                        <h1 class="title"><?= $Post->isAvailable() ? $Lang->labels->editPost : $Lang->labels->newPost ?></h1>

                                        <div class="posttype clearfix">
                                            <?php $type = $Post->isAvailable() ? $Post->get("type") : "photo"; ?>
                                            <a href="javascript:void(0)" class="small oval button <?= $type == "photo" ? "active" : "grey" ?>" data-type="photo"><?= $Lang->labels->photo ?></a>
                                            <a href="javascript:void(0)" class="small oval button <?= $type == "story" ? "active" : "grey" ?>" data-type="story"><?= $Lang->labels->storyPhoto ?></a>
                                            <a href="javascript:void(0)" class="small oval button <?= $type == "video" ? "active" : "grey" ?>" data-type="video"><?= $Lang->labels->video ?></a>
                                        </div>
                                    </div>

                                    <div class="controls clearfix">
                                        <div class="left-side">
                                            <div class="mini-preview">
                                                <div>
                                                    <div class="preview-img none"></div>
                                                    <video src="#" playsinline autoplay muted loop class="preview-video none"></video>
                                                </div>
                                            </div>    
                                        </div>

                                        <div class="right-side">
                                            <div class="mb-20 none">
                                                <label class="form-label"><?= $Lang->labels->writeCaption ?></label>
                                                <div class="caption input mb-20" contenteditable="true"><?= htmlchars($Post->get("caption")) ?></div>
                                            </div>

                                            <?php 
                                                $integration_exists = false;
                                                if (
                                                    $Settings->get("data.dropbox_api_key") || 
                                                    (
                                                        $Settings->get("data.google_api_key") && 
                                                        $Settings->get("data.google_client_id")
                                                    )
                                                ) {
                                                    $integration_exists = true;
                                                }
                                            ?>
                                            <div class="choose-file mb-20 <?= $integration_exists ? "" : "full" ?>">
                                                <div class="picker pos-r">
                                                    <label class="form-label"><?= $Lang->labels->postImageVideoUrl ?> <span class="faded-text">(jpeg, jpg, png or mp4)</span></label>
                                                    <input type="text" name="media-url" class="input" value="<?= htmlchars($Post->get("media_url")) ?>">
                                                    <a href="javascript:void(0)" class="filepicker" data-fm-acceptor=":input[name='media-url']" data-fm-type="input"><?= $Lang->labels->browse ?></a>
                                                </div>

                                                <div class="cloud">
                                                    <?php if ($Settings->get("data.dropbox_api_key")): ?>
                                                        <a href="javascript:void(0)" class="mdi mdi-dropbox cloud-picker" data-service="dropbox"></a>
                                                    <?php endif; ?>

                                                    <?php if (isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] && $Settings->get("data.onedrive_api_id")): ?>
                                                        <a href="javascript:void(0)" 
                                                           class="mdi mdi-onedrive cloud-picker" 
                                                           data-service="onedrive" 
                                                           data-app-id="<?= htmlchars($Settings->get("data.onedrive_api_id")) ?>"></a>
                                                    <?php endif; ?>

                                                    <?php if ($Settings->get("data.google_api_key") && $Settings->get("data.google_client_id")): ?>
                                                        <a href="javascript:void(0)" 
                                                           class="mdi mdi-google-drive cloud-picker" 
                                                           data-service="google-drive"
                                                           data-api-key="<?= htmlchars($Settings->get("data.google_api_key")) ?>"
                                                           data-client-id="<?= htmlchars($Settings->get("data.google_client_id")) ?>"></a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <div class="clearfix">
                                                <div class="col s12 m12 l7 mb-20">
                                                    <label class="form-label"><?= $Lang->labels->chooseAccounts ?></label>
                                                    <div class="form-field">
                                                        <?php  
                                                            $accounts = $Post->isAvailable() 
                                                                      ? explode(",", $Post->get("accounts")) 
                                                                      : array(); 
                                                        ?>
                                                        <select name="accounts" class="input combobox leftpad" multiple style="width: 100%">
                                                            <?php foreach ($Accounts->getDataAs("Account") as $a): ?>
                                                                <option value="<?= $a->get("id") ?>" <?= in_array($a->get("id"), $accounts) ? "selected" : "" ?>><?= $a->get("username") ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <span class="mdi mdi-instagram field-icon left-icon noevent"></span>
                                                    </div>
                                                </div>

                                                <div class="col s12 m12 m-last l5 l-last mb-20">
                                                    <div class="form-label clearfix">
                                                        <label class="pull-left">
                                                            <input type="checkbox" 
                                                                   class="checkbox" 
                                                                   data-input="size" 
                                                                   name="schedule" 
                                                                   value="1" 
                                                                   <?= $Post->get("is_scheduled") ? "checked" : "" ?>>
                                                            <div>
                                                                <span class="icon unchecked mdi mdi-checkbox-blank-outline"></span>
                                                                <span class="icon checked mdi mdi-check-circle"></span>
                                                                <?= $Lang->labels->schedule ?>
                                                            </div>
                                                        </label>
                                                    </div>
                                                    <div class="form-field">
                                                        <input type="text" 
                                                               class="input leftpad fz-12 fw-700 datepicker" 
                                                               name="schedule-date" 
                                                               value="<?= date("Y-m-d H:i:s") ?>"
                                                               readonly
                                                               data-position="top left"
                                                               data-date="<?= date("c", $Post->get("is_scheduled") ? strtotime($Post->get("schedule_date")) : time()) ?>">
                                                        <span class="mdi mdi-calendar field-icon left-icon noevent"></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="clearfix">
                                                <div class="col s12 m12 l7 clearfix">
                                                    <div class="col s12 m6 l6 mb-10">
                                                        <a href="javascript:void(0)" class="<?= $Post->get("is_scheduled") ? "none" : "fluid" ?> small button submit" data-action="post"><?= $Lang->labels->postNow ?></a>
                                                        <a href="javascript:void(0)" class="<?= $Post->get("is_scheduled") ? "fluid" : "none" ?> small button submit" data-action="schedule"><?= $Lang->labels->schedulePost ?></a>
                                                    </div>

                                                    <div class="col s12 s-last m6 m-last l6 l-last mb-10">
                                                        <a href="javascript:void(0)" class="fluid small grey button submit" data-action="save"><?= $Lang->labels->saveForLater ?></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <?php if (!$Post->isAvailable()): ?>
                                    <?php for ($i=1; $i<=5; $i++): ?>
                                        <div class="section">
                                            <div class="header clearfix" data-diff="<?= $i ?>">
                                                <div class="title"><?= $i==1 ? "Tomorrow" : date("F dS, l", time() + $i*86400) ?></div>

                                                <div class="posttype clearfix">
                                                    <a href="javascript:void(0)" class="small oval grey button" data-type="photo"><?= $Lang->labels->photo ?></a>
                                                    <a href="javascript:void(0)" class="small oval grey button" data-type="story"><?= $Lang->labels->storyPhoto ?></a>
                                                    <a href="javascript:void(0)" class="small oval grey button" data-type="video"><?= $Lang->labels->video ?></a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endfor; ?>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="right-section">
                            <div class="preview">
                                <div class="header">
                                    <span class="mdi mdi-camera left icon"></span>
                                    <img src="<?= APPURL."/assets/img/instagram-logo.png" ?>" alt="Instagram">
                                    <span class="mdi mdi-send right icon"></span>
                                </div>

                                <div class="account">
                                    <span class="img"></span>
                                    <span class="name">thepostcode</span>
                                </div>

                                <div class="media">
                                    <div>
                                        <div class="preview-img none"></div>
                                        <video src="#" playsinline autoplay muted loop class="preview-video none"></video>
                                    </div>
                                </div>

                                <div class="info">
                                    <div class="icons">
                                        <img src="<?= APPURL."/assets/img/instagram-preview-icons.png" ?>" alt="">
                                    </div>

                                    <div class="likes">
                                        <span class="mdi mdi-heart"></span> 707 likes
                                    </div>

                                    <div class="placeholder">
                                        <div></div>
                                        <div></div>
                                        <div></div>
                                    </div>

                                    <div class="caption"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <div id="filemanager"
                 data-url="<?= APPURL."/file-manager/connector" ?>">
            </div>
            <a href="javascript:void(0)" class="small oval button filemanager-close"><?= $Lang->labels->close ?></a>
        </div>