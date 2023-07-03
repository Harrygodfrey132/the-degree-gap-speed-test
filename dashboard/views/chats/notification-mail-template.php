<?php
$threadsContent = '<table style="border:1px solid #ddd;" cellspacing="0" cellpadding="0" border="0"><tbody>';
foreach ($totalUnreadThreads as $thread) {
    if (!isset($thread['msg_id'])) {
        continue;
    }

    $unread_count = isset($thread['unread_count']) ? $thread['unread_count'] : 0;
    $attachment = MessageSearch::getAttachments([$thread['msg_id']]);
    $threadsContent .= '<tr>';
    $threadsContent .= '<td style="padding:10px;font-size:13px; color:#333; border-bottom: 1px solid #ddd;" width="50">
                    <img src="' . MyUtility::makeFullUrl('Image', 'show', [$headingImages[$thread['thread_type']], $thread['thread_record_id'], 'SIZE_SMALL'], CONF_WEBROOT_FRONTEND) . '" style="border-radius: 25px; width:50px;">
                </td>';

    $msg = '';
    if (!empty($attachment)) {
        if (!empty($thread['msg_text'])) {
            $msg = (strlen($thread['msg_text']) > 40) ? substr($thread['msg_text'], 0, 40) . '...' : $thread['msg_text'] . '<br>';
        }
        $msg .= '<svg style="width: 16px;float: left;height: 16px;padding: 6px 0 0 0;" class="icon icon--arrow icon--small color-white"">
                        <use xlink:href="' . CONF_WEBROOT_URL . 'images/sprite.svg#attach"></use>
                        </svg><span style="float: left;width: 100px;padding: 6px;">' . Label::getLabel('LBL_Attachment') . '<span></span></span>';
    } else {
        $msg = (strlen($thread['msg_text']) > 60) ? substr($thread['msg_text'], 0, 60) . '...' : $thread['msg_text'];
    }

    $threadsContent .= '<td style="padding:10px;font-size:13px; color:#333; border-bottom: 1px solid #ddd;" width="153"><b>' . ucfirst($thread['thread_title']) . '</b><br>' . $msg . '</td>';

    $label = Label::getLabel('LBL_{msg-count}_Message(s)');
    $count = ($unread_count > 99) ? '99+' : $unread_count;
    $threadsContent .= '<td style="padding:10px;font-size:13px; color:#333; border-bottom: 1px solid #ddd;" width="153">' . str_replace('{msg-count}', $count, $label) . '</td>';

    $threadsContent .= '<td style="padding:10px;font-size:13px; color:#333; border-bottom: 1px solid #ddd;" width="153">';
    $threadsContent .= '<a target="_blank" href="' . MyUtility::makeFullUrl('Chats', 'index', [$thread['thread_id']], CONF_WEBROOT_DASHBOARD) . '" style="background:{secondary-color}; color:{secondary-inverse-color}; text-decoration:none;font-size:16px; font-weight:500;padding:10px 30px;display:inline-block;border-radius:3px;">' . Label::getLabel('LBL_View') . '</a>';
    $threadsContent .= '</td>';
    $threadsContent .= '</tr>';
}
$threadsContent .= '</tbody></table>';
echo $threadsContent;
