<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$form->setFormTagAttribute('class', 'form form_horizontal');
$form->setFormTagAttribute('onsubmit', 'setupMedia(this); return false;');
$form->developerTags['colClassPrefix'] = 'col-md-';
$form->developerTags['fld_default_col'] = 12;
$langIdFld = $form->getField('lang_id');
$langIdFld->addFieldTagAttribute('class', 'language-js');
$langIdFld->addFieldTagAttribute('onChange', 'slideMediaForm(' . $slideId . ', this.value);');
$extensionLabel = Label::getLabel('LBL_ALLOWED_FILE_EXTS_{ext}');
$dimensionsLabel = Label::getLabel('LBL_PREFERRED_DIMENSIONS_{dimensions}');
?>

<div class="card-head">
    <div class="card-head-label">
        <h3 class="card-head-title"><?php echo Label::getLabel('LBL_SLIDE_IMAGE_SETUP'); ?></h3>
    </div>
</div>
<div class="form-edit-head">
    <nav class="tab tab-inline">
        <ul>
            <li><a href="javascript:void(0);" onclick="slideForm(<?php echo $slideId; ?>);"><?php echo Label::getLabel('LBL_GENERAL'); ?></a></li>
            <li><a class="active" href="javascript:void(0);" onclick="slideMediaForm(<?php echo $slideId; ?>, 0);"><?php echo Label::getLabel('LBL_MEDIA'); ?></a></li>
        </ul>
    </nav>
</div>
<div class="form-edit-body">
<?php echo $form->getFormTag(); ?>
    <div class="row">
    <?php
    foreach ($displayTypes as $type => $display) {
        $field = $form->getField('slide_image_' . $type);
        ?>
         <div class="col-md-6">
            <div class="form-group">
                <h6><?php $field->getCaption(); ?></h6>
                <span class="form-text text-muted">
                    <strong><?php echo Label::getLabel("LBL_IMAGE_DISCLAIMER") ?></strong> <?php echo str_replace('{dimensions}', $dimensions[$type], $dimensionsLabel) ?><?php echo str_replace('{ext}', $imageExts, $extensionLabel)?></span>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                    <div class="uploaded--image">
                        <img src="<?php echo  MyUtility::makeUrl('image', 'show', [$type, $slideId, Afile::SIZE_SMALL, $langId]) . '?' . time(); ?>">
                    </div>
                <br>
                <?php echo $field->getHtml(); ?>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                <div class="separator separator-dashed my-5">

                </div>
            </div>
        </div>
     <?php
    }
        ?>
        </div>
        <div class="col-md-12">
            <div class="form-group">
            <?php echo $form->getFieldHTML('btn_submit'); ?>
            </div>
        </div>

    <?php echo $form->getFieldHTML('slide_id');?>
</form>
<?php echo $form->getExternalJS(); ?>
    </div>
</div>