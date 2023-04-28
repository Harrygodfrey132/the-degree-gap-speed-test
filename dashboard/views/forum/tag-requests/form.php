<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->addFormTagAttribute('onsubmit', 'setupApprovalRequest(this); return false;');
$frm->setFormTagAttribute('class', 'form');
$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = 12;
?>
<div class="facebox-panel">
    <div class="facebox-panel__head">
        <h4><?php echo Label::getLabel('LBL_REQUEST_NEW_TAG'); ?></h4>
    </div>
    <div class="facebox-panel__body padding-bottom-0">
        <?php echo $frm->getFormHtml(); ?>
    </div>
</div>
