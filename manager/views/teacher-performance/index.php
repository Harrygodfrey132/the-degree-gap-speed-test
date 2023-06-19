<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$srchFrm->setFormTagAttribute('onsubmit', 'search(this); return(false);');
$srchFrm->setFormTagAttribute('class', 'web_form');
$srchFrm->developerTags['colClassPrefix'] = 'col-md-';
$srchFrm->developerTags['fld_default_col'] = 3;
($srchFrm->getField('btn_clear'))->addFieldTagAttribute('onclick', 'clearSearch()');
?>
<?php if ($isCourseRemoved == false) { ?>
    <div class='page-alert'>
        <div class="alert alert--info">
            <span><?php echo Label::getLabel('LBL_INFO_FOR_DISABLED_COURSES_STATS'); ?></span>
        </div>
    </div>
<?php } ?>
<main class="main">
    <div class="container">
        <div class="page__title">
            <h5><?php echo Label::getLabel('LBL_TEACHER_PERFORMANCE'); ?></h5>
        </div>
        <div class="breadcrumb-wrap">
            <?php $this->includeTemplate('_partial/header/header-breadcrumb.php'); ?>
            <div class="action-toolbar">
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
                    <div id="listing"><?php echo Label::getLabel('LBL_Processing...'); ?></div>
                </div>
            </div>
        </div>
    </div>
</main>