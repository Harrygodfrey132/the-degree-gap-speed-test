UPDATE `tbl_configurations` SET `conf_val` = 'TV-4.3.2.20230501' WHERE `tbl_configurations`.`conf_name` = 'CONF_YOCOACH_VERSION';


UPDATE `tbl_certificate_templates` SET `certpl_body` = '{\"heading\":\"Certificate Of Completion\",\"content_part_1\":\"This is to certify that\",\"learner\":\"{learner_name}\",\"content_part_2\":\"has successfully completed \\\"{course_name}\\\" \\\"{course_language}\\\" online course on {course_completed_date} in duration {course_duration}.\",\"trainer\":\"Tutor: {teacher_name}\",\"certificate_number\":\"Certificate No.: {certificate_number}\"}', `certpl_vars` = '{learner_name} Learner name <br>\r\n{teacher_name} Teacher name <br>\r\n{course_name} Course Title <br>\r\n{course_language} Course Language<br>\r\n{course_completed_date} Course Completed On <br>\r\n{certificate_number} Certificate Number<br>\r\n{course_duration} Course Duration<br><br>' WHERE `tbl_certificate_templates`.`certpl_code` = 'course_completion_certificate';
UPDATE `tbl_certificate_templates` SET `certpl_body` = '{\r\n    \"heading\": \"Certificate Of Completion\",\r\n    \"learner\": \"{learner_name}\",\r\n    \"trainer\": \"{teacher_name}\",\r\n    \"content_part_1\": \"This is to certify that\",\r\n    \"content_part_2\": \"has successfully completed \\\"{course_name}\\\" online course on {course_completed_date}.\",\r\n    \"certificate_number\": \"{certificate_number}\"\r\n}', `certpl_vars` = '{learner_name} Learner name<br>\r\n{teacher_name} Teacher name <br>\r\n{course_name} Course Title<br>\r\n{course_grades} Course Grades <br>\r\n{course_language} Language Course <br>\r\n{course_completed_date} Course Completed On<br><br>' WHERE `tbl_certificate_templates`.`certpl_code` = 'course_evaluation_certificate';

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

UPDATE `tbl_meeting_tools` SET `metool_info` = 'The higher-level component that represents the simplest way of getting started with the Lessonspace API is Launch API. It provides a series of convenience endpoints that allow you to create Spaces with various configuration options. It is for users looking for a way to quickly integrate Spaces into their platform.\r\nNote: Recording will work when enabled from both, LessonSpace API settings on LessonSpace and Admin panel on the meeting tool LessonSpace settings.' WHERE `tbl_meeting_tools`.`metool_id` = 2;

ALTER TABLE `tbl_order_payments` CHANGE `ordpay_amount` `ordpay_amount` DECIMAL(20,8) NOT NULL;
UPDATE `tbl_cron_schedules` SET `cron_command` = 'revokeLicenses' WHERE `cron_command` = 'shuffleZoomLicense';
