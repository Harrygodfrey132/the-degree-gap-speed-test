<?php

$upcomingSession = [];
$lessonStartUnix = null;
$lessons = $classes = [];
$durationLabel = Label::getLabel('LBL_({n}_MINS)');
if (!empty($upComingLessons)) {
    $cancelDuration = FatApp::getConfig('CONF_LESSON_CANCEL_DURATION');
    $rescheduleDuration = FatApp::getConfig('CONF_LESSON_RESCHEDULE_DURATION');
    $reportIssueDuration = FatApp::getConfig('CONF_REPORT_ISSUE_HOURS_AFTER_COMPLETION');
    $escalateIssueDuration = FatApp::getConfig('CONF_ESCALATED_ISSUE_HOURS_AFTER_RESOLUTION');
    $lessonTitle = Label::getLabel('LBL_{title}_WITH_{name}');
    foreach ($upComingLessons as $lesson) {
        array_push($lessons, [
            'ordles_id' => $lesson['ordles_id'],
            'user_id' => $lesson['user_id'],
            'ordles_title' => $lesson['lessonTitle'],
            'ordles_teacher_id' => $lesson['ordles_teacher_id'],
            'ordles_tlang_name' => $lesson['ordles_tlang_name'],
            'status' => $lesson['ordles_status'],
            'country_name' => $lesson['country_name'],
            'order_type' => $lesson['order_type'],
            'user_name' => $lesson['first_name'] . ' ' . $lesson['last_name'],
            'ordles_lesson_time_info' => $lesson['ordles_lesson_time_info'],
            'ordles_lesson_starttime' => $lesson['ordles_lesson_starttime'],
            'ordles_lesson_endtime' => $lesson['ordles_lesson_endtime'],
            'ordles_currenttime_unix' => $lesson['ordles_currenttime_unix'],
            'ordles_starttime_unix' => FatUtility::int($lesson['ordles_starttime_unix']),
            'ordles_endtime_unix' => FatUtility::int($lesson['ordles_endtime_unix']),
            'ordles_remaining_unix' => ($lesson['ordles_remaining_unix'] >= 0) ? $lesson['ordles_remaining_unix'] : 0,
            'ordles_endtime_remaining_unix' => ($lesson['ordles_endtime_remaining_unix'] >= 0) ? $lesson['ordles_endtime_remaining_unix'] : 0,
            'ordles_duration' => $lesson['ordles_duration'],
            'ordles_duration_lbl' => str_replace(['{n}'], [$lesson['ordles_duration']], $durationLabel),
            'ordles_startTime' => (empty($lesson['ordles_starttime_unix'])) ? '' : date('H:i', $lesson['ordles_starttime_unix']),
            'ordles_startDate' => (empty($lesson['ordles_starttime_unix'])) ? '' : $myDate->convertToLocal(date('l, M d, Y', $lesson['ordles_starttime_unix'])),
            'user_photo' => FatCache::getCachedUrl(MyUtility::makeFullUrl('Image', 'show', [Afile::TYPE_USER_PROFILE_IMAGE, $lesson['user_id'], Afile::SIZE_SMALL], CONF_WEBROOT_FRONT_URL), CONF_DEF_CACHE_TIME, '.jpg') . '?t=' . time(),
            'canRateLesson' => $lesson['canRateLesson'],
            'canReportIssue' => $lesson['canReportIssue'],
            'canCancelLesson' => $lesson['canCancelLesson'],
            'canScheduleLesson' => $lesson['canScheduleLesson'],
            'canRescheduleLesson' => $lesson['canRescheduleLesson'],
            'cancelTime' => $cancelDuration * 60,
            'rescheduleTime' => $rescheduleDuration * 60,
            'reportIssueTime' => $reportIssueDuration * 60,
            'escalateIssueTime' => $escalateIssueDuration * 60,
            'canCancelTill' => date('Y-m-d H:i:s', strtotime($lesson['ordles_lesson_starttime'] . ' - ' . $cancelDuration . ' hour')),
            'canRescheduleTill' => date('Y-m-d H:i:s', strtotime($lesson['ordles_lesson_starttime'] . ' - ' . $rescheduleDuration . ' hour')),
            'canReportIssueTill' => date('Y-m-d H:i:s', strtotime($lesson['ordles_lesson_endtime'] . ' + ' . $reportIssueDuration . ' hour')),
            'canEscalateIssueTill' => 'To be updated'
        ]);
    }
    $upcomingSession = [
        'id' => $lessons[0]['ordles_id'],
        'remaining_unix' => $lessons[0]['ordles_remaining_unix'],
        'ordles_starttime_unix' => $lessons[0]['ordles_starttime_unix'],
        'user_name' => $lessons[0]['user_name'],
        'order_type' => $lessons[0]['order_type'],
        'user_country_name' => $lessons[0]['country_name'],
        'duration' => str_replace(['{n}'], [$lessons[0]['ordles_duration']], $durationLabel),
        'startDate' => $myDate->convertToLocal(date('l, M d, Y', $lessons[0]['ordles_starttime_unix'])),
        'startTime' => date('H:i', $lessons[0]['ordles_starttime_unix']),
        'title' => str_replace(['{title}', '{name}'], [$lessons[0]['ordles_title'], $lessons[0]['user_name']], $lessonTitle),
        'user_photo' => FatCache::getCachedUrl(MyUtility::makeFullUrl('Image', 'show', [Afile::TYPE_USER_PROFILE_IMAGE, $lessons[0]['user_id'], Afile::SIZE_SMALL], CONF_WEBROOT_FRONT_URL), CONF_DEF_CACHE_TIME, '.jpg') . '?t=' . time()
    ];
    $lessonStartUnix = $lessons[0]['ordles_starttime_unix'];
}
if (!empty($upComingClasses)) {
    $cancelDuration = FatApp::getConfig('CONF_CLASS_CANCEL_DURATION');
    $reportIssueDuration = FatApp::getConfig('CONF_REPORT_ISSUE_HOURS_AFTER_COMPLETION');
    $escalateIssueDuration = FatApp::getConfig('CONF_ESCALATED_ISSUE_HOURS_AFTER_RESOLUTION');
    foreach ($upComingClasses as $class) {
        array_push($classes, [
            'id' => $class['ordcls_id'],
            'title' => $class['grpcls_title'],
            'order_type' => $class['order_type'],
            'canEdit' => $class['canEdit'],
            'remaining_unix' => $class['grpcls_remaining_unix'],
            'grpcls_start_datetime' => $class['grpcls_start_datetime'],
            'grpcls_end_datetime' => $class['grpcls_end_datetime'],
            'grpcls_starttime_unix' => $class['grpcls_starttime_unix'],
            'duration' => str_replace(['{n}'], [$class['grpcls_duration']], $durationLabel),
            'startDate' => $myDate->convertToLocal(date('l, M d, Y', $class['grpcls_starttime_unix'])),
            'startTime' => date('H:i', $class['grpcls_starttime_unix']),
            'user_name' => $class['teacher_first_name'] . ' ' . $class['teacher_last_name'],
            'user_country_name' => $class['teacher_country'],
            'user_photo' => FatCache::getCachedUrl(MyUtility::makeFullUrl('Image', 'show', [Afile::TYPE_USER_PROFILE_IMAGE, $class['grpcls_teacher_id'], Afile::SIZE_SMALL], CONF_WEBROOT_FRONT_URL), CONF_DEF_CACHE_TIME, '.jpg') . '?t=' . time(),
            'canRateClass' => $class['canRateClass'],
            'canReportClass' => $class['canReportClass'],
            'canCancelClass' => $class['canCancelClass'],
            'cancelTime' => $cancelDuration * 60,
            'reportIssueTime' => $reportIssueDuration * 60,
            'escalateIssueTime' => $escalateIssueDuration * 60,
            'canCancelTill' => date('Y-m-d H:i:s', strtotime($class['grpcls_start_datetime'] . ' - ' . $cancelDuration . ' hour')),
            'canReportIssueTill' => date('Y-m-d H:i:s', strtotime($class['grpcls_end_datetime'] . ' + ' . $reportIssueDuration . ' hour')),
            'canEscalateIssueTill' => 'To be updated'
        ]);
    }
    $classStartUnix = $classes[0]['grpcls_starttime_unix'];
    if (!empty($lessonStartUnix) && $lessonStartUnix > $classStartUnix) {
        $upcomingSession = $classes[0];
    }
}

foreach ($topRatedTeachers as &$teacher) {
    $teacher['user_photo'] = FatCache::getCachedUrl(MyUtility::makeFullUrl('Image', 'show', [Afile::TYPE_USER_PROFILE_IMAGE, $teacher['user_id'], Afile::SIZE_MEDIUM], CONF_WEBROOT_FRONT_URL), CONF_IMG_CACHE_TIME, '.jpg') . '?t=' . time();
    $teacher['user_country_name'] = $teacher['country_name']['name'];
}

$detail = [
    [
        'title' => Label::getLabel('LBL_NEXT_SESSION'),
        'layout_type' => 'next_session',
        'lists' => empty($upcomingSession) ? [] : [$upcomingSession]
    ],
    [
        'title' => Label::getLabel('LBL_STATS'),
        'layout_type' => 'stats',
        'lists' => [
            [
                'title' => Label::getLabel('LBL_SCHEDULED_LESSONS'),
                'value' => $schLessonCount,
                'type' => 'scheduled_lessons'
            ],
            [
                'title' => Label::getLabel('LBL_TOTAL_LESSONS'),
                'value' => $totalLesson,
                'type' => 'total_lessons',
            ],
            [
                'title' => Label::getLabel('LBL_TOTAL_CLASSES'),
                'value' => $totalClasses,
                'type' => 'total_classes',
            ],
            [
                'title' => Label::getLabel('LBL_WALLET_BALANCE'),
                'value' => MyUtility::formatMoney($walletBalance),
                'type' => 'wallet_balance'
            ]
        ]
    ],
    [
        'title' => Label::getLabel('LBL_MY_LESSONS'),
        'layout_type' => 'lessons',
        'lists' => $lessons
    ],
    [
        'title' => Label::getLabel('LBL_MY_CLASSES'),
        'layout_type' => 'classes',
        'lists' => $classes
    ],
    [
        'title' => Label::getLabel('API_DASHBOARD_FIND_TUTORS_TEXT'),
        'layout_type' => 'findtutors'
    ],
    [
        'title' => Label::getLabel('LBL_TOP_RATED_TEACHER'),
        'layout_type' => 'topteachers',
        'lists' => array_values($topRatedTeachers)
    ],
];
$detail['msg'] = Label::getLabel('API_DASHBOARD_DETAILS');
MyUtility::dieJsonSuccess($detail);
