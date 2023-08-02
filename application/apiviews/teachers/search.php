<?php

defined('SYSTEM_INIT') or die('Invalid Usage.');
$offerPriceLabel = Label::getLabel('LBL_{percentages}%_OFF_ON_{duration}_MINUTES_SESSION');
foreach ($teachers as &$teacher) {
    $teacher['user_teach_languages'] = $teacher['teacherTeachLanguageName'];
    $photo = MyUtility::makeFullUrl('Image', 'show', [Afile::TYPE_USER_PROFILE_IMAGE, $teacher['user_id'], Afile::SIZE_MEDIUM]);
    $teacher['user_photo'] = FatCache::getCachedUrl($photo, CONF_DEF_CACHE_TIME, '.' . current(array_reverse(explode(".", $teacher['user_photo']))));
    $teacher['user_country_photo'] = MyUtility::makeFullUrl() . 'flags/' . strtolower($teacher['user_country_code']) . '.png';
    $teacher['user_price'] = MyUtility::formatMoney($teacher['testat_minprice']) . ' - ' . MyUtility::formatMoney($teacher['testat_maxprice']);
    $teacher['testat_sessions'] = $teacher['testat_lessons'] + $teacher['testat_classes'];
    $teacher['testat_ratings'] = floatval($teacher['testat_ratings']);
    $teacher['testat_minprice'] = floatval($teacher['testat_minprice']);
    $teacher['testat_maxprice'] = floatval($teacher['testat_maxprice']);
    $offers = [];
    foreach ($teacher['offers'] as $duration => $offer) {
        array_push($offers, str_replace(['{duration}', '{percentages}'], [$duration, $offer], $offerPriceLabel));
    }
    $teacher['offers'] = $offers;
    unset($teacher['user_biography']);
    unset($teacher['testat_timeslots']);
    unset($teacher['teacherTeachLanguageName']);
}
MyUtility::dieJsonSuccess([
    'msg' => Label::getLabel('API_TEACHERS_SEARCH_LISTING'),
    'teachers' => $teachers,
    'pageCount' => intval($pageCount),
    'recordCount' => intval($recordCount),
]);
