<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>

<div class="card-head">
    <div class="card-head-label">
        <h3 class="card-head-title">
            <?php echo Label::getLabel('LBL_ISSUE_LOGS'); ?>
            <?php if ($issue['repiss_record_type'] == AppConstant::LESSON && $order['order_discount_value'] > 0) { ?>
                <span class="-color-primary color-secondary"><?php echo Label::getLabel('LBL_NOTE_REFUND_LESSON_DISCOUNT_ORDER_TEXT'); ?></span>
            <?php } ?>
        </h3>
    </div>
    <h6><?php echo Label::getLabel('LBL_ISSUE_STATUS'); ?>:</strong><?php echo Issue::getStatusArr($issue['repiss_status']); ?></h6>
</div>
<div class="form-edit-body">
    <div class="log-list">
        <div class="log-item is-approved">
            <div class="log-item__media">
                <span class="log-icon" data-toggle="tooltip" data-placement="top" data-original-title="Approved">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M10,15.172l9.192-9.193,1.415,1.414L10,18,3.636,11.636,5.05,10.222Z"></path>
                    </svg>
                </span>
            </div>
            <div class="log-item__content">
                <span class="log-date">15 Sept 2022</span>
                <span class="log-title">
                    <span class="log-author">Admin: </span><span class="log-message">Request Status Approved</span>
                </span>
                <div style="display:block;">
                    <div class="log-comments">
                        <div class="repeat-element">
                            <div class="repeat-element__title">Comments</div>
                            <div class="repeat-element__content">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="log-item is-inprogress">
            <div class="log-item__media">
                <span class="log-icon" data-toggle="tooltip" data-placement="top" data-original-title="In-progress">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M5.463,4.433A10,10,0,0,1,20.19,17.74L17,12h3A8,8,0,0,0,6.46,6.228l-1-1.8ZM18.537,19.567A10,10,0,0,1,3.81,6.26L7,12H4a8,8,0,0,0,13.54,5.772Z"></path>
                    </svg>
                </span>
            </div>
            <div class="log-item__content">
                <span class="log-date">14 Sept 2022</span>
                <span class="log-title">
                    <span class="log-author">Stephen Fleming: </span><span class="log-message">Product Re-submit again for assessment</span>
                </span>
                <div class="log-comments">
                    <div class="repeat-element">
                        <div class="repeat-element__title">Comments</div>
                        <div class="repeat-element__content">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="log-item is-rejected">
            <div class="log-item__media">
                <span class="log-icon" data-toggle="tooltip" data-placement="top" data-original-title="Rejected">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12,22A10,10,0,1,1,22,12,10,10,0,0,1,12,22Zm0-2a8,8,0,1,0-8-8A8,8,0,0,0,12,20Zm-1-5h2v2H11Zm0-8h2v6H11Z"></path>
                    </svg>
                </span>
            </div>
            <div class="log-item__content">
                <span class="log-date">12 Sept 2022</span>
                <span class="log-title">
                    <span class="log-author">Admin: </span><span class="log-message">Request Status Un-approved </span>
                </span>
                <div class="log-comments">
                    <div class="repeat-element">
                        <div class="repeat-element__title">Comments</div>
                        <div class="repeat-element__content">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<table class="table table-coloum">
    <thead>
        <tr>
            <th><?php echo Label::getLabel('LBL_ACTION_BY'); ?></th>
            <th><?php echo Label::getLabel('LBL_ACTION'); ?></th>
            <th><?php echo Label::getLabel('LBL_COMMENT'); ?></th>
            <th><?php echo Label::getLabel('LBL_ACTION_ON'); ?></th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>
                <?php echo $issue['learner_full_name']; ?>
                <?php echo '(' . Issue::getUserTypeArr(User::LEARNER) . ')'; ?>
            </td>
            <td><?php echo $issue['repiss_title']; ?></td>
            <td><?php echo nl2br($issue['repiss_comment']); ?></td>
            <td><?php echo MyDate::formatDate($issue['repiss_reported_on']); ?></td>
        </tr>
        <?php foreach ($logs as $log) { ?>
            <tr>
                <td>
                    <?php echo $log['user_fullname']; ?>
                    <?php echo '(' . Issue::getUserTypeArr($log['reislo_added_by_type']) . ')'; ?>
                </td>
                <td><?php echo $actionArr[$log['reislo_action']]; ?></td>
                <td><?php echo nl2br($log['reislo_comment']); ?></td>
                <td><?php echo MyDate::formatDate($log['reislo_added_on']); ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>


<div class="table-group">
    <div class="table-group-head">
        <h6 class="mb-0"><?php echo Label::getLabel('LBL_RECORD_DETAILS'); ?></h6>
    </div>
    <div class="table-group-body">
        <table class="table table-coloum">
            <tbody>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_LANGUAGE'); ?>:</th>
                    <td><?php echo $issue['ordles_tlang_name']; ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_FREE_TRAIL'); ?>:</th>
                    <td><?php echo is_null($issue['ordles_tlang_id']) ? Label::getLabel('LBL_YES') : Label::getLabel('LBL_NO'); ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_ORDER_ID'); ?>:</th>
                    <td><?php echo Order::formatOrderId(FatUtility::int($order['order_id'])); ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_RECORD_ID'); ?>:</th>
                    <td><?php echo $issue['repiss_record_id']; ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_TOTAL_ITEM'); ?>:</th>
                    <td><?php echo $order['order_item_count']; ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_PRICE'); ?>:</th>
                    <td><?php echo MyUtility::formatMoney($issue['ordles_amount']); ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_ORDER_NET_AMOUNT'); ?>:</th>
                    <td><?php echo MyUtility::formatMoney($order['order_net_amount']); ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_ORDER_DISCOUNT_TOTAL'); ?>:</th>
                    <td><?php echo MyUtility::formatMoney($order['order_discount_value']); ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_Teacher_Name'); ?>:</th>
                    <td> <?php echo $issue['teacher_full_name']; ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_Teacher_Join_Time'); ?>:</th>
                    <td><?php echo MyDate::formatDate($issue['ordles_teacher_starttime']); ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_Teacher_End_Time'); ?>:</th>
                    <td><?php echo MyDate::formatDate($issue['ordles_teacher_endtime']); ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_Learner_Name'); ?>:</th>
                    <td><?php echo $issue['learner_full_name']; ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_Learner_Join_Time'); ?>:</th>
                    <td><?php echo MyDate::formatDate($issue['ordles_student_starttime']); ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_Learner_end_Time'); ?>:</th>
                    <td><?php echo MyDate::formatDate($issue['ordles_student_endtime']); ?></td>
                </tr>
                <tr>
                    <th width="40%"><?php echo Label::getLabel('LBL_ENDED_BY'); ?>:</th>
                    <td>
                        <?php
                        if (!empty($issue['ordles_ended_by'])) {
                            echo ($issue['ordles_ended_by'] == User::TEACHER) ? $issue['teacher_full_name'] : $issue['learner_full_name'];
                        } else {
                            echo Label::getLabel('LBL_NA');
                        }
                        ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>