<?php

MyUtility::dieJsonSuccess([
    'frm' => MyUtility::convertFormToJson($frm),
    'msg' => Label::getLabel('API_REQUEST_WITHDRAWAL')
]);
