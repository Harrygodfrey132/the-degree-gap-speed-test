<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('class', 'form form_horizontal');
$frm->setFormTagAttribute('onSubmit', 'submitImportLaeblsUploadForm(); return false;');
$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = 12;
$fld = $frm->getField('import_file');
?>
<div class="card">
    <div class="card-head">
        <h4><?php echo Label::getLabel('LBL_Import_Labels'); ?></h4>
    </div>
    <div class="card-body">
        <?php echo $frm->getFormHtml(); ?>
        <div id="fileupload_div"></div>
    </div>
</div>