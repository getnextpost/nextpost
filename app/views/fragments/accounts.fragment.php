        <div id="accounts">
            <div class="container-1200">
                <div class="row clearfix">
                    <header class="clearfix">
                        <h1 class="title title-theme-1"><?= $Lang->headers->savedAccounts; ?></h1>
                    </header>

                    <div class="list-theme-1 clearfix">
                        <?php if ($Package->get("settings.max_accounts") == -1 || $Package->get("settings.max_accounts") > $Accounts->getTotalCount()): ?>
                            <div class="item btn">
                                <div>
                                    <span class="icon mdi mdi-plus-circle"></span>
                                    <?= $Lang->labels->newAccount ?>

                                    <a href="javascript:void(0)" class="full-link add-new open-modal" data-modal=".new-account-modal"></a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if ($Accounts->getTotalCount() > 0): ?>
                            <?php foreach($Accounts->getDataAs("Account") as $a): ?>
                                <div class="item load-more-content" data-load-more-id="1">
                                    <div>
                                        <div class="circle"><?= mb_substr($a->get("username"), 0, 1) ?></div>

                                        <div class="title"><?= htmlchars($a->get("username")) ?></div>
                                        <div class="sub"><?= htmlchars($a->get("instagram_id")) ?></div>

                                        <div class="options context-menu-wrapper">
                                            <span class="mdi mdi-dots-vertical"></span>

                                            <div class="context-menu">
                                                <ul>
                                                    <li>
                                                        <a href="javascript:void(0)" 
                                                           class="delete-account" 
                                                           data-id="<?= $a->get("id") ?>" 
                                                           data-url="<?= APPURL."/accounts" ?>">
                                                            <?= $Lang->labels->deleteAccount ?>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <?php if($Accounts->getPage() < $Accounts->getPageCount()): ?>
                            <div class="item btn load-more" data-load-more-id="1" data-where="before">
                                <?php 
                                    $url = parse_url($_SERVER["REQUEST_URI"]);
                                    $path = $url["path"];
                                    if(isset($url["query"])){
                                        $qs = parse_str($url["query"],$qsarray);
                                        unset($qsarray["page"]);

                                        $url = $path."?".(count($qsarray) > 0 ? http_build_query($qsarray)."&" : "")."page=";
                                    }else{
                                        $url = $path."?page=";
                                    }
                                ?>
                                <div>
                                    <span class="icon mdi mdi-reload"></span>
                                    <?= $Lang->labels->loadMore ?>

                                    <a href="<?= $url.($Accounts->getPage()+1) ?>" class="full-link load-more"></a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>


                    <?php if ($Package->get("settings.max_accounts") || $Package->get("settings.max_accounts") > $Accounts->getTotalCount()): ?>
                        <div class="modal new-account-modal none">
                            <a href="javascript:void(0)" class="mdi mdi-close close-modal"></a>

                            <div class="wrapper">
                                <form action="<?= APPURL."/accounts" ?>" class="new-account-form" autocomplete="off">
                                    <div class="title"><?= $Lang->labels->newAccount ?></div>
                                    <div class="sub">
                                        <?= 
                                            $Lang->paragraphs->addNewInstagramAccount." ".
                                            $Lang->paragraphs->allFieldsAreRequired 
                                        ?>    
                                    </div>

                                    <div class="form-result mb-10"></div>

                                    <div class="mb-10">
                                        <input type="text" name="username" class="input required" value="" placeholder="<?= $Lang->labels->username ?>">
                                    </div>

                                    <div class="mb-10">
                                        <input type="password" name="password" class="input required" value="" placeholder="<?= $Lang->labels->password ?>">
                                    </div>

                                    <div>
                                        <input type="submit" class="fluid button" value="<?= $Lang->labels->addAccount ?>">
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>