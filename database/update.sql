UPDATE `tbl_configurations` SET `conf_val` = 'TV-4.3.2.20230501' WHERE `tbl_configurations`.`conf_name` = 'CONF_YOCOACH_VERSION';

INSERT INTO `tbl_app_labels` (`applbl_id`, `applbl_lang_id`, `applbl_key`, `applbl_value`) VALUES 
(NULL, '1', 'appPaymentMethods', 'Payment Methods'), 
(NULL, '1', 'appEnterCouponCode', 'Enter coupon code'), 
(NULL, '1', 'appRemove', 'Remove'), 
(NULL, '1', 'appAvailableCoupons', 'Available Coupons'), 
(NULL, '1', 'appApply', 'Apply');
INSERT INTO `tbl_app_labels` (`applbl_id`, `applbl_lang_id`, `applbl_key`, `applbl_value`) VALUES 
(NULL, '2', 'appPaymentMethods', 'Payment Methods'), 
(NULL, '2', 'appEnterCouponCode', 'Enter coupon code'), 
(NULL, '2', 'appRemove', 'Remove'), 
(NULL, '2', 'appAvailableCoupons', 'Available Coupons'), 
(NULL, '2', 'appApply', 'Apply');