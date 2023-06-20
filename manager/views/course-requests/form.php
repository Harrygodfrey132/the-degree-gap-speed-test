<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('class', 'form form_horizontal');
$frm->setFormTagAttribute('onsubmit', 'updateStatus(this); return(false);');
$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = 12;
$fld = $frm->getField('coapre_status');
$fld->setFieldTagAttribute('onChange', 'showHideCommentBox(this.value);');
$fld = $frm->getField('coapre_remark');
$fld->setWrapperAttribute('id', 'remarkField');
?>
<div class="card">
    <div class="card-head">
        <h4><?php echo Label::getLabel('LBL_UPDATE_STATUS'); ?></h4>
    </div>
    <div class="card-body">
        <?php echo $frm->getFormHtml(); ?>
    </div>
</div>