        <div id="package">
            <div class="container-1200">
                <div class="row clearfix">
                    <header class="clearfix">
                        <h1 class="title title-theme-1">
                            <?= __($Package->isAvailable() ? 'Edit Package' : 'New Package') ?>
                        </h1>

                        <div class="actions clearfix">
                            <div class="right">
                                <a href="<?= APPURL."/packages" ?>" class="small oval grey button">
                                    <?= __('View All Packages') ?>
                                </a>
                            </div>
                        </div>
                    </header>

                    <form action="<?= APPURL."/packages/".($Package->isAvailable() ? $Package->get("id") : "new") ?>" method="POST" class="package-form">
                        <input type="hidden" name="action" value="save">

                        <?php if (!empty($FormSuccess)): ?>
                            <div class="form-result text-l mb-20">
                                <div class="success">
                                    <span class="mdi mdi-check-circle"></span>
                                    <?= __('Changes Saved!') ?>
                                </div>
                            </div>
                        <?php endif; ?>


                        <div class="clearfix">
                            <div class="col s12 m12 l4">
                                <div class="form-section">
                                    <fieldset>
                                        <div class="mb-20">
                                            <label class="form-label"><?= __('Package Name') ?></label>
                                            <input type="text" name="title" class="input required" value="<?= htmlchars($Package->get("title")) ?>" maxlength="50">
                                        </div>

                                        <div class="clearfix">
                                            <div class="col s6 m6 l6 mb-20">
                                                <label class="form-label"><?= __('Monthly Price') . " (" . $Settings->get("data.currency") . ")" ?></label>
                                                <input class="input required inputmask" type="text" name="monthly-price" value="<?= $Package->get("monthly_price") ?>" data-inputmask="'mask':'9{1,8}[.][9{0,2}]'">
                                            </div>

                                            <div class="col s6 s-last m6 m-last l6 l-last mb-20">
                                                <label class="form-label"><?= __('Annual Price') . " (" . $Settings->get("data.currency") . ")" ?></label>
                                                <input class="input required inputmask" type="text" name="annual-price" value="<?= $Package->get("annual_price") ?>" data-inputmask="'mask':'9{1,8}[.][9{0,2}]'">
                                            </div>
                                        </div>

                                        <div class="mb-20">
                                            <div class="clearfix">
                                                <div class="form-label">
                                                    <span class="pull-left mr-20">
                                                        <?= __('Max. Number of Accounts') ?>    
                                                    </span>

                                                    <label class="pull-left">
                                                        <input class="checkbox unlimiter" type="checkbox" data-input="accounts" name="accounts-unlimited" value="1" <?= $Package->get("settings.max_accounts") == "-1" ? "checked" : "" ?>>
                                                        <div>
                                                            <span class="icon unchecked mdi mdi-checkbox-blank-outline"></span>
                                                            <span class="icon checked mdi mdi-checkbox-marked"></span>
                                                            <?= __('Unlimited') ?>
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                            <input class="input required inputmask" type="text" name="accounts" value="<?= $Package->get("settings.max_accounts") == "-1" ? "" : $Package->get("settings.max_accounts") ?>" data-inputmask="'mask':'9{1,6}'" <?= $Package->get("settings.max_accounts") == "-1" ? "disabled" : "" ?>>
                                        </div>

                                        <label class="form-label"><?= __("File Pickers") ?></label>
                                        <div class="clearfix mb-15">
                                            <div class="col s12 m6 l6 mb-5">
                                                <label>
                                                    <input class="checkbox" type="checkbox" name="dropbox" value="1" <?= $Package->get("settings.file_pickers.dropbox") ? "checked" : "" ?>>
                                                    <div>
                                                        <span class="icon unchecked mdi mdi-close"></span>
                                                        <span class="icon checked mdi mdi-check"></span>
                                                        <?= __('Dropbox') ?>
                                                    </div>
                                                </label>
                                            </div>

                                            <div class="col s12 m6 m-last l6 l-last mb-5">
                                                <label class="pull-left">
                                                    <input class="checkbox" type="checkbox" name="onedrive" value="1" <?= $Package->get("settings.file_pickers.onedrive") ? "checked" : "" ?>>
                                                    <div>
                                                        <span class="icon unchecked mdi mdi-close"></span>
                                                        <span class="icon checked mdi mdi-check"></span>
                                                        <?= __('OneDrive') ?>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>

                                        <label class="form-label"><?= __("Post Types") ?></label>
                                        <div class="clearfix">
                                            <div class="col s12 m6 l6 mb-5">
                                                <label>
                                                    <input class="checkbox" type="checkbox" name="timeline-photo" value="1" <?= $Package->get("settings.post_types.timeline_photo") ? "checked" : "" ?>>
                                                    <div>
                                                        <span class="icon unchecked mdi mdi-close"></span>
                                                        <span class="icon checked mdi mdi-check"></span>
                                                        <?= __('Photo Post') ?>
                                                    </div>
                                                </label>
                                            </div>
                                            
                                            <div class="col s12 m6 m-last l6 l-last mb-5">
                                                <label>
                                                    <input class="checkbox" type="checkbox" name="story-photo" value="1" <?= $Package->get("settings.post_types.story_photo") ? "checked" : "" ?>>
                                                    <div>
                                                        <span class="icon unchecked mdi mdi-close"></span>
                                                        <span class="icon checked mdi mdi-check"></span>
                                                        <?= __('Story Photo') ?>
                                                    </div>
                                                </label>
                                            </div>

                                            <div class="col s12 m6 l6 mb-5">
                                                <label>
                                                    <input class="checkbox" type="checkbox" name="timeline-video" value="1" <?= $Package->get("settings.post_types.timeline_video") ? "checked" : "" ?>>
                                                    <div>
                                                        <span class="icon unchecked mdi mdi-close"></span>
                                                        <span class="icon checked mdi mdi-check"></span>
                                                        <?= __('Video Post') ?>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    </fieldset>

                                </div>
                            </div>
                        </div>

                        <div class="clearfix">
                            <div class="col s12 m6 l4">
                                <input type="submit" class="fluid button" value="<?= __('Save') ?>">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>