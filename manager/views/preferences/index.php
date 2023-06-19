<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class='page-alert'>
    <div class="alert alert--info">
        <span><?php echo Label::getLabel('LBL_PREFERENCES_UPDATE_NOTICE'); ?></span>
    </div>
</div>
<main class="main">
    <div class="container">
        <div class="page__title">
            <h5><?php echo Label::getLabel('LBL_MANAGE_PREFERENCES'); ?> > <?php echo Preference::getPreferenceTypeArr()[$type]; ?> </h5>
        </div>
        <div class="breadcrumb-wrap">
            <?php $this->includeTemplate('_partial/header/header-breadcrumb.php'); ?>
            <div class="action-toolbar">
                <?php if ($canEdit) { ?>
                    <a href="javascript:void(0);" onclick="preferenceForm(0, '<?php echo $type; ?>');" class="btn-primary"><?php echo Label::getLabel('LBL_ADD_NEW'); ?></a>
                <?php } ?>
                <a href="javascript:void(0);" onclick="exportCSV();" class="btn-primary"><?php echo Label::getLabel('LBL_EXPORT'); ?></a>
            </div>
        </div>
        <section class="section searchform_filter" style="display:none;">
            <div class="card-head">
                <h4> <?php echo Label::getLabel('LBL_SEARCH'); ?></h4>
            </div>
            <div class="sectionbody togglewrap">
                <?php
                $frmSearch->setFormTagAttribute('onsubmit', 'search(this); return(false);');
                $frmSearch->setFormTagAttribute('class', 'web_form');
                $frmSearch->developerTags['colClassPrefix'] = 'col-md-';
                $frmSearch->developerTags['fld_default_col'] = 4;
                $btn_clear = $frmSearch->getField('btn_clear');
                $btn_clear->addFieldTagAttribute('onclick', 'clearSearch()');
                echo $frmSearch->getFormHtml();
                ?>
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