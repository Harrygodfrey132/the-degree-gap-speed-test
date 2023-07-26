<?php

/**
 * Home Controller
 *  
 * @package YoCoach
 * @author Fatbit Team
 */
class HomeController extends AccountController
{

    /**
     * Initialize Home
     * 
     * @param string $action
     */
    public function __construct(string $action)
    {
        parent::__construct($action);
    }

    public function index()
    {
        parent::index();
    }

    public function slug()
    {
        $slug = FatApp::getPostedData('slug');
        $slug = MyUtility::createSlug($slug);
        FatUtility::dieJsonSuccess(['slug' => $slug]);
    }

    public function paymentMethods()
    {
        $amount = FatApp::getPostedData('amount', FatUtility::VAR_FLOAT, 0);
        $minAmount = max(FatApp::getConfig('MINIMUM_GIFT_CARD_AMOUNT'), $amount);
        $wallet = ($this->siteUser['user_wallet_balance'] > $minAmount);
        $this->sets([
            'currency' => MyUtility::getSystemCurrency(),
            'methods' => PaymentMethod::getPayins($wallet),
            'balance' => $this->siteUser['user_wallet_balance'],
            'walletPayId' => PaymentMethod::getByCode(WalletPay::KEY)['pmethod_id'],
        ]);
        $this->_template->render(false, false);
    }

}
