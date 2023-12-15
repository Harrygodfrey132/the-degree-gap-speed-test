<?php

defined('SYSTEM_INIT') or die('Invalid Usage.');
if (0 == count($records)) {
    $this->includeTemplate('_partial/no-record-found.php');
    return;
}
?>
<div class="card-head">
    <div class="card-head-label">
        <h3 class="card-head-title"><?php echo Label::getLabel('LBL_Comments_Details'); ?></h3>
    </div>
</div>
<?php
$arrFields = [
    'user_detail' => Label::getLabel('LBL_Comment_basic_info'),
];
?>
<table class="table table--styled table--responsive table--aligned-middle">
<?php
foreach ($records as $sn => $comment) {
    foreach ($arrFields as $key => $val) {
        ?>
        <tr class="title-row">
            <th><?php echo $val; ?></th>
        </tr>
        <tr id="myqueid_<?php echo  $comment['fquecom_id'];?>">
        <?php switch($key) { 
            case 'sno': ?>
                <td><?php echo $srNo; ?></td>
            <?php 
                break;
            case 'user_detail': ?>
                <td>
                    <div class="flex-cell__content">
                        <div>
                            <p><strong><?php echo Label::getLabel('LBL_Forum_commented_by'); ?>: </strong><?php echo $comment['user_first_name'] . ' ' . $comment['user_last_name']; ?></p>
                        </div>
                        <div>
                            <p><strong><?php echo Label::getLabel('LBL_Forum_comment_Accepted'); ?>: </strong><?php echo 1 == $comment['fquecom_accepted'] ? Label::getLabel('LBL_Yes') : Label::getLabel('LBL_NO'); ?></p>
                        </div>
                        <div>
                            <p><strong><?php echo Label::getLabel('LBL_Forum_Comment_Added_on'); ?>: </strong><?php echo MyDate::showDate($comment['fquecom_added_on'], true); ?></p>
                        </div>
                        <div>
                            <p><strong><?php echo Label::getLabel('LBL_Forum_Comment_likes'); ?>: </strong><?php echo $comment['fstat_likes']; ?></p>
                        </div>
                        <div>
                            <p><strong><?php echo Label::getLabel('LBL_Forum_Comment_dislikes'); ?>: </strong><?php echo $comment['fstat_dislikes']; ?></p>
                        </div>
                        <div>
                            <p><strong><?php echo Label::getLabel('LBL_Forum_Comment'); ?>: </strong><?php echo nl2br($comment['fquecom_comment']); ?></p>
                        </div>
                    </div>
                </td>
            <?php
                break; 
            default: ?>
                <td>
                    <div class="flex-cell__content">
                        <?php echo $comment[$key]; ?>
                    </div>
                </td>
             
            <?php break;
        } ?>
        </tr>
        <?php
    }
}
?>
</table>
<?php
$postedData['page'] = $page;
echo FatUtility::createHiddenFormFromData($postedData, ['name' => 'frmUserSearchPaging']);
$pagingArr = [
    'pageCount' => $pageCount,
    'page' => $page,
    'pageSize' => $pageSize,
    'recordCount' => $recordCount,
    'callBackJsFunc' => 'goToCommentsSearchPage'
];
$this->includeTemplate('_partial/pagination.php', $pagingArr, false);
