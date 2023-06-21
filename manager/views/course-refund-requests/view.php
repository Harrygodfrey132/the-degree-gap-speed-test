<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class="card">
    <div class="card-head">
        <div class="card-head-label">
            <h3 class="card-head-title">
                <?php echo Label::getLabel('LBL_COURSE_REFUND_REQUEST_DETAIL'); ?>
            </h3>
        </div>
    </div>
    <div class="card-body">
        <h3 class="form-heading"><?php echo Label::getLabel('LBL_REQUEST_INFORMATION'); ?></h3>
        <div class="listview mb-5">
            <dl class="list">
                <dt><?php echo Label::getLabel('LBL_REQUESTED_ON'); ?></dt>
                <dd><?php echo MyDate::formatDate($requestData['corere_created']); ?></dd>
            </dl>
            <dl class="list">
                <dt><?php echo Label::getLabel('LBL_STATUS'); ?></dt>
                <dd><?php echo Course::getRefundStatuses($requestData['corere_status']); ?></dd>
            </dl>
            <?php if ($requestData['corere_remark'] != '') { ?>
                <dl class="list">
                    <dt><?php echo Label::getLabel('LBL_COMMENTS'); ?></dt>
                    <dd><?php echo nl2br($requestData['corere_remark']); ?></dd>
                </dl>
            <?php } ?>
            <?php if ($requestData['corere_comment'] != '') { ?>
                <dl class="list">
                    <dt><?php echo Label::getLabel('LBL_DECLINE_REASON/COMMENTS'); ?></dt>
                    <dd><?php echo nl2br($requestData['corere_comment']); ?></dd>
                </dl>
            <?php } ?>
        </div>
        <h3 class="form-heading"><?php echo Label::getLabel('LBL_COURSE_INFORMATION'); ?></h3>
        <div class="listview mb-5">
            <dl class="list">
                <dt><?php echo Label::getLabel('LBL_COURSE_TITLE'); ?></dt>
                <dd><?php echo $requestData['course_title']; ?></dd>
            </dl>
            <dl class="list">
                <dt><?php echo Label::getLabel('LBL_COURSE_SUB_TITLE'); ?></dt>
                <dd><?php echo $requestData['course_subtitle']; ?></dd>
            </dl>
            <dl class="list">
                <dt><?php echo Label::getLabel('LBL_COURSE_DETAIL'); ?></dt>
                <dd>
                    <div class="editor-content iframe-content">
                        <iframe onload="resetIframe(this);" src="<?php echo MyUtility::makeUrl('Courses', 'frame', [$requestData['course_id']]); ?>" style="border:none; width:100%; height:30px;"></iframe>
                    </div>
                </dd>
            </dl>
            <dl class="list">
                <dt><?php echo Label::getLabel('LBL_COURSE_PRICE'); ?></dt>
                <dd><?php echo CourseUtility::formatMoney($requestData['course_price']); ?></dd>
            </dl>
            <dl class="list">
                <dt><?php echo Label::getLabel('LBL_COURSE_DURATION'); ?></dt>
                <dd><?php echo YouTube::convertDuration($requestData['course_duration']); ?></dd>
            </dl>
            <dl class="list">
                <dt><?php echo Label::getLabel('LBL_STATUS'); ?></dt>
                <dd><?php echo Course::getStatuses($requestData['course_status']); ?></dd>
            </dl>
        </div>
        <h3 class="form-heading"><?php echo Label::getLabel('LBL_PROFILE_INFORMATION'); ?></h3>
        <div class="listview">
            <dl class="list">
                <dt><?php echo Label::getLabel('LBL_FIRST_NAME'); ?></dt>
                <dd><?php echo $requestData['user_first_name']; ?></dd>
            </dl>
            <dl class="list">
                <dt><?php echo Label::getLabel('LBL_LAST_NAME'); ?></dt>
                <dd><?php echo empty($requestData['user_last_name']) ? '-' : $requestData['user_last_name']; ?></dd>
            </dl>
            <dl class="list">
                <dt><?php echo Label::getLabel('LBL_GENDER'); ?></dt>
                <dd><?php echo !empty($requestData['user_gender']) ? User::getGenderTypes()[$requestData['user_gender']] : '-'; ?></dd>
            </dl>
            <dl class="list">
                <dt><?php echo Label::getLabel('LBL_EMAIL'); ?></dt>
                <dd><?php echo $requestData['user_email']; ?></dd>
            </dl>
        </div>
    </div>
</div>