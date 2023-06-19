<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frmSearch->setFormTagAttribute('onsubmit', 'search(this); return(false);');
$frmSearch->setFormTagAttribute('id', 'search');
$frmSearch->setFormTagAttribute('class', 'web_form');
$btn = $frmSearch->getField('btn_clear');
$btn->setFieldTagAttribute('onClick', 'clearSearch()');
?>
<main class="main">
    <div class="container">
        <div class="page__title">
            <h5><?php echo Label::getLabel('LBL_MANAGE_COMMISSION_SETTINGS'); ?> </h5>
        </div>
        <div class="breadcrumb-wrap">
            <?php $this->includeTemplate('_partial/header/header-breadcrumb.php'); ?>
            <?php if ($canEdit) { ?>
                <div class="action-toolbar">
                    <a href=" javascript:void(0);" onclick="commissionForm(0);" class="btn-primary"><?php echo Label::getLabel('LBL_ADD_NEW'); ?></a>
                </div>
            <?php } ?>
        </div>
        <section class="section searchform_filter">
            <div class="card-head">
                <h4> <?php echo Label::getLabel('LBL_Search'); ?></h4>
            </div>
            <div class="sectionbody togglewrap" style="display:none;">
                <?php echo $frmSearch->getFormHtml(); ?>
            </div>
        </section>
        <div class="card">
            <div class="card-table">
                <div class="tablewrap">
                    <div id="listing"> <?php echo Label::getLabel('LBL_PROCESSING'); ?></div>
                </div>
            </div>
        </div>
    </div>
</main>