<?php

/**
 * This class is used to handle Reward Point
 * 
 * @package YoCoach
 * @author Fatbit Team
 */
class RewardPoint extends MyAppModel
{

    const DB_TBL = 'tbl_reward_points';
    const DB_TBL_PREFIX = 'repnt_';
    /* Reward Types */
    const TYPE_USER_SIGNUP = 1;
    const TYPE_FIRST_PURCHASE = 2;
    const TYPE_POINTS_USED = 3;
    /* Types */
    const TYPE_CREDIT = 1;
    const TYPE_DEBIT = 2;

    private $userId;
    private $rewardType;

    /**
     * Initialize Transaction
     * 
     * @param int $userId
     * @param int $rewardType
     */
    public function __construct(int $userId, int $rewardType = 0)
    {
        $this->userId = $userId;
        $this->rewardType = $rewardType;
        parent::__construct(static::DB_TBL, 'repnt_id', 0);
    }

    /**
     * Wallet Credit
     * 
     * @param float $points
     * @param string $comment
     * @return bool
     */
    public function credit(float $points, string $comment): bool
    {
        return $this->store(abs($points), $comment);
    }

    /**
     * Wallet Debit 
     * 
     * @param float $points
     * @param string $comment
     * @return bool
     */
    public function debit(float $points, string $comment): bool
    {
        return $this->store(FatUtility::float(-1 * abs($points)), $comment);
    }

    /**
     * Save Transaction
     * 
     * @param float $points
     * @param string $comment
     * @return bool
     */
    private function store(float $points, string $comment): bool
    {
        $transactionData = [
            'repnt_type' => $this->rewardType,
            'repnt_user_id' => $this->userId,
            'repnt_points' => $points,
            'repnt_comment' => $comment,
            'repnt_datetime' => date('Y-m-d H:i:s')
        ];
        $this->assignValues($transactionData);
        if (!$this->addNew()) {
            return false;
        }
        $sql = 'UPDATE ' . UserSetting::DB_TBL .
                ' SET user_credit_balance = user_credit_balance + ' .
                $points . ' WHERE user_id = ' . $this->userId;
        if (!FatApp::getDb()->query($sql)) {
            $this->error = FatApp::getDb()->getError();
            return false;
        }
        return true;
    }

    /**
     * Get user by  rewardId
     * 
     * @param int $rewardId
     * @return null|array
     */
    public static function getUserByRewardId(int $rewardId)
    {
        $srch = new SearchBase(static::DB_TBL, 'repnt');
        $srch->joinTable(User::DB_TBL, 'INNER JOIN', 'user.user_id = repnt.repnt_user_id', 'user');
        $srch->joinTable(UserSetting::DB_TBL, 'LEFT JOIN', 'usrset.user_id = user.user_id', 'usrset');
        $srch->addMultipleFields(['repnt_points', 'repnt_comment', 'user_first_name', 'user_last_name', 'user_lang_id', 'user_email']);
        $srch->addCondition('repnt.repnt_id', '=', $rewardId);
        $srch->doNotCalculateRecords();
        return FatApp::getDb()->fetch($srch->getResultSet());
    }

    /**
     * Send Email
     * 
     * @return bool
     */
    public function sendEmail(): bool
    {
        $rewardId = $this->getMainTableRecordId();
        $reward = static::getUserByRewardId($rewardId);
        if (empty($reward)) {
            $this->error = Label::getLabel('LBL_INVALID_REQUEST');
            return false;
        }
        $langId = FatUtility::int($reward['user_lang_id']);
        if (0 >= $langId) {
            $langId = MyUtility::getSiteLangId();
        }
        $rewardTypeLabel = Label::getLabel('LBL_CREDITED');
        if ($reward["repnt_points"] < 0) {
            $rewardTypeLabel = Label::getLabel('LBL_DEBITED');
        }
        $vars = [
            '{user_fullname}' => $reward["user_first_name"] . ' ' . $reward["user_last_name"],
            '{repnt_type}' => $rewardTypeLabel,
            '{repnt_amount}' => $reward['repnt_points'],
            '{repnt_comments}' => $reward["repnt_comment"],
        ];
        $mail = new FatMailer($langId, 'account_credited_debited');
        $mail->setVariables($vars);
        if (!$mail->sendMail([$reward["user_email"]])) {
            $this->error = $mail->getError();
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
            static::TYPE_USER_SIGNUP => Label::getLabel('REPNT_USER_SIGNUP'),
            static::TYPE_FIRST_PURCHASE => Label::getLabel('REPNT_FIRST_PURCHASE'),
            static::TYPE_POINTS_USED => Label::getLabel('REPNT_POINTS_USED'),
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
