<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frmSearch->setFormTagAttribute('onsubmit', 'search(this); return(false);');
$frmSearch->setFormTagAttribute('id', 'search');
$frmSearch->setFormTagAttribute('class', 'web_form');
$btn = $frmSearch->getField('btn_clear');
$btn->setFieldTagAttribute('onClick', 'clearSearch()');
$fld = $frmSearch->getField('keyword');
$fld->addFieldTagAttribute('placeholder', Label::getLabel('LBL_SEARCH_BY_TITLE_OR_SUBTITLE'));
?>
<main class="main">
    <div class="container">
        <div class="page__title">
            <h5><?php echo Label::getLabel('LBL_MANAGE_COURSE_APPROVAL_REQUESTS'); ?> </h5>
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
<script>
    var REQUEST_DECLINED = "<?php echo Course::REQUEST_DECLINED ?>";
</script>