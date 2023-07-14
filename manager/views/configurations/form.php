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

<div class="card-head py-0">
    <?php if (in_array($frmType, Configurations::getLangTypeForms())) { ?>
        <nav class="tab tab-inline">
            <ul>
                <?php if ($frmType != Configurations::FORM_MEDIA_AND_LOGOS) { ?>
                    <li><a href="javascript:void(0)" class="<?php echo ($lang_id == 0) ? 'active' : ''; ?>" onClick="getForm(<?php echo $frmType; ?>, '<?php echo $tbid; ?>')">Basic</a></li>
                <?php } ?>
                <?php foreach ($languages as $langId => $langName) { ?>
                    <li><a href="javascript:void(0);" class="lang-form-js <?php echo ($lang_id == $langId) ? 'active' : ''; ?>" onClick="getLangForm(<?php echo $frmType; ?>,<?php echo $langId; ?>, '<?php echo $tbid; ?>')"><?php echo $langName; ?></a></li>
                <?php } ?>
            </ul>
        </nav>
    <?php } ?>
</div>

<?php if ($frmType != Configurations::FORM_MEDIA_AND_LOGOS) { ?>
    <div class="card-body">
        <?php echo $frm->getFormHtml(); ?>
    </div>
<?php } ?>
</div>

<?php
if ($frmType == Configurations::FORM_MEDIA_AND_LOGOS) {
    $isCourseEnabled = Course::isEnabled();
    $frm->developerTags['fld_default_col'] = '12';
    $fronLogo = $frm->getField('front_logo');

    $faviconFld = $frm->getField('favicon');
    $blogImg = $frm->getField('blog_img');
    $lessonImg = $frm->getField('lesson_img');
    $applyToTeachImage = $frm->getField('apply_to_teach_banner');

?>
    <div class="card-body">
        <?php echo $frm->getFormTag(); ?>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <h6><?php echo $fronLogo->getCaption(); ?></h6>
                    <span class="form-text text-muted">
                        <strong> <?php echo Label::getLabel("LBL_IMAGE_DISCLAIMER") ?>:</strong> <?php echo str_replace(['{width}', '{height}'], ['200', '100'], Label::getLabel('LBL_For_best_view_width_{width}px_and_height_{height}px')) ?></span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <?php $logoImg = MyUtility::makeFullUrl('Image', 'show', [Afile::TYPE_FRONT_LOGO, 0, Afile::SIZE_SMALL, $lang_id]) . '?' . time(); ?>

                    <?php $logoImg =  MyUtility::getLogo($lang_id); ?>
                    <div class="uploaded--image">
                        <?php echo $logoImg; ?>
                        <?php if (!empty($mediaData[Afile::TYPE_FRONT_LOGO])) { ?>
                        <a class="remove--img" href="javascript:void(0);" onclick="removeMedia(' <?php echo Afile::TYPE_FRONT_LOGO ?>', '<?php echo $lang_id ?>', this);">
                            <i class="ion-close-round"></i>
                        </a>
                    <?php } ?>

                    </div>
                    </br>
                    <?php echo $fronLogo->getHtml(); ?>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <div class="separator separator-dashed my-5">

                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <h6><?php echo $faviconFld->getCaption(); ?></h6>
                    <span class="form-text text-muted">
                        <strong> <?php echo Label::getLabel("LBL_IMAGE_DISCLAIMER") ?>:</strong> <?php echo str_replace(['{width}', '{height}'], ['200', '100'], Label::getLabel('LBL_For_best_view_width_{width}px_and_height_{height}px')) ?></span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">

                    <?php $img =  MyUtility::getFavicon($lang_id) . '?' . time(); ?>
                        <div class="uploaded--image">
                            <img src=" <?php echo $img; ?>">
                            <?php if (!empty($mediaData[Afile::TYPE_FAVICON])) {

                       ?>
                       <a class="remove--img" href="javascript:void(0);" onclick="removeMedia(' <?php echo Afile::TYPE_FAVICON ?>', '<?php echo $lang_id ?>', this);">
                              <i class="ion-close-round"></i>
                          </a>
                    <?php } ?>

                        </div>

                    </br>
                    <?php echo $faviconFld->getHtml(); ?>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <div class="separator separator-dashed my-5">

                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <h6><?php echo $blogImg->getCaption(); ?></h6>
                    <span class="form-text text-muted">
                        <strong> <?php echo Label::getLabel("LBL_IMAGE_DISCLAIMER") ?>:</strong> <?php echo  sprintf(Label::getLabel('LBL_Dimensions_%s'), '2000*600'); ?></span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <?php $img =  MyUtility::makeFullUrl('Image', 'show', [Afile::TYPE_BLOG_PAGE_IMAGE, 0, Afile::SIZE_SMALL, $lang_id]) . '?' . time(); ?>
                        <div class="uploaded--image">
                            <img src=" <?php echo $img; ?>">
                            <?php if (!empty($mediaData[Afile::TYPE_BLOG_PAGE_IMAGE])) {
                                $img =  MyUtility::makeFullUrl('Image', 'show', [Afile::TYPE_BLOG_PAGE_IMAGE, 0, Afile::SIZE_SMALL, $lang_id]) . '?' . time(); ?>
                                <a class="remove--img" href="javascript:void(0);" onclick="removeMedia(' <?php echo Afile::TYPE_BLOG_PAGE_IMAGE ?>', '<?php echo $lang_id ?>', this);">
                                <i class="ion-close-round"></i>
                                </a>
                            <?php } ?>
                        </div>
                    </br>
                    <?php echo $blogImg->getHtml(); ?>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <div class="separator separator-dashed my-5">

                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <h6><?php echo $blogImg->getCaption(); ?></h6>
                    <span class="form-text text-muted">
                        <strong> <?php echo Label::getLabel("LBL_IMAGE_DISCLAIMER") ?>:</strong> <?php echo  sprintf(Label::getLabel('LBL_Dimensions_%s'), '2000*600'); ?></span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                        <?php
                             $img =  MyUtility::makeFullUrl('Image', 'show', [Afile::TYPE_LESSON_PAGE_IMAGE, 0, Afile::SIZE_SMALL, $lang_id]) . '?' . time();
                         ?>
                        <div class="uploaded--image">
                            <img src=" <?php echo $img; ?>">
                            <?php if (!empty($mediaData[Afile::TYPE_LESSON_PAGE_IMAGE])) {
                                 ?>
                                <a class="remove--img" href="javascript:void(0);" onclick="removeMedia(' <?php echo Afile::TYPE_LESSON_PAGE_IMAGE ?>', '<?php echo $lang_id ?>', this);">
                                        <i class="ion-close-round"></i>
                                    </a>
                            <?php } ?>
                        </div>
                    </br>
                    <?php echo $lessonImg->getHtml(); ?>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <div class="separator separator-dashed my-5">

                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <h6><?php echo $applyToTeachImage->getCaption(); ?></h6>
                    <span class="form-text text-muted">
                        <strong> <?php echo Label::getLabel("LBL_IMAGE_DISCLAIMER") ?>:</strong> <?php echo  sprintf(Label::getLabel('LBL_Dimensions_%s'), '2000*900'); ?></span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                        <?php $img = MyUtility::makeFullUrl('Image', 'show', [Afile::TYPE_APPLY_TO_TEACH_BANNER, 0, Afile::SIZE_SMALL, $lang_id]) . '?' . time();  ?>
                        <div class="uploaded--image">
                            <img src=" <?php echo $img ?>">
                            <?php if (!empty($mediaData[Afile::TYPE_APPLY_TO_TEACH_BANNER])) {?>
                                <a class="remove--img" href="javascript:void(0);" onclick="removeMedia(' <?php echo Afile::TYPE_APPLY_TO_TEACH_BANNER ?>', '<?php echo $lang_id ?>', this);">
                                        <i class="ion-close-round"></i>
                                    </a>
                            <?php }?>
                        </div>
                    </br>
                    <?php echo $applyToTeachImage->getHtml(); ?>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <div class="separator separator-dashed my-5">

                    </div>
                </div>
            </div>
            <?php if ($isCourseEnabled) {
                $certLogoFld = $frm->getField('certificate_logo');
            ?>
                <div class="col-md-6">
                    <div class="form-group">
                        <h6><?php echo $certLogoFld->getCaption(); ?></h6>
                        <span class="form-text text-muted">
                            <strong> <?php echo Label::getLabel("LBL_IMAGE_DISCLAIMER") ?>:</strong> <?php echo  sprintf(Label::getLabel('LBL_Dimensions_%s'), '140*47'); ?></span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                            <?php $img = MyUtility::makeFullUrl('Image', 'show', [Afile::TYPE_CERTIFICATE_LOGO, 0, Afile::SIZE_SMALL, $lang_id]) . '?' . time(); ?>
                            <div class="uploaded--image">
                                <img src=" <?php echo MyUtility::makeFullUrl('Image', 'show', [Afile::TYPE_CERTIFICATE_LOGO, 0, Afile::SIZE_SMALL, $lang_id]) . '?' . time(); ?>">
                                <?php if (!empty($mediaData[Afile::TYPE_CERTIFICATE_LOGO])) {?>
                                    <a class="remove--img" href="javascript:void(0);" onclick="removeMedia(' <?php echo Afile::TYPE_CERTIFICATE_LOGO ?>', '<?php echo $lang_id ?>', this);">
                                            <i class="ion-close-round"></i>
                                    </a>
                                <?php } ?>

                            </div>
                        </br>
                        <?php echo $certLogoFld->getHtml(); ?>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <div class="separator separator-dashed my-5">

                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
        <?php
        echo  $frm->getFieldHTML('lang_id');
        echo $frm->getFieldHTML('form_type');
        ?>
        </form>
    </div>
    <?php echo $frm->getExternalJS(); ?>
<?php } ?>