        <div id="user">
            <div class="container-1200">
                <div class="row clearfix">
                    <header class="clearfix">
                        <h1 class="title title-theme-1">
                            <?php 
                                if ($AuthUser->get("id") == $User->get("id")) {
                                    echo __("My Account");
                                } else {
                                    echo __($User->isAvailable() ? 'Edit User' : 'New User');
                                }
                            ?>
                        </h1>
                    </header>

                    <form action="<?= APPURL."/users/".($User->isAvailable() ? $User->get("id") : "new") ?>" method="POST" autocomplete="off">
                        <input type="hidden" name="action" value="save">

                        <?php if (!empty($FormResult)): ?>
                            <div class="form-result text-l mb-20">
                                <?php foreach ($FormResult as $r): ?>
                                    <div class="<?= $r[0] ?>">
                                        <span class="mdi <?= $r[0] == "success" ? "mdi-check-circle" : "mdi-close" ?>"></span>
                                        <?= $r[1] ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <div class="clearfix">
                            <div class="col s12 m12 l4">
                                <div class="form-section">
                                    <fieldset>
                                        <div class="mb-20">
                                            <label class="form-label"><?= __('Firstname') ?></label>
                                            <input type="text" name="firstname" maxlength="100" value="<?= htmlchars(Input::post("firstname") ? Input::post("firstname") : $User->get("firstname")) ?>" class="input required">
                                        </div>

                                        <div class="mb-20">
                                            <label class="form-label"><?= __('Lastname') ?></label>
                                            <input type="text" name="lastname" maxlength="100" value="<?= htmlchars(Input::post("lastname") ? Input::post("lastname") : $User->get("lastname")) ?>" class="input required">
                                        </div>

                                        <div class="mb-20">
                                            <label class="form-label"><?= __('Email') ?></label>
                                            <input type="text" name="email" maxlength="255" value="<?= htmlchars(Input::post("email") ? Input::post("email") : $User->get("email")) ?>" class="input required">
                                        </div>

                                        <div class="mb-20">
                                            <label class="form-label"><?= __('Time Zone') ?></label>
                                            <select name="timezone" id="" class="input required">
                                                <?php $t = Input::post("timezone") ? Input::post("timezone") : $User->get("time_zone"); ?>
                                                <?php foreach ($TimeZones as $k => $v): ?>
                                                    <option value="<?= $k ?>" <?= $k == $t ? "selected" : "" ?>><?= $v ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <?php if ($User->isAvailable()): ?>
                                            <div class="form-tips">
                                                <span class="mdi mdi-help-circle"></span>

                                                <div>
                                                    - <?= __("If you don't want to change password then leave these password fields empty!") ?>
                                                </div>
                                            </div>
                                        <?php endif ?>

                                        <div class="mb-20">
                                            <label class="form-label"><?= __('Password') ?></label>
                                            <input type="password" name="password" maxlength="100" value="" class="input">
                                        </div>

                                        <div class="mb-20">
                                            <label class="form-label"><?= __('Password (repeat)') ?></label>
                                            <input type="password" name="password-repeat" maxlength="100" value="" class="input">
                                        </div>
                                    </fieldset>
                                </div>
                            </div>

                            <?php if ($AuthUser->isAdmin()): ?>
                                <div class="col s12 m12 l4">
                                    <div class="form-section">
                                        <fieldset>
                                            <div class="mb-20">
                                                <label class="form-label"><?= __('Account Type') ?></label>
                                                <select name="account-type" class="input required" <?= $User->get("id") == $AuthUser->get("id") ? "disabled" : "" ?>>
                                                    <?php $t = Input::post("account-type") ? Input::post("account-type") : $User->get("account_type"); ?>
                                                    <option value="member" <?= $t == "member" ? "selected" : "" ?>><?= __("Member") ?></option>
                                                    <option value="admin" <?= $t == "admin" ? "selected" : "" ?>><?= __("Admin") ?></option>
                                                    <?php if ($AuthUser->get("account_type") == "developer"): ?>
                                                        <option value="developer" <?= $t == "developer" ? "selected" : "" ?>>Developer</option>
                                                    <?php endif; ?>
                                                </select>
                                            </div>

                                            <div class="mb-20">
                                                <label class="form-label"><?= __('Package') ?></label>
                                                <select name="package" class="input required" <?= $AuthUser->canEdit($User) ? "" : "disabled" ?>>
                                                    <?php $pid = Input::post("package") ? Input::post("package") : $User->get("package_id");?>

                                                    <option value="0"><?= __("Free Trial Package") ?></option>
                                                    <?php foreach ($Packages->getDataAs("Package") as $p): ?>
                                                        <option value="<?= $p->get("id") ?>" <?= $p->get("id") == $pid ? "selected" : "" ?>><?= htmlchars($p->get("title")) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>

                                            <div class="mb-20">
                                                <label class="form-label"><?= __('Status') ?></label>
                                                <select name="status" class="input required" <?= $User->get("id") == $AuthUser->get("id") ? "disabled" : "" ?>>
                                                    <?php $s = !is_null(Input::post("status")) ? Input::post("status") : ($User->isAvailable() ? $User->get("is_active") : 1); ?>
                                                    <option value="1" <?= $s == 1 ? "selected" : "" ?>><?= __('Active') ?></option>
                                                    <option value="0" <?= $s != 1 ? "selected" : "" ?>><?= __('Deactive') ?></option>
                                                </select>
                                            </div>

                                            <div class="mb-20">
                                                <label class="form-label"><?= __('Expire Date') ?></label>
                                                <?php 
                                                    if (Input::post("expire-date") ) {
                                                        $date = new DateTime(Input::post("expire-date"));
                                                    } else if ($User->isAvailable()) {
                                                        $date = new DateTime($User->get("expire_date"));
                                                        $date->setTimezone(new DateTimeZone($AuthUser->get("time_zone")));
                                                    } else {
                                                        $date = new DateTime(date("Y-m-d H:i:s", time() + 30*86400));
                                                        $date->setTimezone(new DateTimeZone($AuthUser->get("time_zone")));
                                                    }

                                                ?>
                                                <input type="text" 
                                                       readonly 
                                                       name="expire-date" 
                                                       maxlength="100" 
                                                       value="<?= $date->format("Y-m-d H:i") ?>" 
                                                       class="input required datepicker"
                                                       data-position="top left"
                                                       <?= $AuthUser->canEdit($User) ? "" : "disabled" ?>>
                                            </div>
                                        </fieldset>
                                    </div>
                                </div>
                            <?php endif ?>


                            <?php if (!$AuthUser->isAdmin()): ?>
                                <div class="col s12 m12 l4 offset-l1 l-last">
                                    <h2 class="title-theme-3"><?= __("Subscription") ?></h2>

                                    <?php if ($AuthUser->get("package_id") == 0): ?>
                                        <p>
                                            <?= 
                                                __("Your account is in trial mode and will be expired on %s at %s", 
                                                   date("d F Y", strtotime($AuthUser->get("expire_date"))),
                                                   date("H:i", strtotime($AuthUser->get("expire_date")))) 
                                            ?>
                                        </p>

                                        <a class="small green oval button" href="<?= APPURL."/renew" ?>"><?= __("Upgrade Account") ?></a>
                                    <?php else: ?>
                                        <p>
                                            <?php $Package = Controller::model("Package", $AuthUser->get("package_id")); ?>
                                            <?= 
                                                __("Your account is subscribed to %s and will be expired on %s at %s", 
                                                   $Package->isAvailable() ? htmlchars($Package->get("title")) : __("Unknown Pack"),
                                                   date("d F Y", strtotime($AuthUser->get("expire_date"))),
                                                   date("H:i", strtotime($AuthUser->get("expire_date")))) 
                                            ?>
                                        </p>

                                        <a class="small green oval button" href="<?= APPURL."/renew" ?>"><?= __("Renew Account") ?></a>
                                    <?php endif ?>
                                </div>
                            <?php endif ?>
                        </div>

                        <div class="clearfix">
                            <div class="col s12 m12 l4">
                                <input type="submit" class="fluid button" value="<?= __('Save') ?>">
                            </div>
                        </div>                    
                    </form>
                </div>
            </div>
        </div>