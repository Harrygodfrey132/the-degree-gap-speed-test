<?php

/**
 * This class is used to handle Rating FReview
 * 
 * @package YoCoach
 * @author Fatbit Team
 */
class Refer extends FatModel
{

    const DB_TBL = 'tbl_referal_rewards';
    const DB_TBL_PREFIX = 'ref_';
    const TYPE_REGISTRATION = 1;
    const TYPE_PURCHASE = 2;
    const ADD_CREDITS = 1;
    const SUB_CREDITS = 0;
    private $userId;

    /**
     * Initialize Referal System.
     *
     * @param int $id
     */
    public function __construct(int $userId)
    {
        $this->userId = $userId;
        parent::__construct();
    }

    /**
     * Generate and save referal code.
     *
     * @param int $userId
     * @return bool|string returns code on success or false.
     */
    public function generateAndSaveCode()
    {
        $userId = $this->userId;
        $name = User::getAttributesById($userId, ['user_first_name'])['user_first_name'];
        $code = mb_strtoupper(substr($name, 0, 2)) . $userId . str_replace(['=', '+', '/'], '', base64_encode(random_bytes(3)));
        $data = ['user_referral_code' =>  $code, 'user_id' => $userId];
        $record = new TableRecord(User::DB_TBL_SETTING);
        $record->assignValues($data);
        if (!$record->addNew([], $data)) {
            $this->error = $record->getError();
            return false;
        }
        return $code;
    }

    /**
     * Get code by user id.
     *
     * @param int $userId
     * @return string returns code on success or empty string.
     */
    public static function getCodeById(int $userId)
    {
        $code = UserSetting::getSettings($userId, ['user_referral_code'])['user_referral_code'];
        return $code ?? '';
    }

    /**
     * Get user from referal code.
     *
     * @param string $code
     * @return bool|array returns user array or false.
     */
    public static function getUserIdFromCode(string $code)
    {
        $srch = new SearchBase(UserSetting::DB_TBL);
        $srch->doNotCalculateRecords();
        $srch->addCondition('user_referral_code', '=', $code);
        $srch->addMultipleFields(['user_id']);
        return FatApp::getDb()->fetch($srch->getResultSet())['user_id'];
    }

    /**
     * Validate user for referral credits.
     *
     * @return bool|array returns user array or false.
     */
    public function checkValidUser()
    {
        $srch = new SearchBase(User::DB_TBL);
        $srch->doNotCalculateRecords();
        $srch->addCondition('user_id', '=', $this->userId);
        $srch->addCondition('user_active', '=', AppConstant::YES);
        $srch->addDirectCondition('user_verified IS NOT NULL');
        $srch->addDirectCondition('user_deleted IS NULL');
        return FatApp::getDb()->fetch($srch->getResultSet());
    }

    /**
     * Set up referral credits for users
     *
     * @param int $type
     * @param string $referCode
     * @return bool
     */
    public function setUpReferalCredits(int $type, string $referCode)
    {
        if (FatApp::getConfig('CONF_ENABLE_REFERRAL_REWARDS') == AppConstant::NO) {
            UserAuth::resetReferal();
            return true;
        }
        if (empty($referCode)) {
            return true;
        }
        if (!$referrerId = static::getUserIdFromCode($referCode)) {
            return true;
        }
        if (!$this->setUserReferrerId($referrerId)) {
            return false;
        }
        if (!$this->giveCreditsToUsers($type)) {
            return false;
        }
        return true;
    }

     /**
     * Set user referrer id
     *
     * @param int $referrerId
     * @return bool
     */
    public function setUserReferrerId($referrerId)
    {
        $userSetting = new UserSetting($this->userId);
        if (!$userSetting->saveData(['user_referred_by' => $referrerId])) {
            $this->error = $userSetting->getError();
            return false;
        }
        return true;
    }

    /**
     * Save referal credits in db.
     *
     * @param string $type
     * @return bool
     */
    public function giveCreditsToUsers($type)
    {
        $referralId = $this->userId;
        if (!$this->checkValidUser()) {
            return true;
        }
        $referrerId = $this->getUserReferrerId();
        if (!$referrerId) {
            return true;
        }
        $referalSettngs = json_decode(FatApp::getConfig('CONF_REFERRAL_SETTINGS'), true);
        $referrer = [];
        $referral = [];
        $referrer['user_id'] = $referrerId;
        $referral['user_id'] = $referralId;
        $referralDetails = User::getAttributesById($referralId, ['user_first_name', 'user_last_name']);
        if ($type == static::TYPE_REGISTRATION) {
            $referrer['credits'] = $referalSettngs['referrer_registration_reward_points'];
            $referral['credits'] = $referalSettngs['referral_registration_reward_points'];
            $referrer['type'] = RewardPoint::TYPE_USER_SIGNUP;
            $referral['type'] = RewardPoint::TYPE_USER_SIGNUP;
            $referral['comment'] = Label::getLabel('LBL_REFER_POINTS');
            $comment = str_replace('{name}', $referralDetails['user_first_name'] . ' ' . $referralDetails['user_last_name'], Label::getLabel('LBL_FROM_{name}'));
            $referrer['comment'] = $comment;
        } else {
            $referrer['credits'] = $referalSettngs['referrer_purchase_reward_points'];
            $referral['credits'] = $referalSettngs['referral_purchase_reward_points'];
            $referrer['type'] = RewardPoint::TYPE_FIRST_PURCHASE;
            $referral['type'] = RewardPoint::TYPE_FIRST_PURCHASE;
            $referral['comment'] = Label::getLabel('LBL_REFER_POINTS');
            $comment = str_replace('{name}', $referralDetails['user_first_name'] . ' ' . $referralDetails['user_last_name'], Label::getLabel('LBL_FROM_{name}'));
            $referrer['comment'] = $comment;
        }
        $rewardData[] = $referrer;
        $rewardData[] =  $referral;
        foreach ($rewardData as  $row) {
            $rewardPoints = new RewardPoint($row['user_id'], $row['type']);
            if (!$rewardPoints->credit($row['credits'], $row['comment'])) {
                $this->error = $rewardPoints->getError();
                return false;
            }
        }
        UserAuth::resetReferal();
        return true;
    }

    /**
     * returns referId of user referrer.
     *
     * @return null|int
     */
    public function getUserReferrerId()
    {
        return UserSetting::getSettings($this->userId, ['user_referred_by'])['user_referred_by'];
    }

    /**
     * returns refercode of user referrer.
     *
     * @return string
     */
    public function getUserReferrerCode()
    {
        return  static::getCodeById($this->getUserReferrerId());
    }

    /**
     * converts credits to money.
     *
     * @param float $credits
     * @return float
     */
    public static function creditsToMoneyConverstion($credits)
    {
        return round($credits / json_decode(FatApp::getConfig('CONF_REFERRAL_SETTINGS'), true)['reward_point_value'], 2);
    }

    /**
     * converts money to credits.
     *
     * @param float $money
     * @return float
     */
    public static function moneyToCreditConverstion($money)
    {
        return round($money * json_decode(FatApp::getConfig('CONF_REFERRAL_SETTINGS'), true)['reward_point_value'], 2);
    }
}
