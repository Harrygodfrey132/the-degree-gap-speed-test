<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('class', 'form ');
$frm->setFormTagAttribute('onsubmit', 'reportSetup(this); return(false);');
$fld = $frm->getField('btn_submit');
$fld->setFieldTagAttribute('class', 'btn btn-primary');
$fld = $frm->getField('rep_reason');
$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = 12;
?>
<div class="facebox-panel">
    <div class="facebox-panel__head">
        <h4><?php echo Label::getLabel('LBL_Forum_Report_Question_As_Spam'); ?></h4>
    </div>
    <div class="facebox-panel__body">
        <?php echo $frm->getFormHtml(); ?>
    </div>
</div>