<?php

/**
 * This class is used to handle Exports Search
 * 
 * @package YoCoach
 * @author Fatbit Team
 */
class ExportSearch extends YocoachSearch
{

    const DB_TBL = 'tbl_export_logs';
    const DB_TBL_PREFIX = 'export_';

    public function __construct(int $langId = 0, int $userId = 0, int $userType = 0)
    {
        $this->table = static::DB_TBL;
        $this->alias = 'export';
        parent::__construct($langId, $userId, $userType);
    }

    public function applySearchConditions(array $post): void
    {
        if (!empty($post['export_type'])) {
            $this->addCondition('export_type', '=', $post['export_type']);
        }
        if (!empty($post['export_status'])) {
            $this->addCondition('export_status', '=', $post['export_status']);
        }
    }

    public function fetchAndFormat(): array
    {
        $rows = FatApp::getDb()->fetchAll($this->getResultSet());
        if (count($rows) == 0) {
            return [];
        }
        foreach ($rows as $key => $row) {
            $class = 'Export' . $row['export_type'];
            $filters = json_decode($row['export_filters'], 1);
            $row['export_filters'] = $class::formatFilter($filters);
            $rows[$key] = $row;
        }
        return $rows;
    }

    public static function getSearchForm(): Form
    {
        $frm = new Form('srchForm');
        $frm->addSelectBox(Label::getLabel('LBL_Type'), 'export_type', Export::getTypes(), '', [], Label::getLabel('LBL_SELECT'));
        $frm->addSelectBox(Label::getLabel('LBL_Status'), 'export_status', Export::getStatuses(), '', [], Label::getLabel('LBL_SELECT'));
        $frm->addHiddenField('', 'pagesize', FatApp::getConfig('CONF_ADMIN_PAGESIZE'))->requirements()->setIntPositive();
        $frm->addHiddenField('', 'pageno', 1)->requirements()->setIntPositive();
        $btnSubmit = $frm->addSubmitButton('', 'btn_submit', Label::getLabel('LBL_Search'));
        $btnSubmit->attachField($frm->addResetButton('', 'btn_clear', Label::getLabel('LBL_Clear')));
        return $frm;
    }

}
