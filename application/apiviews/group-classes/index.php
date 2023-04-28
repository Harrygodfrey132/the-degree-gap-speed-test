<?php

defined('SYSTEM_INIT') or die('Invalid Usage.');
$fields = MyUtility::convertFormToJson($srchFrm, ['keyword', 'btn_reset', 'btn_submit', 'pageno', 'pagesize']);
$fields['msg'] = Label::getLabel('API_GROUP_CLASS_SEARCH_FORM');
MyUtility::dieJsonSuccess($fields);
