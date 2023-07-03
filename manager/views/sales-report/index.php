<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<?php if ($isCourseRemoved == false) { ?>
    <div class='page-alert'>
        <div class="alert alert--info">
            <span><?php echo Label::getLabel('LBL_INFO_FOR_DISABLED_COURSES_STATS'); ?></span>
        </div>
    </div>
<?php } ?>
<main class="main">
    <div class='container container-fluid'>
        <div class="page__title">
            <h5><?php echo Label::getLabel('LBL_Sales_Report'); ?></h5>
        </div>
        <div class="breadcrumb-wrap">
            <?php $this->includeTemplate('_partial/header/header-breadcrumb.php'); ?>
            <div class="action-toolbar">
                <span class="-color-secondary span-right" id="regendatedtime"><?php echo $regendatedtime; ?></span>
                <a href="javascript:void(0);" onclick="regenerate();" class="btn  btn-primary"><?php echo Label::getLabel('LBL_REGENERATE'); ?></a>
                <a href="javascript:void(0);" onclick="exportCSV();" class="btn btn-primary"><?php echo Label::getLabel('LBL_EXPORT'); ?></a>
            </div>
        </div>
        <div class="card">
            <div class="card-head js--filter-trigger">
                <h4> <?php echo Label::getLabel('LBL_Search...'); ?></h4>
            </div>
            <div class="card-body js--filter-target" style="display:none;">
                <?php
                $frm->setFormTagAttribute('onsubmit', 'search(this); return(false);');
                $frm->setFormTagAttribute('class', 'form');
                $fld = $frm->getField('btn_clear');
                $fld->setFieldTagAttribute('onclick', 'clearSearch()');
                echo $frm->getFormHtml();
                ?>
            </div>
        </div>
        <div class="card">
            <div class="card-table">
                <div id="listing" class="table-responsive">
                    <div class="table-processing loaderJs">
                        <div class="spinner spinner--sm spinner--brand"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>