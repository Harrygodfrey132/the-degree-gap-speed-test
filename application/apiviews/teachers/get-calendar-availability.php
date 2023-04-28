<?php

defined('SYSTEM_INIT') or die('Invalid Usage.');
$currentDateTime = strtotime(MyDate::formatDate(date('Y-m-d H:i:s')));
$bookingBeforeDate = strtotime('+ ' . $bookingBefore . ' Hours', $currentDateTime);
$slotsStartArray = [00, 15, 30, 45, 60];
$slots = [];
$startDateTime = strtotime($startTime);
/**
 * Create all the date array from start date to end date
 */
while (strtotime($endTime) > $startDateTime) {
    $slots[date('Y-m-d', $startDateTime)] = [
        'date' => date('Y-m-d', $startDateTime),
        'slots' => []
    ];
    $startDateTime = strtotime('+1 day', $startDateTime);
}
$counter = 0;
foreach ($userAvailability as $availability) {
    $startUnix = strtotime($availability['start']);
    $endUnix = strtotime($availability['end']);
    if ($bookingBeforeDate > $startUnix) {
        $startUnix = $bookingBeforeDate;
    }
    if ($endUnix > strtotime($endTime)) {
        $endUnix = strtotime($endTime);
    }
    $minutes = date('i', $startUnix);
    if (!array_key_exists($minutes, $slotsStartArray)) {
        foreach ($slotsStartArray as $slot) {
            if ($counter == 0) {
                if(date('Y-m-d', $startUnix) != date('Y-m-d')){
                    $startUnix = $startUnix;
                } else {
                    $startUnix = strtotime('+ ' . ($slot - $minutes) . ' minutes', $startUnix);
                }
                $startUnix = strtotime(date('Y-m-d H:i:00', $startUnix));
                break;
            }
        }
        $counter++;
    }
    
    $slotStartTime = $startUnix;
    while ($endUnix > $slotStartTime) {
        $slotEndTime = strtotime('+ ' . $duration . ' minutes', $slotStartTime);
        if ($slotEndTime > $endUnix) {
            $slotStartTime = $slotEndTime;
            continue;
        }
        $isScheduled = false;
        foreach ($scheduledData as $scheduled) {
            if (strtotime($scheduled['start']) < $slotEndTime && strtotime($scheduled['end']) > $slotStartTime) {
                $slotStartTime = max(strtotime($scheduled['end']), $slotEndTime);
                $isScheduled = true;
                break;
            }
        }
        if ($isScheduled) {
            continue;
        }
        if ($slotStartTime < strtotime($startTime) || $slotStartTime > strtotime($endTime)) {
            $slotStartTime = strtotime('+ 15 minutes', $slotStartTime);
            continue;
        }
        if (!array_key_exists(date('Y-m-d', $slotStartTime), $slots)) {
            $slots[date('Y-m-d', $slotStartTime)] = [
                'date' => date('Y-m-d', $slotStartTime),
                'slots' => []
            ];
        }
        $slots[date('Y-m-d', $slotStartTime)]['slots'][] = [
            'start' => date('Y-m-d H:i:s', $slotStartTime),
            'end' => date('Y-m-d H:i:s', $slotEndTime)
        ];
        $slotStartTime = strtotime('+ 15 minutes', $slotStartTime);
    }
}

$availability = [];
foreach ($slots as $key => $value) {
    if (!empty($value['slots'])) {
        array_push($availability, $value);
    }
}
$data['calendarDays'] = $calendarDays;
$data['availability'] = $availability;
$data['msg'] = Label::getLabel('API_TEACHER_AVAILABILITY');
MyUtility::dieJsonSuccess($data);
