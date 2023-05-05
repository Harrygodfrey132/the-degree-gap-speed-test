<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('class', 'form form--small');
$frm->setFormTagAttribute('onsubmit', 'search(this); return(false);');
$rewardPointType = $frm->getField('repnt_type');
$submitBtn = $frm->getField('btn_submit');
$btnReset = $frm->getField('btn_reset');
$btnReset->addFieldTagAttribute('onclick', 'clearSearch()');
$mailFrm->setFormTagAttribute('class', 'form');
$mailFrm->setFormTagAttribute('onsubmit', 'sendMails(this); return(false);');
$referralUrl =  MyUtility::makeFullUrl('', '', [], CONF_WEBROOT_FRONT_URL) . '?referal=' . $referCode;
$shareText = str_replace(['{full_name}', '{website_url}'], [$fullName, MyUtility::makeFullUrl('', '', [], CONF_WEBROOT_FRONT_URL)], Label::getLabel('ASR_SHARE_TEXT'));
?>
<!-- [ PAGE ========= -->
<div class="container container--fixed">
    <div class="page__head">
        <div class="row align-items-center justify-content-between">
            <div class="col-sm-6">
                <h1><?php echo Label::getLabel('LBL_REFER_AND_EARN'); ?> (<?php echo FatUtility::int($creditBalance); ?> <?php echo Label::getLabel('LBL_CREDITS'); ?>)</h1>
            </div>
            <div class="col-sm-auto"> </div>
        </div>


        <!-- ] ========= -->
    </div>
    <div class="page__body">

        <div class="page-content">
            <!-- [ PAGE PANEL ========= -->
            <div class="page-view margin-bottom-16">
                <div class="white-box">

                    <div class="field-group margin-bottom-16">
                        <div class="field-group__head">
                            <h5><?php echo Label::getLabel('LBL_Invite_Via_Emails'); ?></h5>
                            <p><?php echo Label::getLabel('ASR_REFER_FRIEND_EMAIL_INFO_TEXT'); ?></p>
                        </div>
                        <div class="field-group__body">
                            <div class="field-share">
                                <?php echo $mailFrm->getFormTag(); ?>
                                <ul class="tagit ui-widget ui-widget-content ui-corner-all">
                                </ul>
                                <?php echo $mailFrm->getFieldHtml('btn_submit'); ?>
                                </form>
                            </div>
                        </div>
                    </div>



                    <div class="field-group">
                        <div class="field-group__head">
                            <h5><?php echo Label::getLabel('LBL_Share_The_Referral_Link'); ?></h5>
                            <p><?php echo Label::getLabel('ASR_REFER_FRIEND_INVITE_INFO_TEXT'); ?></p>
                        </div>
                        <div class="field-group__body">

                            <div class="flex-elements">
                                <div class="flex-elements__large">

                                    <div class="field-copy">
                                        <input id="referral_code" type="text" value="<?php echo $referralUrl ?>">
                                        <a onclick="copyCode();" href="javascript:void(0)" class="btn btn--equal btn--transparent color-primary is-hover">
                                            <svg class="icon icon--copy" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                                <path d="M7,6V3A1,1,0,0,1,8,2H20a1,1,0,0,1,1,1V17a1,1,0,0,1-1,1H17v3a1,1,0,0,1-1.007,1H4.007A1,1,0,0,1,3,21L3,7A1,1,0,0,1,4.01,6ZM5,8,5,20H15V8ZM9,6h8V16h2V4H9Z" />
                                            </svg>
                                            <span class="tooltip tooltip--top bg-black"><?php echo Label::getLabel('LBL_COPY_URL'); ?></span>

                                        </a>
                                    </div>

                                </div>

                                <div class="flex-elements__small">

                                    <div class="social-sharing">

                                        <a href="whatsapp://send?text=<?php echo $referralUrl ?>" data-action="share/whatsapp/share" onClick="javascript:window.open(this.href, '', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=300,width=600');return false;" target="_blank" title="Share on whatsapp" class="btn btn--equal btn--whatsapp is-hover">

                                            <svg class="icon icon--whatsapp" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                                <path d="M2.004 22l1.352-4.968A9.954 9.954 0 0 1 2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10a9.954 9.954 0 0 1-5.03-1.355L2.004 22zM8.391 7.308a.961.961 0 0 0-.371.1 1.293 1.293 0 0 0-.294.228c-.12.113-.188.211-.261.306A2.729 2.729 0 0 0 6.9 9.62c.002.49.13.967.33 1.413.409.902 1.082 1.857 1.971 2.742.214.213.423.427.648.626a9.448 9.448 0 0 0 3.84 2.046l.569.087c.185.01.37-.004.556-.013a1.99 1.99 0 0 0 .833-.231c.166-.088.244-.132.383-.22 0 0 .043-.028.125-.09.135-.1.218-.171.33-.288.083-.086.155-.187.21-.302.078-.163.156-.474.188-.733.024-.198.017-.306.014-.373-.004-.107-.093-.218-.19-.265l-.582-.261s-.87-.379-1.401-.621a.498.498 0 0 0-.177-.041.482.482 0 0 0-.378.127v-.002c-.005 0-.072.057-.795.933a.35.35 0 0 1-.368.13 1.416 1.416 0 0 1-.191-.066c-.124-.052-.167-.072-.252-.109l-.005-.002a6.01 6.01 0 0 1-1.57-1c-.126-.11-.243-.23-.363-.346a6.296 6.296 0 0 1-1.02-1.268l-.059-.095a.923.923 0 0 1-.102-.205c-.038-.147.061-.265.061-.265s.243-.266.356-.41a4.38 4.38 0 0 0 .263-.373c.118-.19.155-.385.093-.536-.28-.684-.57-1.365-.868-2.041-.059-.134-.234-.23-.393-.249-.054-.006-.108-.012-.162-.016a3.385 3.385 0 0 0-.403.004z" />
                                            </svg>
                                            <span class="tooltip tooltip--top bg-black"><?php echo Label::getLabel('LBL_SHARE_VIA_WHATSAPP'); ?></span>

                                        </a>


                                        <a onclick="javascript:window.open(this.href, '', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=300,width=600');return false;" target="_blank" title="Share on Facebook" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $referralUrl ?>&t='<?php echo $shareText; ?>'" class="btn btn--equal btn--facebook is-hover">

                                            <svg class="icon icon--facebook" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M12 2C6.477 2 2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879V14.89h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.989C18.343 21.129 22 16.99 22 12c0-5.523-4.477-10-10-10z" />
                                            </svg>
                                            <span class="tooltip tooltip--top bg-black"><?php echo Label::getLabel('LBL_SHARE_VIA_FACEBOOK'); ?></span>

                                        </a>

                                        <a href="https://twitter.com/share?url=<?php echo $referralUrl ?>&text=<?php echo $shareText; ?>" onclick="javascript:window.open(this.href, '', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=300,width=600');return false;" target="_blank" title="Share on Twitter" class="btn btn--equal btn--twitter is-hover">

                                            <svg class="icon icon--twitter" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                                <path d="M22.162 5.656a8.384 8.384 0 0 1-2.402.658A4.196 4.196 0 0 0 21.6 4c-.82.488-1.719.83-2.656 1.015a4.182 4.182 0 0 0-7.126 3.814 11.874 11.874 0 0 1-8.62-4.37 4.168 4.168 0 0 0-.566 2.103c0 1.45.738 2.731 1.86 3.481a4.168 4.168 0 0 1-1.894-.523v.052a4.185 4.185 0 0 0 3.355 4.101 4.21 4.21 0 0 1-1.89.072A4.185 4.185 0 0 0 7.97 16.65a8.394 8.394 0 0 1-6.191 1.732 11.83 11.83 0 0 0 6.41 1.88c7.693 0 11.9-6.373 11.9-11.9 0-.18-.005-.362-.013-.54a8.496 8.496 0 0 0 2.087-2.165z" />
                                            </svg>
                                            <span class="tooltip tooltip--top bg-black"><?php echo Label::getLabel('LBL_SHARE_VIA_TWITTER'); ?></span>

                                        </a>

                                        <a href="https://telegram.me/share/url?url=<?php echo $referralUrl ?>&text=<?php echo $shareText; ?>" class="btn btn--equal btn--telegram is-hover">

                                            <svg class="icon icon--telegram" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                                <path d="M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10zm-3.11-8.83l.013-.007.87 2.87c.112.311.266.367.453.341.188-.025.287-.126.41-.244l1.188-1.148 2.55 1.888c.466.257.801.124.917-.432l1.657-7.822c.183-.728-.137-1.02-.702-.788l-9.733 3.76c-.664.266-.66.638-.12.803l2.497.78z" />
                                            </svg>
                                            <span class="tooltip tooltip--top bg-black"><?php echo Label::getLabel('LBL_SHARE_VIA_TELEGRAM'); ?></span>

                                        </a>

                                    </div>

                                </div>

                            </div>

                        </div>
                    </div>


                </div>
            </div>
            <!-- ] -->


            <!-- [ PAGE PANEL ========= -->
            <div class="page-view">
                <div class="page-view__head">
                    <div class="row align-items-center justify-content-between">
                        <div class="col-sm-6">
                            <h3><?php echo Label::getLabel('LBL_TRACK_YOUR_REFERRALS'); ?></h3>
                        </div>
                        <div class="col-sm-auto">
                            <div class="buttons-group d-flex align-items-center">
                                <a href="javascript:void(0)" class="btn btn--secondary slide-toggle-js btn--block-mobile margin-top-2">
                                    <svg class="icon icon--clock icon--small margin-right-2">
                                        <use xlink:href="<?php echo CONF_WEBROOT_URL . 'images/sprite.svg#search'; ?>"></use>
                                    </svg>
                                    <?php echo Label::getLabel('LBL_Search'); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="page-view__body">

                    <!-- [ FILTERS ========= -->
                    <div class="search-filter slide-target-js">
                        <?php echo $frm->getFormTag(); ?>
                        <div class="row">
                            <div class="col-lg-2 col-sm-4">
                                <div class="field-set">
                                    <div class="caption-wraper">
                                        <label class="field_label">
                                            <?php echo $rewardPointType->getCaption(); ?>
                                            <?php if ($rewardPointType->requirement->isRequired()) { ?>
                                                <span class="spn_must_field">*</span>
                                            <?php } ?>
                                        </label>
                                    </div>
                                    <div class="field-wraper">
                                        <div class="field_cover">
                                            <?php echo $rewardPointType->getHtml(); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-4 form-buttons-group">
                                <div class="field-set">
                                    <div class="caption-wraper"><label class="field_label"></label></div>
                                    <div class="field-wraper">
                                        <div class="field_cover">
                                            <?php echo $frm->getFieldHtml('pageno'); ?>
                                            <?php echo $frm->getFieldHtml('pagesize'); ?>
                                            <?php echo $frm->getFieldHtml('btn_submit'); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </form>
                    </div>
                    <?php echo $frm->getExternalJS(); ?>
                    <div id="listing" class="table-scroll"></div>

                </div>
            </div>
            <!-- ] -->





        </div>
        <!-- ] -->
    </div>
    <!-- <script>
        jQuery(document).ready(function() {
          search();
        });
    </script> -->