        <div id="packages">
            <div class="container-1200">
                <div class="row clearfix">
                    <header class="clearfix">
                        <h1 class="title title-theme-1"><?= $Lang->headers->packages; ?></h1>

                        <div class="actions clearfix">
                            <div class="left">
                                <a href="<?= APPURL."/payment-settings" ?>" class="small oval grey button"><?= $Lang->labels->paymentSettings ?></a>
                                <a href="<?= APPURL."/apis" ?>" class="small oval grey button"><?= $Lang->labels->apis ?></a>
                                <a href="<?= APPURL."/packages" ?>" class="small oval button"><?= $Lang->labels->packages ?></a>
                            </div>

                            <div class="right">
                                <a href="<?= APPURL."/packages/new" ?>" class="small oval grey button">
                                    <span class="mdi mdi-plus"></span>
                                    <?= $Lang->labels->newPackage ?>
                                </a>
                            </div>
                        </div>
                    </header>

                    <?php if ($Packages->getTotalCount() > 0): ?>
                        <table class="table-theme-1">
                            <thead>
                                <tr>
                                    <th class="text-l"><?= $Lang->labels->packageName ?></th>
                                    <th class="small-col"><?= $Lang->labels->price . "(".$PaymentSettings->get("data.currency").")" ?></th>
                                    <th class="small-col"><?= $Lang->labels->packageSize ?></th>
                                    <th class="mini-col">&nbsp;</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($Packages->getDataAs("Package") as $p): ?>
                                    <tr>
                                        <td class="text-l">
                                            <div class="primary"><?= htmlchars($p->get("title")) ?></div>
                                            <div class="secondary"><?= $Lang->labels->package ?></div>
                                        </td>
                                        <td><?= $p->get("price") ?></td>
                                        <td><?= $p->get("size") == "-1" ? $Lang->labels->unlimited : $p->get("size") ?></td>
                                        <td class="actions">
                                            <a href="<?= APPURL."/packages/".$p->get("id") ?>" class="mdi mdi-lead-pencil"></a>
                                            <?php if ($p->get("type") != 1): ?>
                                                <a href="javascript:void(0)" 
                                                   class="remove-btn mdi mdi-delete" 
                                                   data-id="<?= $p->get("id") ?>"
                                                   data-url="<?= APPURL."/packages" ?>"></a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <?php if($Packages->getPageCount() > 1): ?>
                            <div class="pagination">
                                <div class="label"><?= $Lang->labels->pages ?></div>
                                <ul class="pages clearfix" 
                                    data-pages="<?= $Packages->getPageCount(); ?>" 
                                    data-current-page="<?= $Packages->getPage(); ?>"
                                    data-displayed-pages='4'
                                    data-href-text-prefix="<?= APPURL."/packages?page=" ?>"
                                    data-prev-text=""
                                    data-next-text=""
                                >
                                    <?php if($Packages->getPage() == 1): ?>
                                        <li><a href="<?= APPURL."/packages?page=".($Packages->getPage()+1) ?>"><?=$Packages-> getPage()+1 ?></a></li>
                                    <?php elseif($Packages->getPage() == $Packages->getPageCount()): ?>
                                        <li><a href="<?= APPURL."/packages?page=".($Packages->getPage()-1) ?>"><?= $Packages->getPage()-1 ?></a></li>
                                    <?php else: ?>
                                        <li><a href="<?= APPURL."/packages?page=".($Packages->getPage()-1) ?>"><?= $Packages->getPage()-1 ?></a></li>
                                        <li><a href="<?= APPURL."/packages?page=".($Packages->getPage()+1) ?>"><?= $Packages->getPage()+1 ?></a></li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>