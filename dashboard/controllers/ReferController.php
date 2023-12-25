<?php

/**
 * Refer Controller is used for handling user referrals
 *  
 * @package YoCoach
 * @author Fatbit Team
 */
class ReferController extends DashboardController
{

    /**
     * Initialize 
     * 
     * @param string $action
     */
    public function __construct(string $action)
    {
        parent::__construct($action);
    }

    /**
     * Render Refer And Earn Section
     */
    public function index()
    {
        if (empty(FatApp::getConfig('CONF_ENABLE_REFERRAL_REWARDS'))) {
            FatUtility::exitWithErrorCode(404);
        }
        $referCode = RewardPoint::getReferCode($this->siteUserId);
        $frm = $this->getSearchForm();
        $creditBalance = User::getRewardBalance($this->siteUserId);
        $user = User::getAttributesById($this->siteUserId, ['user_first_name', 'user_last_name']);
        $mailFrm = $this->getMailForm();
        $this->set('referCode', $referCode);
        $this->set('creditBalance', $creditBalance);
        $this->set('frm', $frm);
        $this->set('mailFrm', $mailFrm);
        $this->set('fullName', $user['user_first_name'] . ' ' . $user['user_last_name']);
        $this->_template->addJs('js/jquery.tagit.js');
        $this->_template->render();
    }

    /**
     * Render Refer And Earn Section
     */
    public function sendMails()
    {
        if (empty(FatApp::getConfig('CONF_ENABLE_REFERRAL_REWARDS'))) {
            MyUtility::dieJsonError(Label::getLabel('LBL_REFERRAL_REWARDS_NOT_ENABLE'));
        }
        $frm = $this->getMailForm(true);
        if (!$frm->getFormDataFromArray(FatApp::getPostedData())) {
            MyUtility::dieJsonError(current($frm->getValidationErrors()));
        }
        $emails = explode('||', FatApp::getPostedData('emails'));
        foreach ($emails as $email) {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                MyUtility::dieJsonError(Label::getLabel('LBL_Invalid_Email_Format'));
            }
        }
        $referCode = RewardPoint::getReferCode($this->siteUserId);
        $user = User::getAttributesById($this->siteUserId, ['user_first_name', 'user_last_name']);
        $vars = [
            '{user_first_name}' => $user['user_first_name'],
            '{user_last_name}' => $user['user_last_name'],
            '{user_full_name}' => $user['user_first_name'] . ' ' . $user['user_last_name'],
            '{referral_url}' => MyUtility::makeFullUrl('', '', [], CONF_WEBROOT_FRONT_URL) . '?referral=' . $referCode,
        ];
        foreach ($emails as $email) {
            $mail = new FatMailer($this->siteLangId, 'referral_invitation_mail');
            $mail->setVariables($vars);
            if (!$mail->sendMail([$email])) {
                return false;
            }
        }
        MyUtility::dieJsonSuccess(Label::getLabel('LBL_INVITE_SEND_SUCCESSFULLY'));
    }

    /**
     * Render Referral earned list
     */
    public function search()
    {
        if (empty(FatApp::getConfig('CONF_ENABLE_REFERRAL_REWARDS'))) {
            MyUtility::dieJsonError(Label::getLabel('LBL_REFERRAL_REWARDS_NOT_ENABLE'));
        }
        $post = FatApp::getPostedData();
        $post['pageno'] = $post['pageno'] ?? 1;
        $post['pagesize'] = AppConstant::PAGESIZE;
        $frm = $this->getSearchForm();
        if (!$post = $frm->getFormDataFromArray($post)) {
            MyUtility::dieJsonError(current($frm->getValidationErrors()));
        }
        $srch = new RewardPointSearch($this->siteUserId);
        $srch->applyPrimaryConditions();
        $srch->applySearchConditions($post);
        $srch->addSearchListingFields();
        $srch->addOrder('repnt_datetime', 'DESC');
        $srch->setPageNumber($post['pageno']);
        $srch->setPageSize(AppConstant::PAGESIZE);
        $this->sets([
            'frm' => $frm,
            'records' => $srch->fetchAndFormat(),
            'recordCount' => $srch->recordCount(),
            'post' => $post
        ]);
        $this->_template->render(false, false);
    }

   
    public function redeemPoints()
    {
        $rewardPoints = new RewardPoint($this->siteUserId);
        if (!$rewardPoints->redeemPointsToWallet()) {
            MyUtility::dieJsonError($rewardPoints->getError());
        }
        MyUtility::dieJsonSuccess(Label::getLabel('LBL_REWARD_POINTS_REEDEMED'));
    }

    /**
     * Get Search Form
     * 
     * @return Form
     */
    private function getSearchForm()
    {
        $frm = new Form('frmRewardPointSearch');
        $frm->addTextBox(Label::getLabel('LBL_KEYWORD'), 'repnt_comment', '', ['placeholder' => Label::getLabel('LBL_KEYWORD')], Label::getLabel('LBL_Keyword'));
        $frm->addSelectBox(Label::getLabel('LBL_TYPE'), 'repnt_type', RewardPoint::getTypes(), '', [], Label::getLabel('LBL_SELECT_TYPE'));
        $frm->addHiddenField('', 'pagesize', AppConstant::PAGESIZE)->requirements()->setIntPositive();
        $frm->addHiddenField('', 'pageno', 1)->requirements()->setIntPositive();
        $btnSubmit = $frm->addSubmitButton('', 'btn_submit', Label::getLabel('LBL_Search'));
        $btnSubmit->attachField($frm->addResetButton('', 'btn_reset', Label::getLabel('LBL_Clear')));
        return $frm;
    }

    /**
     * Get Search Form
     * 
     * @return Form
     */
    private function getMailForm($required = false)
    {
        $frm = new Form('frmRewardMail');
        $fld = $frm->addTextBox('', 'emails');
        $fld->requirements()->setRequired($required);
        $fld->requirements()->setLangFile(CONF_INSTALLATION_PATH . 'public/validation/en.php');
        $frm->addSubmitButton('', 'btn_submit', Label::getLabel('LBL_Send'));
        return $frm;
    }
}
