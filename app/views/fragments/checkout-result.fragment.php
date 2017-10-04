        <div id="checkout-result" class="mini-page">
            <?php if (empty($Success)): ?>
                <div class="inner">
                    <span class="mdi mdi-thumb-down icon color-red"></span>
                    <h1 class="title-theme-2"><?= __('Error!') ?></h1>
                    <p><?= __('Oops! An error occured during the payment process! Please try again later!') ?></p>

                    <a href="<?= APPURL."/renew" ?>" class="small oval button"><?= __('Try Again') ?></a>
                </div>
            <?php else: ?>
                <div class="inner">
                    <span class="mdi mdi-thumb-up icon color-green"></span>
                    <h1 class="title-theme-2"><?= __('Success!') ?></h1>
                    <p>
                        <?= 
                            __('Payment accepted successfully! Your account will be active until %s', 
                               date("d F Y", strtotime($AuthUser->get("expire_date")))) 
                        ?>           
                   </p>

                    <a href="<?= APPURL."/users/".$AuthUser->get("id") ?>" class="small oval button"><?= __('Go to Account') ?></a>
                </div>
            <?php endif ?>
        </div>