        <div id="packages">
            <div class="container-1200">
                <div class="row clearfix">
                    <header class="clearfix">
                        <h1 class="title title-theme-1"><?= __('Packages') ?></h1>

                        <div class="actions clearfix">
                            <div class="right">
                                <a href="<?= APPURL."/packages/new" ?>" class="small oval grey button">
                                    <span class="mdi mdi-plus"></span>
                                    <?= __('New Package') ?>
                                </a>
                            </div>
                        </div>
                    </header>

                    <table class="table-theme-1">
                        <thead>
                            <tr>
                                <th class="text-l"><?= __('Package Name') ?></th>
                                <th class="small-col"><?= __('Monthly Price') ?></th>
                                <th class="small-col"><?= __('Annual Price') ?></th>
                                <th class="mini-col">&nbsp;</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-l">
                                    <div class="primary"><?= __("Free Trial") ?></div>
                                    <div class="secondary"><?= __('Package') ?></div>
                                </td>
                                <td>-</td>
                                <td>-</td>
                                <td class="actions">
                                    <a href="<?= APPURL."/packages/trial" ?>" class="mdi mdi-lead-pencil"></a>
                                </td>
                            </tr>

                            <?php foreach ($Packages->getDataAs("Package") as $p): ?>
                                <tr>
                                    <td class="text-l">
                                        <div class="primary"><?= htmlchars($p->get("title")) ?></div>
                                        <div class="secondary"><?= __('Package') ?></div>
                                    </td>
                                    <td><?= $p->get("monthly_price") . " " . $Settings->get("data.currency") ?></td>
                                    <td><?= $p->get("annual_price") . " " . $Settings->get("data.currency") ?></td>
                                    <td class="actions">
                                        <a href="<?= APPURL."/packages/".$p->get("id") ?>" class="mdi mdi-lead-pencil"></a>
                                        <a href="javascript:void(0)" 
                                           class="remove-btn mdi mdi-delete" 
                                           data-id="<?= $p->get("id") ?>"
                                           data-url="<?= APPURL."/packages" ?>"></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>