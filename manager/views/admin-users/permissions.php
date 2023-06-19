<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$allAccessfrm->developerTags['colClassPrefix'] = 'col-md-';
$allAccessfrm->developerTags['fld_default_col'] = 12;
?>
<main class="main">
    <div class="container">
        <div class="page__title">
            <h5><?php echo Label::getLabel('LBL_Manage'); ?> <?php echo $data['admin_username']; ?> <?php echo Label::getLabel('LBL_User_Permission'); ?> </h5>
        </div>
        <div class="breadcrumb-wrap">
            <?php $this->includeTemplate('_partial/header/header-breadcrumb.php'); ?>
            <?php echo $frm->getFormHtml(); ?>
        </div>
        <div class="card">
            <div class="card-head">
                <h4><?php echo Label::getLabel('LBL_Admin_User_Listing'); ?> : <?php echo $data['admin_username']; ?></h4>
            </div>
            <?php if ($canEdit) { ?>
                <div class="card-body">
                    <div class="tabs_nav_container responsive flat">
                        <div class="tabs_panel_wrap">
                            <div class="tabs_panel">
                                <?php echo $allAccessfrm->getFormHtml(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
        <div class="card">
            <div class="card-table">
                <div class="tablewrap">
                    <div id="listing">
                        <?php echo Label::getLabel('LBL_Processing...'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>