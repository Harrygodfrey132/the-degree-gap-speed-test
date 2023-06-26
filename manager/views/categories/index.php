<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frmSearch->setFormTagAttribute('onsubmit', 'search(this); return(false);');
$frmSearch->setFormTagAttribute('id', 'search');
$frmSearch->setFormTagAttribute('style', 'display:none');
?>
<?php if ($canEdit) { ?>
    <div class='page-alert'>
        <div class="alert alert--info">
            <span><?php echo Label::getLabel('LBL_FEATURED_CATEGORIES_HELP_TEXT'); ?></span>
        </div>
    </div>
<?php } ?>
<main class="main">
    <div class="container">
        <div class="page__title">
            <h5><?php echo Label::getLabel('LBL_MANAGE_CATEGORIES'); ?> </h5>
        </div>
        <div class="breadcrumb-wrap">
            <?php $this->includeTemplate('_partial/header/header-breadcrumb.php'); ?>

            <?php if ($canEdit || $parentId > 0) { ?>
                <div class="action-toolbar">
                    <?php if ($parentId > 0) { ?>
                        <a href="<?php echo MyUtility::makeUrl('Categories'); ?>" class="btn btn-primary"><?php echo Label::getLabel('LBL_BACK'); ?></a>
                    <?php } ?>
                    <?php if ($canEdit) { ?>
                        <a href="javascript:void(0);" onclick="categoryForm(0, '<?php echo $siteLangId; ?>');" class="btn btn-primary"><?php echo Label::getLabel('LBL_ADD_NEW'); ?></a>
                    <?php } ?>
                    <a href="javascript:void(0);" onclick="exportCSV();" class="btn btn-primary"><?php echo Label::getLabel('LBL_EXPORT'); ?></a>
                </div>
            <?php } ?>
        </div>
        <?php echo $frmSearch->getFormHtml(); ?>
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