        <?php $installable = true; ?>
        <div id="requirements" class="step">
            <div class="subsection">
                <div class="section-title">1. Please configure PHP to match following requirements / settings:</div>

                <table>
                    <thead>
                        <tr>
                            <th>PHP Settings</th>
                            <th>Required</th>
                            <th>Current</th>
                            <th class="status">&nbsp;</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td><span class="fw-700">PHP Version</span></td>
                            <td>5.6.0+</td>
                            <td><?= PHP_VERSION ?></td>
                            <td class="status">
                                <?php if (version_compare(PHP_VERSION, '5.6.0') >= 0): ?>
                                    <span class="mdi mdi-check-circle color-green"></span>
                                <?php else: ?>
                                    <span class="mdi mdi-close-circle color-red"></span>
                                    <?php $installable = false; ?>
                                <?php endif ?>
                            </td>
                        </tr>

                        <tr>
                            <td><span class="fw-700">allow_url_fopen</span></td>
                            <td>On</td>
                            <td><?= ini_get("allow_url_fopen") ? "On" : "Off" ?></td>
                            <td class="status">
                                <?php if (ini_get("allow_url_fopen")): ?>
                                    <span class="mdi mdi-check-circle color-green"></span>
                                <?php else: ?>
                                    <span class="mdi mdi-close-circle color-red"></span>
                                    <?php $installable = false; ?>
                                <?php endif ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="subsection">
                <div class="section-title">2. Please make sure following extensions are installed and enabled:</div>

                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Required</th>
                            <th>Current</th>
                            <th class="status">&nbsp;</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <?php $curl = function_exists("curl_version"); ?>
                            <td><span class="fw-700">cURL</span></td>
                            <td>On</td>
                            <td><?= $curl ? "On" : "Off"; ?></td>
                            <td class="status">
                                <?php if ($curl): ?>
                                    <span class="mdi mdi-check-circle color-green"></span>
                                <?php else: ?>
                                    <span class="mdi mdi-close-circle color-red"></span>
                                    <?php $installable = false; ?>
                                <?php endif ?>
                            </td>
                        </tr>

                        <tr>
                            <?php $gd = extension_loaded('gd') && function_exists('gd_info') ?>
                            <td><span class="fw-700">GD</span></td>
                            <td>On</td>
                            <td><?= $gd ? "On" : "Off"; ?></td>
                            <td class="status">
                                <?php if ($gd): ?>
                                    <span class="mdi mdi-check-circle color-green"></span>
                                <?php else: ?>
                                    <span class="mdi mdi-close-circle color-red"></span>
                                    <?php $installable = false; ?>
                                <?php endif ?>
                            </td>
                        </tr>

                        <tr>
                            <?php $openssl = extension_loaded('openssl') ?>
                            <td><span class="fw-700">OpenSSL</span></td>
                            <td>On</td>
                            <td><?= $openssl ? "On" : "Off"; ?></td>
                            <td class="status">
                                <?php if ($openssl): ?>
                                    <span class="mdi mdi-check-circle color-green"></span>
                                <?php else: ?>
                                    <span class="mdi mdi-close-circle color-red"></span>
                                    <?php $installable = false; ?>
                                <?php endif ?>
                            </td>
                        </tr>

                        <tr>
                            <?php $pdo = defined('PDO::ATTR_DRIVER_NAME'); ?>
                            <td><span class="fw-700">PDO</span></td>
                            <td>On</td>
                            <td><?= $pdo ? "On" : "Off"; ?></td>
                            <td class="status">
                                <?php if ($pdo): ?>
                                    <span class="mdi mdi-check-circle color-green"></span>
                                <?php else: ?>
                                    <span class="mdi mdi-close-circle color-red"></span>
                                    <?php $installable = false; ?>
                                <?php endif ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            

            <div class="subsection">
                <div class="section-title">3. Please make sure following files are writable:</div>

                <table>
                    <thead>
                        <tr>
                            <th>File</th>
                            <th class="status">&nbsp;</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td><span class="fw-700">/index.php</span></td>
                            <td class="status">
                                <?php if (is_writeable(ROOTPATH."/index.php")): ?>
                                    <span class="mdi mdi-check-circle color-green"></span>
                                <?php else: ?>
                                    <span class="mdi mdi-close-circle color-red"></span>
                                    <?php $installable = false; ?>
                                <?php endif ?>
                            </td>
                        </tr>

                        <tr>
                            <td><span class="fw-700">/app/config/db.config.php</span></td>
                            <td class="status">
                                <?php if (is_writeable(ROOTPATH."/app/config/db.config.php")): ?>
                                    <span class="mdi mdi-check-circle color-green"></span>
                                <?php else: ?>
                                    <span class="mdi mdi-close-circle color-red"></span>
                                    <?php $installable = false; ?>
                                <?php endif ?>
                            </td>
                        </tr>

                        <tr>
                            <td><span class="fw-700">/app/config/config.php</span></td>
                            <td class="status">
                                <?php if (is_writeable(ROOTPATH."/app/config/config.php")): ?>
                                    <span class="mdi mdi-check-circle color-green"></span>
                                <?php else: ?>
                                    <span class="mdi mdi-close-circle color-red"></span>
                                    <?php $installable = false; ?>
                                <?php endif ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="gotonext">
                <?php if ($installable): ?>
                    <div class="clearfix">
                        <div class="col s12 m6 offset-m3 m-last l4 offset-l4 l-last">
                            <a href="javascript:void(0)" class="oval fluid button next-btn" data-next="#controls">Next</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="error color-red">
                        We are sorry! Your server configuration didn't match the application requirements!
                    </div>
                <?php endif; ?>
            </div>
        </div>