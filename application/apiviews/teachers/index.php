<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$fields = MyUtility::convertFormToJson($srchFrm, ['keyword', 'price_from', 'price_till', 'btn_reset', 'btn_submit', 'langslug', 'pageno', 'pagesize', 'user_lastseen', 'user_featured']);
$fields['msg'] = Label::getLabel('API_TEACHERS_SEARCH_FORM');
MyUtility::dieJsonSuccess($fields);
