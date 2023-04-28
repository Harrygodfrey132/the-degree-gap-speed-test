<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
foreach ($cards as &$card) {
    $card['flashcard_addedon'] = $myDate->convertToLocal(date('M d, Y', strtotime($card['flashcard_addedon'])));
}
MyUtility::dieJsonSuccess([
    'msg' => Label::getLabel('API_NOTES_LISTING'),
    'notes' => $cards,
    'recordCount' => $recordCount,
    'pageCount' => ceil($recordCount / $postedData['pagesize']),
]);
