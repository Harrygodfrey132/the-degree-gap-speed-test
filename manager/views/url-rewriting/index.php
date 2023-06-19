<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$srchFrm->setFormTagAttribute('onsubmit', 'searchUrls(this); return(false);');
$srchFrm->setFormTagAttribute('class', 'web_form');
$srchFrm->developerTags['colClassPrefix'] = 'col-md-';
$srchFrm->developerTags['fld_default_col'] = 3;
$submitBtn = $srchFrm->getField('btn_submit');
$cancelBtn = $srchFrm->getField('btn_clear');
$submitBtn->developerTags['col'] = 6;
$submitBtn->attachField($cancelBtn);
$cancelBtn->addFieldtagAttribute('onclick', 'clearSearch();');
?>
<main class="main">
    <div class="container">
        <div class="page__title">
            <h5><?php echo Label::getLabel('LBL_Manage_SEO_URLS'); ?></h5>
        </div>
        <div class="breadcrumb-wrap">
            <?php $this->includeTemplate('_partial/header/header-breadcrumb.php'); ?>
            <div class="action-toolbar">
                <?php if ($canEdit) { ?>
                    <a href="javascript:void(0);" onclick="urlForm(0);" class="btn-primary"><?php echo Label::getLabel('LBL_ADD_NEW'); ?></a>
                <?php } ?>
                <a href="javascript:void(0);" onclick="exportCSV();" class="btn-primary"><?php echo Label::getLabel('LBL_EXPORT'); ?></a>
            </div>
        </div>
        <section class="section searchform_filter">
            <div class="card-head">
                <h4><?php echo Label::getLabel('LBL_Search...'); ?></h4>
            </div>
            <div class="sectionbody togglewrap" style="display:none;">
                <?php echo $srchFrm->getFormHtml(); ?>
            </div>
        </section>
        <div class="card">
            <div class="card-table">
                <div class="tablewrap">
                    <div id="listing"> <?php echo Label::getLabel('LBL_Processing...'); ?></div>
                </div>
            </div>
        </div>
    </div>
</main>