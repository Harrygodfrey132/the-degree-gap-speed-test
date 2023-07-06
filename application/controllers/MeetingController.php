<?php

/**
 * Meeting Controller
 *  
 * @package YoCoach
 * @author Fatbit Team
 */
class MeetingController extends FatController
{

    public function __construct(string $action)
    {
        parent::__construct($action);
    }

    public function callback()
    {
        $post = json_decode(file_get_contents('php://input'), true) ?? [];
        if (empty($post)) {
            FatUtility::dieJsonError('NO DATA RECEIVED!');
        }
        /* Meeting tool exists */
        $tool = MeetingTool::getDetail(0);
        if (!class_exists($tool['metool_code'] ?? '')) {
            FatUtility::dieJsonError('MEETING TOOL NOT FOUND!');
        }
        /* Initialize meeting tool */
        $toolObj = new $tool['metool_code']();
        if (!$toolObj->initMeetingTool()) {
            FatUtility::dieJsonError($toolObj->getError());
        }
        /* Event settlements */
        if (!$toolObj->eventSettlements($post)) {
            FatUtility::dieJsonError($toolObj->getError());
        }
    }

}
