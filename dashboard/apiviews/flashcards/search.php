<?php

defined('SYSTEM_INIT') or die('Invalid Usage.');
foreach ($cards as &$card) {
    $card['flashcard_addedon'] = $myDate->convertToLocal(date('M d, Y H:i', strtotime($card['flashcard_addedon'])));
}
MyUtility::dieJsonSuccess([
    'msg' => Label::getLabel('API_NOTES_LISTING'),
    'notes' => $cards,
    'recordCount' => intval($recordCount),
    'pageCount' => intval(ceil($recordCount / $postedData['pagesize'])),
]);
