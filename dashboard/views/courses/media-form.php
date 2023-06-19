<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');

$frm->setFormTagAttribute('class', 'form');
$frm->setFormTagAttribute('onsubmit', 'setupPreviewVideo(this); return(false);');
$frm->setFormTagAttribute('id', 'frmCourses');
$crsFld = $frm->getField('course_image');
$crsFld->setFieldTagAttribute('onchange', 'setupMedia()');
// $videoFld = $frm->getField('course_preview_video');
// $videoFld->addFieldTagAttribute('onblur', 'validateVideolink(this);');
// $videoFld->addFieldTagAttribute('placeholder', Label::getLabel('LBL_VIDEO_LINK_PLACEHOLDER'));
$fld = $frm->getField('btn_submit');
$fld->setFieldTagAttribute('class', 'btn btn--primary -no-border');
// $videoId = YouTube::getVideoId($videoFld->value);

?>
<div class="page-layout">
    <div class="page-layout__small">
        <?php echo $this->includeTemplate('courses/sidebar.php', ['frm' => $frm, 'active' => 1, 'courseId' => $courseId]) ?>
    </div>
    <div class="page-layout__large">
        <div class="box-panel">
            <div class="box-panel__head">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h4><?php echo Label::getLabel('LBL_MANAGE_BASIC_DETAILS'); ?></h4>
                    </div>
                </div>
            </div>
            <div class="box-panel__body">
                <nav class="tabs tabs--line padding-left-8 padding-right-8">
                    <ul>
                        <li>
                            <a href="javascript:void(0)" onclick="generalForm();">
                                <?php echo Label::getLabel('LBL_General'); ?>
                            </a>
                        </li>
                        <li class="is-active">
                            <a href="javascript:void(0)">
                                <?php echo Label::getLabel('LBL_PHOTOS_&_VIDEOS'); ?>
                            </a>
                        </li>
                    </ul>
                </nav>
                <div class="tabs-data">
                    <div class="box-panel__container">
                        <?php echo $frm->getFormTag(); ?>
                        <div class="media-uploader">
                            <div class="media-uploader__asset">
                                <div class="media-placeholder ratio ratio--16by9">
                                    <!-- [ UPLOADED MEDIA ========= -->
                                    <?php if ($image) { ?>
                                        <div class="media-placeholder__preview">
                                            <img src="<?php echo MyUtility::makeUrl('Image', 'show', [Afile::TYPE_COURSE_IMAGE, $courseId, 'LARGE'], CONF_WEBROOT_FRONT_URL) . '?=' . time(); ?> alt="">
                                                <a href=" javascript:void(0)" class="close" onclick="removeMedia('<?php echo Afile::TYPE_COURSE_IMAGE ?>');"></a>
                                        </div>
                                    <?php } else { ?>
                                        <svg class="media-placeholder__default">
                                            <use xlink:href="<?php echo CONF_WEBROOT_DASHBOARD; ?>images/sprite.svg#placeholder-image"></use>
                                        </svg>
                                    <?php } ?>
                                    <!-- ] -->
                                </div>
                            </div>
                            <div class="media-uploader__content">
                                <h6 class="margin-bottom-4"><?php echo $crsFld->getCaption(); ?>
                                    <span class="spn_must_field">*</span>
                                </h6>
                                <p class="style-italic margin-bottom-8">
                                    <?php
                                    $lbl = Label::getLabel('LBL_COURSE_IMAGE_INFO');
                                    echo str_replace(
                                        ['{extensions}', '{dimensions}', '{filesize}'],
                                        [implode(', ', $extensions), implode('x', $dimensions), $filesize],
                                        $lbl
                                    );
                                    ?>
                                </p>
                                <button type="button" class="btn btn--primary-bordered btn--fileupload cursor-pointer">
                                    <svg class="icon icon--back margin-right-3">
                                        <use xlink:href="<?php echo CONF_WEBROOT_DASHBOARD; ?>images/sprite.svg#photo-icon"></use>
                                    </svg>
                                    <?php echo Label::getLabel('LBL_UPLOAD_FILE'); ?>
                                    <?php echo $crsFld->getHtml(); ?>
                                </button>
                            </div>
                        </div>
                        <?php echo $frm->getFieldHtml('course_id'); ?>
                        </form>
                        <?php echo $frm->getExternalJS(); ?>

                        <div class="media-uploader">
                            <div class="media-uploader__asset">
                                <div class="media-placeholder ratio ratio--16by9">
                                    <div class="media-placeholder__preview videoPreviewJs" style="display:<?php echo !empty($videoUrl) ? 'block' : 'none'; ?>">
                                        <!-- <div id="YTPlayerJs"></div> -->
                                        <iframe src="<?php echo $videoUrl; ?>" style="border:0;width:375px;height:211px" allow="encrypted-media" allowfullscreen></iframe>
                                        <!-- [ DEFAULT ICON ========= -->
                                        <a href="javascript:void(0)" class="close" onclick="removeMedia();"></a>
                                    </div>
                                    <svg class="media-placeholder__default videoDefaultJs" style="display:<?php echo empty($videoUrl) ? 'block' : 'none'; ?>">
                                        <use xlink:href="<?php echo CONF_WEBROOT_DASHBOARD ?>images/sprite.svg#placeholder-video"></use>
                                    </svg>
                                    <!-- ] -->
                                </div>
                            </div>
                            <div class="media-uploader__content">
                                <h6 class="margin-bottom-4">
                                    <?php echo Label::getLabel('LBL_COURSE_PREVIEW_VIDEO'); ?>
                                    <span class="spn_must_field">*</span>
                                </h6>
                                <p class="style-italic margin-bottom-8">
                                    <?php
                                    echo Label::getLabel('LBL_COURSE_PREVIEW_VIDEO_INFO');
                                    echo Label::getLabel('LBL_LEARN_HOW_TO_MAKE_YOURS_AWESOME!');
                                    ?>
                                </p>
                                <form name="frmVideo" id="frmVideo" action="<?php echo MyUtility::makeUrl('Courses', 'setupVideo'); ?>" method="post" enctype="multipart/form-data">
                                    <button type="button" class="btn btn--primary-bordered btn--fileupload cursor-pointer">
                                        <svg class="icon icon--back margin-right-3">
                                            <use xlink:href="<?php echo CONF_WEBROOT_DASHBOARD; ?>images/sprite.svg#video-camera"></use>
                                        </svg>
                                        <?php echo Label::getLabel('LBL_UPLOAD_VIDEO'); ?>
                                        <input type="file" onchange="uploadVideo(this);" name="file" />
                                        <?php echo $frm->getFieldHtml('course_id'); ?>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>