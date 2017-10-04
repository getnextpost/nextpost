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

        <title><?= __("Login") ?></title>
    </head>

    <body>
        <div id="login">
            <div class="left-bg"></div>
            <div class="right-bg"></div>

            <div class="left-side">
                <h1 class="logo">
                    <a href="<?= APPURL ?>">
                        <img src="<?= site_settings("white_logo") ? site_settings("white_logo") 
                                                                  : APPURL."/assets/img/logo-white.png" ?>" 
                             alt="<?= site_settings("site_name") ?>">
                    </a>
                </h1>

                <p class="slogan"><?= __("Save time managing <br> your social media") ?></p>
            </div>


            <div class="right-side">
                <form action="<?= APPURL."/login" ?>" method="POST">
                    <div class="mb-20">
                        <input class="input theme-2" 
                               name="username" 
                               type="text"
                               placeholder="<?= __('Email or Username') ?>" 
                               value="<?= htmlchars(Input::Post("username")) ?>">
                    </div>

                    <div class="mb-20">
                        <input class="input theme-2" 
                               name="password"
                               type="password" 
                               placeholder="<?= __('Password') ?>">
                    </div>

                    <?php if (Input::Post("username") && Input::Post("password")): ?>
                        <div class="form-result mb-20">
                            <div class="error">
                                <span class="mdi mdi-close"></span>
                                <?= __('Login credentials didn\'t match!') ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div>
                        <input type="submit" class="fluid green button" value="<?= __('Login') ?>">
                    </div>
                </form>

                <div class="mt-20">
                    <a href="<?= APPURL."/signup" ?>"><?= __("Create New Account") ?></a>
                </div>
            </div>
        </div>
    
        <script type="text/javascript" src="<?= active_theme_url()."/assets/js/plugins.js?v=".VERSION ?>"></script>
        <script type="text/javascript" src="<?= active_theme_url()."/assets/js/core.js?v=".VERSION ?>"></script>
        <script type="text/javascript" charset="utf-8">
            $(function(){
            })
        </script>

        <?php require_once(APPPATH.'/views/fragments/google-analytics.fragment.php'); ?>
    </body>
</html>