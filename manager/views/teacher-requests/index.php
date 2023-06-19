<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$form->setFormTagAttribute('onsubmit', 'search(this); return(false);');
$form->setFormTagAttribute('class', 'web_form');
$form->developerTags['colClassPrefix'] = 'col-md-';
$form->developerTags['fld_default_col'] = 3;
$submitBtn = $form->getField('btn_submit');
$submitBtn->developerTags['col'] = 6;
$fld = $form->getField('btn_clear');
$fld->addFieldTagAttribute('onclick', 'clearSearch()');
?>
<script>
    var STATUS_APPROVED = <?php echo TeacherRequest::STATUS_APPROVED; ?>;
    var STATUS_CANCELLED = <?php echo TeacherRequest::STATUS_CANCELLED; ?>;
</script>
<main class="main">
    <div class="container">
        <div class="page__title">
            <h5><?php echo Label::getLabel('LBL_MANAGE_TEACHER_REQUESTS'); ?> </h5>
        </div>
        <div class="breadcrumb-wrap">
            <?php $this->includeTemplate('_partial/header/header-breadcrumb.php'); ?>
            <div class="action-toolbar">
                <a href="javascript:void(0);" onclick="exportCSV();" class="btn-primary"><?php echo Label::getLabel('LBL_EXPORT'); ?></a>
            </div>
        </div>
        <section class="section searchform_filter">
            <div class="card-head">
                <h4> <?php echo Label::getLabel('LBL_SEARCH'); ?></h4>
            </div>
            <div class="sectionbody togglewrap" style="display:none;">
                <?php echo $form->getFormHtml(); ?>
            </div>
        </section>
        <div class="card">
            <div class="card-table">
                <div class="tablewrap">
                    <div id="listing">
                        <?php echo Label::getLabel('LBL_PROCESSING'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>