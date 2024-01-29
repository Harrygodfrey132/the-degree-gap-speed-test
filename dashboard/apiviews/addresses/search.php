<?php

defined('SYSTEM_INIT') or die('Invalid Usage.');

MyUtility::dieJsonSuccess([
    'msg' => Label::getLabel('API_ADDRESS_LISTING'),
    'records' => $records
]);