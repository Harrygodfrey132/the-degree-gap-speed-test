<?php

/**
 * This class is used to handle Teachers class Planning
 * 
 * @package YoCoach
 * @author Fatbit Team
 */
class Plan extends MyAppModel
{

    const DB_TBL = 'tbl_plans';
    const DB_TBL_PREFIX = 'plan_';
    const DB_TBL_LESSON = 'tbl_plan_lessons';
    const DB_TBL_GCLASS = 'tbl_plan_classes';
    /* Levels */
    const LEVEL_BEGINNER = 1;
    const LEVEL_UPPER_BEGINNER = 2;
    const LEVEL_INTERMEDIATE = 3;
    const LEVEL_UPPER_INTERMEDIATE = 4;
    const LEVEL_ADVANCED = 5;
    const PLAN_TYPE_LESSONS = 1;
    const PLAN_TYPE_CLASSES = 2;
    const LISTING_TYPE = 1;

    /**
     * Initialize Plan 
     * 
     * @param int $id
     */
    public function __construct(int $id = 0)
    {
        parent::__construct(static::DB_TBL, 'plan_id', $id);
    }

    /**
     * Delete Plan
     *
     * @param int $userId
     * @return bool
     */
    public function remove(int $userId): bool
    {
        $stmt = ['smt' => 'plan_id = ? AND plan_teacher_id = ?',
            'vals' => [$this->mainTableRecordId, $userId]];
        if (!FatApp::getDb()->deleteRecords(static::DB_TBL, $stmt)) {
            $this->error = FatApp::getDb()->getError();
            return false;
        }
        return true;
    }

    /**
     * Get Plan Levels
     * 
     * @param int $key
     * @return string|array
     */
    public static function getLevels(int $key = null)
    {
        $arr = [
            static::LEVEL_BEGINNER => Label::getLabel('LBL_BEGINNER'),
            static::LEVEL_UPPER_BEGINNER => Label::getLabel('LBL_UPPER_BEGINNER'),
            static::LEVEL_INTERMEDIATE => Label::getLabel('LBL_INTERMEDIATE'),
            static::LEVEL_UPPER_INTERMEDIATE => Label::getLabel('LBL_UPPER_INTERMEDIATE'),
            static::LEVEL_ADVANCED => Label::getLabel('LBL_ADVANCED'),
        ];
        return AppConstant::returArrValue($arr, $key);
    }

    /**
     * Get Lesson Plans
     * 
     * @param array $lessonIds
     * @return array
     */
    public static function getLessonPlans(array $lessonIds): array
    {
        if (count($lessonIds) == 0) {
            return [];
        }
        $srch = new SearchBase(static::DB_TBL, 'plan');
        $srch->joinTable(static::DB_TBL_LESSON, 'LEFT JOIN', 'planles.planles_plan_id = plan.plan_id', 'planles');
        $srch->addMultipleFields(['planles_ordles_id', 'plan_id', 'plan_title', 'plan_detail', 'plan_level', 'plan_links', 'planles_id']);
        $srch->addCondition('planles.planles_ordles_id', 'IN', array_unique($lessonIds));
        $srch->doNotCalculateRecords();
        return FatApp::getDb()->fetchAll($srch->getResultSet(), 'planles_ordles_id');
    }

    /**
     * Get Class Plans
     * 
     * @param array $classIds
     * @return array
     */
    public static function getGclassPlans(array $classIds): array
    {
        if (count($classIds) == 0) {
            return [];
        }
        $srch = new SearchBase(static::DB_TBL, 'plan');
        $srch->joinTable(static::DB_TBL_GCLASS, 'LEFT JOIN', 'plancls.plancls_plan_id = plan.plan_id', 'plancls');
        $srch->addMultipleFields(['plancls_grpcls_id', 'plan_id', 'plan_title', 'plan_detail', 'plan_level', 'plan_links']);
        $srch->addCondition('plancls.plancls_grpcls_id', 'IN', array_unique($classIds));
        $srch->doNotCalculateRecords();
        return FatApp::getDb()->fetchAll($srch->getResultSet(), 'plancls_grpcls_id');
    }

    /**
     * Can Download Plan File
     * 
     * @param int $userId
     * @param int $fileId
     * @return bool
     */
    public function canDownload(int $recordId, int $type, int $userId, int $fileId): bool
    {
        $planId = $this->getMainTableRecordId();
        if (empty($planId) || empty($recordId) || empty($userId) || empty($fileId)) {
            $this->error = Label::getLabel('LBL_INVALID_REQUEST');
            return false;
        }

        $teacherId = Plan::getAttributesById($planId, 'plan_teacher_id');
        if ($teacherId < 1) {
            $this->error = Label::getLabel('LBL_PLAN_NOT_FOUND');
            return false;
        }
        if ($teacherId == $userId) {
            return true;
        }

        if ($type == AppConstant::LESSON) {
            $srch = new SearchBase(Plan::DB_TBL_LESSON, 'planles');
            $srch->addCondition('planles_id', '=', $recordId);
            $srch->addfld('planles.planles_ordles_id');
        } else {
            $srch = new SearchBase(Plan::DB_TBL_GCLASS, 'plancls');
            $srch->addCondition('plancls_id', '=', $recordId);
            $srch->addfld('plancls.plancls_grpcls_id');
        }
        $srch->doNotCalculateRecords();
        $srch->setPageSize(1);
        $row = FatApp::getDb()->fetch($srch->getResultSet());
        if (empty($row)) {
            $this->error = Label::getLabel('LBL_FILE_NOT_FOUND');
            return false;
        }
        /* if (empty($row['planles_ordles_id']) && empty($row['plancls_grpcls_id'])) {
            $srch = new SearchBase(Plan::DB_TBL, 'plan');
            $srch->joinTable(Afile::DB_TBL, 'INNER JOIN', 'file.file_record_id = plan.plan_id', 'file');
            $srch->addCondition('plan.plan_teacher_id', '=', $userId);
            $srch->addCondition('file.file_id', '=', $fileId);
            $srch->doNotCalculateRecords();
            $row = FatApp::getDb()->fetch($srch->getResultSet());
            if (empty($row)) {
                $this->error = Label::getLabel('LBL_FILE_NOT_FOUND');
                return false;
            }
            return true;
        } elseif (!empty($row['planles_ordles_id'])) {
            $srch = new SearchBase(Lesson::DB_TBL, 'ordles');
            $srch->joinTable(Order::DB_TBL, 'INNER JOIN', 'orders.order_id = ordles.ordles_order_id', 'orders');
            $srch->addCondition('ordles.ordles_id', '=', $row['planles_ordles_id']);
            $cnd = $srch->addCondition('orders.order_user_id', '=', $userId);
            $cnd->attachCondition('ordles.ordles_teacher_id', '=', $userId);
            $srch->addFld('orders.order_id');
            $srch->doNotCalculateRecords();
            $row = FatApp::getDb()->fetch($srch->getResultSet());
            if (empty($row)) {
                $this->error = Label::getLabel('LBL_FILE_NOT_FOUND');
                return false;
            }
            return true;
        } elseif (!empty($row['plancls_grpcls_id'])) {
            $srch = new SearchBase(GroupClass::DB_TBL, 'grpcls');
            $srch->joinTable(Order::DB_TBL_GCLASS, 'INNER JOIN', 'ordcls.ordcls_grpcls_id = grpcls.grpcls_id', 'ordcls');
            $srch->joinTable(Order::DB_TBL, 'INNER JOIN', 'orders.order_id = ordcls.ordcls_order_id', 'orders');
            $srch->addCondition('grpcls.grpcls_id', '=', $row['plancls_grpcls_id']);
            $cnd = $srch->addCondition('orders.order_user_id', '=', $userId);
            $cnd->attachCondition('grpcls.grpcls_teacher_id', '=', $userId);
            $srch->addFld('orders.order_id');
            $srch->doNotCalculateRecords();
            $row = FatApp::getDb()->fetch($srch->getResultSet());
            if (empty($row)) {
                $this->error = Label::getLabel('LBL_FILE_NOT_FOUND');
                return false;
            }
            return true;
        } */
        return true;
    }

    public function canViewPlan(int $userId, int $recordId, int $type): bool
    {
        $planId = $this->getMainTableRecordId();
        if (empty($planId) || empty($userId) || empty($recordId) || empty($type)) {
            $this->error = Label::getLabel('LBL_INVALID_REQUEST');
            return false;
        }
        $teacherId = Plan::getAttributesById($planId, 'plan_teacher_id');
        if ($teacherId == $userId) {
            return true;
        }
        $srch = new SearchBase(Plan::DB_TBL_LESSON, 'planles');
        $srch->joinTable(Lesson::DB_TBL, 'INNER JOIN', 'planles.planles_ordles_id = ordles.ordles_id', 'ordles');
        $srch->joinTable(Order::DB_TBL, 'INNER JOIN', 'orders.order_id = ordles.ordles_order_id', 'orders');
        // $srch->addCondition('planles.planles_plan_id', '=', $planId);
        $srch->addCondition('orders.order_user_id', '=', $userId);
        $srch->addCondition('planles.planles_id', '=', $recordId);
        $srch->addFld('orders.order_id');
        $srch->doNotCalculateRecords();
        $row = FatApp::getDb()->fetch($srch->getResultSet());
        if (!empty($row)) {
            return true;
        }

        // $srch = new SearchBase(Lesson::DB_TBL, 'ordles');
        // $srch->joinTable(Order::DB_TBL, 'INNER JOIN', 'orders.order_id = ordles.ordles_order_id', 'orders');
        // $srch->joinTable(Plan::DB_TBL_LESSON, 'LEFT JOIN', 'planles.planles_ordles_id = ordles.ordles_id', 'planles');
        // $srch->addCondition('planles.planles_plan_id', '=', $planId);
        // $srch->addCondition('orders.order_user_id', '=', $userId);
        // $srch->addCondition('planles_id', '=', $recordId);
        // $srch->addFld('orders.order_id');
        // $srch->doNotCalculateRecords();
        // $row = FatApp::getDb()->fetch($srch->getResultSet());
        // if (!empty($row)) {
        //     return true;
        // }

        $srch = new SearchBase(Plan::DB_TBL_GCLASS, 'plancls');
        $srch->joinTable(GroupClass::DB_TBL, 'INNER JOIN', 'plancls.plancls_grpcls_id = grpcls.grpcls_id', 'grpcls');
        $srch->joinTable(Order::DB_TBL_GCLASS, 'INNER JOIN', 'ordcls.ordcls_grpcls_id = grpcls.grpcls_id', 'ordcls');
        $srch->joinTable(Order::DB_TBL, 'INNER JOIN', 'ordcls.ordcls_order_id = orders.order_id', 'orders');
        // $srch->addCondition('planles.planles_plan_id', '=', $planId);
        $srch->addCondition('orders.order_user_id', '=', $userId);
        $srch->addCondition('plancls.plancls_id', '=', $recordId);
        $srch->addFld('orders.order_id');
        $srch->doNotCalculateRecords();
        $row = FatApp::getDb()->fetch($srch->getResultSet());
        if (!empty($row)) {
            return true;
        }
        // $srch = new SearchBase(GroupClass::DB_TBL, 'grpcls');
        // $srch->joinTable(Order::DB_TBL_GCLASS, 'INNER JOIN', 'ordcls.ordcls_grpcls_id = grpcls.grpcls_id', 'ordcls');
        // $srch->joinTable(Order::DB_TBL, 'INNER JOIN', 'ordcls.ordcls_order_id = orders.order_id', 'orders');
        // $srch->joinTable(Plan::DB_TBL_GCLASS, 'LEFT JOIN', 'plancls.plancls_grpcls_id = grpcls.grpcls_id', 'plancls');
        // $srch->addCondition('plancls.plancls_plan_id', '=', $planId);
        // $srch->addCondition('orders.order_user_id', '=', $userId);
        // $srch->addCondition('plancls_grpcls_id', '=', $recordId);
        // $srch->addFld('orders.order_id');
        // $srch->doNotCalculateRecords();
        // $row = FatApp::getDb()->fetch($srch->getResultSet());
        // if (!empty($row)) {
        //     return true;
        // }
        $this->error = Label::getLabel('LBL_ACCESS_DENIED');
        return false;
    }

}
