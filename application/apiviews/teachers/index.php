<?php

defined('SYSTEM_INIT') or die('Invalid Usage.');
$options = [
    'user_lastseen' => Label::getLabel('LBL_ONLINE'),
    'user_featured' => Label::getLabel('LBL_FEATURED')
];
$srchFrm->addSelectBox(Label::getLabel('LBL_OTHERS'), 'others', $options);
$fields = MyUtility::convertFormToJson($srchFrm, ['keyword', 'price_from', 'price_till', 'btn_reset',
            'btn_submit', 'langslug', 'pageno', 'pagesize', 'user_lastseen', 'user_featured']);
$fields['msg'] = Label::getLabel('API_TEACHERS_SEARCH_FORM');
MyUtility::dieJsonSuccess($fields);
