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
foreach ($displayTypes as $type => $display) {
    $field = $form->getField('slide_image_' . $type);
    $field->htmlAfterField = '<div id="image-listing">';
    if (!empty($images[$type])) {
        $field->htmlAfterField .= '<div class="row g-4"><div class="col-md-4"><div class="logothumb"> <img src="' . MyUtility::makeUrl('image', 'show', [$type, $slideId, Afile::SIZE_SMALL, $langId]) . '?' . time() . '"> </div></div></div>';
    }
    $field->htmlAfterField .= '</div>';
    $field->htmlAfterField .= '<div style="margin-top:15px;" >' . str_replace('{dimensions}', $dimensions[$type], $dimensionsLabel) . '</div>';
    $field->htmlAfterField .= '<div style="margin-top:15px;">' . str_replace('{ext}', $imageExts, $extensionLabel) . '</div>';
}
?>
<div class="card">
    <div class="card-head">
        <div class="card-head-label">
            <h3 class="card-head-title"><?php echo Label::getLabel('LBL_SLIDE_IMAGE_SETUP'); ?></h3>
        </div>
    </div>
    <div class="card-body">
        <div class="tabs-container">
            <nav class="tab tab-inline border-bottom">
                <ul class="tabs-nav">
                    <li><a href="javascript:void(0);" onclick="slideForm(<?php echo $slideId; ?>);"><?php echo Label::getLabel('LBL_GENERAL'); ?></a></li>
                    <li><a class="active" href="javascript:void(0);" onclick="slideMediaForm(<?php echo $slideId; ?>, 0);"><?php echo Label::getLabel('LBL_MEDIA'); ?></a></li>
                </ul>
            </nav>
            <div class="tabs-wrap mt-5">
                <div class="tabs_panel">
                    <?php echo $form->getFormHtml(); ?>
                </div>
            </div>
        </div>
    </div>
</div>