<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$form->setFormTagAttribute('class', 'form form_horizontal');
$form->setFormTagAttribute('onsubmit', 'setupConfig(this); return(false);');
$form->developerTags['colClassPrefix'] = 'col-md-';
$form->developerTags['fld_default_col'] = 12;
$submitField = $form->getField('btn_submit');
$submitField->htmlBeforeField = "<p>" . html_entity_decode($config['info']) . "<p><br>";
?>
<div class="card">
    <div class="card-head">
        <h4><?php echo Label::getLabel('LBL_FIXER_CURRENCY_CONVERSION_CONFIGURATION'); ?></h4>
    </div>
    <div class="card-body">
        <?php echo $form->getFormHtml(); ?>
    </div>
</div>