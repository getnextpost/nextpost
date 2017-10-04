<!DOCTYPE html>
<html lang="<?= ACTIVE_LANG ?>">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0"/>
        <meta name="theme-color" content="#fff">

        <meta name="description" content="<?= htmlchars(Config::get("appdesc")) ?>">
        <meta name="keywords" content="<?=  htmlchars(Config::get("appkeywords")) ?>">

        <meta property="og:title" content="<?= $Package->isAvailable() ? $Lang->headers->editPackage : $Lang->headers->newPackage ?>" />
        <meta property="og:type" content="website" />
        <meta property="og:url" content="<?= APPURL."/".ACTIVE_LANG."/packages/".(isset($Route["params"]["id"]) ? $Route["params"]["id"] : "new") ?>" />
        <meta property="og:image" content="<?= APPURL."/assets/media/images/main/og-image.jpg" ?>" />
        <meta property="og:site_name" content="<?= htmlchars(Config::get("appname")); ?>" />
        <meta property="og:description" content='<?= htmlchars(Config::get("appdesc")) ?>'/>
        <meta property="fb:admins" content="1458133070" />

        <link rel="icon" href="<?= APPURL."/assets/img/favicon.png" ?>" type="image/x-icon">
        <link rel="shortcut icon" href="<?= APPURL."/assets/img/favicon.png" ?>" type="image/x-icon">

        <link rel="canonical" href="<?= APPURL."/".ACTIVE_LANG."/packages/".(isset($Route["params"]["id"]) ? $Route["params"]["id"] : "new"); ?>" />

        <link rel="stylesheet" type="text/css" href="<?= APPURL."/assets/css/plugins.css?v=".VERSION ?>">
        <link rel="stylesheet" type="text/css" href="<?= APPURL."/assets/css/core.css?v=".VERSION ?>">

        <title><?= $Package->isAvailable() ? $Lang->headers->editPackage : $Lang->headers->newPackage ?></title>
    </head>

    <body class="<?= Input::cookie("mininav") ? "mininav" : "" ?>">
        <?php 
            $Nav = new stdClass;
            $Nav->activeMenu = "settings";
            require_once(APPPATH.'/views/fragments/navigation.fragment.php');
        ?>

        <?php require_once(APPPATH.'/views/fragments/topbar.fragment.php');  ?>

        <div id="main">
            <?php require_once(APPPATH.'/views/fragments/package.fragment.php'); ?>
        </div>
    
        <script type="text/javascript" src="<?= APPURL."/assets/js/plugins.js?v=".VERSION ?>"></script>
        <script type="text/javascript" src="<?= APPURL."/assets/js/core.js?v=".VERSION ?>"></script>
        <script type="text/javascript" charset="utf-8">
            $(function(){
                NextPost.Package();
            })
        </script>

        <!-- GOOGLE ANALYTICS -->
        <?php require_once(APPPATH.'/views/fragments/google-analytics.fragment.php'); ?>
    </body>
</html>