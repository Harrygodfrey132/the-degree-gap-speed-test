<?php

/**
 * Dashboard Controller is used for handling Dashboard on Teacher
 *  
 * @package YoCoach
 * @author Fatbit Team
 */
class DashboardController extends MyAppController
{

    /**
     * Initialize Dashboard 
     * 
     * @param string $action
     */
    public function __construct(string $action)
    {
        parent::__construct($action);
        if (empty($this->siteUserId)) {
            if (FatUtility::isAjaxCall() || API_CALL) {
                http_response_code(401);
                MyUtility::dieUnauthorised(Label::getLabel('LBL_SESSION_EXPIRED'));
            }
            if ($action != 'logout') {
                FatApp::redirectUser(MyUtility::makeUrl('GuestUser', 'loginForm', [], CONF_WEBROOT_FRONT_URL));
            }
        }
        if ($this->siteUserType == User::TEACHER && $this->siteUser['user_is_teacher'] == AppConstant::NO) {
            MyUtility::setUserType(User::LEARNER);
            FatApp::redirectUser(MyUtility::makeUrl('TeacherRequest', 'form', [], CONF_WEBROOT_FRONTEND));
        }
        if ($this->siteUserType == User::AFFILIATE) {
            $isAffiliateModEnabled = FatApp::getConfig('CONF_ENABLE_AFFILIATE_MODULE', FatUtility::VAR_INT, 0);
            if(!$isAffiliateModEnabled)
            {
                FatUtility::exitWithErrorCode(404);
            }
            $controllers = [
                'AffiliateController', 'AccountController', 'WalletController', 'NotificationsController', 'DashboardController', 'ReferController'
            ];
            if (!in_array($this->_controllerName, $controllers)) {
                if (FatUtility::isAjaxCall()) {
                    FatUtility::dieJsonError(Label::getLabel('LBL_UNAUTHORIZED_ACCESS'));
                }
                FatUtility::exitWithErrorCode(404);
            }
        }
    }

    /**
     * Get Badge Counts
     */
    public function getBadgeCounts()
    {
        $notiCount = (new Notification($this->siteUserId))->getUnreadCount($this->siteUserType);
        $messCount = ThreadMessage::getUnreadCount($this->siteUserId);
        FatUtility::dieJsonSuccess(['notifications' => $notiCount, 'messages' => $messCount]);
    }

    /**
     * Report Search Form
     * 
     * @param int $forGraph
     * @return Form
     */
    protected function reportSearchForm(): Form
    {
        $frm = new Form('reportSearchForm');
        $field = $frm->addSelectBox(
                Label::getLabel('LBL_DURATION_TYPE'),
                'duration_type',
                MyDate::getDurationTypesArr(),
                MyDate::TYPE_TODAY,
                [],
                Label::getLabel('LBL_SELECT')
        );
        $field->requirements()->setInt();
        $field->requirements()->setRequired(true);
        return $frm;
    }

    public function translateAndAutoFill()
    {
        $tabelName = FatApp::getPostedData('tableName', FatUtility::VAR_STRING, '');
        $recordId = FatApp::getPostedData('recordId', FatUtility::VAR_STRING, 0);
        $toLangId = FatApp::getPostedData('toLangId', FatUtility::VAR_INT, 0);
        if (empty($tabelName) || empty($recordId)) {
            FatUtility::dieJsonError(Label::getLabel('LBL_INVALID_REQUEST'));
        }
        $toLangId = empty($toLangId) ? null : [$toLangId];
        $translator = new Translator($this->siteLangId, $toLangId);
        if (!$translator->translateAndAutoFill($tabelName, $recordId, FatApp::getPostedData())) {
            FatUtility::dieJsonError($translator->getError());
        }

        FatUtility::dieJsonSuccess([
            'msg' => Label::getLabel('LBL_LANGUAGE_CONTENT_UPDATE'),
            'fields' => $translator->getTranslatedFields()
        ]);
    }

}
