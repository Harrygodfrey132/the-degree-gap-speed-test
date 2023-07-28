<?php

MyUtility::dieJsonSuccess([
    'txn_fee' => $txnFee,
    'balance' => $balance,
    'balance_text' => MyUtility::formatMoney($balance),
    'fields' => MyUtility::convertFormToJson($frm),
    'msg' => Label::getLabel('API_REQUEST_WITHDRAWAL')
]);
