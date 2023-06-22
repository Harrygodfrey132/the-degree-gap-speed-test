<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$mediaFrm->setFormTagAttribute('class', 'form form_horizontal');
$mediaFrm->developerTags['colClassPrefix'] = 'col-md-';
$mediaFrm->developerTags['fld_default_col'] = 12;
$imageFile = $mediaFrm->getField('tlang_image_file');
$imageFile->addFieldTagAttribute('class', 'hide tlang_image_file');
$imageFile->addFieldTagAttribute('onChange', 'uploadImage(this, ' . $tLangId . ', ' . Afile::TYPE_TEACHING_LANGUAGES . ')');
$fld1 = $mediaFrm->getField('tlang_image');
$fld1->addFieldTagAttribute('class', 'btn btn--primary btn--sm');
$extensionLabel = Label::getLabel('LBL_ALLOWED_FILE_EXTS_{extension}');
$demensionLabel = Label::getLabel('LBL_PREFERRED_DIMENSIONS_ARE_WIDTH_{width}_&_HEIGHT_{height}');
$preferredDimensionsStr = '<span class="uploadimage--info" >' . str_replace(['{width}', '{height}'], ['240px', '240px'], $demensionLabel) . '</span>';
$preferredDimensionsStr .= '<span class="uploadimage--info" >' . str_replace('{extension}', $teachLangExt, $extensionLabel) . '</span>';
$htmlAfterField = $preferredDimensionsStr;
$htmlAfterField .= '<div id="flag-image-listing">';
if (!empty($image)) {
    $htmlAfterField .= '<div class="row g-4"><div class="col-md-4"><div class="logoWrap"><div class="logothumb"> <img src="' . MyUtility::makeUrl('image', 'show', [Afile::TYPE_TEACHING_LANGUAGES, $image['file_record_id'], Afile::SIZE_SMALL]) . '?' . time() . '" title="' . $image['file_name'] . '" alt="' . $image['file_name'] . '">';
    if ($canEdit) {
        $htmlAfterField .= '<a class="deleteLink white" href="javascript:void(0);" onclick="removeFile(' . $tLangId . ', ' . Afile::TYPE_TEACHING_LANGUAGES . ');" class="delete"><i class="ion-close-round"></i></a>';
    }
    $htmlAfterField .= '</div></div></div></div>';
}
$htmlAfterField .= '</div>';
$fld1->htmlAfterField = $htmlAfterField;
?>
<div class="card">
    <div class="card-head">
        <div class="card-head-label">
            <h3 class="card-head-title"><?php echo Label::getLabel('LBL_LANGUAGE_IMAGE'); ?></h3>
        </div>
    </div>
    <div class="card-body">
        <div class="tabs-container">
            <nav class="tab tab-inline border-bottom">
                <ul class="tabs-nav">
                    <li><a href="javascript:void(0);" onclick="form(<?php echo $tLangId; ?>);"><?php echo Label::getLabel('LBL_GENERAL'); ?></a></li>
                    <?php foreach ($languages as $langId => $langName) { ?>
                        <li><a href="javascript:void(0);" onclick="langForm(<?php echo $tLangId ?>, <?php echo $langId; ?>);"><?php echo $langName; ?></a></li>
                    <?php } ?>
                    <li><a class="active" href="javascript:void(0)" onclick="mediaForm(<?php echo $tLangId ?>);"><?php echo Label::getLabel('LBL_MEDIA'); ?></a></li>
                </ul>
            </nav>
            <div class="tabs-wrap mt-5">
                <div class="tabs_panel">
                    <?php echo $mediaFrm->getFormHtml(); ?>
                </div>
            </div>
        </div>
    </div>
</div>