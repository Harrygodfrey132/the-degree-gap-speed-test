<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('class', 'form');
$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = 12;
$frm->setFormTagAttribute('onsubmit', 'cancelSetup(this); return(false);');
if ($course['order_reward_value'] > 0 || $course['ordcrs_discount'] > 0) {
    $frm->getField('comment')->htmlAfterField = '<span class="-color-primary color-secondary">' . Label::getLabel('LBL_COURSE_DISCOUNTS_REFUND_INFO_TEXT') . '</span>';
}
?>
<div class="facebox-panel">
    <div class="facebox-panel__head">
        <h4><?php echo Label::getLabel('LBL_CANCEL_COURSE'); ?></h4>
    </div>
    <div class="facebox-panel__body padding-bottom-0">
        <?php echo $frm->getFormHtml(); ?>
    </div>
</div>