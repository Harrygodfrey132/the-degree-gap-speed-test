<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$searchFrm->setFormTagAttribute('onsubmit', 'searchBlogPostCategories(this); return(false);');
$searchFrm->setFormTagAttribute('class', 'web_form');
$btn_clear = $searchFrm->getField('btn_clear');
$btn_clear->addFieldTagAttribute('onclick', 'clearSearch()');
$submitBtn = $searchFrm->getField('btn_submit');
$submitBtn->developerTags['col'] = 6;
?>
<main class="main">
    <div class="container">
        <div class="page__title">
            <h5><?php echo Label::getLabel('LBL_Blog_Post_Categories'); ?> <?php echo $bpCatData['bpcategory_identifier'] ?? ''; ?></h5>
        </div>
        <div class="breadcrumb-wrap">
            <?php $this->includeTemplate('_partial/header/header-breadcrumb.php'); ?>
            <div class="action-toolbar">
                <?php if ($canEdit) { ?>
                    <a href="javascript:void(0);" onclick="addCategoryForm(0);" class="btn-primary"><?php echo Label::getLabel('LBL_ADD_NEW'); ?></a>
                <?php } ?>
                <a href="javascript:void(0);" onclick="exportCSV();" class="btn-primary"><?php echo Label::getLabel('LBL_EXPORT'); ?></a>
            </div>
        </div>


        <section class="section searchform_filter" style="display:none;">
            <div class="card-head">
                <h4><?php echo Label::getLabel('LBL_Search'); ?></h4>
            </div>
            <div class="sectionbody togglewrap">
                <?php echo $searchFrm->getFormHtml(); ?>
            </div>
        </section>
        <div class="card">
            <div class="card-table">
                <div class="tablewrap">
                    <div id="listing"><?php echo Label::getLabel('LBL_processing'); ?></div>
                </div>
            </div>
        </div>
    </div>
</main>