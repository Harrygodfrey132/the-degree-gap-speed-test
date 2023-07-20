<?php

/**
 * Admin Earnings Controller
 *  
 * @package YoCoach
 * @author Fatbit Team
 */
class AdminEarningsController extends AdminBaseController
{

    /**
     * Initialize 
     * 
     * @param string $action
     */
    public function __construct(string $action)
    {
        parent::__construct($action);
        $this->objPrivilege->canViewAdminEarningsReport();
    }

    /**
     * Render Refer And Earn Section
     */
    public function index()
    {
        $frm = $this->getSearchForm();
        $this->set('frm', $frm);
        $this->_template->render();
    }

    /**
     * Render Referral earned list
     */
    public function search()
    {
        $post = FatApp::getPostedData();
        $post['pageno'] = $post['pageno'] ?? 1;
        $post['pagesize'] = AppConstant::PAGESIZE;
        $frm = $this->getSearchForm();
        if (!$post = $frm->getFormDataFromArray($post)) {
            MyUtility::dieJsonError(current($frm->getValidationErrors()));
        }
        $srch = new AdminEarningSearch();
        $srch->applySearchConditions($post);
        $srch->addSearchListingFields();
        $srch->addOrder('admtxn_datetime', 'DESC');
        $srch->setPageNumber($post['pageno']);
        $srch->setPageSize(AppConstant::PAGESIZE);
        if (FatApp::getPostedData('export')) {
            return ['post' => FatApp::getPostedData(), 'srch' => $srch];
        }
        $this->sets([
            'frm' => $frm, 'post' => $post,
            'records' => $srch->fetchAndFormat(),
            'recordCount' => $srch->recordCount(),
        ]);
        $this->_template->render(false, false);
    }

    /**
     * View Order Detail
     */
    public function view()
    {
        $ordId = FatApp::getPostedData('ordId');
        $recordType = FatApp::getPostedData('recordType');
        if (empty($ordId) || empty($recordType)) {
            FatUtility::dieJsonError(Label::getLabel('LBL_INVALID_REQUEST'));
        }
        $langId = $this->siteLangId;
        $adminId = $this->siteAdminId;
        $srch = new ClassSearch($langId, $adminId, User::SUPPORT);
        $srch->addCondition('ordcls.ordcls_id', '=', $ordId);
        $path = 'admin-earnings/class-view.php';
        if ($recordType == AppConstant::LESSON) {
            $srch = new LessonSearch($langId, $adminId, User::SUPPORT);
            $srch->addCondition('ordles.ordles_id', '=', $ordId);
            $path = 'admin-earnings/lesson-view.php';
        }
        $srch->applyPrimaryConditions();
        $srch->addSearchDetailFields();
        $srch->setPageNumber(1);
        $srch->setPageSize(1);
        $orders = $srch->fetchAndFormat();
        if (count($orders) < 1) {
            FatUtility::dieJsonError(Label::getLabel('LBL_INVALID_REQUEST'));
        }

        $this->set('order', current($orders));
        $this->_template->render(false, false, $path);
    }

    /**
     * Get Search Form
     * 
     * @return Form
     */
    private function getSearchForm()
    {
        $frm = new Form('srchForm');
        $frm->addSelectBox(Label::getLabel('LBL_TYPE'), 'admtxn_record_type', AdminTransaction::getTypes(), '', [], Label::getLabel('LBL_SELECT_TYPE'));
        $frm->addDateField(Label::getLabel('LBL_DATE_FROM'), 'admtxn_date_from', '', ['readonly' => 'readonly', 'class' => 'small dateTimeFld field--calender']);
        $frm->addDateField(Label::getLabel('LBL_DATE_TO'), 'admtxn_date_to', '', ['readonly' => 'readonly', 'class' => 'small dateTimeFld field--calender']);
        $frm->addHiddenField('', 'pagesize', AppConstant::PAGESIZE)->requirements()->setIntPositive();
        $frm->addHiddenField('', 'pageno', 1)->requirements()->setIntPositive();
        $btnSubmit = $frm->addSubmitButton('', 'btn_submit', Label::getLabel('LBL_Search'));
        $btnSubmit->attachField($frm->addResetButton('', 'btn_reset', Label::getLabel('LBL_Clear')));
        return $frm;
    }

}
