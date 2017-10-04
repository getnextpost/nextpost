        <div id="integrations">
            <div class="container-1200">
                <div class="row clearfix">
                    <header class="clearfix">
                        <h1 class="title title-theme-1"><?= __('Integrations') ?></h1>

                        <div class="actions clearfix">
                            <div class="left">
                                <a href="<?= APPURL."/settings" ?>" class="small grey oval button"><?= __('Settings') ?></a>
                                <a href="<?= APPURL."/integrations" ?>" class="small oval button"><?= __('Integrations') ?></a>
                            </div>
                        </div>
                    </header>

                    <form action="<?= APPURL."/integrations" ?>" method="POST">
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
                                    <h2 class="title-theme-3"><?= __("Google Analytics") ?></h2>
                                    <fieldset>
                                        <div class="form-tips">
                                            <span class="mdi mdi-help-circle"></span>

                                            <div>
                                                - <?= __("If you don't want to integrate Google Analytics then leave this field empty") ?>
                                            </div>
                                        </div>

                                        <div class="mb-10">
                                            <label class="form-label"><?= __("Google Analytics Property ID") ?></label>
                                            <input type="text" name="google-analytics-property-id" class="input required" value="<?= htmlchars($Integrations->get("data.google.analytics_property_id")) ?>">
                                        </div>
                                    </fieldset>
                                </div>
                                
                                <div class="form-section">
                                    <h2 class="title-theme-3"><?= __("PayPal Integration") ?></h2>
                                    <fieldset>
                                        <div class="form-tips">
                                            <span class="mdi mdi-help-circle"></span>

                                            <div>
                                                - <?= __("Include PayPal Client ID and Secret to accept payments.") ?>
                                            </div>
                                        </div>

                                        <div class="mb-10">
                                            <label class="form-label"><?= __("PayPal Client ID") ?></label>
                                            <input type="text" name="paypal-client-id" class="input required" value="<?= htmlchars($Integrations->get("data.paypal.client_id")) ?>">
                                        </div>

                                        <div class="mb-10">
                                            <label class="form-label"><?= __("PayPal Client Secret") ?></label>
                                            <input type="text" name="paypal-client-secret" class="input required" value="<?= htmlchars($Integrations->get("data.paypal.client_secret")) ?>">
                                        </div>
                                    </fieldset>
                                </div>
                            </div>

                            <div class="col s12 m6 l4 m-last l-last">
                                <div class="form-section none">
                                    <h2 class="title-theme-3"><?= __("Google Drive File Picker") ?></h2>
                                    <fieldset>
                                        <div class="form-tips">
                                            <span class="mdi mdi-help-circle"></span>

                                            <div>
                                                - <?= __("Leave both of these fields empty if you don't want to enable Google Drive file picker.") ?>
                                            </div>
                                        </div>

                                        <div class="mb-10">
                                            <label class="form-label"><?= __("Google API Key") ?></label>
                                            <input type="text" name="google-api-key" class="input required" value="<?= htmlchars($Integrations->get("data.google.api_key")) ?>">
                                        </div>

                                        <div class="mb-10">
                                            <label class="form-label"><?= __("Google Client ID") ?></label>
                                            <input type="text" name="google-client-id" class="input required" value="<?= htmlchars($Integrations->get("data.google.client_id")) ?>">
                                        </div>
                                    </fieldset>
                                </div>

                                <div class="form-section">
                                    <h2 class="title-theme-3"><?= __("Dropbox Chooser") ?></h2>
                                    <fieldset>
                                        <div class="form-tips">
                                            <span class="mdi mdi-help-circle"></span>

                                            <div>
                                                - <?= __("Leave this field empty if you don't want to enable Dropbox chooser.") ?>
                                            </div>
                                        </div>

                                        <div class="mb-10">
                                            <label class="form-label"><?= __("Dropbox API Key") ?></label>
                                            <input type="text" name="dropbox-api-key" class="input required" value="<?= htmlchars($Integrations->get("data.dropbox.api_key")) ?>">
                                        </div>
                                    </fieldset>
                                </div>

                                <div class="form-section">
                                    <h2 class="title-theme-3"><?= __("OneDrive File Picker") ?></h2>
                                    <fieldset>
                                        <div class="form-tips">
                                            <span class="mdi mdi-help-circle"></span>

                                            <div>
                                                - <?= __("Leave this field empty if you don't want to enable OneDrive file picker.") ?>
                                            </div>

                                            <div>
                                                - <?= __("SSL certificate is required for OneDrive interation") ?>
                                            </div>
                                        </div>

                                        <div class="mb-10">
                                            <label class="form-label"><?= __("OneDrive Client ID") ?></label>
                                            <input type="text" name="onedrive-client-id" class="input required" value="<?= htmlchars($Integrations->get("data.onedrive.client_id")) ?>">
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