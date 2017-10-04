        <div id="scheduled-posts">
            <div class="container-1200">
                <div class="row clearfix">
                    <div class="col s12 m6 l4">
                        <header class="clearfix">
                            <h1 class="title title-theme-1">
                                <?= $Lang->labels->inProgress; ?>
                                <span class="faded-text">(<?= $PostsInProgress->getTotalCount(); ?>)</span>    
                            </h1>
                        </header>
                        
                        <?php if ($PostsInProgress->getTotalCount() > 0): ?>
                            <div class="list-theme-1 onecol clearfix load-more-content" data-load-more-id="1">
                                <?php foreach($PostsInProgress->getDataAs("Post") as $p): ?>
                                    <div class="item">
                                        <div>
                                            <div class="circle"><?= mb_substr($p->get("title"), 0, 1) ?></div>

                                            <div class="title"><?= htmlchars($p->get("title")) ?></div>
                                            <div class="sub">
                                                <?php 
                                                    $d = new \Moment\Moment(substr($p->get("schedule_date"), 0, 16).":59", date_default_timezone_get());
                                                    $d->setTimezone($AuthUser->get("time_zone"));
                                                ?>
                                                <div class="time" title="<?= $d->format("Y-m-d H:i") ?>">
                                                    <span class="mdi mdi-clock"></span>
                                                    <?= $d->fromNow()->getRelative(); ?>    
                                                </div>


                                                <?php 
                                                    $acc = explode(",", $p->get("accounts")); 
                                                    $output = array();
                                                    foreach ($acc as $a) {
                                                        foreach ($Accounts->getData() as $_a) {
                                                            if ($_a->id == $a) {
                                                                $output[] = "<a href='http://www.instagram.com/"
                                                                          . htmlchars($_a->username)
                                                                          . "' target='_blank'>@"
                                                                          . htmlchars($_a->username)
                                                                          . "</a>";
                                                            }
                                                        }
                                                    }
                                                ?>
                                                <div class="accounts mt-5">
                                                    <?= implode(", ", $output); ?>
                                                </div>
                                            </div>

                                            <div class="options context-menu-wrapper">
                                                <span class="mdi mdi-dots-vertical"></span>

                                                <div class="context-menu">
                                                    <ul>
                                                        <li>
                                                            <a href="javascript:void(0)" 
                                                               class="delete-post"
                                                               data-id="<?= $p->get("id") ?>" 
                                                               data-url="<?= APPURL."/scheduled-posts" ?>">
                                                                <?= $Lang->labels->detelePostInProgress ?>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>    
                            </div>

                            <?php if($PostsInProgress->getPage() < $PostsInProgress->getPageCount()): ?>
                                <div class="list-theme-1 onecol clearfix">
                                    <div class="item btn load-more" data-load-more-id="1" data-where="append">
                                        <?php 
                                            $url = parse_url($_SERVER["REQUEST_URI"]);
                                            $path = $url["path"];
                                            if(isset($url["query"])){
                                                $qs = parse_str($url["query"],$qsarray);
                                                unset($qsarray["pp"]);

                                                $url = $path."?".(count($qsarray) > 0 ? http_build_query($qsarray)."&" : "")."pp=";
                                            }else{
                                                $url = $path."?pp=";
                                            }
                                        ?>
                                        <div>
                                            <span class="icon mdi mdi-reload"></span>
                                            <?= $Lang->labels->loadMore ?>

                                            <a href="<?= $url.($PostsInProgress->getPage()+1) ?>" class="full-link load-more"></a>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>

                    <div class="col s12 m6 m-last l4">
                        <header class="clearfix">
                            <h1 class="title title-theme-1">
                                <?= $Lang->labels->completed; ?>
                                <span class="faded-text">(<?= $CompletedPosts->getTotalCount(); ?>)</span>    
                            </h1>
                        </header>
                        
                        <?php if ($CompletedPosts->getTotalCount() > 0): ?>
                            <div class="list-theme-1 onecol clearfix load-more-content" data-load-more-id="2">
                                <?php foreach($CompletedPosts->getDataAs("Post") as $p): ?>
                                    <div class="item">
                                        <div>
                                            <div class="circle"><?= mb_substr($p->get("title"), 0, 1) ?></div>

                                            <div class="title"><?= htmlchars($p->get("title")) ?></div>
                                            <div class="sub">
                                                <?php $d = new \Moment\Moment($p->get("publish_date"), date_default_timezone_get()); ?>
                                                <?php if ($p->get("status") == "published"): ?>
                                                    <div class="time color-green">
                                                        <span class="mdi mdi-check-circle"></span>
                                                        <?= $d->format("Y-m-d H:i") ?>
                                                    </div>
                                                <?php elseif ($p->get("status") == "failed"): ?>
                                                    <div class="time color-red">
                                                        <span class="mdi mdi-close-circle"></span>
                                                        <?= $d->format("Y-m-d H:i") ?>
                                                    </div>
                                                <?php elseif ($p->get("status") == "failed_partially"): ?>
                                                    <div class="time color-orange">
                                                        <span class="mdi mdi-check-circle"></span>
                                                        <?= $d->format("Y-m-d H:i") ?>
                                                    </div>
                                                <?php endif; ?>


                                                <?php 
                                                    $acc = explode(",", $p->get("accounts")); 
                                                    $output = array();
                                                    foreach ($acc as $a) {
                                                        foreach ($Accounts->getData() as $_a) {
                                                            if ($_a->id == $a) {
                                                                $output[] = "<a href='http://www.instagram.com/"
                                                                          . htmlchars($_a->username)
                                                                          . "' target='_blank'>@"
                                                                          . htmlchars($_a->username)
                                                                          . "</a>";
                                                            }
                                                        }
                                                    }
                                                ?>
                                                <?php if ($p->get("status") == "failed_partially"): ?>
                                                    <div>Failed for some accounts</div>
                                                <?php endif; ?>

                                                <div class="accounts mt-5">
                                                    <?= implode(", ", $output); ?>
                                                </div>
                                            </div>

                                            <div class="options context-menu-wrapper">
                                                <span class="mdi mdi-dots-vertical"></span>

                                                <div class="context-menu">
                                                    <ul>
                                                        <li>
                                                            <a href="javascript:void(0)" 
                                                               class="hide-post"
                                                               data-id="<?= $p->get("id") ?>" 
                                                               data-url="<?= APPURL."/scheduled-posts" ?>">
                                                                <?= $Lang->labels->deteleCompletedPost ?>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>    
                            </div>

                            <?php if($CompletedPosts->getPage() < $CompletedPosts->getPageCount()): ?>
                                <div class="list-theme-1 onecol clearfix">
                                    <div class="item btn load-more" data-load-more-id="2" data-where="append">
                                        <?php 
                                            $url = parse_url($_SERVER["REQUEST_URI"]);
                                            $path = $url["path"];
                                            if(isset($url["query"])){
                                                $qs = parse_str($url["query"],$qsarray);
                                                unset($qsarray["cp"]);

                                                $url = $path."?".(count($qsarray) > 0 ? http_build_query($qsarray)."&" : "")."cp=";
                                            }else{
                                                $url = $path."?cp=";
                                            }
                                        ?>
                                        <div>
                                            <span class="icon mdi mdi-reload"></span>
                                            <?= $Lang->labels->loadMore ?>

                                            <a href="<?= $url.($CompletedPosts->getPage()+1) ?>" class="full-link load-more"></a>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>