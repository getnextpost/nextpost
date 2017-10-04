        <div id="renew">
            <?php if ($SelectedPackage->isAvailable()): ?>
                <div class="subscriptions">
                    <div class="inner">
                        <div class="header">
                            <a href="<?= APPURL ?>">
                                <img class="logo"
                                     src="<?= site_settings("white_logo") ? site_settings("white_logo") 
                                                                          : APPURL."/assets/img/logo-white.png" ?>" 
                                     alt="<?= site_settings("site_name") ?>">
                            </a>

                            <h1 class="title-theme-2"><?= htmlchars($SelectedPackage->get("title")) ?></h1>
                            <p>
                                <?php 
                                    if ($SelectedPackage->get("id") == $ActivePackage->get("id")) {
                                        echo __('You\'ve already subscribed to %s. <br> Please select subscription length to renew your account!', htmlchars($SelectedPackage->get("title")));
                                    } else {
                                        echo __('Great! You\'ve selected %s. <br> Now please select subscription length before going to payment page!', htmlchars($SelectedPackage->get("title")));
                                    }
                                ?>
                            </p>
                        </div>

                        <table>
                            <thead>
                                <tr>
                                    <th>&nbsp;</th>
                                    <th><?= __("Price") ?></th>
                                    <th><?= __("Duration") ?></th>
                                    <th>&nbsp;</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td>
                                        <?= __("%s Monthly", htmlchars($SelectedPackage->get("title"))) ?>
                                    </td>

                                    <td>
                                        <?= $SelectedPackage->get("monthly_price")." ".$Settings->get("data.currency"); ?>
                                    </td>

                                    <td>
                                        1 Month
                                    </td>

                                    <td>
                                        <a href="<?= APPURL."/renew/pay/".$SelectedPackage->get("id")."?l=m" ?>" class="small oval green button">
                                            <?= __("Purchase") ?>
                                        </a>
                                    </td> 
                                </tr>

                                <tr>
                                    <td>
                                        <?= __("%s Annual", htmlchars($SelectedPackage->get("title"))) ?>
                                    </td>

                                    <td>
                                        <?= $SelectedPackage->get("annual_price")." ".$Settings->get("data.currency"); ?>
                                    </td>

                                    <td>
                                        1 Year
                                    </td>

                                    <td>
                                        <a href="<?= APPURL."/renew/pay/".$SelectedPackage->get("id")."?l=y" ?>" class="small oval green button">
                                            <?= __("Purchase") ?>
                                        </a>
                                    </td> 
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <div class="packages">
                    <div class="inner">
                        <div class="header">
                            <a href="<?= APPURL ?>">
                                <img class="logo"
                                     src="<?= site_settings("white_logo") ? site_settings("white_logo") 
                                                                          : APPURL."/assets/img/logo-white.png" ?>" 
                                     alt="<?= site_settings("site_name") ?>">
                            </a>

                            <h1 class="title-theme-2"><?= __('Renew Account') ?></h1>
                            <p><?= __('Please select one of the packages listed below to subscribe!') ?></p>
                        </div>

                        <div class="package-list clearfix">
                            <?php foreach ($Packages->getDataAs("Package") as $p): ?>
                                <div class="package">
                                    <div class="head">
                                        <div class="price">
                                            <span class="number"><?= number_format($p->get("monthly_price"), 0, ".", "") ?></span>
                                            <span class="currency">
                                                <?= htmlchars($Settings->get("data.currency")) ?>
                                            </span>
                                            <span class="per"><?= __("per month") ?></span>        
                                        </div>

                                        <div class="title"><?= htmlchars($p->get("title")) ?></div>
                                    </div>

                                    <div class="feature-list">
                                        <div class="feature">
                                            <div class="text-c">
                                                <span class="label"><?= __("Annual Price") ?>:</span>
                                                <?= $p->get("annual_price")." ".htmlchars($Settings->get("data.currency")) ?>

                                                <div class="annual-save">
                                                    <?php 
                                                        $total = 12 * $p->get("monthly_price");
                                                        $dif = $total - $p->get("annual_price"); 
                                                        $save = $dif * 100 / $total;

                                                        if ($save > 0) {
                                                            echo __("You save %s", $dif ." ".htmlchars($Settings->get("data.currency")));
                                                        }
                                                    ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="feature">
                                            <div>
                                                <?= __("Up to %s accounts", (int)$p->get("settings.max_accounts")) ?>
                                            </div>
                                        </div>

                                        <div class="feature">
                                            <div>
                                                <span class="icon mdi <?= $p->get("settings.post_types.timeline_photo") ? "mdi-check-circle color-green" : "mdi-close color-red" ?>"></span>
                                                <?= __("Photo Post") ?>
                                            </div>
                                        </div>

                                        <div class="feature">
                                            <div>
                                                <span class="icon mdi <?= $p->get("settings.post_types.timeline_video") ? "mdi-check-circle color-green" : "mdi-close color-red" ?>"></span>
                                                <?= __("Video Post") ?>
                                            </div>
                                        </div>

                                        <div class="feature">
                                            <div>
                                                <span class="icon mdi <?= $p->get("settings.post_types.story_photo") ? "mdi-check-circle color-green" : "mdi-close color-red" ?>"></span>
                                                <?= __("Story Photo Post") ?>
                                            </div>
                                        </div>

                                        <div class="feature">
                                            <div>
                                                <span class="icon mdi <?= $p->get("settings.file_pickers.dropbox") ? "mdi-check-circle color-green" : "mdi-close color-red" ?>"></span>
                                                <?= __("Dropbox Chooser") ?>
                                            </div>
                                        </div>

                                        <div class="feature">
                                            <div>
                                                <span class="icon mdi <?= $p->get("settings.file_pickers.onedrive") ? "mdi-check-circle color-green" : "mdi-close color-red" ?>"></span>
                                                <?= __("OneDrive File Picker") ?>
                                            </div>
                                        </div>

                                        <div class="feature">
                                            <a href="<?= APPURL."/renew?package=".$p->get("id") ?>" class="small oval fluid button"><?= __("Select") ?></a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif ?>
        </div>