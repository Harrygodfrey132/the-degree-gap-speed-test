<?php

use Google\Service\Analytics\UserRef;

/**
 * This class is used to handle User Addresses
 * 
 * @package YoCoach
 * @author Fatbit Team
 */
class UserAddresses extends MyAppModel
{

    const DB_TBL = 'tbl_user_addresses';
    const DB_TBL_PREFIX = 'usradd_';
    const TYPE_WORK = 1;
    const TYPE_OFFICE = 2;
    const TYPE_OTHER = 3;

    private $userId = 0;

    /**
     * Initialize User addresses
     * 
     * @param int  $id
     * @param int $userId
     */
    public function __construct(int $userId, int $id = 0)
    {
        parent::__construct(static::DB_TBL, 'usradd_id', $id);
        $this->userId = $userId;
    }


    public static function getAddressTypes()
    {
        return [
            static::TYPE_WORK => Label::getLabel('LBL_WORK'),
            static::TYPE_OFFICE => Label::getLabel('LBL_OFFICE'),
            static::TYPE_OTHER => Label::getLabel('LBL_OTHER'),
        ];
    }

    public function saveRecord($post)
    {
        if ($this->getMainTableRecordId()) {
            $post['usradd_updated'] = date('Y-m-d H:i:s');
        } else {
            $post['usradd_created'] = date('Y-m-d H:i:s');
        }
        if ($post['usradd_default']) {
            $this->clearDefault();
        }
        if (!$post['usradd_default'] && !$this->validateDefault()) {
            $post['usradd_default'] = 1;
        }
        $post['usradd_user_id'] = $this->userId;
        $this->assignValues($post);
        if (!$this->save()) {
            $this->getError();
            return false;
        }
        return true;
    }


    /**
     * Get addresses
     * @return array
     */
    public function getAll(int $langId, $addresses = []): array
    {
        $srch = new SearchBase(UserAddresses::DB_TBL, 'usradd');
        $srch->joinTable(User::DB_TBL, 'INNER JOIN', 'usr.user_id = usradd.usradd_id', 'usr');
        $srch->joinTable(Country::DB_TBL, 'INNER JOIN', 'c.country_id = usradd.usradd_country_id', 'c');
        $on = 'clang.countrylang_country_id = c.country_id AND clang.countrylang_lang_id = ' . $langId;
        $srch->joinTable(Country::DB_TBL_LANG, 'LEFT JOIN', $on, 'clang');
        $srch->joinTable(State::DB_TBL, 'INNER JOIN', 'st.state_id = usradd.usradd_state_id', 'st');
        $srch->joinTable(State::DB_TBL_LANG, 'LEFT JOIN', 'stlang.stlang_state_id = st.state_id AND stlang.stlang_lang_id = ' . $langId, 'stlang');
        $srch->addCondition('usradd_user_id', '=', $this->userId);
        if (count($addresses) > 0) {
            $srch->addDirectCondition('usradd.usradd_id IN (' . implode(',', $addresses) . ')');
        }
        $srch->addMultipleFields(['usradd.*', 'IFNULL(stlang.state_name, st.state_identifier) AS state_name', 'IFNULL(clang.country_name, c.country_identifier) AS country_name']);
        $srch->doNotCalculateRecords();
        return FatApp::getDb()->fetchAll($srch->getResultSet());
    }

    /**
     * Get addresses
     * @return array
     */
    public function getOptions(int $langId): array
    {
        $srch = new SearchBase(UserAddresses::DB_TBL, 'usradd');
        $srch->joinTable(User::DB_TBL, 'INNER JOIN', 'usr.user_id = usradd.usradd_id', 'usr');
        $srch->joinTable(Country::DB_TBL, 'INNER JOIN', 'c.country_id = usradd.usradd_country_id', 'c');
        $on = 'clang.countrylang_country_id = c.country_id AND clang.countrylang_lang_id = ' . $langId;
        $srch->joinTable(Country::DB_TBL_LANG, 'LEFT JOIN', $on, 'clang');
        $srch->joinTable(State::DB_TBL, 'INNER JOIN', 'st.state_id = usradd.usradd_state_id', 'st');
        $srch->joinTable(State::DB_TBL_LANG, 'LEFT JOIN', 'stlang.stlang_state_id = st.state_id AND stlang.stlang_lang_id = ' . $langId, 'stlang');
        $srch->addCondition('usradd_user_id', '=', $this->userId);
        $srch->addMultipleFields(['usradd.usradd_id', 'CONCAT_WS(",",usradd.usradd_address, usradd.usradd_city, usradd.usradd_zipcode, IFNULL(stlang.state_name, st.state_identifier)) AS address']);
        $srch->doNotCalculateRecords();
        return FatApp::getDb()->fetchAllAssoc($srch->getResultSet());
    }

    public  function clearDefault()
    {
        $record = new TableRecord(static::DB_TBL);
        $record->setFldValue('usradd_default', 0);
        $where = ['smt' => 'usradd_user_id = ?', 'vals' => [$this->userId]];
        if (!$record->update($where)) {
            $this->error = $record->getError();
            return false;
        }
        return true;
    }

    public function validateDefault()
    {
        $srch = new SearchBase(static::DB_TBL, 'usradd');
        $srch->addCondition('usradd_user_id', '=', $this->userId);
        $srch->addCondition('usradd_default', '=', AppConstant::YES);
        if ($this->getMainTableRecordId() > 0) {
            $srch->addCondition('usradd_id', '!=', $this->getMainTableRecordId());
        }
        $srch->getResultSet();
        return $srch->recordCount() > 0 ? AppConstant::YES : AppConstant::NO;
    }

    public static function getDefault($userId, $langId)
    {
        $srch = new SearchBase(static::DB_TBL, 'usradd');
        $srch->joinTable(User::DB_TBL, 'INNER JOIN', 'usr.user_id = usradd.usradd_id', 'usr');
        $srch->joinTable(Country::DB_TBL, 'INNER JOIN', 'c.country_id = usradd.usradd_country_id', 'c');
        $on = 'clang.countrylang_country_id = c.country_id AND clang.countrylang_lang_id = ' . $langId;
        $srch->joinTable(Country::DB_TBL_LANG, 'LEFT JOIN', $on, 'clang');
        $srch->joinTable(State::DB_TBL, 'INNER JOIN', 'st.state_id = usradd.usradd_state_id', 'st');
        $srch->joinTable(State::DB_TBL_LANG, 'LEFT JOIN', 'stlang.stlang_state_id = st.state_id AND stlang.stlang_lang_id = ' . $langId, 'stlang');
        $srch->addCondition('usradd_user_id', '=', $userId);
        $srch->addCondition('usradd_default', '=', AppConstant::YES);
        $srch->addMultipleFields(['usradd.*', 'IFNULL(stlang.state_name, st.state_identifier) AS state_name', 'IFNULL(clang.country_name, c.country_identifier) AS country_name']);
        $srch->doNotCalculateRecords();
        return FatApp::getDb()->fetch($srch->getResultSet());
    }

    /**
     * Get formatted address
     *
     * @param int $langId
     * @return string
     */
    public function getFormattedAddress(int $langId)
    {
        $address = $this->getAddressById($langId);
        if (empty($address)) {
            return '';
        }
        return $address['usradd_address'] . ', ' . $address['usradd_city'] . ', ' . $address['usradd_zipcode'] . ', ' . $address['state_name'] . ', ' . $address['country_name'];
    }

    public function getAddressById(int $langId)
    {
        $srch = new SearchBase(UserAddresses::DB_TBL, 'usradd');
        $srch->joinTable(User::DB_TBL, 'INNER JOIN', 'usr.user_id = usradd.usradd_id', 'usr');
        $srch->joinTable(Country::DB_TBL, 'INNER JOIN', 'c.country_id = usradd.usradd_country_id', 'c');
        $on = 'clang.countrylang_country_id = c.country_id AND clang.countrylang_lang_id = ' . $langId;
        $srch->joinTable(Country::DB_TBL_LANG, 'LEFT JOIN', $on, 'clang');
        $srch->joinTable(State::DB_TBL, 'INNER JOIN', 'st.state_id = usradd.usradd_state_id', 'st');
        $srch->joinTable(State::DB_TBL_LANG, 'LEFT JOIN', 'stlang.stlang_state_id = st.state_id AND stlang.stlang_lang_id = ' . $langId, 'stlang');
        $srch->addCondition('usradd.usradd_id', '=', $this->getMainTableRecordId());
        $srch->addMultipleFields(['usradd.*', 'IFNULL(stlang.state_name, st.state_identifier) AS state_name', 'IFNULL(clang.country_name, c.country_identifier) AS country_name']);
        $srch->doNotCalculateRecords();
        $srch->setPageSize(1);
        return FatApp::getDb()->fetch($srch->getResultSet());
    }
}
