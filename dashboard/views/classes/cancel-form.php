<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('class', 'form');
$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = 12;
$frm->setFormTagAttribute('onsubmit', 'cancelSetup(this); return(false);');
$fld = $frm->getField('comment');
$html = '<span class="-color-primary">' . sprintf(Label::getLabel('LBL_NOTE:_REFUND_WOULD_BE_%s_PERCENT'), $refundPercentage) . '</span>';
if ($siteUserType == User::LEARNER && ($class['ordcls_discount'] > 0 || $class['ordcls_reward_discount'] > 0)) {
    $html .= '<br><span class="-color-primary color-secondary">' . Label::getLabel('LBL_NOTE_CANCEL_CLASS_DISCOUNT_ORDER_TEXT') . '</span>';
}
$fld->htmlAfterField = $html;
?>
<div class="facebox-panel">
    <div class="facebox-panel__head">
        <h4><?php echo Label::getLabel('LBL_CANCEL_CLASS'); ?></h4>
    </div>
    <div class="facebox-panel__body padding-bottom-0">
        <?php echo $frm->getFormHtml(); ?>
    </div>
</div>