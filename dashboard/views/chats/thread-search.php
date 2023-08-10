<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
if (empty($threads)) {
    $this->includeTemplate('_partial/no-record-found.php');
} else {
    foreach ($threads as $sn => $row) {
        $id = $row['thread_record_id'];
        $title = $row['thread_title'];
        $liClass = ($row['thread_read'] == AppConstant::YES) ? 'is-read' : '';
        ?>
        <div class="msg-list msg-list--hovered <?php echo 'msg-list-' . $row['thread_id']; ?> <?php echo $liClass; ?> <?php echo ($threadId == $row['thread_id']) ? 'is-active' : '' ?>">
            <div class="msg-list__left">
                <div class="avtar avtar--xsmall avtar--round avtar--group">
                    <?php
                    if ($row['thread_type'] == Thread::PRIVATE) {
                        echo '<img src="' . FatCache::getCachedUrl(MyUtility::makeUrl('Image', 'show', [Afile::TYPE_USER_PROFILE_IMAGE, $id, Afile::SIZE_SMALL], CONF_WEBROOT_FRONT_URL), CONF_DEF_CACHE_TIME, '.jpg') . '" alt="' . $title . '" />';
                    } else {
                        echo '<svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 36 36"><g><path d="m36,26.32c-1.24,1.41-2.93,1.91-4.76,2.32,0-.38.02-.73,0-1.07-.11-1.24-.17-2.5-.36-3.73-.31-1.93-1.09-3.65-2.7-4.87-.52-.39-1.09-.71-1.61-1.04.48-.1,1.01-.16,1.5-.33.39-.13.72-.41,1.09-.61.09-.05.21-.14.3-.12,1.2.23,2.4.5,3.52,1.01,1.5.69,2.37,1.86,2.66,3.46.16.85.21,1.71.3,2.57.03.26.05.53.07.8v1.61Z"/><path d="m18.04,33.32c-2.31-.04-4.6-.18-6.85-.76-1.41-.36-2.76-.87-3.92-1.79-.08-.07-.16-.14-.24-.2-.44-.36-.65-.79-.61-1.4.11-1.69.06-3.39.39-5.06.21-1.09.56-2.12,1.28-2.99.86-1.04,2.01-1.63,3.26-2.02,1-.31,2.03-.53,3.06-.76.13-.03.32.03.43.12.99.85,2.15,1.13,3.42,1.09,1.15-.04,2.21-.35,3.07-1.17.06-.05.17-.07.25-.06,1.51.28,2.99.62,4.39,1.27,1.8.84,2.82,2.27,3.23,4.18.3,1.38.35,2.78.41,4.18.02.43,0,.87.05,1.3.06.52-.14.89-.51,1.23-.69.65-1.5,1.1-2.37,1.46-1.86.77-3.81,1.09-5.8,1.25-.98.08-1.96.1-2.94.14Z"/><path d="m24.25,9.89c-.05,2.42-.7,4.59-2.51,6.28-2.29,2.14-5.56,2.01-7.71-.28-1.26-1.34-1.93-2.95-2.09-4.75-.13-1.61-.07-3.22.41-4.79.62-2.03,2.03-3.13,4.08-3.45,1.22-.19,2.44-.18,3.66.1,2.1.47,3.31,1.83,3.75,3.89.21.99.27,2.01.4,3.01Z"/><path d="m11.28,4.46c-1.4,3.82-1.57,7.57.47,11.26-1.4.81-2.84.9-4.28.11-1.63-.9-2.48-2.37-2.81-4.15-.29-1.52-.18-3.05.25-4.54.46-1.6,1.58-2.49,3.19-2.78,1.03-.18,2.07-.16,3.1.07.04,0,.08.03.09.03Z"/><path d="m24.32,15.71c2.04-3.7,1.86-7.43.45-11.3.52-.05,1.06-.14,1.61-.16.93-.04,1.84.06,2.71.44.99.43,1.68,1.18,1.98,2.19.62,2.06.76,4.14-.08,6.18-.64,1.55-1.71,2.7-3.38,3.15-1.16.32-2.26.11-3.29-.51Z"/><path d="m4.84,28.63c-1.38-.29-2.61-.66-3.72-1.39-.03-.02-.06-.04-.09-.06-.66-.44-1.09-.95-.97-1.84.18-1.35.18-2.73.4-4.07.34-2.06,1.73-3.22,3.65-3.79.8-.24,1.63-.41,2.45-.6.09-.02.23-.02.29.04.72.68,1.61.91,2.57.96.05,0,.09.01.23.03-.16.09-.25.14-.35.19-2.15,1.05-3.42,2.79-3.96,5.1-.32,1.38-.44,2.79-.49,4.21-.01.39,0,.79,0,1.23Z"/></g></svg>';
                    }
                    ?>
                </div>
            </div>
            <div class="msg-list__right">
                <div class="msg-meta d-flex align-items-center">
                    <date class="msg-date"><?php echo MyDate::showDate($row['thread_updated'], true); ?></date>
                    <h6><?php echo $title; ?></h6>
                </div>
                <div class="msg-meta d-flex align-items-center justify-content-between">
                    <?php if (isset($row['msg_text'])) { ?>
                        <p><?php echo CommonHelper::truncateCharacters($row['msg_text'], 280); ?></p>
                    <?php } ?>
                    <?php if ($row['thread_unread'] > AppConstant::NO) { ?>
                        <span class="msg-count" id="unread-thread-<?php echo $row['thread_id']; ?>"><?php echo $row['thread_unread']; ?></span>
                    <?php } ?>
                </div>
            </div>
            <a title="<?php echo ($row['thread_type'] != Thread::PRIVATE ? $title : ''); ?>" href="javascript:void(0);" onclick="getThread(<?php echo $row['thread_id']; ?>, 1);" class="msg-list__action msg-list__action-js"></a>
        </div>
        <?php
    }
}
