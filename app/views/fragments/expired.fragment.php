        <div id="expired" class="minipage">
            <div class="inner">
                <span class="sli sli-reload icon"></span>

                <?php if ($AuthUser->get("expire_date") <= $AuthUser->get("date")): ?>
                    <h2 class="page-primary-title"><?= __('Get Started') ?></h2>
                    <p><?= __('Please click "View Plans" button to view pricing packages. After choosing appropriate package you can start to use the app.') ?></p>

                    <a class="small button" href="<?= APPURL."/renew" ?>"><?= __('View Plans') ?></a>
                <?php else: ?>
                    <h2 class="page-primary-title"><?= __('Account Expired') ?></h2>
                    <p><?= __('Your account has been expired! <br> Please renew your account to use the app.') ?></p>

                    <a class="small button" href="<?= APPURL."/renew" ?>"><?= __('Renew Account') ?></a>
                <?php endif ?>
                <a class="small button button--simple" href="<?= APPURL."/logout" ?>">
                    <span class="mdi mdi-logout"></span>
                    <?= __('Logout') ?>    
                </a>
            </div>
        </div>