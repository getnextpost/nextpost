        <div id="settings">
            <div class="container-1200">
                <div class="row clearfix">
                    <header class="clearfix">
                        <h1 class="title title-theme-1"><?= __('Settings') ?></h1>

                        <div class="actions clearfix">
                            <div class="left">
                                <a href="<?= APPURL."/settings" ?>" class="small oval button"><?= __('Settings') ?></a>
                                <a href="<?= APPURL."/integrations" ?>" class="small grey oval button"><?= __('Integrations') ?></a>
                            </div>
                        </div>
                    </header>

                    <form action="<?= APPURL."/settings" ?>" method="POST">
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
                            <div class="col s12 m6 l4">
                                <div class="form-section">
                                    <h2 class="title-theme-3"><?= __("Site Settings") ?></h2>
                                    <fieldset>
                                        <div class="mb-10">
                                            <label class="form-label"><?= __("Site Name") ?></label>
                                            <input type="text" name="site-name" class="input required" value="<?= htmlchars($Settings->get("data.site_name")) ?>">
                                        </div>

                                        <div class="mb-10">
                                            <label class="form-label"><?= __("Site Description") ?></label>
                                            <div class="form-tips">
                                                <span class="mdi mdi-help-circle"></span>

                                                <div>
                                                    - <?= __("Recommended length of description is 150-160 characters") ?>
                                                </div>
                                            </div>
                                            <textarea name="site-description" rows="3" class="input"><?= htmlchars($Settings->get("data.site_description")) ?></textarea>
                                        </div>

                                        <div class="mb-10">
                                            <label class="form-label"><?= __("Keywords") ?></label>
                                            <input type="text" name="site-keywords" class="input required" value="<?= htmlchars($Settings->get("data.site_keywords")) ?>">
                                        </div>
                                    </fieldset>
                                </div>
                            </div>

                            <div class="col s12 m6 m-last l4">
                                <div class="form-section">
                                    <h2 class="title-theme-3"><?= __("Logotype") ?></h2>
                                    <fieldset>
                                        <div class="mb-10">
                                            <label class="form-label"><?= __("Original Logo") ?></label>

                                            <div class="form-field">
                                                <input type="text" name="original-logo" class="input required rightpad" value="<?= htmlchars($Settings->get("data.original_logo")) ?>">
                                                <a class="filepicker mdi mdi-folder-multiple-image field-icon right-icon"
                                                   href="javascript:void(0)" 
                                                   data-fm-acceptor=":input[name='original-logo']" 
                                                   data-fm-type="input"></a>
                                            </div>
                                        </div>

                                        <div class="mb-10">
                                            <label class="form-label"><?= __("White Logo") ?></label>

                                            <div class="form-field">
                                                <input type="text" name="white-logo" class="input required rightpad" value="<?= htmlchars($Settings->get("data.white_logo")) ?>">
                                                <a class="filepicker mdi mdi-folder-multiple-image field-icon right-icon"
                                                   href="javascript:void(0)" 
                                                   data-fm-acceptor=":input[name='white-logo']" 
                                                   data-fm-type="input"></a>
                                            </div>
                                        </div>

                                        <div class="mb-10">
                                            <label class="form-label"><?= __("Logomark") ?></label>

                                            <div class="form-tips">
                                                <span class="mdi mdi-help-circle"></span>

                                                <div>
                                                    - <?= __("Will be used as minimized menu and favicon.") ?>
                                                </div>

                                                <div>
                                                    - <?= __("128px * 128px PNG image is recomended") ?>
                                                </div>
                                            </div>

                                            <div class="form-field">
                                                <input type="text" name="logomark" class="input required rightpad" value="<?= htmlchars($Settings->get("data.logomark")) ?>">
                                                <a class="filepicker mdi mdi-folder-multiple-image field-icon right-icon"
                                                   href="javascript:void(0)" 
                                                   data-fm-acceptor=":input[name='logomark']" 
                                                   data-fm-type="input"></a>
                                            </div>
                                        </div>
                                    </fieldset>
                                </div>
                            </div>

                            <div class="col s12 m6 l4 l-last">
                                <div class="form-section">
                                    <h2 class="title-theme-3"><?= __("Other Settings") ?></h2>
                                    <fieldset>
                                        <div class="mb-10">
                                            <label class="form-label"><?= __("Default Currency") ?></label>
                                            <select class="input" name="currency">
                                                <?php foreach ($Currencies as $k => $v): ?>
                                                    <option value="<?= $k ?>" <?= $Settings->get("data.currency") == $k ? "selected" : "" ?>><?= $v ?></option>
                                                <?php endforeach ?>
                                            </select>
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

            <div id="filemanager"
                 data-url="<?= APPURL."/file-manager/connector" ?>">
            </div>
            <a href="javascript:void(0)" class="small oval button filemanager-close"><?= __('Close') ?></a>
        </div>