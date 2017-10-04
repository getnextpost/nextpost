        <div id="users">
            <div class="container-1200">
                <div class="row clearfix">
                    <header class="clearfix">
                        <h1 class="title title-theme-1"><?= $Lang->headers->users; ?></h1>

                        <div class="actions clearfix">
                            <div class="right">
                                <a href="<?= APPURL."/users/new" ?>" class="small oval grey button">
                                    <span class="mdi mdi-plus"></span>
                                    <?= $Lang->labels->newUser ?>
                                </a>
                            </div>
                        </div>
                    </header>

                    <?php if ($Users->getTotalCount() > 0): ?>
                        <table class="table-theme-1">
                            <thead>
                                <tr>
                                    <th class="text-l"><?= $Lang->labels->name ?></th>
                                    <th class="small-col"><?= $Lang->labels->package ?></th>
                                    <th class="small-col"><?= $Lang->labels->status ?></th>
                                    <th class="small-col"><?= $Lang->labels->expireDate ?></th>
                                    <th class="mini-col">&nbsp;</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($Users->getDataAs("User") as $u): ?>
                                    <tr>
                                        <td class="text-l">
                                            <div class="primary"><?= htmlchars($u->get("firstname")." ".$u->get("lastname")) ?></div>
                                            <div class="secondary"><?= ucfirst($u->get("account_type")) ?></div>
                                        </td>
                                        <td><?= htmlchars($u->get("title")) ?></td>
                                        <td>
                                            <?php if($u->get("is_active") == 1): ?>
                                                <span class="color-green fz-10 tt-upper fw-700"><?= $Lang->labels->active ?></span>
                                            <?php else: ?>
                                                <span class="color-red fz-10 tt-upper fw-700"><?= $Lang->labels->deactive ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="fz-13">
                                            <?php 
                                                $d = new DateTime($u->get("expire_date"));
                                                $d->setTimezone(new DateTimeZone($AuthUser->get("time_zone")));
                                                echo $d->format("d M Y")." at ".$d->format("H:i");
                                            ?>
                                                
                                        </td>
                                        <td class="actions">
                                            <?php if ($AuthUser->canEdit($u)): ?>
                                                <a href="<?= APPURL."/users/".$u->get("id") ?>" class="mdi mdi-lead-pencil"></a>
                                                
                                                <?php if ($AuthUser->get("id") != $u->get("id")): ?>
                                                    <a href="javascript:void(0)" 
                                                       class="remove-btn mdi mdi-delete" 
                                                       data-id="<?= $u->get("id") ?>"
                                                       data-url="<?= APPURL."/users" ?>"></a>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <?php if($Users->getPageCount() > 1): ?>
                            <div class="pagination">
                                <div class="label"><?= $Lang->labels->pages ?></div>
                                <ul class="pages clearfix" 
                                    data-pages="<?= $Users->getPageCount(); ?>" 
                                    data-current-page="<?= $Users->getPage(); ?>"
                                    data-displayed-pages='4'
                                    data-href-text-prefix="<?= APPURL."/users?page=" ?>"
                                    data-prev-text=""
                                    data-next-text=""
                                >
                                    <?php if($Users->getPage() == 1): ?>
                                        <li><a href="<?= APPURL."/users?page=".($Users->getPage()+1) ?>"><?=$Users-> getPage()+1 ?></a></li>
                                    <?php elseif($Users->getPage() == $Users->getPageCount()): ?>
                                        <li><a href="<?= APPURL."/users?page=".($Users->getPage()-1) ?>"><?= $Users->getPage()-1 ?></a></li>
                                    <?php else: ?>
                                        <li><a href="<?= APPURL."/users?page=".($Users->getPage()-1) ?>"><?= $Users->getPage()-1 ?></a></li>
                                        <li><a href="<?= APPURL."/users?page=".($Users->getPage()+1) ?>"><?= $Users->getPage()+1 ?></a></li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>