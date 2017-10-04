        <div id="topbar">
            <div class="clearfix">
                <a href="javascript:void(0)" class="nav-toggler">
                    <span class="mdi mdi-menu-left arrow left"></span>
                    <span class="mdi mdi-menu menu"></span>
                </a>

                <div class="actions clearfix">
                    <a href="<?= APPURL."/post" ?>" class="small button">
                        <span class="mdi mdi-plus mr-5"></span>
                        <?= $Lang->labels->addPost ?>    
                    </a>

                    <div class="user clearfix context-menu-wrapper">
                        <a href="javascript:void(0)" class="circle">
                            <?= 
                                mb_substr($AuthUser->get("firstname"), 0, 1) .
                                mb_substr($AuthUser->get("lastname"), 0, 1)
                            ?>
                        </a>

                        <a href="javascript:void(0)" class="mdi mdi-menu-down arrow"></a>

                        <div class="context-menu">
                            <ul>
                                <li><a href="<?= APPURL."/users/".$AuthUser->get("id") ?>"><?= $Lang->navigation->profile ?></a></li>
                                <li><a href="<?= APPURL."/logout" ?>"><?= $Lang->navigation->logout ?></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>