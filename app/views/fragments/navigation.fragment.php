        <nav>
            <div class="logo-wrapper">
                <a href="<?= APPURL ?>">
                    <img src="<?= APPURL."/assets/img/logo.png" ?>" alt="<?= "NextPost" ?>">
                </a>
            </div>

            <div class="menu">
                <ul>
                    <li class="<?= $Nav->activeMenu == "accounts" ? "active" : "" ?>">
                        <a href="<?= APPURL."/accounts" ?>">
                            <span class="mdi mdi-instagram icon"></span>
                            <span class="label"><?= $Lang->navigation->savedAccounts ?></span>
                        </a>
                    </li>

                    <li class="<?= $Nav->activeMenu == "post" ? "active" : "" ?>">
                        <a href="<?= APPURL."/post" ?>">
                            <span class="mdi mdi-plus-circle-outline icon"></span>
                            <span class="label"><?= $Lang->navigation->addPost ?></span>
                        </a>
                    </li>

                    <li class="<?= $Nav->activeMenu == "saved-posts" ? "active" : "" ?>">
                        <a href="<?= APPURL."/saved-posts" ?>">
                            <span class="mdi mdi-content-save icon"></span>
                            <span class="label"><?= $Lang->navigation->savedPosts ?></span>
                        </a>
                    </li>

                    <li class="<?= $Nav->activeMenu == "scheduled-posts" ? "active" : "" ?>">
                        <a href="<?= APPURL."/scheduled-posts" ?>">
                            <span class="mdi mdi-table-edit icon"></span>
                            <span class="label"><?= $Lang->navigation->scheduledPosts ?></span>
                        </a>
                    </li>

                    <li class="<?= $Nav->activeMenu == "statistics" ? "active" : "" ?>">
                        <a href="<?= APPURL."/statistics" ?>">
                            <span class="mdi mdi-chart-pie icon"></span>
                            <span class="label"><?= $Lang->navigation->statistics ?></span>
                        </a>
                    </li>

                    <?php if ($AuthUser->isAdmin()): ?>
                        <li class="separator"></li>

                        <li class="<?= $Nav->activeMenu == "users" ? "active" : "" ?>">
                            <a href="<?= APPURL."/users" ?>">
                                <span class="mdi mdi-account-multiple icon"></span>
                                <span class="label"><?= $Lang->navigation->teamMembers ?></span>
                            </a>
                        </li>

                        <li class="<?= $Nav->activeMenu == "settings" ? "active" : "" ?>">
                            <a href="<?= APPURL."/payment-settings" ?>">
                                <span class="mdi mdi-settings icon"></span>
                                <span class="label"><?= $Lang->navigation->settings ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
            
            <div class="footer">
                <div><a href="http://www.thepostcode/buy/nextpost">Buy Now</a></div>
                <div><a href="http://www.thepostcode.co/contact">Contact</a></div>

                <div class="copyright">
                    <img src="<?= APPURL."/assets/img/copyright-icon.png" ?>" alt="NextPost">
                    &copy; <?= date("Y") ?>
                </div>
            </div>
        </nav>