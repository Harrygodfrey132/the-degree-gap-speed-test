<?php

foreach ($reviews as &$review) {
    $review['user_image'] = User::getPhoto($review['ratrev_user_id']);
    $review['ratrev_created'] = MyDate::formatDate($review['ratrev_created'], 'M d, Y H:i');
    $review['ratrev_overall'] = MyDate::formatDate($review['ratrev_created'], 'M d, Y H:i');
}

MyUtility::dieJsonSuccess([
    'msg' => Label::getLabel('API_TEACHERS_SEARCH_LISTING'),
    'reviews' => $reviews,
    'pageCount' => intval($pageCount),
    'recordCount' => intval($pageCount),
]);
