<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
foreach ($requests as &$request) {
    $request['formattedWithdrawalId'] =  WithdrawRequest::formatRequestNumber($request['withdrawal_id']);
    $request['withdrawal_request_date'] = $myDate->convertToLocal(date('M d, Y H:i:s', strtotime(MyDate::formatDate($request['withdrawal_request_date']))));
    $request['withdrawal_status'] = WithdrawRequest::getStatuses($request['withdrawal_status']);
    $request['withdrawal_amount'] = MyUtility::formatMoney($request['withdrawal_amount']);
    $request['withdrawal_transaction_fee'] = MyUtility::formatMoney($request['withdrawal_transaction_fee']);
}
MyUtility::dieJsonSuccess([
    'msg' => Label::getLabel('API_WITHDRAWAL_LISTING'),
    'requests' => $requests,
    'recordCount' => $recordCount,
    'pageCount' => ceil($recordCount / $post['pagesize']),
]);
