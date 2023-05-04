<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
if ($page == 1) {
    $frm->setFormTagAttribute('onSubmit', 'sendThreadMessage(this); return false;');
    $frm->setFormTagAttribute('class', 'form');
    $frm->developerTags['colClassPrefix'] = 'col-md-';
    $frm->developerTags['fld_default_col'] = 12;
    $messageBox = $frm->getField('message');
    $messageBox->addFieldTagAttribute('placeholder', Label::getLabel('LBL_TYPE_A_MESSAGE_HERE'));
    $file = $frm->getField('message');
    $file->setFieldTagAttribute('id', 'message');
    $file = $frm->getField('upload');
    $file->setFieldTagAttribute('id', 'upload');
    $file->setFieldTagAttribute('onchange', 'selectFile(this);');
}
$threadId = $frm->getField('thread_id')->value;
$nextPage = $page + 1;
$userTimeZone = MyUtility::getSiteTimezone();
$threadImage = $heading['image'];
$threadName  = $heading['title'];
$type = $heading['type'];
if ($page == 1) {
?>
    <div class="chat-room">
        <div class="chat-room__head">
            <div class="row justify-content-between align-items-center">
                <div class="col-9">
                    <div class="msg-list align-items-center">
                        <div class="msg-list__left">
                            <div class="avtar avtar--xsmall avtar--round" data-title="<?php echo CommonHelper::getFirstChar($threadName); ?>">

                                <?php if ($type == Thread::PRIVATE) {
                                    echo '<img src="' . $threadImage . '" alt="' . $threadName . '" />';
                                } else {
                                    echo '<svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 36 36"><g><path d="m36,26.32c-1.24,1.41-2.93,1.91-4.76,2.32,0-.38.02-.73,0-1.07-.11-1.24-.17-2.5-.36-3.73-.31-1.93-1.09-3.65-2.7-4.87-.52-.39-1.09-.71-1.61-1.04.48-.1,1.01-.16,1.5-.33.39-.13.72-.41,1.09-.61.09-.05.21-.14.3-.12,1.2.23,2.4.5,3.52,1.01,1.5.69,2.37,1.86,2.66,3.46.16.85.21,1.71.3,2.57.03.26.05.53.07.8v1.61Z"/><path d="m18.04,33.32c-2.31-.04-4.6-.18-6.85-.76-1.41-.36-2.76-.87-3.92-1.79-.08-.07-.16-.14-.24-.2-.44-.36-.65-.79-.61-1.4.11-1.69.06-3.39.39-5.06.21-1.09.56-2.12,1.28-2.99.86-1.04,2.01-1.63,3.26-2.02,1-.31,2.03-.53,3.06-.76.13-.03.32.03.43.12.99.85,2.15,1.13,3.42,1.09,1.15-.04,2.21-.35,3.07-1.17.06-.05.17-.07.25-.06,1.51.28,2.99.62,4.39,1.27,1.8.84,2.82,2.27,3.23,4.18.3,1.38.35,2.78.41,4.18.02.43,0,.87.05,1.3.06.52-.14.89-.51,1.23-.69.65-1.5,1.1-2.37,1.46-1.86.77-3.81,1.09-5.8,1.25-.98.08-1.96.1-2.94.14Z"/><path d="m24.25,9.89c-.05,2.42-.7,4.59-2.51,6.28-2.29,2.14-5.56,2.01-7.71-.28-1.26-1.34-1.93-2.95-2.09-4.75-.13-1.61-.07-3.22.41-4.79.62-2.03,2.03-3.13,4.08-3.45,1.22-.19,2.44-.18,3.66.1,2.1.47,3.31,1.83,3.75,3.89.21.99.27,2.01.4,3.01Z"/><path d="m11.28,4.46c-1.4,3.82-1.57,7.57.47,11.26-1.4.81-2.84.9-4.28.11-1.63-.9-2.48-2.37-2.81-4.15-.29-1.52-.18-3.05.25-4.54.46-1.6,1.58-2.49,3.19-2.78,1.03-.18,2.07-.16,3.1.07.04,0,.08.03.09.03Z"/><path d="m24.32,15.71c2.04-3.7,1.86-7.43.45-11.3.52-.05,1.06-.14,1.61-.16.93-.04,1.84.06,2.71.44.99.43,1.68,1.18,1.98,2.19.62,2.06.76,4.14-.08,6.18-.64,1.55-1.71,2.7-3.38,3.15-1.16.32-2.26.11-3.29-.51Z"/><path d="m4.84,28.63c-1.38-.29-2.61-.66-3.72-1.39-.03-.02-.06-.04-.09-.06-.66-.44-1.09-.95-.97-1.84.18-1.35.18-2.73.4-4.07.34-2.06,1.73-3.22,3.65-3.79.8-.24,1.63-.41,2.45-.6.09-.02.23-.02.29.04.72.68,1.61.91,2.57.96.05,0,.09.01.23.03-.16.09-.25.14-.35.19-2.15,1.05-3.42,2.79-3.96,5.1-.32,1.38-.44,2.79-.49,4.21-.01.39,0,.79,0,1.23Z"/></g></svg>';
                                } ?>
                            </div>
                        </div>
                        <div class="msg-list__right">
                            <h6><?php echo $threadName; ?></h6>
                        </div>
                    </div>
                </div>
                <div class="col-auto">
                    <a href="javascript:void(0);" onclick='closethread();' class="close msg-close-js"></a>
                </div>
            </div>
        </div>
        <div class="chat-room__body">
            <div class="chat-list margin-top-auto">
            <?php } ?>
            <?php if ($nextPage <= ceil($recordCount / AppConstant::PAGESIZE)) { ?>
                <div class="load-more-js chat chat--info ">
                    <a id="loadMoreBtn" href="javascript:void(0)" onClick="getThread(<?php echo $threadId . ', ' . $nextPage; ?>);" class="loadmore btn btn--small btn--primary" title="<?php echo Label::getLabel('LBL_Load_Previous'); ?>"><i class="fa fa-history"></i>&nbsp;<?php echo Label::getLabel('LBL_Load_Previous'); ?></a>
                </div>
            <?php } ?>
            <?php
            $date = '';
            foreach ($records as $row) {
                $fromMe = ($row['user_id'] == $siteUserId);
                $msgDate = MyDate::formatDate($row['msg_created']);
                $msgDateUnix = strtotime($msgDate);
                if (empty($date) || ($date != date('Ymd', $msgDateUnix))) {
                    $date = date('Ymd', $msgDateUnix);
                }
                if (!isset($row['file_id']) && empty($row['msg_text'])) {
                    continue;
                }
            ?>

                <div class="chat <?php echo (!$fromMe) ? 'chat--incoming' : 'chat--outgoing'; ?>" id="msgRow<?php echo $row['msg_id'] ?>">
                    <?php if (!$fromMe) { ?>
                        <div class="chat__media">
                            <div class="avtar avtar--small" data-title="<?php echo CommonHelper::getFirstChar($row['user_name']); ?>">
                                <?php echo '<img src="' . MyUtility::makeUrl('Image', 'show', array(Afile::TYPE_USER_PROFILE_IMAGE, $row['user_id'], Afile::SIZE_SMALL), CONF_WEBROOT_FRONT_URL) . '?t=' . time() . '" alt="' . $threadName . '" />' ?>
                            </div>
                        </div>
                    <?php } ?>
                    <div class="chat__content">
                        <div class="chat__message">

                            <span style="color:<?php echo $row['user_color'] ?> !important" class="chat__user color-<?php echo ($fromMe) ? 'black' : 'primary' ?> bold-600 margin-bottom-2 d-block"><?php echo $row['user_name']; ?></span>

                            <?php
                            if (isset($row['file_id'])) {
                                echo nl2br($row['msg_text']);
                            ?>
                                <div class="chat-attachment">
                                    <div class="chat-attachment__item">
                                        <div class="chat-attachment__media">
                                            <?php
                                            echo Common::getFileTypeIcon($row['file_name']);
                                            ?>
                                        </div>
                                        <div class="chat-attachment__content">
                                            <?php echo $row['file_name']; ?>
                                        </div>
                                        <div class="chat-attachment__actions">
                                            <a target="_blank" href="<?php echo MyUtility::makeUrl('Chats', 'downloadAttachment', [$row['msg_id']]); ?>" class="btn btn--small btn--transparent btn--equal color-black chat-attachment__trigger">
                                                <svg class="icon icon--download icon--small" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                                    <path d="M13 10h5l-6 6-6-6h5V3h2v7zm-9 9h16v-7h2v8a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1v-8h2v7z"></path>
                                                </svg>
                                            </a>
                                            <?php
                                            $msgTime = new DateTime($row['msg_created']);
                                            $currentTime = new DateTime();
                                            $difference = $msgTime->diff($currentTime);
                                            $minutes = $difference->format('%i');
                                            if ($fromMe && $minutes <= $deleteDuration) {
                                            ?>
                                                <a href="javascript:void(0)" class="btn btn--small btn--transparent btn--equal color-black chat-attachment__trigger" onclick="deleteAttachment('<?php echo $row['msg_id'] ?>')">
                                                    <svg class="icon icon--close icon--small" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                                        <path d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z"></path>
                                                    </svg>
                                                </a><?php
                                                }
                                                    ?>
                                        </div>
                                    </div>
                                </div><?php
                                    } else {
                                        echo nl2br($row['msg_text']);
                                    }
                                        ?>


                            <div class="chat__meta font-xsmall color-light margin-top-4">

                                <time class="chat__time"><?php echo date('Y-m-d H:i', $msgDateUnix); ?></time>
                            </div>

                        </div>

                    </div>
                </div>
            <?php } ?>
            <?php if ($page == 1) { ?>
            </div>
        </div>
        <div class="chat-room__footer">
            <?php echo $frm->getFormTag(); ?>
            <div class="chat-form">
                <div class="chat-form__item">
                    <?php echo $messageBox->getHTML(); ?>
                    <div id="selectedFilesList"></div>
                </div>
                <div class="chat-form__actions">
                    <div class="attach-button">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon icon--attachment color-black" title="<?php echo Label::getLabel('LBL_Send_Message'); ?>">
                            <path d="M14.828 7.757l-5.656 5.657a1 1 0 1 0 1.414 1.414l5.657-5.656A3 3 0 1 0 12 4.929l-5.657 5.657a5 5 0 1 0 7.071 7.07L19.071 12l1.414 1.414-5.657 5.657a7 7 0 1 1-9.9-9.9l5.658-5.656a5 5 0 0 1 7.07 7.07L12 16.244A3 3 0 1 1 7.757 12l5.657-5.657 1.414 1.414z" />
                        </svg>
                        <?php echo $frm->getFieldHtml('upload'); ?>
                    </div>
                    <div class="send-button">
                        <svg class="icon icon--arrow icon--small color-white" title="<?php echo Label::getLabel('LBL_SEND_MESSAGE'); ?>">
                            <use xlink:href="<?php echo CONF_WEBROOT_URL . 'images/sprite.svg#up-arrow'; ?>"></use>
                        </svg>
                        <?php echo $frm->getFieldHtml('thread_id'); ?>
                        <?php echo $frm->getFieldHtml('btn_submit'); ?>
                    </div>
                </div>
            </div>
            </form>
            <?php echo $frm->getExternalJS(); ?>
            <small class="style-italic margin-top-3 d-flex">
                <svg class="icon icon--arrow icon--small margin-right-2" title="Send Message" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                    <path d="M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10zm0-2a8 8 0 1 0 0-16 8 8 0 0 0 0 16zM11 7h2v2h-2V7zm0 4h2v6h-2v-6z"></path>
                </svg>
                <strong class="margin-right-1"><?php echo Label::getLabel('LBL_Note:'); ?></strong>
                <?php
                $sizeLabel = Label::getLabel('LBL_FILE_SIZE_SHOULD_BE_LESS_THAN_{FILE-SIZE}_MB');
                $sizeLabel = str_replace('{file-size}', MyUtility::convertBitesToMb(Afile::getAllowedUploadSize(Afile::TYPE_MESSAGE_ATTACHMENT)), $sizeLabel);
                $formatsLabel = Label::getLabel('LBL_SUPPORTED_FILE_FORMATS_ARE_{file-formats}');
                $formatsLabel = str_replace('{file-formats}', implode(', ', Afile::getAllowedExts(Afile::TYPE_MESSAGE_ATTACHMENT)), $formatsLabel);
                echo $sizeLabel . ' & ' . $formatsLabel;
                ?>
            </small>
        </div>
    </div>
    <script>
        threadId = "<?php echo $threadId ?>";
        $(document).ready(function() {
            $('textarea[name=message]').keydown(function(event) {
                is_enter = localStorage.getItem('is_enter');
                if (event.keyCode == 13 && !event.shiftKey) {
                    $('#frm_fat_id_frmMessage').submit();
                }
            });
        })
    </script>
<?php } ?>