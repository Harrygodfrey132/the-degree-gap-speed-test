<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('class', 'web_form form_horizontal');
$frm->setFormTagAttribute('onsubmit', 'updatePassword(this); return(false);');
$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = 12;
?>
<div class="card">
    <div class="card-head">
        <h4><?php echo Label::getLabel('LBL_CHANGE_PASSWORD'); ?></h4>
    </div>
    <div class="card-body">
        <div class="border-box border-box--space">
            <?php echo $frm->getFormHtml(); ?>
        </div>
    </div>
</div>