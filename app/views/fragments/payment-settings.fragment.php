        <div id="payment-settings">
            <div class="container-1200">
                <div class="row clearfix">
                    <header class="clearfix">
                        <h1 class="title title-theme-1"><?= $Lang->headers->paymentSettings; ?></h1>

                        <div class="actions clearfix">
                            <div class="left">
                                <a href="<?= APPURL."/payment-settings" ?>" class="small oval button"><?= $Lang->labels->paymentSettings ?></a>
                                <a href="<?= APPURL."/apis" ?>" class="small oval grey button"><?= $Lang->labels->apis ?></a>
                                <a href="<?= APPURL."/packages" ?>" class="small oval grey button"><?= $Lang->labels->packages ?></a>
                            </div>
                        </div>
                    </header>

                    <form action="<?= APPURL."/payment-settings" ?>" method="POST">
                        <input type="hidden" name="action" value="save">
                        
                        <?php if (!empty($FormSuccess)): ?>
                            <div class="form-result">
                                <div class="success">
                                    <span class="mdi mdi-check-circle"></span>
                                    <?= $Lang->paragraphs->changesSaved ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="mb-10">
                            <label class="form-label"><?= $Lang->labels->paypalEmail ?></label>
                            <input type="text" name="paypal-email" class="input required" value="<?= htmlchars($PaymentSettings->get("data.paypal_email")) ?>">
                        </div>

                        <div class="mb-20">
                            <label class="form-label"><?= $Lang->labels->currency ?></label>
                            <select name="currency" class="input required">
                                <?php foreach ($PayPalCurrencies as $k => $v): ?>
                                    <option value="<?= $k ?>" <?= $PaymentSettings->get("data.currency") == $k ? "selected" : "" ?>><?= $v ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="clearfix">
                            <input type="submit" class="fluid button" value="<?= $Lang->labels->save ?>">
                        </div>
                    </form>
                </div>
            </div>
        </div>