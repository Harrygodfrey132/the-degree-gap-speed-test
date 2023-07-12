<?php

/**
 * This class is used Search Thread
 * 
 * @package YoCoach
 * @author Fatbit Team
 */
class ThreadSearch extends SearchBase
{

    protected $userId;
    protected $threadType;

    /**
     * setup thread
     * fetch group threads
     * fetch thread messages
     * 
     */

    /**
     * Initialize Thread Search
     * 
     * @param int $userId
     * @param int $threadType
     */
    public function __construct(int $userId, int $threadType)
    {
        $this->userId = $userId;
        $this->threadType = $threadType;
        parent::__construct('tbl_thread_users', 'thusr');
        $this->joinTable('tbl_threads', 'INNER JOIN', 'thread.thread_id = thusr.thusr_thread_id', 'thread');
        if ($threadType == Thread::GROUP) {
            $this->joinTable(GroupClass::DB_TBL, 'INNER JOIN', 'grpcls.grpcls_id = thread.thread_group_id', 'grpcls');
        }
        $this->doNotCalculateRecords();
    }

    /**
     * Apply Primary Conditions
     * 
     * @return void
     */
    public function applyPrimaryConditions(): void
    {
        $this->addDirectCondition('thusr.thusr_deleted IS NULL');
        $this->addCondition('thusr.thusr_user_id', '=', $this->userId);
        $this->addCondition('thread.thread_type', '=', $this->threadType);
    }

    /**
     * Apply Search Conditions
     * 
     * @return void
     */
    public function applySearchConditions(array $post): void
    {
        /* Read/unread filter */
        if ($post['status'] !== '') {
            $this->addCondition('thusr.thusr_read', '=', $post['status']);
        }
        /* Keyword */
        $keyword = trim($post['keyword']);
        if (!empty($keyword) && $this->threadType == Thread::PRIVATE) {
            $this->joinTable('tbl_thread_users', 'INNER JOIN', 'thusr2.thusr_thread_id = thusr.thusr_thread_id AND thusr2.thusr_user_id !=' . $this->userId, 'thusr2');
            $this->joinTable(User::DB_TBL, 'INNER JOIN', 'ouser.user_id = thusr2.thusr_user_id', 'ouser');
            $this->addDirectCondition('CONCAT(ouser.user_first_name, " ", ouser.user_last_name) LIKE "%' . $keyword . '%"');
        }
        if (!empty($keyword) && $this->threadType == Thread::GROUP) {
            $this->addDirectCondition('grpcls.grpcls_title LIKE "%' . $keyword . '%"');
        }
    }

    /**
     * Add Search Listing Fields
     * 
     * @return void
     */
    public function addSearchListingFields(): void
    {
        $fields = $this->getListingFields();
        foreach ($fields as $field => $alias) {
            $this->addFld($field . ' AS ' . $alias);
        }
    }

    /**
     * Fetch and format
     * 
     * @return array
     */
    public function fetchAndFormat(): array
    {
        $records = FatApp::getDb()->fetchAll($this->getResultSet());
        if (empty($records)) {
            return [];
        }
        $threadIds = array_column($records, 'thread_id');
        $messages = $this->getLastMessages($threadIds);
        $unreadCount = $this->getUnreadCountThreadUser($threadIds);
        if ($this->threadType == Thread::PRIVATE) {
            $user = $this->getUsers($threadIds);
        }
        foreach ($records as $key => $record) {
            $threadId = FatUtility::int($record['thread_id']);
            if ($this->threadType == Thread::PRIVATE) {
                $record['thread_title'] = $user[$threadId]['user_name'];
                $record['thread_record_id'] = $user[$threadId]['user_id'];
            } elseif ($this->threadType == Thread::GROUP) {
                $record['thread_title'] = $record['grpcls_title'];
                $record['thread_record_id'] = $record['grpcls_parent'] ?? $record['grpcls_id'];
            }
            $record['thread_type'] = $this->threadType;
            $record['thread_updated'] = MyDate::convert($record['thread_updated']);
            $records[$key] = array_merge($record, $messages[$threadId] ?? [], $unreadCount[$threadId] ?? []);
        }
        return $records;
    }

    /**
     * Get Listing Fields
     * 
     * @return array
     */
    public function getListingFields(): array
    {
        $data = [
            'thread.thread_id' => 'thread_id',
            'thread.thread_updated' => 'thread_updated',
            'thusr.thusr_read' => 'thread_read',
        ];
        if ($this->threadType == Thread::GROUP) {
            $data['grpcls.grpcls_id'] = 'grpcls_id';
            $data['grpcls.grpcls_title'] = 'grpcls_title';
            $data['grpcls.grpcls_parent'] = 'grpcls_parent';
        }
        return $data;
    }

    /**
     * Returns User Associated With Threads
     * 
     * @param array $threadIds
     * @return array
     */
    private function getUsers(array $threadIds): array
    {
        $srch = new SearchBase(Thread::DB_TBL_USERS, 'thusr');
        $srch->joinTable(User::DB_TBL, 'INNER JOIN', 'users.user_id = thusr.thusr_user_id', 'users');
        $srch->addMultipleFields(['CONCAT(users.user_first_name, " ", users.user_last_name) as user_name', 'thusr.thusr_thread_id as thread_id', 'users.user_id']);
        $srch->addCondition('thusr.thusr_thread_id', 'IN', $threadIds);
        $srch->addCondition('thusr.thusr_user_id', '!=', $this->userId);
        $srch->doNotCalculateRecords();
        return FatApp::getDb()->fetchAll($srch->getResultSet(), 'thread_id');
    }

    /**
     * Returns last message for a thread
     * 
     * @param array $threadIds
     * @return array
     */
    private function getLastMessages(array $threadIds): array
    {
        $srch = new SearchBase(Thread::DB_TBL_THREAD_MSGS, 'msg');
        $srch->joinTable(Thread::DB_TBL_THREAD_MSGS, 'LEFT OUTER JOIN', 'msg_temp.msg_id > msg.msg_id AND msg_temp.msg_thread_id = msg.msg_thread_id', 'msg_temp');
        $srch->addDirectCondition('msg_temp.msg_id IS NULL');
        $srch->addDirectCondition('msg.msg_deleted IS NULL');
        $srch->addCondition('msg.msg_thread_id', 'IN', $threadIds);
        $srch->addMultipleFields(['msg.msg_id', 'msg.msg_thread_id as thread_id', 'msg.msg_text', 'msg.msg_user_id', 'msg.msg_created']);
        $srch->addGroupBy('msg.msg_thread_id');
        $srch->doNotCalculateRecords();
        return FatApp::getDb()->fetchAll($srch->getResultSet(), 'thread_id');
    }

    /**
     * Returns  unread count for a thread
     * 
     * @param array $threadIds
     * @return array
     */
    private function getUnreadCountThreadUser(array $threadIds): array
    {
        $srch = new SearchBase(Thread::DB_TBL_THREAD_MSGS, 'msg');
        $srch->joinTable(Thread::DB_TBL_USERS, 'INNER JOIN', 'msg.msg_thread_id = thusr.thusr_thread_id AND thusr.thusr_user_id = ' . $this->userId . ' AND ( thusr.thusr_last_read < msg.msg_created  OR thusr.thusr_last_read IS NULL ) AND thusr.thusr_read = ' . Thread::UNREAD, 'thusr');
        $srch->addMultipleFields(['count(msg_id) AS unread_count', 'msg.msg_thread_id as thread_id']);
        $srch->addDirectCondition('msg.msg_deleted IS NULL');
        $srch->addCondition('msg.msg_thread_id', 'IN', $threadIds);
        $srch->addCondition('msg.msg_user_id', '!=', $this->userId);
        $srch->addGroupBy('msg.msg_thread_id');
        $srch->doNotCalculateRecords();
        return FatApp::getDb()->fetchAll($srch->getResultSet(), 'thread_id');
    }

    /**
     * Record Count
     * 
     * @return int
     */
    public function recordCount(): int
    {
        $db = FatApp::getDb();
        $order = $this->order;
        $page = $this->page;
        $pageSize = $this->pageSize;
        $this->limitRecords = false;
        $this->order = [];
        $qry = $this->getQuery() . ' LIMIT ' . SEARCH_MAX_COUNT . ', 1';
        if ($db->totalRecords($db->query($qry)) > 0) {
            $recordCount = SEARCH_MAX_COUNT;
        } else {
            if (empty($this->groupby) && empty($this->havings)) {
                $this->addFld('COUNT(*) AS total');
                $rs = $db->query($this->getQuery());
            } else {
                $rs = $db->query('SELECT COUNT(*) AS total FROM (' . $this->getQuery() . ') t');
            }
            $recordCount = FatUtility::int($db->fetch($rs)['total'] ?? 0);
        }
        $this->order = $order;
        $this->page = $page;
        $this->pageSize = $pageSize;
        $this->limitRecords = true;
        return $recordCount;
    }

}
