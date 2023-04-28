<?php

foreach ($reviews as &$review) {
    $review['user_image'] = MyUtility::makeFullUrl('Image', 'show', [Afile::TYPE_USER_PROFILE_IMAGE, $review['ratrev_user_id'], Afile::SIZE_SMALL]);
    $review['ratrev_created'] =  MyDate::formatDate($review['ratrev_created'], 'M d, Y');
}


MyUtility::dieJsonSuccess([
    'msg' => Label::getLabel('API_TEACHERS_SEARCH_LISTING'),
    'reviews' => $reviews,
    'recordCount' => $pageCount,
    'pageCount' => $pageCount,
]);
