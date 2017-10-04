        <nav>
            <div class="logo-wrapper">
                <a href="<?= APPURL."/post" ?>">
                    <img class="logo" 
                         src="<?= site_settings("original_logo") ? site_settings("original_logo") : APPURL."/assets/img/logo.png" ?>" 
                         alt="<?= site_settings("site_name") ?>">

                    <img class="logomark" 
                         src="<?= site_settings("logomark") ? site_settings("logomark") : APPURL."/assets/img/logomark.png" ?>" 
                         alt="<?= site_settings("site_name") ?>">
                </a>
            </div>

            <div class="menu">
                <ul>
                    <li class="<?= $Nav->activeMenu == "accounts" ? "active" : "" ?>">
                        <a href="<?= APPURL."/accounts" ?>">
                            <span class="mdi mdi-instagram icon"></span>
                            <span class="label"><?= __('Accounts') ?></span>
                        </a>
                    </li>

                    <li class="<?= $Nav->activeMenu == "post" ? "active" : "" ?>">
                        <a href="<?= APPURL."/post" ?>">
                            <span class="mdi mdi-plus-circle-outline icon"></span>
                            <span class="label"><?= __('Add Post') ?></span>
                        </a>
                    </li>

                    <li class="<?= $Nav->activeMenu == "saved-posts" ? "active" : "" ?>">
                        <a href="<?= APPURL."/saved-posts" ?>">
                            <span class="mdi mdi-content-save icon"></span>
                            <span class="label"><?= __('Saved Posts') ?></span>
                        </a>
                    </li>

                    <li class="<?= $Nav->activeMenu == "scheduled-posts" ? "active" : "" ?>">
                        <a href="<?= APPURL."/scheduled-posts" ?>">
                            <span class="mdi mdi-calendar-clock icon"></span>
                            <span class="label"><?= __('Scheduled Posts') ?></span>
                        </a>
                    </li>

                    <li class="<?= $Nav->activeMenu == "statistics" ? "active" : "" ?>">
                        <a href="<?= APPURL."/statistics" ?>">
                            <span class="mdi mdi-chart-arc icon"></span>
                            <span class="label"><?= __('Statistics') ?></span>
                        </a>
                    </li>

                    <?php if ($AuthUser->isAdmin()): ?>
                        <li class="separator"></li>

                        <li class="<?= $Nav->activeMenu == "users" ? "active" : "" ?>">
                            <a href="<?= APPURL."/users" ?>">
                                <span class="mdi mdi-account-multiple icon"></span>
                                <span class="label"><?= __('Users') ?></span>
                            </a>
                        </li>

                        <li class="<?= $Nav->activeMenu == "packages" ? "active" : "" ?>">
                            <a href="<?= APPURL."/packages" ?>">
                                <span class="mdi mdi-package-variant icon"></span>
                                <span class="label"><?= __('Packages') ?></span>
                            </a>
                        </li>

                        <li class="<?= $Nav->activeMenu == "settings" ? "active" : "" ?>">
                            <a href="<?= APPURL."/settings" ?>">
                                <span class="mdi mdi-settings icon"></span>
                                <span class="label"><?= __('Settings') ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
            
            <div class="footer">
                <div class="copyright">
                    &copy; <?= date("Y")." - ".site_settings("site_name") ?>
                </div>
            </div>
        </nav>