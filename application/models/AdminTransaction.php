<?php

/**
 * This class is used to record admin transactions
 * 
 * @package YoCoach
 * @author Fatbit Team
 */
class AdminTransaction extends MyAppModel
{

    const DB_TBL = 'tbl_admin_transactions';
    const DB_TBL_PREFIX = 'admtxn_';
    /* Transaction Record Types */
    const TYPE_LESSON = 1;
    const TYPE_GROUP_CLASS = 2;
    /* Types */
    const TYPE_CREDIT = 1;
    const TYPE_DEBIT = 2;

    private $recordType;
    private $recordId;

    /**
     * Initialize Transaction
     * 
     * @param int $recordType
     * @param int $recordId
     */
    public function __construct(int $recordId, int $recordType)
    {
        $this->recordType = $recordType;
        $this->recordId = $recordId;
        parent::__construct(static::DB_TBL, 'admtxn_id', 0);
    }

    /**
     * Save Transaction
     * 
     * @param float $points
     * @param string $comment
     * @return bool
     */
    public function store(float $points, string $comment): bool
    {
        $transactionData = [
            'admtxn_record_type' => $this->recordType,
            'admtxn_record_id' => $this->recordId,
            'admtxn_amount' => $points,
            'admtxn_comment' => $comment,
            'admtxn_datetime' => date('Y-m-d H:i:s')
        ];
        $this->assignValues($transactionData);
        if (!$this->addNew()) {
            return false;
        }
        return true;
    }


    /**
     * Get Types
     * 
     * @param int $key
     * @return string|array
     */
    public static function getTypes(int $key = null)
    {
        $arr = [
            static::TYPE_LESSON => Label::getLabel('admtxn_Lesson'),
            static::TYPE_GROUP_CLASS => Label::getLabel('admtxn_GROUP_CLASS')
        ];
        return AppConstant::returArrValue($arr, $key);
    }

    /**
     * Get Credit Debit Types
     * 
     * @param int $key
     * @return string|array
     */
    public static function getCreditDebitTypes(int $key = null)
    {
        $arr = [
            static::TYPE_CREDIT => Label::getLabel('LBL_Credit'),
            static::TYPE_DEBIT => Label::getLabel('LBL_Debit')
        ];
        return AppConstant::returArrValue($arr, $key);
    }

    /**
     * Format Comments
     * 
     * @param string $comments
     * @return string
     */
    public static function formatComments(string $comments): string
    {
        $comments = preg_replace('/<\/?a[^>]*>/', '', $comments);
        return CommonHelper::htmlEntitiesDecode($comments);
    }
}
