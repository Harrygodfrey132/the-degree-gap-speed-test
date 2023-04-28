<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$form->setFormTagAttribute('class', 'web_form form_horizontal');
$form->setFormTagAttribute('onsubmit', 'setupConfig(this); return(false);');
$form->developerTags['colClassPrefix'] = 'col-md-';
$form->developerTags['fld_default_col'] = 12;
$submitField = $form->getField('btn_submit');
$submitField->htmlBeforeField = "<p>" . html_entity_decode($config['info']) . "<p><br>";
?>
<section class="section">
    <div class="sectionhead">
        <h4><?php echo Label::getLabel('LBL_FIXER_CURRENCY_CONVERSION_CONFIGURATION'); ?></h4>
    </div>
    <div class="sectionbody space">
        <div class="tabs_nav_container responsive flat">
            <div class="tabs_panel_wrap">
                <div class="tabs_panel">
                    <?php echo $form->getFormHtml(); ?>
                </div>
            </div>
        </div>
    </div>
</section>