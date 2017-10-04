        <div id="statistics">
            <div class="container-1200">
                <div class="row clearfix">
                    <header class="clearfix">
                        <h1 class="title title-theme-1"><?= $Lang->headers->statistics; ?></h1>
                        <div class="actions clearfix">
                            <div class="right">
                                <form accept="<?= APPURL."/statistics" ?>" class="range-form" method="GET">
                                    <div class="form-field">
                                        <input type="text" 
                                               class="medium oval input datepicker rightpad" 
                                               name="d"
                                               value="<?= $start->setTimezone($AuthUser->get("time_zone"))->format("Y-m-d")
                                                        . " / "
                                                        . $end->setTimezone($AuthUser->get("time_zone"))->format("Y-m-d") ?>"
                                               data-range="true"
                                               data-multiple-dates-separator=" / "
                                               data-timepicker="false"
                                               data-position="bottom right"
                                               readonly>
                                        <a href="javascript:void(0)" class="mdi mdi-arrow-right-bold field-icon right-icon"></a>
                                    </div>

                                    <input type="submit" value="Submit" class="none">
                                </form>
                            </div>
                        </div>
                    </header>

                    <div class="clearfix">
                        <div class="box">
                            <div class="number"><?= $Total->getTotalCount(); ?></div>
                            <div class="lable"><?= $Lang->labels->posts ?></div>
                        </div>

                        <div class="box">
                            <div class="number"><?= $InProgress->getTotalCount(); ?></div>
                            <div class="lable"><?= $Lang->labels->inProgress ?></div>
                        </div>

                        <div class="box">
                            <div class="number"><?= $Completed->getTotalCount(); ?></div>
                            <div class="lable"><?= $Lang->labels->completed ?></div>
                        </div>

                        <div class="box">
                            <div class="number"><?= $Saved->getTotalCount(); ?></div>
                            <div class="lable"><?= $Lang->labels->saved ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>