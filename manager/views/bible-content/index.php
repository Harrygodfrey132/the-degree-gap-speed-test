<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$srchFrm->setFormTagAttribute('onsubmit', 'searchPages(this); return(false);');
$srchFrm->setFormTagAttribute('class', 'web_form');
$submitBtn = $srchFrm->getField('btn_submit');
$submitBtn->developerTags['col'] = 6;
?>
<main class="main">
    <div class="container">
        <div class="page__title">
            <h5><?php echo Label::getLabel('LBL_MANAGE_BIBLE_CONTENT'); ?> </h5>
        </div>
        <div class="breadcrumb-wrap">
            <?php $this->includeTemplate('_partial/header/header-breadcrumb.php'); ?>
            <div class="action-toolbar">
                <?php if ($canEdit) { ?>
                    <a href="javascript:void(0);" onclick="addForm(0);" class="btn-primary"><?php echo Label::getLabel('LBL_ADD_NEW'); ?></a>
                <?php } ?>
                <a href="javascript:void(0);" onclick="exportCSV();" class="btn-primary"><?php echo Label::getLabel('LBL_EXPORT'); ?></a>
            </div>
        </div>
        <section class="section searchform_filter" style="display:none;">
            <div class="card-head">
                <h4> <?php echo Label::getLabel('LBL_Search...'); ?></h4>
            </div>
            <div class="sectionbody togglewrap">
                <?php echo $srchFrm->getFormHtml(); ?>
            </div>
        </section>
        <div class="card">
            <div class="card-table">
                <div class="tablewrap">
                    <div id="pageListing">
                        <?php echo Label::getLabel('LBL_Processing...'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>