        <div id="renew">
            <div class="inner">
                <div class="top">
                    <!-- <a href="<?= APPURL ?>">
                        <img src="<?= APPURL."/assets/img/logo-white.png" ?>" alt="NextPost" class="logo">
                    </a> -->
                    <h1 class="title-theme-2"><?= $Lang->headers->renewAccount ?></h1>
                    <p><?= $Lang->paragraphs->renewAccount ?></p>
                </div>

                <div class="packages clearfix">
                    <?php foreach ($Packages->getDataAs("Package") as $p): ?>
                        <?php if ($p->isPayable()): ?>
                            <div class="item">
                                <div>
                                    <h2 class="title"><?= htmlchars($p->get("title")) ?></h2>

                                    <div class="price">
                                        <?= $p->get("price") > 0 ? $p->get("price") : 0 ?>
                                        <span class="currency"><?= $PaymentSettings->get("data.currency") ?></span>
                                    </div>

                                    <div class="features">
                                        <div>
                                            <div class="name"><?= $Lang->labels->packageSize ?>:</div>
                                            <div class="value"><?= $p->get("size") == -1 ? $Lang->labels->unlimited : $p->get("size") ?></div>
                                        </div>

                                        <div>
                                            <div class="name"><?= $Lang->labels->instagramAccounts ?>:</div>
                                            <div class="value"><?= $p->get("settings.max_accounts") == -1 ? $Lang->labels->unlimited : $p->get("settings.max_accounts") ?></div>
                                        </div>
                                    </div>

                                    <div class="select">
                                        <a href="<?= APPURL."/renew/pay/".$p->get("id") ?>" class="small oval button"><?= $Lang->labels->selectPackage ?></a>
                                    </div>
                                </div>
                            </div>
                        <?php endif ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>