            <form class="js-ajax-form" 
                  action="<?= APPURL . "/settings/" . $page ?>"
                  method="POST">
                <input type="hidden" name="action" value="save">

                <div class="section-header clearfix">
                    <h2 class="section-title"><?= __("Stripe Integration") ?></h2>
                    <div class="section-actions clearfix hide-on-large-only">
                        <a class="mdi mdi-menu-down icon js-settings-menu" href="javascript:void(0)"></a>
                    </div>
                </div>

                <div class="section-content">
                    <div class="clearfix">
                        <div class="col s12 m6 l5">
                            <div class="form-result"></div>

                            <div class="mb-20">
                                <label class="form-label"><?= __("Environment") ?></label>
                                <select name="environment" class="input">
                                    <option value="sandbox"><?= __("Sandbox (Test mode)") ?></option>
                                    <option value="live" <?= $Integrations->get("data.stripe.environment") == "live" ? "selected" : "" ?>><?= __("Live") ?></option>
                                </select>
                            </div>

                            <div class="mb-20">
                                <label class="form-label">
                                    <?= __("Publishable Key") ?>
                                    <span class="compulsory-field-indicator">*</span>
                                </label>

                                <input class="input"
                                       name="publishable-key" 
                                       type="text"
                                       value="<?= htmlchars($Integrations->get("data.stripe.publishable_key")) ?>" 
                                       maxlength="100">
                            </div>

                            <div class="mb-40">
                                <label class="form-label">
                                    <?= __("Secret Key") ?>
                                    <span class="compulsory-field-indicator">*</span>
                                </label>

                                <input class="input"
                                       name="secret-key" 
                                       type="text"
                                       value="<?= htmlchars($Integrations->get("data.stripe.secret_key")) ?>" 
                                       maxlength="100">
                            </div>

                            <input class="fluid button" type="submit" value="<?= __("Save") ?>">
                        </div>
                    </div>
                </div>
            </form>