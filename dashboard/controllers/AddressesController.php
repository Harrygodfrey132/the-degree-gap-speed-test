<?php

/**
 * Address Controller is used for handling addresses
 *  
 * @package YoCoach
 * @author Fatbit Team
 */
class AddressesController extends DashboardController
{

    /**
     * Initialize 
     * 
     * @param string $action
     */
    public function __construct(string $action)
    {
        if(!CommonHelper::checkOfflineSessionsEnabled()){
            FatUtility::dieJsonError(Label::getLabel('MSG_MAINTENANCE_MODE_TEXT'));
        }
        parent::__construct($action);

    }


    /**
     * Render address search list
     */
    public function search()
    {
        $address = new UserAddresses($this->siteUserId);
        $this->set("records",  $address->getAll($this->siteLangId));
        $this->set("userId", $this->siteUserId);
        $this->_template->render(false, false);
    }

    /**
     * Render Address Form
     */
    public function form()
    {
        $addressId = FatApp::getPostedData('address_id');
        $frm = $this->getForm();
        $address = new UserAddresses($this->siteUserId);
        $data = $address->getAll($this->siteLangId, [$addressId]);
        $frm->fill($data[0]);
        $this->set('frm', $frm);
        $this->_template->render(false, false);
    }

    /**
     * Setup data
     */
    public function setup()
    {
        $frm = $this->getForm();
        if (!$post = $frm->getFormDataFromArray(FatApp::getPostedData())) {
            FatUtility::dieJsonError(current($frm->getValidationErrors()));
        }
        $usrAdrsId = FatUtility::int($post['usradd_id']);
        $usrAdd = new UserAddresses($this->siteUserId, $usrAdrsId);
        if ($usrAdrsId) {
            $post['usradd_updated'] = date('Y-m-d H:i:s');
        } else {
            $post['usradd_created'] = date('Y-m-d H:i:s');
        }
        if ($post['usradd_default']) {
            $usrAdd->clearDefault();
        }
        if (!$post['usradd_default'] && !$usrAdd->validateDefault()) {
            $post['usradd_default'] = 1;
        }
        $post['usradd_country_id'] = $this->siteUser['user_country_id'];
        $post['usradd_user_id'] = $this->siteUserId;
        $usrAdd->assignValues($post);
        if (!$usrAdd->save()) {
            FatUtility::dieJsonError($usrAdd->getError());
        }
        $data = [
            'msg' => Label::getLabel('LBL_UPDATED_SUCCESSFULLY')
        ];
        FatUtility::dieJsonSuccess($data);
    }


    /**
     * Get Address Form
     * @return Form
     */
    private function getForm(): Form
    {
        $data = State::getNames($this->siteLangId, $this->siteUser['user_country_id']);
        if (empty($data)) {
            MyUtility::dieJsonError(Label::getLabel('MSG_COMPLETE_YOUR_PROFILE_FIRST'));
        }
        $frm = new Form('frmAddressInfo');
        $frm->addHiddenField('', 'usradd_id', 'usradd_id');
        $frm->addHiddenField('', 'usradd_country_id', 'usradd_country_id');
        $frm->addHiddenField('', 'usradd_place_name', 'usradd_place_name');
        $frm->addHiddenField('', 'usradd_place_id', 'usradd_place_id');
        $frm->addRequiredField(Label::getLabel('LBL_Addresses'), 'usradd_address', '');
        $frm->addRequiredField(Label::getLabel('LBL_Phone'), 'usradd_phone');
        $fld = $frm->addSelectBox(Label::getLabel('LBL_State'), 'usradd_state_id', $data, 0, [], Label::getLabel('LBL_SELECT'));
        $fld->requirements()->setRequired(true);
        $frm->addRequiredField(Label::getLabel('LBL_City'), 'usradd_city');
        $frm->addRequiredField(Label::getLabel('LBL_Zipcode'), 'usradd_zipcode');
        $fld = $frm->addSelectBox(Label::getLabel('LBL_Type'), 'usradd_type', UserAddresses::getAddressTypes(), 0, [], Label::getLabel('LBL_SELECT'));
        $fld->requirements()->setRequired(true);
        $fld = $frm->addHiddenField('', 'usradd_latitude', 40.7259931);
        $fld->requirements()->setRequired(true);
        $fld = $frm->addHiddenField('', 'usradd_longitude', -74.0019471);
        $fld->requirements()->setRequired(true);
        $frm->addCheckBox(Label::getLabel('LBL_Default'), 'usradd_default', AppConstant::YES, [], true, AppConstant::NO);
        $frm->addSubmitButton('', 'btn_submit', Label::getLabel('LBL_SAVE'));
        $frm->addButton('', 'btn_next', Label::getLabel('LBL_NEXT'));
        return $frm;
    }
}
