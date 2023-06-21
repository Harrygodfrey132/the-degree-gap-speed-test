<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<main class="main">
    <div class="container">
        <div class="page__title">
            <h5><?php echo Label::getLabel('LBL_MANAGE_CONFIGURATION_&_SETTINGS'); ?> </h5>
        </div>
        <div class="breadcrumb-wrap">
            <?php $this->includeTemplate('_partial/header/header-breadcrumb.php'); ?>
        </div>
        <div class="grid-layout tabs-container">
            <div class="grid-layout-left">
                <div class="card card-sticky">
                    <nav class="tab tab-vertical">
                        <ul class="tabs-nav">
                            <?php
                            $count = 1;
                            foreach ($tabs as $formType => $tabName) {
                                $tabsId = 'tabs_' . $count;
                            ?>
                                <?php if ($formType == Configurations::FORM_MEDIA_AND_LOGOS) { ?>
                                    <li><a class="<?php echo ($activeTab == $formType) ? 'active' : '' ?>" rel=<?php echo $tabsId; ?> href="javascript:void(0)" onClick="getLangForm(<?php echo $formType; ?>, <?php echo $siteLangId; ?>, '<?php echo $tabsId; ?>')"><?php echo $tabName; ?></a></li>
                                <?php } else { ?>
                                    <li><a class="<?php echo ($activeTab == $formType) ? 'active' : '' ?>" rel=<?php echo $tabsId; ?> href="javascript:void(0)" onClick="getForm(<?php echo $formType; ?>, '<?php echo $tabsId; ?>')"><?php echo $tabName; ?></a></li>
                            <?php
                                }
                                $count++;
                            }
                            ?>
                        </ul>
                    </nav>
                </div>
            </div>
            <div class="grid-layout-right">
                <div class="card">
                    <div id="frmBlock" class="tabs-wrap">
                        <div class="tabs_panel"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>
<script>
    var activeTab = <?php echo $activeTab; ?>;
    var YES = <?php echo AppConstant::YES; ?>;
    var NO = <?php echo AppConstant::NO; ?>;
    var pwaFormType = <?php echo Configurations::FORM_PWA_SETTINGS; ?>;
</script>