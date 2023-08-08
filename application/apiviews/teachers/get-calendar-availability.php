<?php

defined('SYSTEM_INIT') or die('Invalid Usage.');
// $minutes = ceil(date('i', strtotime(date('Y-m-d H:i:s'))) / 15) * 15;
// $currentDateTime = strtotime(MyDate::formatDate(date('Y-m-d H:' . $minutes . ':s')));
$currentDateTime = strtotime(MyDate::formatDate(date('Y-m-d H:i:s')));
$bookingBefore = 2;
$bookingBeforeDate = strtotime('+ ' . $bookingBefore . ' Hours', $currentDateTime);


foreach ($scheduledData as $key => $scheduled) {
    $scheduledData[$key]['start'] = strtotime($scheduled['start']);
    $scheduledData[$key]['end'] = strtotime($scheduled['end']);
}
echo 'Book Before:' . date('Y-m-d H:i:s', $bookingBeforeDate);
$availability = [];
foreach ($userAvailability as $avail) {
    $slots = [];
    $startDateTime = $slotStartDate = strtotime($avail['start']);
    $endDateTime = strtotime($avail['end']);
    if ($bookingBeforeDate  < $endDateTime) {
        if ($bookingBeforeDate > $startDateTime) {
            $startDateTime = $bookingBeforeDate;
        }
        while ($startDateTime <= $endDateTime) {
            /* prepare start and end date */
            $end = strtotime('+ ' . $duration . ' minutes', $startDateTime);

            /* remove already booked slots */
            $isScheduled = false;
            foreach ($scheduledData as $scheduled) {
                if (($startDateTime >= $scheduled['start'] && $startDateTime <= $scheduled['end']) || ($end >= $scheduled['start'] && $end <= $scheduled['end'])) {
                    $isScheduled = true;
                    break;
                }
            }
            if ($isScheduled) {
                $startDateTime = $end;
                continue;
            }

            /* add to slots array */
            $slots[] = [
                'start' => date('Y-m-d H:i:s', $startDateTime),
                'end' => date('Y-m-d H:i:s', $end),
            ];
            /* set next slot start date */
            $startDateTime = $end;
        }
    }
    $availability[] = [
        'date' => date('Y-m-d', $slotStartDate),
        'slots' => $slots
    ];
}

/**
 * Create all the date array from start date to end date
 */
// while (strtotime($endTime) > $startDateTime) {
//     $slots[date('Y-m-d', $startDateTime)] = [
//         'date' => date('Y-m-d', $startDateTime),
//         'slots' => []
//     ];
//     $startDateTime = strtotime('+1 day', $startDateTime);
// }
// $counter = 0;
// foreach ($userAvailability as $availability) {
//     $startUnix = strtotime($availability['start']);
//     $endUnix = strtotime($availability['end']);
//     echo $bookingBeforeDate. ' > ' . $startUnix;
//     echo '<br>';
//     if ($bookingBeforeDate > $startUnix) {
//         $startUnix = $bookingBeforeDate;
//     }
//     if ($endUnix > strtotime($endTime)) {
//         $endUnix = strtotime($endTime);
//     }
//     $minutes = date('i', $startUnix);
//     if (!array_key_exists($minutes, $slotsStartArray)) {
//         foreach ($slotsStartArray as $slot) {
//             if ($counter == 0) {
//                 if(date('Y-m-d', $startUnix) != date('Y-m-d')){
//                     $startUnix = $startUnix;
//                 } else {
//                     $startUnix = strtotime('+ ' . ($slot - $minutes) . ' minutes', $startUnix);
//                 }
//                 $startUnix = strtotime(date('Y-m-d H:i:00', $startUnix));
//                 break;
//             }
//         }
//         $counter++;
//     }
    
//     $slotStartTime = $startUnix;
//     while ($endUnix > $slotStartTime) {
//         $slotEndTime = strtotime('+ ' . $duration . ' minutes', $slotStartTime);
//         if ($slotEndTime > $endUnix) {
//             $slotStartTime = $slotEndTime;
//             continue;
//         }
//         $isScheduled = false;
//         foreach ($scheduledData as $scheduled) {
//             if (strtotime($scheduled['start']) < $slotEndTime && strtotime($scheduled['end']) > $slotStartTime) {
//                 $slotStartTime = max(strtotime($scheduled['end']), $slotEndTime);
//                 $isScheduled = true;
//                 break;
//             }
//         }
//         if ($isScheduled) {
//             continue;
//         }
//         if ($slotStartTime < strtotime($startTime) || $slotStartTime > strtotime($endTime)) {
//             $slotStartTime = strtotime('+ 15 minutes', $slotStartTime);
//             continue;
//         }
//         if (!array_key_exists(date('Y-m-d', $slotStartTime), $slots)) {
//             $slots[date('Y-m-d', $slotStartTime)] = [
//                 'date' => date('Y-m-d', $slotStartTime),
//                 'slots' => []
//             ];
//         }
//         $slots[date('Y-m-d', $slotStartTime)]['slots'][] = [
//             'start' => date('Y-m-d H:i:s', $slotStartTime),
//             'end' => date('Y-m-d H:i:s', $slotEndTime)
//         ];
//         $slotStartTime = strtotime('+ 15 minutes', $slotStartTime);
//     }
// }

// $availability = [];
// foreach ($slots as $key => $value) {
//     if (!empty($value['slots'])) {
//         array_push($availability, $value);
//     }
// }
$data['calendarDays'] = $calendarDays;
$data['availability'] = $availability;
$data['msg'] = Label::getLabel('API_TEACHER_AVAILABILITY');
MyUtility::dieJsonSuccess($data);
