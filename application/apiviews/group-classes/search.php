<?php

defined('SYSTEM_INIT') or die('Invalid Usage.');
$durationLabel = Label::getLabel('LBL_({n}_MINS)');
$seatsLabel = Label::getLabel('LBL_{n}_SEATS');
$classesLabel = Label::getLabel('LBL_{n}_CLASSES');
$bookingGap = FatApp::getConfig('CONF_CLASS_BOOKING_GAP');
$offerPriceLabel = Label::getLabel('LBL_{percentages}%_OFF_ON_{duration}_MINUTES_SESSION');
foreach ($classes as &$class) {
    $class = [
        'grpcls_id' => $class['grpcls_id'],
        'grpcls_type' => $class['grpcls_type'],
        'grpcls_slug' => $class['grpcls_slug'],
        'user_full_name' => $class['user_full_name'],
        'grpcls_tlang_name' => $class['grpcls_tlang_name'],
        'testat_ratings' => $class['testat_ratings'],
        'testat_reviewes' => $class['testat_reviewes'],
        'user_username' => $class['user_username'],
        'grpcls_title' => $class['grpcls_title'],
        'grpcls_entry_fee' => MyUtility::formatMoney($class['grpcls_entry_fee']),
        'grpcls_total_seats_text' => str_replace(['{n}'], [$class['grpcls_total_seats']], $seatsLabel),
        'grpcls_description' => $class['grpcls_description'],
        'grpcls_sub_classes' => str_replace(['{n}'], [$class['grpcls_sub_classes']], $classesLabel),
        'grpcls_duration' => str_replace(['{n}'], [$class['grpcls_duration']], $durationLabel),
        'start_date' => $myDate->convertToLocal(date('D, d M, Y', $class['grpcls_starttime_unix'])),
        'start_time' => date('H:i', $class['grpcls_starttime_unix']),
        'grpcls_start_datetime' => $class['grpcls_start_datetime'],
        'user_photo' => MyUtility::makeFullUrl('Image', 'show', [Afile::TYPE_USER_PROFILE_IMAGE, $class['grpcls_teacher_id'], Afile::SIZE_SMALL]) . '?t=' . time(),
        'bookBeforeTime' => FatApp::getConfig('CONF_CLASS_BOOKING_GAP'),
        'grpcls_already_booked' => $class['grpcls_already_booked'],
        'canBookClass' => $class['canBookClass'],
        'canBookTill' => date('Y-m-d H:i:s', strtotime($class['grpcls_start_datetime'] . ' - ' . $bookingGap . ' minute')),
        'offers' => ($class['class_offer'] > 0) ? str_replace(['{duration}', '{percentages}'], [$class['grpcls_duration'], $class['class_offer']], $offerPriceLabel) : '',
    ];
}
MyUtility::dieJsonSuccess([
    'msg' => Label::getLabel('API_CLASS_SEARCH_LISTING'),
    'classes' => $classes,
    'recordCount' => $recordCount,
    'pageCount' => ceil($recordCount / $post['pagesize']),
]);
