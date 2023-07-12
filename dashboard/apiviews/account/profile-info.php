<?php

foreach ($payoutMethods as &$payoutMethod) {
    $payoutMethod['pmethod_fees'] = json_decode(html_entity_decode($payoutMethod['pmethod_fees']), true);
    if (!empty($payoutMethod['pmethod_fees']['fee'])) {
        $payoutFee = MyUtility::formatMoney($payoutMethod['pmethod_fees']['fee']);
        if ($payoutMethod['pmethod_fees']['type'] == AppConstant::PERCENTAGE) {
            $payoutFee = MyUtility::formatPercent($payoutMethod['pmethod_fees']['fee']);
        }
        $payoutMethod['pmethod_fees']['fee'] = $payoutFee;
    }
}
$siteUser['payoutMethods'] = array_values($payoutMethods);
$siteUser['user_wallet_balance'] = MyUtility::formatMoney($siteUser['user_wallet_balance']);
$siteUser['user_timezone_text'] = MyDate::timeZoneListing()[$siteUser['user_timezone']] ?? Label::getLabel('LBL_NA');
$siteUser['user_photo'] = MyUtility::makeFullUrl('Image', 'show', [Afile::TYPE_USER_PROFILE_IMAGE, $siteUserId, Afile::SIZE_LARGE], CONF_WEBROOT_FRONT_URL) . '?t=' . time();
$siteUser['msg'] = Label::getLabel('LBL_PROFILE_INFO');
unset($siteUser['profile_progress'], $siteUser['user_google_id'], $siteUser['user_facebook_id'], $siteUser['user_google_token'], $siteUser['user_facebook_token']);
MyUtility::dieJsonSuccess($siteUser);
