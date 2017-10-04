        <div id="expired">
            <div class="inner">
                <?php if ($Route["params"]["result"] == "success"): ?>
                    <span class="mdi mdi-check-circle color-green icon"></span>
                    <h1 class="title-theme-2"><?= $Lang->headers->accountRenewed ?></h1>
                    <p><?= $Lang->paragraphs->accountRenewed ?></p>

                    <a href="/post" class="small oval button"><?= $Lang->labels->addPost ?></a>
                <?php else: ?>
                    <span class="mdi mdi-close-circle-outline color-red icon"></span>
                    <h1 class="title-theme-2"><?= $Lang->headers->renewFailed ?></h1>
                    <p><?= $Lang->paragraphs->renewFailed ?></p>
                    <a href="/renew" class="small oval button"><?= $Lang->labels->tryAgain ?></a>
                <?php endif ?>
            </div>
        </div>