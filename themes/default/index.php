<!DOCTYPE html>
<html lang="<?= ACTIVE_LANG ?>">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0"/>
        <meta name="theme-color" content="#fff">

        <meta name="description" content="<?= site_settings("site_description") ?>">
        <meta name="keywords" content="<?= site_settings("site_keywords") ?>">

        <link rel="icon" href="<?= site_settings("logomark") ? site_settings("logomark") : APPURL."/assets/img/logomark.png" ?>" type="image/x-icon">
        <link rel="shortcut icon" href="<?= site_settings("logomark") ? site_settings("logomark") : APPURL."/assets/img/logomark.png" ?>" type="image/x-icon">

        <link rel="stylesheet" type="text/css" href="<?= active_theme_url()."/assets/css/plugins.css?v=".VERSION ?>">
        <link rel="stylesheet" type="text/css" href="<?= active_theme_url()."/assets/css/core.css?v=".VERSION ?>">

        <title><?= site_settings("site_name") ?></title>
    </head>

    <body>
        <header>
            <div class="container-1100">
                <div class="row clearfix">
                    <a href="<?= APPURL ?>" class="logo">
                        <img src="<?= site_settings("original_logo") ? site_settings("original_logo") : APPURL."/assets/img/logo.png" ?>" 
                             alt="<?= site_settings("site_name") ?>">
                    </a>

                    <nav class="clearfix">
                        <ul class="clearfix">
                            <li><a href="<?= APPURL."/#about" ?>"><?= __("About") ?></a></li>
                            <li><a href="<?= APPURL."/#features" ?>"><?= __("Features") ?></a></li>
                            <li><a href="<?= APPURL."/#prices" ?>"><?= __("Prices") ?></a></li>
                        </ul>

                        <?php if ($AuthUser): ?>
                            <a class="link" href="<?= APPURL."/users/".$AuthUser->get("id") ?>"><?= htmlchars($AuthUser->get("firstname"). " " .$AuthUser->get("lastname")) ?></a>
                        <?php else: ?>
                            <a href="<?= APPURL."/login" ?>" class="link"><?= __("Login") ?></a>
                            <a href="<?= APPURL."/signup" ?>" class="medium outlined button"><?= __("Sign up") ?></a>
                        <?php endif ?>
                    </nav>
                </div>
            </div>
        </header>



        <div id="about" class="cover">
            <div class="container-1100">
                <div class="row clearfix">
                    <h1 class="title">
                        <?= __("A Smarter way to <span>Auto Post</span> on <span>Instagram</span>") ?>    
                    </h1>

                    <p class="summary">
                        <?= __("Save time managing your Instagram accounts,  publish and analyze all your posts in one panel.") ?>
                    </p>

                    <a href="<?= APPURL."/signup" ?>" class="large green button"><?= __("Get started for free"); ?></a>

                    <?php if ($TrialPackage->get("data.size") > 0): ?>
                        <span class="trial">
                            <?= __("*%s days free trial", $TrialPackage->get("data.size")) ?>
                        </span>
                    <?php endif ?>
                </div>
            </div>
        </div>
        


        <div id="features" class="section">
            <div class="container-1100">
                <div class="row">
                    <h2 class="section-title"><?= __("Here is <span>features</span> for you") ?></h2>

                    <div class="clearfix">
                        <div class="item">
                            <div class="img-box">
                                <div>
                                    <img src="<?= active_theme_url() . "/assets/img/features/unique-design.png" ?>" alt="<?= __("Unique Design") ?>">
                                </div>
                            </div>

                            <span class="label"><?= __("Unique Design") ?></span>
                        </div>

                        <div class="item">
                            <div class="img-box">
                                <div>
                                    <img src="<?= active_theme_url() . "/assets/img/features/multi-accounts.png" ?>" alt="<?= __("Multi Accounts") ?>">
                                </div>
                            </div>

                            <span class="label"><?= __("Multi Accounts") ?></span>
                        </div>

                        <div class="item">
                            <div class="img-box">
                                <div>
                                    <img src="<?= active_theme_url() . "/assets/img/features/auto-post.png" ?>" alt="<?= __("Auto Post Content") ?>">
                                </div>
                            </div>

                            <span class="label"><?= __("Auto Post Content") ?></span>
                        </div>

                        <div class="item">
                            <div class="img-box">
                                <div>
                                    <img src="<?= active_theme_url() . "/assets/img/features/schedule.png" ?>" alt="<?= __("Schedule Posts") ?>">
                                </div>
                            </div>

                            <span class="label"><?= __("Schedule Posts") ?></span>
                        </div>

                        <div class="item">
                            <div class="img-box">
                                <div>
                                    <img src="<?= active_theme_url() . "/assets/img/features/free-trial.png" ?>" alt="<?= __("Free Trial") ?>">
                                </div>
                            </div>

                            <span class="label"><?= __("Free Trial") ?></span>
                        </div>

                        <div class="item">
                            <div class="img-box">
                                <div>
                                    <img src="<?= active_theme_url() . "/assets/img/features/safe-to-use.png" ?>" alt="<?= __("Safe to use") ?>">
                                </div>
                            </div>

                            <span class="label"><?= __("Safe to use") ?></span>
                        </div>

                        <div class="item">
                            <div class="img-box">
                                <div>
                                    <img src="<?= active_theme_url() . "/assets/img/features/mobile-responsive.png" ?>" alt="<?= __("Mobile Responsive") ?>">
                                </div>
                            </div>

                            <span class="label"><?= __("Mobile Responsive") ?></span>
                        </div>

                        <div class="item">
                            <div class="img-box">
                                <div>
                                    <img src="<?= active_theme_url() . "/assets/img/features/cloud-import.png" ?>" alt="<?= __("Cloud Import") ?>">
                                </div>
                            </div>

                            <span class="label"><?= __("Cloud Import") ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div id="prices" class="section">
            <div class="container-1100">
                <div class="row clearfix">
                    <h2 class="section-title"><?= __("Relevant <span>prices</span> for you") ?></h2>

                    <div class="package-list clearfix">
                        <?php foreach ($Packages->getDataAs("Package") as $p): ?>
                            <div class="package">
                                <div class="head">
                                    <div class="price">
                                        <span class="number"><?= number_format($p->get("monthly_price"), 0, ".", "") ?></span>
                                        <span class="currency">
                                            <?= htmlchars($Settings->get("data.currency")) ?>
                                        </span>
                                        <span class="per"><?= __("pre month") ?></span>        
                                    </div>

                                    <div class="title"><?= htmlchars($p->get("title")) ?></div>
                                </div>

                                <div class="feature-list">
                                    <div class="feature">
                                        <div>
                                            <span class="label"><?= __("Annual Price") ?>:</span>
                                            <?= $p->get("annual_price")." ".htmlchars($Settings->get("data.currency")) ?>

                                            <div class="annual-save">
                                                <?php 
                                                    $total = 12 * $p->get("monthly_price");
                                                    $dif = $total - $p->get("annual_price"); 
                                                    $save = $dif * 100 / $total;

                                                    if ($save > 0) {
                                                        echo __("You save %s", $dif ." ".htmlchars($Settings->get("data.currency")));
                                                    }
                                                ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="feature">
                                        <div>
                                            <?= __("Up to %s accounts", (int)$p->get("settings.max_accounts")) ?>
                                        </div>
                                    </div>

                                    <div class="feature">
                                        <div>
                                            <span class="icon mdi <?= $p->get("settings.post_types.timeline_photo") ? "mdi-check-circle color-green" : "mdi-close color-red" ?>"></span>
                                            <?= __("Photo Post") ?>
                                        </div>
                                    </div>

                                    <div class="feature">
                                        <div>
                                            <span class="icon mdi <?= $p->get("settings.post_types.timeline_video") ? "mdi-check-circle color-green" : "mdi-close color-red" ?>"></span>
                                            <?= __("Video Post") ?>
                                        </div>
                                    </div>

                                    <div class="feature">
                                        <div>
                                            <span class="icon mdi <?= $p->get("settings.post_types.story_photo") ? "mdi-check-circle color-green" : "mdi-close color-red" ?>"></span>
                                            <?= __("Story Photo Post") ?>
                                        </div>
                                    </div>

                                    <div class="feature">
                                        <div>
                                            <span class="icon mdi <?= $p->get("settings.file_pickers.dropbox") ? "mdi-check-circle color-green" : "mdi-close color-red" ?>"></span>
                                            <?= __("Dropbox Chooser") ?>
                                        </div>
                                    </div>

                                    <div class="feature">
                                        <div>
                                            <span class="icon mdi <?= $p->get("settings.file_pickers.onedrive") ? "mdi-check-circle color-green" : "mdi-close color-red" ?>"></span>
                                            <?= __("OneDrive File Picker") ?>
                                        </div>
                                    </div>

                                    <div class="feature">
                                        <a href="<?= APPURL."/renew?package=".$p->get("id") ?>" class="fluid black button"><?= __("Select") ?></a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach ?>
                    </div>
                </div>
            </div>
        </div>



        <footer>
            <div class="container-1100">
                <div class="row clearfix">
                    <a href="<?= APPURL ?>" class="logo">
                        <img src="<?= site_settings("original_logo") ? site_settings("original_logo") : APPURL."/assets/img/logo.png" ?>" 
                             alt="<?= site_settings("site_name") ?>">
                    </a>

                    <div class="copyright">
                        &copy; <?= __("Copyright")." ".date("Y") ?> 
                    </div>
                </div>
            </div>
        </footer>
        
        

        <?php require_once(APPPATH.'/views/fragments/google-analytics.fragment.php'); ?>
    </body>
</html>