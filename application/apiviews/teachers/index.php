<?php

defined('SYSTEM_INIT') or die('Invalid Usage.');
$options = [
    'user_lastseen' => Label::getLabel('LBL_ONLINE'),
    'user_featured' => Label::getLabel('LBL_FEATURED')
];
if (FatApp::getConfig('CONF_ENABLE_OFFLINE_SESSIONS')) {
    $options['user_offline_sessions'] = Label::getLabel('LBL_OFFLINE_SESSIONS');
}
$srchFrm->addSelectBox(Label::getLabel('LBL_OTHERS'), 'others', $options);
$fields = MyUtility::convertFormToJson($srchFrm, [
    'keyword', 'price_from', 'price_till', 'btn_reset',
    'btn_submit', 'langslug', 'pageno', 'pagesize', 'user_lastseen', 'user_featured', 'user_offline_sessions'
]);
$fields['msg'] = Label::getLabel('API_TEACHERS_SEARCH_FORM');
MyUtility::dieJsonSuccess($fields);
