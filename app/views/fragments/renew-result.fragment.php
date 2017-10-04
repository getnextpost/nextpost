        <div id="expired">
            <div class="inner">
                <?php if ($Route["params"]["result"] == "success"): ?>
                    <span class="mdi mdi-check-circle color-green icon"></span>
                    <h1 class="title-theme-2"><?= __('Success!') ?></h1>
                    <p><?= __('Your account has been reactivated success!') ?></p>

                    <a href="/post" class="small oval button"><?= __('Add Post') ?></a>
                <?php else: ?>
                    <span class="mdi mdi-close-circle-outline color-red icon"></span>
                    <h1 class="title-theme-2"><?= __('Error!') ?></h1>
                    <p><?= __('We couldn\'t accept your payment. Please try again later!') ?></p>
                    <a href="/renew" class="small oval button"><?= __('Try Again') ?></a>
                <?php endif ?>
            </div>
        </div>