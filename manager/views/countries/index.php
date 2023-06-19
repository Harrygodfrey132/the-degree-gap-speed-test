<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$search->setFormTagAttribute('onsubmit', 'searchCountry(this); return(false);');
$search->setFormTagAttribute('id', 'frmSearch');
$search->setFormTagAttribute('class', 'web_form');
$search->developerTags['colClassPrefix'] = 'col-md-';
$search->developerTags['fld_default_col'] = 4;
$search->getField('keyword')->addFieldtagAttribute('class', 'search-input');
$search->getField('btn_clear')->addFieldtagAttribute('onclick', 'clearSearch();');
?>
<main class="main">
    <div class="container">
        <div class="page__title">
            <h5><?php echo Label::getLabel('LBL_Manage_Countries'); ?> </h5>
        </div>
        <div class="breadcrumb-wrap">
            <?php $this->includeTemplate('_partial/header/header-breadcrumb.php'); ?>
            <div class="action-toolbar">
                <a href="javascript:void(0);" onclick="exportCSV();" class="btn-primary"><?php echo Label::getLabel('LBL_EXPORT'); ?></a>
            </div>
        </div>
        <section class="section searchform_filter">
            <div class="card-head">
                <h4> <?php echo Label::getLabel('LBL_Search...'); ?></h4>
            </div>
            <div class="sectionbody togglewrap" style="display:none;">
                <?php echo $search->getFormHtml(); ?>
            </div>
        </section>
        <div class="card">
            <div class="card-table">
                <div class="tablewrap">
                    <div id="listing"> <?php echo Label::getLabel('LBL_Processing...'); ?> </div>
                </div>
            </div>
        </div>
    </div>
</main>