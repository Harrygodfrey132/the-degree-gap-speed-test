<?php

/**
 * Group Classes Controller
 *  
 * @package YoCoach
 * @author Fatbit Team
 */
class GroupClassesController extends MyAppController
{

    /**
     * Initialize Group Classes
     * 
     * @param string $action
     */
    public function __construct(string $action)
    {
        parent::__construct($action);
    }

    /**
     * Render Group Classes|Packages
     */
    public function index()
    {
        $searchSession = $_SESSION[AppConstant::SEARCH_SESSION] ?? [];
        $frm = GroupClassSearch::getSearchForm($this->siteLangId);
        $frm->fill(FatApp::getPostedData() + $searchSession);
        unset($_SESSION[AppConstant::SEARCH_SESSION]);
        $this->set('srchFrm', $frm);
        $this->_template->render();
    }

    /**
     * Search Group Classes|Packages
     */
    public function search()
    {
        $langId = $this->siteLangId;
        $userId = $this->siteUserId;
        $userType = $this->siteUserType;
        $posts = FatApp::getPostedData();
        $posts['pageno'] = $posts['pageno'] ?? 1;
        $posts['pagesize'] = AppConstant::PAGESIZE;
        $frm = GroupClassSearch::getSearchForm($this->siteLangId);
        if (!$post = $frm->getFormDataFromArray($posts)) {
            MyUtility::dieJsonError(current($frm->getValidationErrors()));
        }
		/*$post['verify_zoom'] = 1;*/
        $srch = new GroupClassSearch($langId, $userId, $userType);
        $srch->applySearchConditions($post);
        $srch->applyPrimaryConditions();
        $srch->addSearchListingFields();
        $srch->addOrder('grpcls_start_datetime');
        $srch->setPageSize($post['pagesize']);
        $srch->setPageNumber($post['pageno']);
        $rows = $srch->fetchAndFormat();
        $this->sets([
            'classes' => $rows,
            'post' => $post,
            'recordCount' => $srch->recordCount(),
            'bookingBefore' => FatApp::getConfig('CONF_CLASS_BOOKING_GAP')
        ]);
        IF(API_CALL){
            $myDate = new MyDate();
            $myDate->setMonthAndWeekNames();
            $this->set('myDate', $myDate);
        }
        $this->_template->render(false, false);
    }

    /**
     * Render Group Classes|Packages Detail
     * 
     * @param string $slug
     */
    public function view(string $slug)
    {
        $srch = new GroupClassSearch($this->siteLangId, $this->siteUserId, $this->siteUserType);
        $srch->addCondition('grpcls.grpcls_slug', '=', $slug);
        $srch->applyOrderBy('grpcls_start_datetime');
        $srch->applyPrimaryConditions();
		/*$srch->joinSettingTable();
        $cond = $srch->addCondition('us.user_zoom_status', '=', ZoomMeeting::ACC_SYNCED_AND_VERIFIED)
            ->attachCondition('us.user_zoom_status', '=', AppConstant::INACTIVE);		*/
        $srch->addSearchDetailFields();
        $srch->setPageNumber(1);
        $srch->setPageSize(1);
        $rows = $srch->fetchAndFormat();
        if (count($rows) < 1) {
            if(API_CALL){
                MyUtility::dieJsonError(Label::getLabel('LBL_INVALID_REQUEST'));
            }
            FatUtility::exitWithErrorCode(404);
        }
        $class = current($rows);
        $srch = new GroupClassSearch($this->siteLangId, $this->siteUserId, $this->siteUserType);
        $this->sets([
            'class' => $class,
            'moreClasses' => $srch->getMoreClasses($class['grpcls_teacher_id'], $class['grpcls_id']),               
            'pkgclses' => PackageSearch::getClasses($class['grpcls_id'], $this->siteLangId),
            'bookingBefore' => FatApp::getConfig('CONF_CLASS_BOOKING_GAP'),
        ]);
        IF(API_CALL){
            $myDate = new MyDate();
            $myDate->setMonthAndWeekNames();
            $this->set('myDate', $myDate);
        }
        $this->_template->render();
    }

}
