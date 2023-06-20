<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$langFrm->setFormTagAttribute('id', 'bpCat');
$langFrm->setFormTagAttribute('class', 'form form_horizontal layout--' . $formLayout);
$langFrm->setFormTagAttribute('onsubmit', 'setupCategoryLang(this); return(false);');
$langFrm->developerTags['colClassPrefix'] = 'col-md-';
$langFrm->developerTags['fld_default_col'] = 12;
?>
<div class="card">
    <div class="card-head">
        <div class="card-head-label">
            <h3 class="card-head-title"><?php echo Label::getLabel('LBL_Blog_Post_Category_Setup'); ?></h3>
        </div>
    </div>
    <div class="card-body">
        <div class="tabs-container">
            <nav class="tab tab-inline border-bottom">
                <ul class="tabs-nav">
                    <li><a href="javascript:void(0);" onclick="categoryForm(<?php echo $bpcategory_id ?>);"><?php echo Label::getLabel('LBL_General'); ?></a></li>
                    <?php
                    if ($bpcategory_id > 0) {
                        foreach ($languages as $langId => $langName) {
                    ?>
                            <li><a class="lang-form-js <?php echo ($bpcategory_lang_id == $langId) ? 'active' : '' ?>" href="javascript:void(0);" onclick="categoryLangForm(<?php echo $bpcategory_id ?>, <?php echo $langId; ?>);"><?php echo $langName; ?></a></li>
                    <?php
                        }
                    }
                    ?>
                </ul>
            </nav>
            <div class="tabs-wrap mt-5">
                <div class="tabs_panel">
                    <?php echo $langFrm->getFormHtml(); ?>
                </div>
            </div>
        </div>
    </div>
</div>