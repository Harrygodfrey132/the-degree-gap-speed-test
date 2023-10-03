<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$yesNoArr = AppConstant::getYesNoArr();
?>

<div class="card-head">
    <div class="card-head-label">
        <h3 class="card-head-title">
            <?php echo Label::getLabel('LBL_COURSE_DETAIL'); ?>
        </h3>
    </div>
<<<<<<< HEAD
</div>
<div class="form-edit-body p-0">
    <div class="table-group mb-1">
        <div class="table-group-head">
            <h6 class="mb-0"><?php echo Label::getLabel('LBL_BASIC_DETAILS'); ?></h6>
        </div>
        <div class="table-group-body">
            <table class="table table-coloum">
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_TITLE'); ?></th>
                    <td><?php echo $courseData['course_title']; ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_SUB_TITLE'); ?></th>
                    <td><?php echo $courseData['course_subtitle']; ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_TEACHER_NAME'); ?></th>
                    <td><?php echo $courseData['teacher_first_name'] . ' ' . $courseData['teacher_last_name']; ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_DURATION'); ?></th>
                    <td><?php echo CommonHelper::convertDuration($courseData['course_duration']); ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_CATEGORY'); ?></th>
                    <td><?php echo $courseData['cate_name']; ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_SUB_CATEGORY'); ?></th>
                    <td><?php echo empty($courseData['subcate_name']) ? Label::getLabel('LBL_NA') : $courseData['subcate_name']; ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_LEVEL'); ?></th>
                    <td><?php echo Course::getCourseLevels($courseData['course_level']); ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_LANGUAGE'); ?></th>
                    <td><?php echo $courseData['course_clang_name']; ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_STATUS'); ?></th>
                    <td><?php echo Course::getStatuses($courseData['course_status']); ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_PRICE'); ?></th>
                    <td><?php echo CourseUtility::formatMoney($courseData['course_price']); ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_PUBLISHED_ON'); ?></th>
                    <td><?php echo MyDate::formatDate($courseData['coapre_updated']); ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_SECTIONS'); ?></th>
                    <td><?php echo $courseData['course_sections']; ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_LECTURES'); ?></th>
                    <td><?php echo $courseData['course_lectures']; ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_REVIEWS'); ?></th>
                    <td><?php echo $courseData['course_reviews']; ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_STUDENTS'); ?></th>
                    <td><?php echo $courseData['course_students']; ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_CERTIFICATE'); ?></th>
                    <td><?php echo AppConstant::getYesNoArr()[$courseData['course_certificate']]; ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_RATINGS'); ?></th>
                    <td><?php echo $courseData['course_ratings']; ?></td>
                </tr>
            </table>
        </div>
    </div>
    <div class="table-group">
        <div class="table-group-head">
            <h6 class="mb-0"><?php echo Label::getLabel('LBL_OTHER_DETAILS'); ?></h6>
        </div>
        <div class="table-group-body">
            <table class="table table-coloum">
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_PREVIEW_VIDEO'); ?></th>
                    <td>
                        <?php if (!empty($courseData['course_preview_video'])) { ?>
                            <a href="<?php echo $courseData['course_preview_video']; ?>" target="_blank">
                                <?php echo $courseData['course_preview_video']; ?>
                            </a>
                        <?php } else { ?>
                            <?php echo Label::getLabel('LBL_NA'); ?>
                        <?php } ?>
                    </td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_DESCRIPTION'); ?></th>
                    <td>
                        <div class="editor-content iframe-content">
                            <iframe onload="resetIframe(this);" src="<?php echo MyUtility::makeUrl('Courses', 'frame', [$courseData['course_id']]); ?>" style="border:none; width:100%; height:30px;"></iframe>
=======
    <div class="sectionbody space">
        <div class="add border-box border-box--space">
            <div class="repeatedrow">
                <form class="web_form form_horizontal">
                    <div class="row">
                        <div class="col-md-12">
                            <h3><i class="ion-ios-paper icon"></i> <?php echo Label::getLabel('LBL_BASIC_DETAILS'); ?></h3>
                        </div>
                    </div>
                    <div class="rowbody">
                        <div class="listview">
                            <dl class="list">
                                <dt><?php echo Label::getLabel('LBL_TITLE'); ?></dt>
                                <dd><?php echo $courseData['course_title']; ?></dd>
                            </dl>
                            <dl class="list">
                                <dt><?php echo Label::getLabel('LBL_SUB_TITLE'); ?></dt>
                                <dd><?php echo $courseData['course_subtitle']; ?></dd>
                            </dl>
                            <dl class="list">
                                <dt><?php echo Label::getLabel('LBL_TEACHER_NAME'); ?></dt>
                                <dd><?php echo $courseData['teacher_first_name'] . ' ' . $courseData['teacher_last_name']; ?></dd>
                            </dl>
                            <dl class="list">
                                <dt><?php echo Label::getLabel('LBL_DURATION'); ?></dt>
                                <dd><?php echo CommonHelper::convertDuration($courseData['course_duration']); ?></dd>
                            </dl>
                            <dl class="list">
                                <dt><?php echo Label::getLabel('LBL_CATEGORY'); ?></dt>
                                <dd><?php echo $courseData['cate_name']; ?></dd>
                            </dl>
                            <dl class="list">
                                <dt><?php echo Label::getLabel('LBL_SUB_CATEGORY'); ?></dt>
                                <dd><?php echo empty($courseData['subcate_name']) ? Label::getLabel('LBL_NA') : $courseData['subcate_name']; ?></dd>
                            </dl>
                            <dl class="list">
                                <dt><?php echo Label::getLabel('LBL_LEVEL'); ?></dt>
                                <dd><?php echo Course::getCourseLevels($courseData['course_level']); ?></dd>
                            </dl>
                            <dl class="list">
                                <dt><?php echo Label::getLabel('LBL_LANGUAGE'); ?></dt>
                                <dd><?php echo $courseData['course_clang_name']; ?></dd>
                            </dl>
                            <dl class="list">
                                <dt><?php echo Label::getLabel('LBL_STATUS'); ?></dt>
                                <dd><?php echo Course::getStatuses($courseData['course_status']); ?></dd>
                            </dl>
                            <dl class="list">
                                <dt><?php echo Label::getLabel('LBL_PRICE'); ?></dt>
                                <dd><?php echo CourseUtility::formatMoney($courseData['course_price']); ?></dd>
                            </dl>
                            <dl class="list">
                                <dt><?php echo Label::getLabel('LBL_PUBLISHED_ON'); ?></dt>
                                <dd><?php echo MyDate::formatDate($courseData['coapre_updated']); ?></dd>
                            </dl>
                            <dl class="list">
                                <dt><?php echo Label::getLabel('LBL_SECTIONS'); ?></dt>
                                <dd><?php echo $courseData['course_sections']; ?></dd>
                            </dl>
                            <dl class="list">
                                <dt><?php echo Label::getLabel('LBL_LECTURES'); ?></dt>
                                <dd><?php echo $courseData['course_lectures']; ?></dd>
                            </dl>
                            <dl class="list">
                                <dt><?php echo Label::getLabel('LBL_REVIEWS'); ?></dt>
                                <dd><?php echo $courseData['course_reviews']; ?></dd>
                            </dl>
                            <dl class="list">
                                <dt><?php echo Label::getLabel('LBL_STUDENTS'); ?></dt>
                                <dd><?php echo $courseData['course_students']; ?></dd>
                            </dl>
                            <dl class="list">
                                <dt><?php echo Label::getLabel('LBL_CERTIFICATE'); ?></dt>
                                <dd><?php echo AppConstant::getYesNoArr()[$courseData['course_certificate']]; ?></dd>
                            </dl>
                            <dl class="list">
                                <dt><?php echo Label::getLabel('LBL_RATINGS'); ?></dt>
                                <dd><?php echo $courseData['course_ratings']; ?></dd>
                            </dl>
                        </div>
                    </div>
                </form>
            </div>
            <div class="repeatedrow">
                <form class="web_form form_horizontal">
                    <div class="row">
                        <div class="col-md-12">
                            <h3><i class="ion-ios-paper icon"></i> <?php echo Label::getLabel('LBL_OTHER_DETAILS'); ?></h3>
                        </div>
                    </div>
                    <div class="rowbody">
                        <div class="listview">
                            <dl class="list">
                                <dt><?php echo Label::getLabel('LBL_PREVIEW_VIDEO'); ?></dt>
                                <dd>
                                    <a href="<?php echo MyUtility::makeUrl('Courses', 'video', [$courseData['course_preview_video']]); ?>" target="_blank">
                                        <?php echo Label::getLabel('LBL_VIEW'); ?>
                                    </a>
                                </dd>
                            </dl>
                            <dl class="list">
                                <dt><?php echo Label::getLabel('LBL_DESCRIPTION'); ?></dt>
                                <dd class="editor-content iframe-content">
                                    <iframe onload="resetIframe(this);" src="<?php echo MyUtility::makeUrl('Courses', 'frame', [$courseData['course_id']]); ?>" style="border:none; width:100%; height:30px;"></iframe>
                                </dd>
                            </dl>
>>>>>>> BR-TV-4.7.3.20230926
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>