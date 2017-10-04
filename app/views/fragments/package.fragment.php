        <div id="package">
            <div class="container-1200">
                <div class="row clearfix">
                    <header class="clearfix">
                        <h1 class="title title-theme-1">
                            <?= $Package->isAvailable() ? $Lang->headers->editPackage : $Lang->headers->newPackage; ?>
                        </h1>

                        <div class="actions clearfix">
                            <div class="left">
                                <a href="<?= APPURL."/payment-settings" ?>" class="small oval grey button"><?= $Lang->labels->paymentSettings ?></a>
                                <a href="<?= APPURL."/apis" ?>" class="small oval grey button"><?= $Lang->labels->apis ?></a>
                                <a href="<?= APPURL."/packages" ?>" class="small oval grey button"><?= $Lang->labels->packages ?></a>
                            </div>
                        </div>
                    </header>

                    <form action="<?= APPURL."/packages/".($Package->isAvailable() ? $Package->get("id") : "new") ?>" method="POST" class="package-form">
                        <input type="hidden" name="action" value="save">

                        <?php if (!empty($FormSuccess)): ?>
                            <div class="form-result">
                                <div class="success">
                                    <span class="mdi mdi-check-circle"></span>
                                    <?= $Lang->paragraphs->changesSaved ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="mb-10">
                            <label class="form-label"><?= $Lang->labels->packageName ?></label>
                            <input type="text" name="title" class="input required" value="<?= htmlchars($Package->get("title")) ?>" maxlength="50">
                        </div>

                        <div class="mb-10">
                            <label class="form-label"><?= $Lang->labels->price." (".$PaymentSettings->get("data.currency").")" ?></label>
                            <input type="text" name="price" value="<?= $Package->get("price") ?>" placeholder="0.00" class="input required inputmask" data-inputmask="'mask':'9{1,8}[.][9{0,2}]'">
                        </div>

                        <div class="mb-10">
                            <div class="clearfix">
                                <label class="form-label pull-left">
                                    <?= $Lang->labels->packageSize ?>    
                                </label>
                                
                                <label class="pull-right">
                                    <input type="checkbox" class="checkbox unlimiter" data-input="size" name="size-unlimited" value="1" <?= $Package->get("size") == "-1" ? "checked" : "" ?>>
                                    <div>
                                        <span class="icon unchecked mdi mdi-checkbox-blank-outline"></span>
                                        <span class="icon checked mdi mdi-checkbox-marked"></span>
                                        <?= $Lang->labels->unlimited ?>
                                    </div>
                                </label>
                            </div>
                            <input type="text" name="size" value="<?= $Package->get("size") == "-1" ? "" : $Package->get("size") ?>" placeholder="30" class="input required inputmask" data-inputmask="'mask':'9{1,4}'" <?= $Package->get("size") == "-1" ? "disabled" : "" ?>>
                        </div>

                        <div class="mb-10">
                            <div class="clearfix">
                                <label class="form-label pull-left">
                                    <?= $Lang->labels->maxAccountsNumber ?>    
                                </label>
                                
                                <label class="pull-right">
                                    <input type="checkbox" class="checkbox unlimiter" data-input="accounts" name="accounts-unlimited" value="1" <?= $Package->get("settings.max_accounts") == "-1" ? "checked" : "" ?>>
                                    <div>
                                        <span class="icon unchecked mdi mdi-checkbox-blank-outline"></span>
                                        <span class="icon checked mdi mdi-checkbox-marked"></span>
                                        <?= $Lang->labels->unlimited ?>
                                    </div>
                                </label>
                            </div>
                            <input type="text" name="accounts" value="<?= $Package->get("settings.max_accounts") == "-1" ? "" : $Package->get("settings.max_accounts") ?>" placeholder="10" class="input required inputmask"  data-inputmask="'mask':'9{1,6}'" <?= $Package->get("settings.max_accounts") == "-1" ? "disabled" : "" ?>>
                        </div>

                        <div class="clearfix">
                            <input type="submit" class="fluid button" value="<?= $Lang->labels->save ?>">
                        </div>
                    </form>
                </div>
            </div>
        </div>