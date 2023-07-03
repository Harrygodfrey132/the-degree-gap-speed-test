<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('class', 'form form_horizontal layout--' . $formLayout);
$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = '12';
if ($lang_id > 0) {
    $frm->setFormTagAttribute('onsubmit', 'setupLang(this); return(false);');
} else {
    $frm->setFormTagAttribute('onsubmit', 'setup(this); return(false);');
}
if (!$canEdit || $frmType == Configurations::FORM_MEDIA_AND_LOGOS) {
    $submitBtn = $frm->getField('btn_submit');
    if (!empty($submitBtn)) {
        $frm->removeField($submitBtn);
    }
    $langDataBtn = $frm->getField('update_langs_data');
    if (!empty($langDataBtn)) {
        $frm->removeField($langDataBtn);
    }
}
$tbid = isset($tabId) ? $tabId : 'tabs_' . $frmType;
switch ($frmType) {
    case Configurations::FORM_COMMON_SETTINGS:
        $registrationApproval = $frm->getField('CONF_ADMIN_APPROVAL_REGISTRATION');
        $registrationApproval->setFieldTagAttribute('id', 'registrationApproval');
        $registrationApproval->setFieldTagAttribute('class', 'registration-js');
        $registrationVerification = $frm->getField('CONF_EMAIL_VERIFICATION_REGISTRATION');
        $registrationVerification->setFieldTagAttribute('id', 'registrationVerification');
        $registrationVerification->setFieldTagAttribute('class', 'registration-js');
        $autoRegistration = $frm->getField('CONF_AUTO_LOGIN_REGISTRATION');
        $autoRegistration->setFieldTagAttribute('id', 'autoRegistration');
        $autoRegistration->setFieldTagAttribute('class', 'registration-js');
        $courseEnable = $frm->getField('CONF_ENABLE_COURSES');
        $courseEnable->setFieldTagAttribute('onchange', 'checkCourses(this)');
        $courseEnable->setFieldTagAttribute('id', 'confEnableCoursesJs');
        break;
    case Configurations::FORM_MEDIA_AND_LOGOS:
        $isCourseEnabled = Course::isEnabled();
        $frm->developerTags['fld_default_col'] = '6';
        $desktopLogoFld = $frm->getField('front_logo');
        if ($isCourseEnabled) {
            $certLogoFld = $frm->getField('certificate_logo');
        }
        $faviconFld = $frm->getField('favicon');
        $blogImg = $frm->getField('blog_img');
        $lessonImg = $frm->getField('lesson_img');
        $applyToTeachImage = $frm->getField('apply_to_teach_banner');
        if ($canEdit) {
            $desktopLogoFld->htmlAfterField = str_replace(['{width}', '{height}'], ['200', '100'], Label::getLabel('LBL_For_best_view_width_{width}px_and_height_{height}px'));
            if ($isCourseEnabled) {
                $certLogoFld->htmlAfterField = sprintf(Label::getLabel('LBL_Dimensions_%s'), '140*47');
            }
            $faviconFld->htmlAfterField = str_replace(['{dimensions}', '{ext}'], ['16*16', '.ico'], Label::getLabel('LBL_FAV_DIMENSIONS_{dimensions}_AND_EXTENSION_{ext}'));
            $blogImg->htmlAfterField = sprintf(Label::getLabel('LBL_Dimensions_%s'), '2000*600');
            $lessonImg->htmlAfterField = sprintf(Label::getLabel('LBL_Dimensions_%s'), '2000*900');
            $applyToTeachImage->htmlAfterField = sprintf(Label::getLabel('LBL_Dimensions_%s'), '2000*900');
        } else {
            $desktopLogoFld->setFieldTagAttribute('class', 'hide');
            if ($isCourseEnabled) {
                $certLogoFld->setFieldTagAttribute('class', 'hide');
            }
            $faviconFld->setFieldTagAttribute('class', 'hide');
            $lessonImg->setFieldTagAttribute('class', 'hide');
            $blogImg->setFieldTagAttribute('class', 'hide');
            $applyToTeachImage->setFieldTagAttribute('class', 'hide');
        }
        if (!empty($mediaData[Afile::TYPE_FRONT_LOGO])) {
            $desktopLogoFld->htmlAfterField .= '<div class="uploaded--image">';
            $desktopLogoFld->htmlAfterField .= MyUtility::getLogo($lang_id);
            if ($canEdit) {
                $desktopLogoFld->htmlAfterField .= '<a  class="remove--img" href="javascript:void(0);" onclick="removeMedia(' . Afile::TYPE_FRONT_LOGO . ', ' . $lang_id . ', this);" ><i class="ion-close-round"></i></a>';
            }
            $desktopLogoFld->htmlAfterField .= '</div><br>';
        }
        if ($isCourseEnabled) {
            if (!empty($mediaData[Afile::TYPE_CERTIFICATE_LOGO])) {
                $certLogoFld->htmlAfterField .= '<div class="uploaded--image"><img src="' . MyUtility::makeFullUrl('Image', 'show', [Afile::TYPE_CERTIFICATE_LOGO, 0, Afile::SIZE_MEDIUM, $lang_id]) . '?' . time() . '"> ';
                if ($canEdit) {
                    $certLogoFld->htmlAfterField .= '<a  class="remove--img" href="javascript:void(0);" onclick="removeMedia(' . Afile::TYPE_CERTIFICATE_LOGO . ', ' . $lang_id . ', this);" ><i class="ion-close-round"></i></a>';
                }
                $certLogoFld->htmlAfterField .= '</div><br>';
            }
        }
        if (!empty($mediaData[Afile::TYPE_FAVICON])) {
            $faviconFld->htmlAfterField .= '<div class="uploaded--image"><img src="' . MyUtility::getFavicon($lang_id) . '?' . time() . '"> ';
            if ($canEdit) {
                $faviconFld->htmlAfterField .= '<a  class="remove--img" href="javascript:void(0);" onclick="removeMedia(' . Afile::TYPE_FAVICON . ', ' . $lang_id . ', this);" ><i class="ion-close-round"></i></a>';
            }
            $faviconFld->htmlAfterField .= '</div><br>';
        }
        if (!empty($mediaData[Afile::TYPE_BLOG_PAGE_IMAGE])) {
            $blogImg->htmlAfterField .= '<div class="uploaded--image" style="width:100%"><img src="' . MyUtility::makeFullUrl('Image', 'show', [Afile::TYPE_BLOG_PAGE_IMAGE, 0, Afile::SIZE_SMALL, $lang_id]) . '?' . time() . '">';
            if ($canEdit) {
                $blogImg->htmlAfterField .= '<a class="remove--img" href="javascript:void(0);" onclick="removeMedia(' . Afile::TYPE_BLOG_PAGE_IMAGE . ', ' . $lang_id . ', this);" ><i class="ion-close-round"></i></a>';
            }
            $blogImg->htmlAfterField .= '</div><br>';
        }
        if (!empty($mediaData[Afile::TYPE_APPLY_TO_TEACH_BANNER])) {
            $applyToTeachImage->htmlAfterField .= '<div class="uploaded--image" style="width:100%"><img src="' . MyUtility::makeFullUrl('Image', 'show', [Afile::TYPE_APPLY_TO_TEACH_BANNER, 0, Afile::SIZE_SMALL, $lang_id]) . '?' . time() . '">';
            if ($canEdit) {
                $applyToTeachImage->htmlAfterField .= '<a class="remove--img" href="javascript:void(0);" onclick="removeMedia(' . Afile::TYPE_APPLY_TO_TEACH_BANNER . ', ' . $lang_id . ', this);" ><i class="ion-close-round"></i></a>';
            }
            $applyToTeachImage->htmlAfterField .= '</div><br>';
        }
        if (!empty($mediaData[Afile::TYPE_LESSON_PAGE_IMAGE])) {
            $lessonImg->htmlAfterField .= '<div class="uploaded--image" style="width:100%"><img src="' . MyUtility::makeFullUrl('Image', 'show', [Afile::TYPE_LESSON_PAGE_IMAGE, 0, Afile::SIZE_SMALL, $lang_id]) . '?' . time() . '">';
            if ($canEdit) {
                $lessonImg->htmlAfterField .= '<a class="remove--img" href="javascript:void(0);" onclick="removeMedia(' . Afile::TYPE_LESSON_PAGE_IMAGE . ', ' . $lang_id . ', this);"><i class="ion-close-round"></i></a>';
            }
            $lessonImg->htmlAfterField .= '</div><br>';
        }
        break;
    case Configurations::FORM_THIRD_PARTY_APIS:
        $googleClientJson = $frm->getField('CONF_GOOGLE_CLIENT_JSON');
        if ($isGoogleAuthSet) {
            if (empty($accessToken)) {
                $googleClientJson->htmlAfterField = '<p class="margin-bottom-0 color-secondary">' . Label::getLabel("LBL_GOOGLE_CREDENTIALS_NOT_AUTHORIZED") . ' <a  href="javascript:void(0);" onclick="googleAuthorize();">' . Label::getLabel("LBL_CLICK_HERE_TO_AUTHORIZED") . '</a>' . '</span>';
            } else {
                $googleClientJson->htmlAfterField = '<p class="margin-bottom-0 color-secondary">' . Label::getLabel('LBL_GOOGLE_CREDENTIALS_ALREADY_AUTHORIZED') . '</span>';
            }
        }
        break;
    case Configurations::FORM_DASHBOARD_CLASSES:
        $fld = $frm->getField('CONF_GROUP_CLASS_DURATION');
        $fld->setWrapperAttribute('class', 'form__list--check');
        break;
    case Configurations::FORM_PWA_SETTINGS:
        if (empty($iconData)) {
            $frm->getField('icon')->requirement->setRequired();
        } else {
            $icon_img_fld = $frm->getField('icon_img');
            $icon_img_fld->value = '<img src="' . MyUtility::makeUrl('Image', 'show', [Afile::TYPE_PWA_APP_ICON, 0, Afile::SIZE_SMALL]) . '?' . time() . '" alt="' . Label::getLabel('LBL_App Icon') . '" style="height:80px;border:1px solid #AAA;">';
        }
        $frm->setFormTagAttribute('class', 'form form_horizontal');
        $frm->developerTags = ['colClassPrefix' => 'col-md-', 'fld_default_col' => 12];
        $frm->getField('pwa_settings[background_color]')->overrideFldType('color');
        $frm->getField('pwa_settings[theme_color]')->overrideFldType('color');
        break;
}
?>

<div class="card-body">
    <?php if (in_array($frmType, Configurations::getLangTypeForms())) { ?>
        <nav class="tab tab-inline border-bottom px-4 mb-5">
            <ul class="tabs-nav innerul">
                <?php if ($frmType != Configurations::FORM_MEDIA_AND_LOGOS) { ?>
                    <li><a href="javascript:void(0)" class="<?php echo ($lang_id == 0) ? 'active' : ''; ?>" onClick="getForm(<?php echo $frmType; ?>, '<?php echo $tbid; ?>')">Basic</a></li>
                <?php } ?>
                <?php foreach ($languages as $langId => $langName) { ?>
                    <li><a href="javascript:void(0);" class="lang-form-js <?php echo ($lang_id == $langId) ? 'active' : ''; ?>" onClick="getLangForm(<?php echo $frmType; ?>,<?php echo $langId; ?>, '<?php echo $tbid; ?>')"><?php echo $langName; ?></a></li>
                <?php } ?>
            </ul>
        </nav>
    <?php } ?>
    <div class="tabs-wrap">
        <?php echo $frm->getFormHtml(); ?>
    </div>
</div>