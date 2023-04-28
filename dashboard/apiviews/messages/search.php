<?php

$chats = [];
foreach ($arr_listing as $sn => $row) {
    $userId = $row['message_from_user_id'];
    $imgUserName = $row['message_from_name'];
    if ($row['message_from_user_id'] == $siteUserId) {
        $userId = $row['message_to_user_id'];
        $imgUserName = $row['message_to_name'];
    }
    array_push($chats, [
        'user_name' => $imgUserName,
        'user_id' => $userId,
        'thread_id' => $row['thread_id'],
        'message_text' => $row['message_text'],
        'message_is_unread' => $row['message_is_unread'],
        'message_date' => MyDate::formatDate($row['message_date'], 'Y-m-d H:i'),
        'user_photo' => FatCache::getCachedUrl(MyUtility::makeFullUrl('Image', 'show', [Afile::TYPE_USER_PROFILE_IMAGE, $userId, Afile::SIZE_SMALL], CONF_WEBROOT_FRONT_URL), CONF_DEF_CACHE_TIME, '.jpg') . '?t=' . time()
    ]);
}
$chats['msg'] = Label::getLabel('API_MESSAGE_LISTING');
MyUtility::dieJsonSuccess($chats);
