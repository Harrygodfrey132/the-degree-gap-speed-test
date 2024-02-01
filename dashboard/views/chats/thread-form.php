<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('onSubmit', 'setupThreadForm(this); return false;');
$frm->setFormTagAttribute('class', 'form');
$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = 12;

$sizeLabel = Label::getLabel('LBL_FILE_SIZE_SHOULD_BE_LESS_THAN_{FILE-SIZE}_MB');
$sizeLabel = str_replace('{file-size}',  MyUtility::convertBitesToMb(Afile::getAllowedUploadSize(Afile::TYPE_MESSAGE_ATTACHMENT)), $sizeLabel);
$formatsLabel = Label::getLabel('LBL_SUPPORTED_FILE_FORMATS_ARE_{file-formats}');
$formatsLabel = str_replace('{file-formats}', implode(', ', Afile::getAllowedExts(Afile::TYPE_MESSAGE_ATTACHMENT)), $formatsLabel);

$fld = $frm->getField('upload');
$fld->htmlAfterField = "<small>" . $sizeLabel . ' & ' . $formatsLabel . '</small>';

?>
<div class="modal-header">
    <h4><?php echo Label::getLabel('LBL_START_CONVERSATION'); ?></h4>
    <button type="button" class="btn-close yocoachmodalJs" data-bs-dismiss="modal" aria-label=""></button>
</div>
<div class="modal-body p-1">
    <?php echo $frm->getFormHtml(); ?>
</div>