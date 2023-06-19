<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<main class="main">
    <div class="container">
        <div class="page__title">
            <h5><?php echo Label::getLabel('LBL_MANAGE_APP_LABELS'); ?> </h5>
        </div>
        <div class="breadcrumb-wrap">
            <?php $this->includeTemplate('_partial/header/header-breadcrumb.php'); ?>
            <?php if ($canEdit) { ?>
                <div class="action-toolbar">
                    <a href="javascript:void(0);" onclick="regenerate();" class="btn-primary"><?php echo Label::getLabel('LBL_REGENERATE'); ?></a>
                </div>
            <?php } ?>
        </div>
        <section class="section searchform_filter">
            <div class="card-head">
                <h4> <?php echo Label::getLabel('LBL_Search'); ?></h4>
            </div>
            <div class="sectionbody togglewrap" style="display:none;">
                <?php
                $frmSearch->setFormTagAttribute('onsubmit', 'searchLabels(this); return(false);');
                $frmSearch->setFormTagAttribute('id', 'frmLabelsSearch');
                $frmSearch->setFormTagAttribute('class', 'web_form');
                $frmSearch->developerTags['colClassPrefix'] = 'col-md-';
                $frmSearch->developerTags['fld_default_col'] = 6;
                $btn = $frmSearch->getField('btn_clear');
                $btn->setFieldTagAttribute('onClick', 'clearSearch()');
                echo $frmSearch->getFormHtml();
                ?>
            </div>
        </section>
        <div class="card">
            <div class="card-table">
                <div class="tablewrap">
                    <div id="listing">
                        <?php echo Label::getLabel('LBL_processing...'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>