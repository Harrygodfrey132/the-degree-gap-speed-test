<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('id', 'bpCat');
$frm->setFormTagAttribute('class', 'form form_horizontal');
$frm->setFormTagAttribute('onsubmit', 'setupCategory(this); return(false);');
$identiFierFld = $frm->getField('bpcategory_identifier');
$identiFierFld->setFieldTagAttribute('onkeyup', "Slugify(this.value,'seourl_custom','bpcategory_id');getSlugUrl($(\"#seourl_custom\"),$(\"#seourl_custom\").val(),'','pre',true)");
$IDFld = $frm->getField('bpcategory_id');
$IDFld->setFieldTagAttribute('id', "bpcategory_id");
$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = 12;
?>
<div class="card">
    <div class="card-head">
        <div class="card-head-label">
            <h3 class="card-head-title"><?php echo Label::getLabel('LBL_BLOG_POST_CATEGORY_SETUP'); ?></h3>
        </div>
    </div>
    <div class="card-body">
        <div class="tabs-container">
            <nav class="tab tab-inline border-bottom">
                <ul class="tabs-nav">
                    <li><a class="active" href="javascript:void(0)" onclick="categoryForm(<?php echo $bpcategory_id ?>);"><?php echo Label::getLabel('LBL_General'); ?></a></li>
                    <?php
                    $inactive = ($bpcategory_id == 0) ? 'fat-inactive' : '';
                    foreach ($languages as $langId => $langName) {
                    ?>
                        <li class="<?php echo $inactive; ?>"><a href="javascript:void(0);" <?php if ($bpcategory_id > 0) { ?> onclick="categoryLangForm(<?php echo $bpcategory_id ?>, <?php echo $langId; ?>);" <?php } ?>><?php echo $langName; ?></a></li>
                    <?php } ?>
                </ul>
            </nav>
            <div class="tabs-wrap mt-5">
                <div class="tabs_panel">
                    <?php echo $frm->getFormHtml(); ?>
                </div>
            </div>
        </div>
    </div>
</div>