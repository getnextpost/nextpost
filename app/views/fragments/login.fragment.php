        <div id="login">
            <div class="layer">
                <div class="container-800">
                    <div class="row">
                        <div class="clearfix pos-r">
                            <div class="left">
                                <h1 class="logo-wrapper clearfix">
                                    <a href="<?= APPURL ?>">
                                        <img src="<?= APPURL."/assets/img/logo-white.png" ?>" alt="<?= "NextPost" ?>">
                                    </a>
                                </h1>

                                <div class="info"><?= $Lang->paragraphs->shortAppInfo ?></div>
                                <a href="http://www.thepostcode.co/nextpost" class="small oval white button">thepostcode.co/nextpost</a>
                            </div>

                            <div class="right">
                                <form action="<?= APPURL."/" ?>" method="POST">
                                    <h2><?= $Lang->labels->login ?></h2>

                                    <div class="form-field">
                                        <input type="text" class="input theme-2 leftpad" name="username" placeholder="<?= $Lang->labels->emailOrUsername ?>" value="<?= htmlchars(Input::Post("username")) ?>">
                                        <span class="oli oli-male field-icon left-icon color-black"></span>
                                    </div>

                                    <div class="form-field">
                                        <input type="password" class="input theme-2 leftpad" name="password" placeholder="<?= $Lang->labels->password ?>">
                                        <span class="oli oli-lock field-icon left-icon color-black"></span>
                                    </div>

                                    <?php if (Input::Post("username") && Input::Post("password")): ?>
                                        <div class="form-result">
                                            <div class="error">
                                                <span class="mdi mdi-close"></span>
                                                <?= $Lang->paragraphs->invalidLoginCredentials ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <div class="clearfix mt-40">
                                        <div class="col s12 m6 offset-m6 m-last l6 offset-l6 l-last">
                                            <input type="submit" class="fluid oval outlined button" value="<?= $Lang->labels->enter ?>">
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>