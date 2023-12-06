<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
</div>
<!--footer start here-->
<footer id="footer" class="footer">
    <div class="container">
        <div class="row">
            <?php if (MyUtility::isDemoUrl() || true == WHITE_LABELED) { ?>
                <?php
                $url = (false == WHITE_LABELED) ? '<a target="_blank"  href="http://yo-coach.com">' . FatApp::getConfig('CONF_WEBSITE_NAME_1', FatUtility::VAR_STRING, 'Yo!Coach') . '</a>' : FatApp::getConfig('CONF_WEBSITE_NAME_1', FatUtility::VAR_STRING, 'Yo!Coach');
                $replacements = array(
                    '{year}' => '&copy; ' . date("Y"),
                    '{product}' => '<span class="bold-600">' . $url . '</span>',
                    '{owner}' => '<a target="_blank" rel="nofollow" class="underline color-primary" href="https://www.fatbit.com">FATbit Technologies</a>',
                );
                ?>
                <div class="col-md-auto">
                    <div class="copyright">
                        <?php
                        echo $str = CommonHelper::replaceStringData(Label::getLabel('LBL_COPYRIGHT_TEXT', $siteLangId), $replacements);
                        ?>
                        <?php echo " " . FatApp::getConfig("CONF_YOCOACH_VERSION", FatUtility::VAR_STRING, 'V1.0') ?>
                    </div>
                </div>
                <div class="col text-md-right">
                    <?php
                    if (false == WHITE_LABELED) {
                        echo $str = CommonHelper::replaceStringData(Label::getLabel('LBL_DEVELOPED_BY_TEXT', $siteLangId), $replacements);
                    }
                    ?>
                </div>
            <?php } else { ?>
                <div class="col-md-auto">
                    <div class="copyright">
                        Copyright &copy; <?php echo date("Y"); ?>
                        <span class="bold-600">
                            <a target="_blank" href="https://yo-coach.com">
                                Yo!Coach
                            </a>
                        </span>
                        <?php echo " " . FatApp::getConfig("CONF_YOCOACH_VERSION", FatUtility::VAR_STRING, 'V1.0') ?>
                    </div>
                </div>
                <div class="col text-md-right">
                    Technology Partner: <a target="_blank" rel="nofollow" class="bold-600" href="https://www.fatbit.com">FATbit</a>
                </div>
            <?php } ?>

        </div>
    </div>
</footer>
<!--footer start here-->
</div>
<!-- Custom Loader -->
<div id="app-alert" class="alert-position alert-position--top-right fadeInDown animated"></div>
<!--wrapper end here-->
</body>

</html>