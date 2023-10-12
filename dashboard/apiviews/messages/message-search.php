<?php

$messages = [];
foreach ($arrListing as $row) {
    $fromMe = ($row['message_from_user_id'] == $siteUserId);
    $minutes = (time() - strtotime($row['message_date'])) / 60;
    if (!empty($attachmentsList[$row['message_id']])) {
        $attachmentsList[$row['message_id']]['downloadAttachment'] = MyUtility::makeUrl('Messages', 'downloadAttachment',
                        [$attachmentsList[$row['message_id']]['file_id'], $attachmentsList[$row['message_id']]['file_name']]);
    }
    array_push($messages, [
        'user_photo' => FatCache::getCachedUrl(MyUtility::makeFullUrl('Image', 'show', array(Afile::TYPE_USER_PROFILE_IMAGE, $row['message_from_user_id'], Afile::SIZE_SMALL), CONF_WEBROOT_FRONT_URL), CONF_DEF_CACHE_TIME, '.jpg') . '?t=' . time(),
        'message_from_name' => $row['message_from_name'],
        'message_text' => $row['message_text'],
        'user_id' => $row['message_from_user_id'],
        'canDeleteAttachment' => ($fromMe && $minutes <= $deleteDuration),
        'message_date' => MyDate::showDate($row['message_date'], true),
        'attachment' => (!empty($attachmentsList[$row['message_id']])) ? [$attachmentsList[$row['message_id']]] : []
    ]);
}
krsort($messages);
MyUtility::dieJsonSuccess([
    'msg' => Label::getLabel('LBL_MESSAGE_LISTING'),
    'messages' => array_values($messages),
    'otherUserDetail' => $otherUserDetail,
    'recordCount' => $recordCount,
    'pageCount' => ceil($recordCount / $page),
]);
$messages['msg'] = Label::getLabel('LBL_MESSAGE_LISTING');
MyUtility::dieJsonSuccess($messages);
