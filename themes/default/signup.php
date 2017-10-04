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

        <title><?= __("Signup") ?></title>
    </head>

    <body class="bg-blue signup">
        <div id="signup">
            <h1 class="logo">
                <a href="<?= APPURL ?>">
                    <img src="<?= site_settings("white_logo") ? site_settings("white_logo") 
                                                              : APPURL."/assets/img/logo-white.png" ?>" 
                         alt="<?= site_settings("site_name") ?>">
                </a>
            </h1>

            <p class="slogan"><?= __("Start managing, auto posting your <br> multiple Instagram accounts.") ?></p>

            <form action="<?= APPURL."/signup".($Package->isAvailable() ? "?package=".$Package->get("id") : "") ?>" method="POST">
                <input type="hidden" name="action" value="signup">
                <input type="hidden" name="package" value="<?= $Package->isAvailable() ? $Package->get("id") : "" ?>">

                <?php if (!empty($FormErrors)): ?>
                    <div class="form-result text-l mb-40">
                        <?php foreach ($FormErrors as $error): ?>
                            <div class="error">
                                <span class="mdi mdi-close"></span>
                                <?= $error ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="mb-20">
                    <input class="input theme-2 required" 
                           name="firstname" 
                           type="text"
                           placeholder="<?= __('Firstname') ?>" 
                           value="<?= htmlchars(Input::Post("firstname")) ?>">
                </div>

                <div class="mb-20">
                    <input class="input theme-2 required" 
                           name="lastname" 
                           type="text"
                           placeholder="<?= __('Lastname') ?>" 
                           value="<?= htmlchars(Input::Post("lastname")) ?>">
                </div>
               

                <div class="mb-20">
                    <input class="input theme-2 required" 
                           name="email" 
                           type="text"
                           placeholder="<?= __('Email') ?>" 
                           value="<?= htmlchars(Input::Post("email")) ?>">
                </div>

                <div class="mb-20">
                    <input class="input theme-2 required" 
                           name="password" 
                           type="password"
                           placeholder="<?= __('Password') ?>" 
                           value="">
                </div>

                <div class="mb-20">
                    <input class="input theme-2 required" 
                           name="password-confirm" 
                           type="password"
                           placeholder="<?= __('Password (repeat)') ?>" 
                           value="">
                </div>

                <div class="mb-40">
                    <select class="input theme-2 required" name="timezone">
                        <?php foreach ($TimeZones as $k => $v): ?>
                            <option value="<?= $k ?>" <?= $k == Input::post("timezone") ? "selected" : "" ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <input class="fluid green button" type="submit" value="<?= __("Get Started") ?>">
                </div>
            </form>

            <div class="footer">
                <a href="<?= APPURL."/login".($Package->isAvailable() ? "?package=".$Package->get("id") : "") ?>"><?= __("Already have an account?") ?></a>
            </div>
        </div>
    
        <script type="text/javascript" src="<?= active_theme_url()."/assets/js/plugins.js?v=".VERSION ?>"></script>
        <script type="text/javascript" src="<?= active_theme_url()."/assets/js/core.js?v=".VERSION ?>"></script>
        <script type="text/javascript" charset="utf-8">
            $(function(){
                NextPost.Signup();
            })
        </script>

        <?php require_once(APPPATH.'/views/fragments/google-analytics.fragment.php'); ?>
    </body>
</html>