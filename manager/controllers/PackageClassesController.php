<?php

/**
 * Package Classes is used for Package Classes handling
 *  
 * @package YoCoach
 * @author Fatbit Team
 */
class PackageClassesController extends AdminBaseController
{

    /**
     * Initialize Group Class
     * 
     * @param string $action
     */
    public function __construct(string $action)
    {
        parent::__construct($action);
        $this->objPrivilege->canViewPackageClasses();
    }

    /**
     * Render Search Form
     */
    public function index()
    {
        $frm = $this->getSearchForm();
        $frm->fill(FatApp::getQueryStringData());
        $this->set('frmSrch', $frm);
        $this->_template->addJs('js/jquery.datetimepicker.js');
        $this->_template->addCss('css/jquery.datetimepicker.css');
        $this->_template->render();
    }

    /**
     * Search & List Group Classes
     */
    public function search()
    {
        $pagesize = FatApp::getConfig('CONF_ADMIN_PAGESIZE', FatUtility::VAR_INT, 10);
        $frmSrch = $this->getSearchForm();
        if (!$post = $frmSrch->getFormDataFromArray(FatApp::getPostedData())) {
            FatUtility::dieJsonError(current($frmSrch->getValidationErrors()));
        }
        $srch = new SearchBased(GroupClass::DB_TBL, 'grpcls');
        $srch->joinTable(User::DB_TBL, 'INNER JOIN', 'teacher.user_id = grpcls.grpcls_teacher_id', 'teacher');
        $srch->joinTable(GroupClass::DB_TBL_LANG, 'LEFT JOIN', 'grpcls.grpcls_id = gclang.gclang_grpcls_id AND gclang.gclang_lang_id = ' . $this->siteLangId, 'gclang');
        $srch->joinTable(GroupClass::DB_TBL, 'LEFT JOIN', 'grppkg.grpcls_id = grpcls.grpcls_parent', 'grppkg');
        $srch->joinTable(GroupClass::DB_TBL_LANG, 'LEFT JOIN', 'pkglng.gclang_grpcls_id = grppkg.grpcls_id AND pkglng.gclang_lang_id = ' . $this->siteLangId, 'pkglng');
        $srch->addMultipleFields(['teacher.user_first_name', 'teacher.user_last_name', 'teacher.user_email',
            'grpcls.grpcls_id', 'grpcls.grpcls_slug', 'grpcls.grpcls_teacher_id', 'grpcls.grpcls_tlang_id',
            'grpcls.grpcls_start_datetime', 'grpcls.grpcls_end_datetime', 'grpcls.grpcls_parent',
            'grpcls.grpcls_teacher_starttime', 'grpcls.grpcls_teacher_endtime', 'grpcls.grpcls_total_seats',
            'grpcls.grpcls_entry_fee', 'grpcls.grpcls_added_on', 'grpcls.grpcls_status',
            'IFNULL(gclang.grpcls_title, grpcls.grpcls_title) as grpcls_title',
            'IFNULL(pkglng.grpcls_title, grppkg.grpcls_title) as grppkg_title',
        ]);
        $keyword = trim(FatApp::getPostedData('keyword', null, ''));
        if (!empty($keyword)) {
            $fullName = 'mysql_func_CONCAT(teacher.user_first_name, " ", teacher.user_last_name)';
            $cnd = $srch->addCondition($fullName, 'LIKE', '%' . $keyword . '%', 'AND', true);
            $cnd->attachCondition('teacher.user_username', 'like', '%' . $keyword . '%');
            $cnd->attachCondition('teacher.user_email', 'like', '%' . $keyword . '%');
            $cnd->attachCondition('grpcls.grpcls_title', 'like', '%' . $keyword . '%');
        }
        if (!empty($post['teacher_id'])) {
            $srch->addCondition('teacher.user_id', '=', $post['teacher_id']);
        } elseif (!empty($post['teacher'])) {
            $fullName = 'mysql_func_CONCAT(teacher.user_first_name, " ", teacher.user_last_name)';
            $srch->addCondition($fullName, 'LIKE', '%' . trim($post['teacher']) . '%', 'AND', true);
        }
        if (!empty($post['grpcls_start_datetime'])) {
            $srch->addCondition('grpcls.grpcls_start_datetime', ">=", MyDate::formatToSystemTimezone($post['grpcls_start_datetime'] . ' 00:00:00'), 'AND', true);
        }
        if (!empty($post['grpcls_end_datetime'])) {
            $srch->addCondition('grpcls.grpcls_end_datetime', "<=", MyDate::formatToSystemTimezone($post['grpcls_end_datetime'] . ' 23:59:59'), 'AND', true);
        }
        if (!empty($post['grpcls_status'])) {
            $srch->addCondition('grpcls.grpcls_status', '=', $post['grpcls_status']);
        }
        if (!empty($post['grpcls_parent'])) {
            $srch->addCondition('grpcls.grpcls_parent', '=', $post['grpcls_parent']);
        }
        $page = $post['page'];
        $srch->addCondition('grpcls.grpcls_parent', '>', 0);
        $srch->addOrder('grpcls.grpcls_start_datetime', 'DESC');
        $srch->setPageSize($pagesize);
        $srch->setPageNumber($page);
        if (FatApp::getPostedData('export')) {
            return ['post' => $post, 'srch' => $srch];
        }
        $classes = FatApp::getDb()->fetchAll($srch->getResultSet());
        $this->set('classes', $classes);
        $this->set('postedData', $post);
        $this->set('page', $page);
        $this->set('pageSize', $pagesize);
        $this->set('pageCount', $srch->pages());
        $this->set('recordCount', $srch->recordCount());
        $this->set('canEdit', $this->objPrivilege->canEditGroupClasses(true));
        $this->_template->render(false, false);
    }

    /**
     * Get Search Form
     * 
     * @return Form
     */
    protected function getSearchForm(): Form
    {
        $frm = new Form('srchForm');
        $frm->addHiddenField('', 'teacher_id');
        $frm->addHiddenField('', 'grpcls_parent');
        $frm->addHiddenField('', 'page', 1)->requirements()->setIntPositive();
        $frm->addTextBox(Label::getLabel('LBL_SEARCH_BY_KEYWORD'), 'keyword', '', ['placeholder' => Label::getLabel('LBL_Search_By_Keyword')]);
        $frm->addTextBox(Label::getLabel('LBl_Teacher'), 'teacher');
        $frm->addDateField(Label::getLabel('LBl_Start_Time'), 'grpcls_start_datetime', '', ['readonly' => 'readonly', 'autocomplete' => 'off']);
        $frm->addDateField(Label::getLabel('LBl_End_Time'), 'grpcls_end_datetime', '', ['readonly' => 'readonly', 'autocomplete' => 'off']);
        $frm->addSelectBox(Label::getLabel('LBl_Status'), 'grpcls_status', GroupClass::getStatuses(), '', [], Label::getLabel('LBL_SELECT'));
        $btnSubmit = $frm->addSubmitButton('', 'btn_submit', Label::getLabel('LBL_Search'));
        $btnReset = $frm->addResetButton('', 'btn_reset', Label::getLabel('LBL_Clear'));
        $btnSubmit->attachField($btnReset);
        return $frm;
    }

}
