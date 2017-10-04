        <div id="post">
            <form action="javascript:void(0)" 
                data-url="<?= APPURL."/post".($Post->isAvailable() ? "/".$Post->get("id") : "") ?>"
                data-media-validator="<?= APPURL."/media-validator" ?>">
                <input type="hidden" name="type" value="photo">
                <input type="hidden" name="title" value="<?= htmlchars($Post->get("title")) ?>">

                <div class="container-1200">
                    <div class="row clearfix">
                        <div class="left-section">
                            <div class="wrapper">
                                <div class="section active" data-diff="0">
                                    <div class="header clearfix">
                                        <h1 class="title"><?= __($Post->isAvailable() ? 'Edit Post' : 'New Post') ?></h1>

                                        <div class="posttype clearfix">
                                            <?php $type = $Post->isAvailable() ? $Post->get("type") : "photo"; ?>

                                            <?php if ($AuthUser->get("settings.post_types.timeline_photo")): ?>
                                                <a href="javascript:void(0)" class="small oval button <?= $type == "photo" ? "active" : "grey" ?>" data-type="photo"><?= __('Photo') ?></a>
                                            <?php endif ?>

                                            <?php if ($AuthUser->get("settings.post_types.story_photo")): ?>
                                                <a href="javascript:void(0)" class="small oval button <?= $type == "story" ? "active" : "grey" ?>" data-type="story"><?= __('Story Photo') ?></a>
                                            <?php endif ?>

                                            <?php if ($this->getVariable("FFMPEG") && $AuthUser->get("settings.post_types.timeline_video")): ?>
                                                <a href="javascript:void(0)" class="small oval button <?= $type == "video" ? "active" : "grey" ?>" data-type="video"><?= __('Video') ?></a>
                                            <?php endif ?>
                                        </div>
                                    </div>

                                    <div class="controls clearfix">
                                        <div class="mini-preview">
                                            <div>
                                                <div class="preview-img none"></div>
                                                <video src="#" playsinline autoplay muted loop class="preview-video none"></video>
                                            </div>
                                        </div> 

                                        <div class="right-side">
                                            <div class="mb-20">
                                                <label class="form-label"><?= __('Write a caption') ?></label>
                                                <div class="caption input" contenteditable="true"><?= htmlchars($Post->get("caption")) ?></div>
                                            </div>

                                            <div class="choose-file mb-20 full">
                                                <div class="cloud clearfix">
                                                    <?php if ($AuthUser->get("settings.file_pickers.dropbox") && $Integrations->get("data.dropbox.api_key")): ?>
                                                        <a class="mdi mdi-dropbox cloud-picker" 
                                                           href="javascript:void(0)"
                                                           data-service="dropbox"
                                                           data-acceptor=":input[name='media-url']"></a>
                                                    <?php endif; ?>

                                                    <?php if ($AuthUser->get("settings.file_pickers.onedrive") && SSL_ENABLED && $Integrations->get("data.onedrive.client_id")): ?>
                                                        <a class="mdi mdi-onedrive cloud-picker" 
                                                           href="javascript:void(0)"
                                                           data-service="onedrive" 
                                                           data-client-id="<?= htmlchars($Integrations->get("data.onedrive.client_id")) ?>"
                                                           data-acceptor=":input[name='media-url']"></a>
                                                    <?php endif; ?>

                                                    <?php if ($Integrations->get("data.google.api_key") && $Integrations->get("data.google.client_id")): ?>
                                                        <a class="mdi mdi-google-drive cloud-picker" 
                                                           href="javascript:void(0)"
                                                           data-service="google-drive"
                                                           data-api-key="<?= htmlchars($Integrations->get("data.google.api_key")) ?>"
                                                           data-client-id="<?= htmlchars($Integrations->get("data.google.client_id")) ?>"
                                                           data-acceptor=":input[name='media-url']"></a>
                                                    <?php endif; ?>
                                                </div>

                                                <div class="picker">
                                                    <label class="form-label"><?= __('Image/Video URL') ?> <span class="faded-text">(jpeg, jpg, png or mp4)</span></label>
                                                    <input type="text" name="media-url" class="input" value="<?= htmlchars($Post->get("media_url")) ?>">
                                                    <a href="javascript:void(0)" class="filepicker" data-fm-acceptor=":input[name='media-url']" data-fm-type="input"><?= __('Browse') ?></a>

                                                    <div class="progress">
                                                        <img src="<?= APPURL . "/assets/img/round-loading.svg" ?>" alt="Loading">
                                                        <?= __("Please wait, validating media...") ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="clearfix">
                                                <div class="col s12 m12 l7 mb-20">
                                                    <label class="form-label"><?= __('Choose Accounts') ?></label>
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
                                                                <?= __('Schedule') ?>
                                                            </div>
                                                        </label>
                                                    </div>
                                                    <div class="form-field">
                                                        <input type="text" 
                                                               class="input leftpad fz-12 fw-700 datepicker" 
                                                               name="schedule-date" 
                                                               value=""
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
                                                        <a href="javascript:void(0)" class="<?= $Post->get("is_scheduled") ? "none" : "fluid" ?> small button submit" data-action="post"><?= __('Post Now') ?></a>
                                                        <a href="javascript:void(0)" class="<?= $Post->get("is_scheduled") ? "fluid" : "none" ?> small button submit" data-action="schedule"><?= __('Schedule Post') ?></a>
                                                    </div>

                                                    <div class="col s12 s-last m6 m-last l6 l-last mb-10">
                                                        <a href="javascript:void(0)" class="fluid small grey button submit" data-action="save"><?= __('Save for later') ?></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <?php if (!$Post->isAvailable()): ?>
                                    <?php for ($i=1; $i<=5; $i++): ?>
                                        <div class="section" data-diff="<?= $i ?>">
                                            <div class="header clearfix">
                                                <div class="title"><?= $i==1 ? "Tomorrow" : date("F dS, l", time() + $i*86400) ?></div>

                                                <div class="posttype clearfix">
                                                    <?php if ($AuthUser->get("settings.post_types.timeline_photo")): ?>
                                                        <a href="javascript:void(0)" class="small oval grey button" data-type="photo"><?= __('Photo') ?></a>
                                                    <?php endif ?>

                                                    <?php if ($AuthUser->get("settings.post_types.story_photo")): ?>
                                                        <a href="javascript:void(0)" class="small oval grey button" data-type="story"><?= __('Story Photo') ?></a>
                                                    <?php endif ?>

                                                    <?php if ($this->getVariable("FFMPEG") && $AuthUser->get("settings.post_types.timeline_video")): ?>
                                                        <a href="javascript:void(0)" class="small oval grey button" data-type="video"><?= __('Video') ?></a>
                                                    <?php endif ?>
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
            <a href="javascript:void(0)" class="small oval button filemanager-close"><?= __('Close') ?></a>
        </div>