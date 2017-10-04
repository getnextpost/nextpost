        <div id="saved-posts">
            <div class="container-1200">
                <div class="row clearfix">
                    <header class="clearfix">
                        <h1 class="title title-theme-1"><?= $Lang->headers->savedPosts; ?></h1>

                        <div class="actions clearfix">
                            <div class="right">
                                <a href="<?= APPURL."/post" ?>" class="small oval grey button">
                                    <span class="mdi mdi-plus"></span>
                                    <?= $Lang->labels->newPost ?>
                                </a>
                            </div>
                        </div>
                    </header>

                    <?php if ($Posts->getTotalCount() > 0): ?>
                        <table class="table-theme-1">
                            <thead>
                                <tr>
                                    <th class="text-l"><?= $Lang->labels->name ?></th>
                                    <th class="small-col"><?= $Lang->labels->type ?></th>
                                    <th class="small-col"><?= $Lang->labels->accounts ?></th>
                                    <th class="small-col"><?= $Lang->labels->date ?></th>
                                    <th class="mini-col">&nbsp;</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($Posts->getDataAs("Post") as $p): ?>
                                    <tr>
                                        <td class="text-l">
                                            <div class="primary"><?= htmlchars($p->get("title")) ?></div>
                                            <div class="secondary"><?= $EmojiOne->shortnameToImage($p->get("caption")) ?></div>
                                        </td>
                                        <td class="fz-12 fw-500"><?= ucfirst($p->get("type")) ?></td>
                                        <td class='fz-12 fw-500'>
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

                                                echo implode("<br>", $output);
                                            ?>
                                        </td>
                                        <td class="fz-13">
                                            <?php 
                                                $d = new DateTime($p->get("create_date"));
                                                $d->setTimezone(new DateTimeZone($AuthUser->get("time_zone")));
                                                echo $d->format("d M Y")." at ".$d->format("H:i");
                                            ?>
                                                
                                        </td>
                                        <td class="actions">
                                            <a href="<?= APPURL."/post/".$p->get("id") ?>" class="mdi mdi-lead-pencil"></a>
                                            <a href="javascript:void(0)" 
                                               class="remove-btn mdi mdi-delete" 
                                               data-id="<?= $p->get("id") ?>"
                                               data-url="<?= APPURL."/saved-posts" ?>"></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <?php if($Posts->getPageCount() > 1): ?>
                            <div class="pagination">
                                <div class="label"><?= $Lang->labels->pages ?></div>
                                <ul class="pages clearfix" 
                                    data-pages="<?= $Posts->getPageCount(); ?>" 
                                    data-current-page="<?= $Posts->getPage(); ?>"
                                    data-displayed-pages='4'
                                    data-href-text-prefix="<?= APPURL."/saved-posts?page=" ?>"
                                    data-prev-text=""
                                    data-next-text=""
                                >
                                    <?php if($Posts->getPage() == 1): ?>
                                        <li><a href="<?= APPURL."/saved-posts?page=".($Posts->getPage()+1) ?>"><?=$Posts-> getPage()+1 ?></a></li>
                                    <?php elseif($Posts->getPage() == $Posts->getPageCount()): ?>
                                        <li><a href="<?= APPURL."/saved-posts?page=".($Posts->getPage()-1) ?>"><?= $Posts->getPage()-1 ?></a></li>
                                    <?php else: ?>
                                        <li><a href="<?= APPURL."/saved-posts?page=".($Posts->getPage()-1) ?>"><?= $Posts->getPage()-1 ?></a></li>
                                        <li><a href="<?= APPURL."/saved-posts?page=".($Posts->getPage()+1) ?>"><?= $Posts->getPage()+1 ?></a></li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>