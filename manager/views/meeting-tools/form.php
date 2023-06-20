<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('class', 'form form_horizontal');
$frm->setFormTagAttribute('onsubmit', 'meetingToolSetup(this); return(false);');
$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = 12;
$submitField = $frm->getField('btn_submit');
$submitField->htmlBeforeField = "<p>" . html_entity_decode(nl2br($metoolInfo)) . "<p><br>";
?>
<div class="card">
    <div class="card-head">
        <h4><?php echo Label::getLabel('LBL_MEETING_TOOL_SETUP'); ?></h4>
    </div>
    <div class="card-body">
        <?php echo $frm->getFormHtml(); ?>
    </div>
</div>