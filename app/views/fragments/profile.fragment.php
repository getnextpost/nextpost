        <div class='skeleton' id="profile">
            <form class="js-ajax-form" 
                  action="<?= APPURL . "/profile" ?>"
                  method="POST">
                <input type="hidden" name="action" value="save">

                <div class="container-1200">
                    <div class="row clearfix">
                        <div class="col s12 m6 l4">
                            <section class="section">
                                <div class="section-content">
                                    <div class="form-result"></div>

                                    <div class="clearfix mb-20">
                                        <div class="col s6 m6 l6">
                                            <label class="form-label">
                                                <?= __("Firstname") ?>
                                                <span class="compulsory-field-indicator">*</span>
                                            </label>

                                            <input class="input js-required"
                                                   name="firstname" 
                                                   type="text"
                                                   value="<?= htmlchars($AuthUser->get("firstname")) ?>" 
                                                   maxlength="30">
                                        </div>

                                        <div class="col s6 s-last m6 m-last l6 l-last">
                                            <label class="form-label">
                                                <?= __("Lastname") ?>
                                                <span class="compulsory-field-indicator">*</span>
                                            </label>

                                            <input class="input js-required"
                                                   name="lastname" 
                                                   type="text"
                                                   value="<?= htmlchars($AuthUser->get("lastname")) ?>" 
                                                   maxlength="30">
                                        </div>
                                    </div>

                                    <div class="clearfix mb-20">
                                        <div class="col s6 m6 l6">
                                            <label class="form-label"><?= __("Language") ?></label>

                                            <select class="input required" name="language">
                                                <?php $l = $AuthUser->get("preferences.language"); ?>
                                                <?php foreach (Config::get("applangs") as $al): ?>
                                                    <option value="<?= $al["code"] ?>" <?= $al["code"] == $l ? "selected" : "" ?>><?= $al["name"] ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="col s6 s-last m6 m-last l6 l-last">
                                            <label class="form-label"><?= __("Timezone") ?></label>

                                            <select class="input required" name="timezone">
                                                <?php $t = $AuthUser->get("preferences.timezone"); ?>
                                                <?php foreach ($TimeZones as $k => $v): ?>
                                                    <option value="<?= $k ?>" <?= $k == $t ? "selected" : "" ?>><?= $v ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="clearfix mb-20">
                                        <div class="col s6 m6 l6">
                                            <label class="form-label"><?= __("Date format") ?></label>

                                            <select class="input" name="date-format">
                                                <?php $df = $AuthUser->get("preferences.dateformat") ?>

                                                <option value="Y-m-d" <?= $df == "Y-m-d" ? "selected" : "" ?>>2017-07-25</option>
                                                <option value="d-m-Y" <?= $df == "d-m-Y" ? "selected" : "" ?>>25-07-2017</option>
                                                <option value="d/m/Y" <?= $df == "d/m/Y" ? "selected" : "" ?>>25/07/2017</option>
                                                <option value="m/d/Y" <?= $df == "m/d/Y" ? "selected" : "" ?>>07/25/2017</option>
                                                <option value="d F, Y" <?= $df == "d F, Y" ? "selected" : "" ?>><?= __("01 November, 2017") ?></option>
                                                <option value="F d, Y" <?= $df == "F d, Y" ? "selected" : "" ?>><?= __("November 01, 2017") ?></option>
                                                <option value="d M, Y" <?= $df == "d M, Y" ? "selected" : "" ?>><?= __("03 Nov, 2017") ?></option>
                                                <option value="M d, Y" <?= $df == "M d, Y" ? "selected" : "" ?>><?= __("Nov 03, 2017") ?></option>
                                            </select>
                                        </div>

                                        <div class="col s6 s-last m6 m-last l6 l-last">
                                            <label class="form-label"><?= __("Time format") ?></label>

                                            <select class="input" name="time-format">
                                                <?php $tf = $AuthUser->get("preferences.timeformat") == "12" ? "12" : "24" ?>
                                                <option value="24" <?= $t == "24" ? "selected" : "" ?>><?= __("24 hours") ?></option>
                                                <option value="12" <?= $t == "12" ? "selected" : "" ?>><?= __("12 hours") ?></option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="mb-20">
                                        <label class="form-label">
                                            <?= __("Email") ?>
                                            <span class="compulsory-field-indicator">*</span>
                                        </label>

                                        <input class="input js-required"
                                               name="email" 
                                               type="text"
                                               value="<?= htmlchars($AuthUser->get("email")) ?>" 
                                               maxlength="80">
                                    </div>

                                    <div class="mb-20">
                                        <div class="clearfix">
                                            <div class="col s6 m6 l6">
                                                <label class="form-label"><?= __("New Password") ?></label>
                                                <input class="input" name="password" type="password" value="">
                                            </div>

                                            <div class="col s6 s-last m6 m-last l6 l-last">
                                                <label class="form-label"><?= __("Confirm Password") ?></label>
                                                <input class="input" name="password-confirm" type="password" value="">
                                            </div>
                                        </div>

                                        <ul class="field-tips">
                                            <li><?= __("If you don't want to change password then leave these password fields empty!") ?></li>
                                        </ul>
                                    </div>
                                </div>

                                <input class="fluid button button--footer" type="submit" value="<?= __("Save changes") ?>">
                            </section>
                        </div>

                        <div class="col s12 m6 m-last l8 l-last">
                            <section class="section">
                                <div class="section-content text-c">
                                    <?php 
                                        $expire_date = new \Moment\Moment($AuthUser->get("expire_date"), date_default_timezone_get());
                                        $expire_date->setTimezone($AuthUser->get("preferences.timezone"));
                                    ?>

                                    <?php if ($Package->isAvailable()): ?>
                                        <div class="mb-20">
                                            <?= 
                                                __("Your account is subscribed to %s and will be expired on %s at %s", 
                                                   htmlchars($Package->get("title")),
                                                   $expire_date->format($AuthUser->get("preferences.dateformat")),
                                                   $expire_date->format($AuthUser->get("preferences.timeformat") == "12" ? "h:iA" : "H:i"))
                                            ?>
                                        </div>

                                        <a class="small button" href="<?= APPURL."/renew" ?>"><?= __("Renew Account") ?></a>
                                    <?php elseif ($AuthUser->get("package_id") == 0): ?>
                                        <div class="mb-20">
                                            <?= 
                                                __("Your account is in trial mode and will be expired on %s at %s", 
                                                   $expire_date->format($AuthUser->get("preferences.dateformat")),
                                                   $expire_date->format($AuthUser->get("preferences.timeformat") == "12" ? "h:iA" : "H:i"))
                                            ?>
                                        </div>

                                        <a class="small button" href="<?= APPURL."/renew" ?>"><?= __("Upgrade Account") ?></a>
                                    <?php else: ?>
                                        <div class="mb-20">
                                            <?= 
                                                __("Your account will be expired on %s at %s", 
                                                   $expire_date->format($AuthUser->get("preferences.dateformat")),
                                                   $expire_date->format($AuthUser->get("preferences.timeformat") == "12" ? "h:iA" : "H:i"))
                                            ?>
                                        </div>

                                        <a class="small button" href="<?= APPURL."/renew" ?>"><?= __("Upgrade Account") ?></a>
                                    <?php endif ?>
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
            </form>
        </div>