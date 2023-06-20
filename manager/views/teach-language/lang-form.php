<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$langFrm->setFormTagAttribute('class', 'form form_horizontal layout--' . $formLayout);
$langFrm->setFormTagAttribute('onsubmit', 'langSetup(this); return(false);');
$langFrm->developerTags['colClassPrefix'] = 'col-md-';
$langFrm->developerTags['fld_default_col'] = 12;
$langFld = $langFrm->getField('tlanglang_lang_id');
$langFld->addFieldTagAttribute('class', 'hide');
$langFld->setWrapperAttribute('class', 'hide');
?>
<div class="card">
    <div class="card-head">
        <div class="card-head-label">
            <h3 class="card-head-title"><?php echo Label::getLabel('LBL_TEACHING_LANGUAGE_SETUP'); ?></h3>
        </div>
    </div>
    <div class="card-body">
        <div class="tabs-container">
            <nav class="tab tab-inline border-bottom">
                <ul class="tabs-nav">
                    <li><a href="javascript:void(0);" onclick="form(<?php echo $tLangId ?>);"><?php echo Label::getLabel('LBL_GENERAL'); ?></a></li>
                    <?php foreach ($languages as $langId => $langName) { ?>
                        <li><a class="<?php echo ($lang_id == $langId) ? 'active' : '' ?>" data-id="<?php echo $langId; ?>" href="javascript:void(0);" onclick="langForm(<?php echo $tLangId ?>, <?php echo $langId; ?>);"><?php echo $langName; ?></a></li>
                    <?php } ?>
                    <li><a href="javascript:void(0);" class="media-js" onclick="mediaForm(<?php echo $tLangId ?>);"><?php echo Label::getLabel('LBL_MEDIA'); ?></a></li>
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