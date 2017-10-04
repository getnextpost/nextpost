        <div id="user">
            <div class="container-1200">
                <div class="row clearfix">
                    <header class="clearfix">
                        <h1 class="title title-theme-1">
                            <?= $User->isAvailable() ? $Lang->headers->editUser : $Lang->headers->newUser; ?>
                        </h1>
                    </header>

                    <form action="<?= APPURL."/users/".($User->isAvailable() ? $User->get("id") : "new") ?>" method="POST" class="package-form" autocomplete="off">
                        <input type="hidden" name="action" value="save">

                        <?php if (!empty($FormResult)): ?>
                            <div class="form-result">
                                <?php foreach ($FormResult as $r): ?>
                                    <div class="<?= $r[0] ?>">
                                        <span class="mdi <?= $r[0] == "success" ? "mdi-check-circle" : "mdi-close" ?>"></span>
                                        <?= $r[1] ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <div class="clearfix">
                            <?php if (in_array($AuthUser->get("account_type"), array("admin", "developer"))): ?>
                                <div class="col s12 m6 l6 mb-10">
                                    <label class="form-label"><?= $Lang->labels->accountType ?></label>
                                    <select name="account-type" class="input required" <?= $User->get("id") == $AuthUser->get("id") ? "disabled" : "" ?>>
                                        <?php $t = Input::post("account-type") ? Input::post("account-type") : $User->get("account_type"); ?>
                                        <option value="member" <?= $t == "member" ? "selected" : "" ?>>Member</option>
                                        <option value="admin" <?= $t == "admin" ? "selected" : "" ?>>Admin</option>
                                        <?php if ($AuthUser->get("account_type") == "developer"): ?>
                                            <option value="developer" <?= $t == "developer" ? "selected" : "" ?>>Developer</option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            <?php endif; ?>

                            <div class="col s12 m6 m-last l6 l-last mb-10">
                                <label class="form-label"><?= $Lang->labels->email ?></label>
                                <input type="text" name="email" maxlength="255" value="<?= htmlchars(Input::post("email") ? Input::post("email") : $User->get("email")) ?>" class="input required">
                            </div>
                        </div>

                        <div class="clearfix">
                            <div class="col s12 m6 l6 mb-10">
                                <label class="form-label"><?= $Lang->labels->firstname ?></label>
                                <input type="text" name="firstname" maxlength="100" value="<?= htmlchars(Input::post("firstname") ? Input::post("firstname") : $User->get("firstname")) ?>" class="input required">
                            </div>

                            <div class="col s12 m6 m-last l6 l-last mb-10">
                                <label class="form-label"><?= $Lang->labels->lastname ?></label>
                                <input type="text" name="lastname" maxlength="100" value="<?= htmlchars(Input::post("lastname") ? Input::post("lastname") : $User->get("lastname")) ?>" class="input required">
                            </div>
                        </div>

                        
                        <div class="clearfix">
                            <div class="col s12 m6 l6 mb-10">
                                <label class="form-label"><?= $Lang->labels->password ?></label>
                                <input type="password" name="password" maxlength="100" value="" class="input">
                            </div>

                            <div class="col s12 m6 m-last l6 l-last mb-10">
                                <label class="form-label"><?= $Lang->labels->passwordRepeat ?></label>
                                <input type="password" name="password-repeat" maxlength="100" value="" class="input">
                            </div>
                        </div>

                        <div class="clearfix">
                            <div class="col s12 m6 l6 mb-10">
                                <label class="form-label"><?= $Lang->labels->package ?></label>
                                <select name="package" class="input required" <?= $AuthUser->canEdit($User) && $AuthUser->isAdmin() ? "" : "disabled" ?>>
                                    <?php $pid = Input::post("package") ? Input::post("package") : $User->get("package_id");?>
                                    <?php foreach ($Packages->getDataAs("Package") as $p): ?>
                                        <option value="<?= $p->get("id") ?>" <?= $p->get("id") == $pid ? "selected" : "" ?>><?= htmlchars($p->get("title")) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col s12 m6 m-last l6 l-last mb-10">
                                <label class="form-label"><?= $Lang->labels->timezone ?></label>
                                <select name="timezone" id="" class="input required">
                                    <?php $t = Input::post("timezone") ? Input::post("timezone") : $User->get("time_zone"); ?>
                                    <?php foreach ($TimeZones as $k => $v): ?>
                                        <option value="<?= $k ?>" <?= $k == $t ? "selected" : "" ?>><?= $v ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="clearfix">
                            <div class="col s12 m6 l6 mb-10">
                                <label class="form-label"><?= $Lang->labels->status ?></label>
                                <select name="status" class="input required">
                                    <?php $s = !is_null(Input::post("status")) ? Input::post("status") : ($User->isAvailable() ? $User->get("is_active") : 1); ?>
                                    <option value="1" <?= $s == 1 ? "selected" : "" ?>><?= $Lang->labels->active ?></option>
                                    <option value="0" <?= $s != 1 ? "selected" : "" ?>><?= $Lang->labels->deactive ?></option>
                                </select>
                            </div>

                            <div class="col s12 m6 m-last l6 l-last mb-10">
                                <label class="form-label"><?= $Lang->labels->expireDate ?></label>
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
                                       data-position="top left">
                            </div>
                        </div>    

                        <div class="clearfix">
                            <div class="col s12 m6 m-last l6 l-last mb-10">
                                <input type="submit" class="fluid button" value="<?= $Lang->labels->save ?>">
                            </div>
                        </div>                    
                    </form>
                </div>
            </div>
        </div>