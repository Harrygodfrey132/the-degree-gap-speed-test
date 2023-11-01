UPDATE `tbl_configurations` SET `conf_val` = 'TV-4.3.2.20230501' WHERE `tbl_configurations`.`conf_name` = 'CONF_YOCOACH_VERSION';

UPDATE `tbl_meeting_tools` SET `metool_info` = 'The higher-level component that represents the simplest way of getting started with the Lessonspace API is Launch API. It provides a series of convenience endpoints that allow you to create Spaces with various configuration options. It is for users looking for a way to quickly integrate Spaces into their platform.\r\nNote: Recording will work when enabled from both, LessonSpace API settings on LessonSpace and Admin panel on the meeting tool LessonSpace settings.' WHERE `tbl_meeting_tools`.`metool_id` = 2;
ALTER TABLE `tbl_order_payments` CHANGE `ordpay_amount` `ordpay_amount` DECIMAL(20,8) NOT NULL;
UPDATE `tbl_cron_schedules` SET `cron_command` = 'revokeLicenses' WHERE `cron_command` = 'shuffleZoomLicense';


TRUNCATE `tbl_certificate_templates`;
INSERT INTO tbl_certificate_templates (certpl_id, certpl_lang_id, certpl_code, certpl_name, certpl_body, certpl_vars, certpl_status, certpl_created, certpl_updated, certpl_deleted) VALUES
(1, 1, 'course_completion_certificate', 'Course Completion Certificate', '{\"heading\":\"Certificate Of Completion\",\"content_part_1\":\"This is to certify that\",\"learner\":\"{learner-name}\",\"content_part_2\":\"has successfully completed \\\"{course-name}\\\" \\\"{course-language}\\\" online course on {course-completed-date} in duration {course-duration}.\",\"trainer\":\"Tutor: {teacher-name}\",\"certificate_number\":\"Certificate No.: {certificate-number}\"}', '{learner-name} Learner name <br>\r\n{teacher-name} Teacher name <br>\r\n{course-name} Course Title <br>\r\n{course-language} Course Language<br>\r\n{course-completed-date} Course Completed On <br>\r\n{certificate-number} Certificate Number<br>\r\n{course-duration} Course Duration<br><br>', 1, '2022-03-15 04:00:00', '2023-04-26 11:29:07', NULL),
(2, 1, 'course_evaluation_certificate', 'Course Evaluation Certificate', '{\r\n    \"heading\": \"Certificate Of Completion\",\r\n    \"learner\": \"{learner-name}\",\r\n    \"trainer\": \"{teacher-name}\",\r\n    \"content_part_1\": \"This is to certify that\",\r\n    \"content_part_2\": \"has successfully completed \\\"{course-name}\\\" online course on {course-completed-date}.\",\r\n    \"certificate_number\": \"{certificate-number}\"\r\n}', '{learner-name} Learner name<br>\r\n{teacher-name} Teacher name <br>\r\n{course-name} Course Title<br>\r\n{course_grades} Course Grades <br>\r\n{course-language} Language Course <br>\r\n{course-completed-date} Course Completed On<br><br>', 0, '2022-03-15 04:00:00', '2022-03-16 09:47:34', '2023-03-21 11:09:39'),
(3, 2, 'course_completion_certificate', 'Course Completion Certificate', '{\"heading\":\"Certificate Of Completion\",\"content_part_1\":\"This is to certify that\",\"learner\":\"{learner-name}\",\"content_part_2\":\"has successfully completed \\\"{course-name}\\\" \\\"{course-language}\\\" online course on {course-completed-date} in duration {course-duration}.\",\"trainer\":\"Tutor: {teacher-name}\",\"certificate_number\":\"Certificate No.: {certificate-number}\"}', '{learner-name} Learner name <br>\r\n{teacher-name} Teacher name <br>\r\n{course-name} Course Title <br>\r\n{course-language} Course Language<br>\r\n{course-completed-date} Course Completed On <br>\r\n{certificate-number} Certificate Number<br>\r\n{course-duration} Course Duration<br><br>', 1, '2022-03-15 04:00:00', '2022-05-09 10:53:38', NULL),
(4, 2, 'course_evaluation_certificate', 'Course Evaluation Certificate', '{\r\n    \"heading\": \"شهادة إتمام\",\r\n    \"learner\": \"{learner-name}\",\r\n    \"trainer\": \"{teacher-name}\",\r\n    \"content_part_1\": \"هذا لتاكيد ان\",\r\n    \"content_part_2\": \"أكمل بنجاح الدورة التدريبية عبر الإنترنت \\\"{course-name}\\\" في {course-completed-date}.\",\r\n    \"certificate_number\": \"{certificate-number}\"\r\n}', '{learner-name} Learner name<br>\r\n{teacher-name} Teacher name <br>\r\n{course-name} Course Title<br>\r\n{course_grades} Course Grades <br>\r\n{course-language} Language Course <br>\r\n{course-completed-date} Course Completed On<br><br>', 0, '2022-03-15 04:00:00', '2022-03-16 10:45:49', '2023-03-21 11:09:39');

UPDATE `tbl_configurations` SET `conf_val` = 'TV-4.3.3.20230515' WHERE `tbl_configurations`.`conf_name` = 'CONF_YOCOACH_VERSION';

UPDATE tbl_certificate_templates SET certpl_body = '{\"heading\":\"Certificate Of Completion\",\"content_part_1\":\"This is to certify that\",\"learner\":\"{learner_name}\",\"content_part_2\":\"has successfully completed \\\"{course_name}\\\" \\\"{course_language}\\\" online course on {course_completed_date} in duration {course_duration}.\",\"trainer\":\"Tutor: {teacher_name}\",\"certificate_number\":\"Certificate No.: {certificate_number}\"}', certpl_vars = '{learner_name} Learner name <br>\r\n{teacher_name} Teacher name <br>\r\n{course_name} Course Title <br>\r\n{course_language} Course Language<br>\r\n{course_completed_date} Course Completed On <br>\r\n{certificate_number} Certificate Number<br>\r\n{course_duration} Course Duration<br><br>' WHERE tbl_certificate_templates.certpl_code = 'course_completion_certificate';
UPDATE tbl_certificate_templates SET certpl_body = '{\r\n    \"heading\": \"Certificate Of Completion\",\r\n    \"learner\": \"{learner_name}\",\r\n    \"trainer\": \"{teacher_name}\",\r\n    \"content_part_1\": \"This is to certify that\",\r\n    \"content_part_2\": \"has successfully completed \\\"{course_name}\\\" online course on {course_completed_date}.\",\r\n    \"certificate_number\": \"{certificate_number}\"\r\n}', certpl_vars = '{learner_name} Learner name<br>\r\n{teacher_name} Teacher name <br>\r\n{course_name} Course Title<br>\r\n{course_grades} Course Grades <br>\r\n{course_language} Language Course <br>\r\n{course_completed_date} Course Completed On<br><br>' WHERE tbl_certificate_templates.certpl_code = 'course_evaluation_certificate';
UPDATE tbl_configurations SET conf_val = '{\"heading\":\"Certificate Of Completion\",\"content_part_1\":\"This is to certify that\",\"learner\":\"{learner_name}\",\"content_part_2\":\"has successfully completed \\\"{course_name}\\\" \\\"{course_language}\\\" online course on {course_completed_date} in duration {course_duration}.\",\"trainer\":\"Tutor: {teacher_name}\",\"certificate_number\":\"Certificate No.: {certificate_number}\"}' WHERE tbl_configurations.conf_name = 'CONF_COURSE_CERTIFICATE_DEFAULT_CONTENT';

UPDATE `tbl_configurations` SET `conf_val` = 'TV-4.3.4.20230518' WHERE `tbl_configurations`.`conf_name` = 'CONF_YOCOACH_VERSION';


-- ----------------------------------------------------------------------
-- After Version RV-4.1
-- ----------------------------------------------------------------------
--
--task_104935_group_chat 23-01-2023
--
ALTER TABLE `tbl_threads` CHANGE `thread_start_date` `thread_created` DATETIME NOT NULL;
ALTER TABLE `tbl_threads` ADD `thread_type` TINYINT(4) NULL DEFAULT NULL AFTER `thread_id`, ADD `thread_user_id` INT(11) NOT NULL DEFAULT '0' AFTER `thread_type`, ADD `thread_group_id` INT(11) NULL DEFAULT NULL AFTER `thread_user_id`;
ALTER TABLE `tbl_threads` ADD `thread_updated` DATETIME NULL DEFAULT NULL AFTER `thread_created`;
ALTER TABLE `tbl_thread_users` CHANGE `threaduser_id` `thusr_thread_id` INT(11) NOT NULL;
ALTER TABLE `tbl_thread_users` CHANGE `threaduser_thread_id` `thusr_user_id` INT(11) NOT NULL;
ALTER TABLE `tbl_thread_users` ADD `thusr_color` VARCHAR(10) NOT NULL AFTER `thusr_user_id`, ADD `thusr_read` TINYINT(4) NOT NULL DEFAULT 0 AFTER `thusr_color`, ADD `thusr_deleted` DATETIME NULL DEFAULT NULL AFTER `thusr_read`;
ALTER TABLE `tbl_thread_users` ADD `thusr_last_read` DATETIME NULL DEFAULT NULL AFTER `thusr_read`;
ALTER TABLE `tbl_thread_users` ADD `thusr_reminder` DATETIME NULL AFTER `thusr_last_read`; 
UPDATE `tbl_threads` SET thread_type = 1 WHERE thread_type IS NULL;
UPDATE `tbl_threads` SET thread_updated = NOW();
UPDATE `tbl_thread_users` SET thusr_last_read = NOW();
UPDATE `tbl_thread_users` SET thusr_reminder = NOW();
UPDATE `tbl_thread_users` SET thusr_read = 1;

CREATE TABLE `tbl_thread_msgs` (
  `msg_id` bigint NOT NULL,
  `msg_thread_id` int NOT NULL,
  `msg_user_id` int NOT NULL,
  `msg_text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `msg_created` datetime NOT NULL,
  `msg_deleted` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `tbl_thread_msgs`
  ADD PRIMARY KEY (`msg_id`);

ALTER TABLE `tbl_thread_msgs`
MODIFY `msg_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

INSERT INTO  tbl_thread_msgs (msg_thread_id, msg_user_id, msg_text, msg_created)
SELECT message_thread_id, message_from, message_text, message_date FROM  tbl_thread_messages;
DROP TABLE `tbl_thread_messages`;

--
-- task_104781_refer_and_earn 08-02-2023
--

ALTER TABLE `tbl_orders` ADD `order_credit_discount` DECIMAL(6,2) NOT NULL DEFAULT '0.00' AFTER `order_discount_value`;
ALTER TABLE `tbl_user_settings` ADD `user_total_credits` DECIMAL(6,2) NOT NULL DEFAULT '0.00' AFTER `user_slots`, ADD `user_referral_code` VARCHAR(255) NULL DEFAULT NULL AFTER `user_total_credits`;
ALTER TABLE `tbl_order_lessons` ADD `ordles_credit_discount` DECIMAL(6,2) NULL DEFAULT '0.00' AFTER `ordles_discount`;
ALTER TABLE `tbl_order_classes` ADD `ordcls_credit_discount` DECIMAL(6,2) NULL DEFAULT '0.00' AFTER `ordcls_discount`;
ALTER TABLE `tbl_user_cart` ADD `cart_credit_discount` TINYINT(4) NOT NULL DEFAULT '0' COMMENT '0=not applied, 1= applied' AFTER `cart_coupon`;
ALTER TABLE `tbl_order_packages` ADD `ordpkg_credit_discount` DECIMAL(10,2) NOT NULL DEFAULT '0.00' AFTER `ordpkg_discount`;
ALTER TABLE `tbl_user_settings` CHANGE `user_total_credits` `user_credit_balance` DECIMAL(6,2) NOT NULL DEFAULT '0.00';

ALTER TABLE `tbl_user_settings` CHANGE `user_referral_code` `user_referral_code` VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL;
INSERT INTO `tbl_configurations` (`conf_name`, `conf_val`, `conf_common`) VALUES ('CONF_REFERRAL_SETTINGS', '{\"reward_point_value\":5,\"minimum_use_limit\":100,\"referrer_registration_reward_points\":50,\"referral_registration_reward_points\":100,\"referrer_purchase_reward_points\":20,\"referral_purchase_reward_points\":50}', '');
ALTER TABLE `tbl_user_settings` ADD `user_referred_by` INT(11) NULL DEFAULT NULL AFTER `user_referral_code`;
CREATE TABLE `tbl_reward_points` (
  `repnt_id` int NOT NULL,
  `repnt_type` int NOT NULL,
  `repnt_user_id` int NOT NULL,
  `repnt_points` int NOT NULL,
  `repnt_datetime` datetime NOT NULL,
  `repnt_comment` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
ALTER TABLE `tbl_reward_points`
  ADD PRIMARY KEY (`repnt_id`);
  ALTER TABLE `tbl_reward_points`
  MODIFY `repnt_id` int NOT NULL AUTO_INCREMENT;
  ALTER TABLE `tbl_sales_stats` ADD `slstat_les_credit_discount` DECIMAL(6,2) NULL DEFAULT NULL AFTER `slstat_cls_earnings`;
ALTER TABLE `tbl_sales_stats` ADD `slstat_cls_credit_discount` DECIMAL(6,2) NULL DEFAULT NULL AFTER `slstat_les_credit_discount`;
INSERT INTO `tbl_language_labels` (`label_lang_id`, `label_key`, `label_caption`) VALUES (1, 'ASR_CREDIT_DISCOUNT_TOOLTIP', 'Discount provided via reward points.');
INSERT INTO `tbl_language_labels` (`label_lang_id`, `label_key`, `label_caption`) VALUES (1, 'ASR_REFER_FRIEND_EMAIL_INFO_TEXT', "Enter friend's email addresses below. Make enter to add another email.");
INSERT INTO `tbl_language_labels` (`label_lang_id`, `label_key`, `label_caption`) VALUES (2, 'ASR_REFER_FRIEND_EMAIL_INFO_TEXT', 'أدخل عناوين البريد الإلكتروني للصديق أدناه. أدخل لإضافة بريد إلكتروني آخر.');
INSERT INTO `tbl_language_labels` (`label_lang_id`, `label_key`, `label_caption`) VALUES (1, 'ASR_REFER_FRIEND_INVITE_INFO_TEXT', "Invite your friends to yo-coach, if they sign-up, you and your friend will get earn rewards..!!");
INSERT INTO `tbl_language_labels` (`label_lang_id`, `label_key`, `label_caption`) VALUES (2, 'ASR_REFER_FRIEND_INVITE_INFO_TEXT', "قم بدعوة أصدقائك إلى مدربك ، إذا قاموا بالتسجيل ، فستحصل أنت وصديقك على مكافآت .. !!");
INSERT INTO `tbl_language_labels` (`label_lang_id`, `label_key`, `label_caption`) VALUES (1, 'ASR_SHARE_TEXT', "Hi {full_name} has invited you to join {website_url}. please join using their link to get rewards.");
INSERT INTO `tbl_language_labels` (`label_lang_id`, `label_key`, `label_caption`) VALUES (2, 'ASR_SHARE_TEXT', "مرحبًا {full_name} دعاك للانضمام إلى {website_url}. يرجى الانضمام باستخدام الرابط الخاص بهم للحصول على مكافآت.");
INSERT INTO `tbl_email_templates` (`etpl_code`, `etpl_lang_id`, `etpl_name`, `etpl_subject`, `etpl_body`, `etpl_vars`, `etpl_status`, `etpl_quick_send`) VALUES ('referral_invitation_mail', 1, 'Referral Invitation Mail', 'Invitation to join {website_name}', '\r\n<table width=\"600\" cellspacing=\"0\" cellpadding=\"0\" border=\"0\" align=\"center\">    \r\n	<tbody>        \r\n		<tr>            \r\n			<td style=\"background:#fff;padding:0 40px; text-align:center; color:#999;vertical-align:top; border-bottom:1px solid #eee;\">                \r\n				<table width=\"100%\" cellspacing=\"0\" cellpadding=\"0\" border=\"0\" align=\"center\">                    \r\n					<tbody>                        \r\n						<tr>                            \r\n							<td style=\"padding:20px 0;\">                                \r\n								<h5 style=\"margin: 0;padding: 0; text-transform: uppercase; font-size: 16px;font-weight: 500;color: #333;\"></h5>                                                                \r\n								<h2 style=\"margin:8px 0 0;padding: 0; font-size:30px;font-weight: 700;color: {primary-color};text-align:center;\">Invitation to join!</h2>                            </td>                        \r\n						</tr>                    \r\n					</tbody>                \r\n				</table>            </td>        \r\n		</tr>        \r\n		<tr>            \r\n			<td style=\"background:#fff;padding:0 40px; text-align:left; color:#999;vertical-align:top; border-bottom:1px solid #eee; \">                \r\n				<table width=\"100%\" cellspacing=\"0\" cellpadding=\"0\" border=\"0\" align=\"center\">                    \r\n					<tbody>                        \r\n						<tr>                            \r\n							<td style=\"padding:40px 0 60px;\">                                \r\n								<h3 style=\"margin: 0 0 10px;font-size: 24px; font-weight: 500; padding: 0;color: #333;text-align:center;\">Hi There!</h3>                                \r\n								<p style=\"font-size: 14px; line-height: 20px;color: #676767;\">{user_full_name} has invited you to join {website_url}. A simple and secure e-learning platform&nbsp;</p>                                                                \r\n								<p style=\"font-size: 14px; line-height: 20px;color: #676767;\">Just click on the below link to procced.</p>                                                                <a href=\"{referral_url}\" style=\"background:{secondary-color}; color:{secondary-inverse-color}; text-decoration:none;font-size:16px; font-weight:500;padding:10px 30px;display:inline-block;border-radius:3px;\">Join</a>                                                                \r\n								<p style=\"font-size: 14px;line-height: 20px;color: #676767;\">Or copy &amp; paste this url to your web browser: <a style=\"color:{primary-color};\" href=\"javascript:void(0);\">{referral_url}</a></p>                            </td>                        \r\n						</tr>                    \r\n					</tbody>                \r\n				</table>            </td>        \r\n		</tr>    \r\n	</tbody>\r\n</table>  ', '{user_full_name} Name of the email receiver.<br> \r\n{referral_url} referral link<br> ', 1, 1), ('referral_invitation_mail', 2, 'بريد دعوة الإحالة', 'دعوة للانضمام {website_name}', '\r\n<table width=\"600\" cellspacing=\"0\" cellpadding=\"0\" border=\"0\" align=\"center\">    \r\n	<tbody>        \r\n		<tr>            \r\n			<td style=\"background:#fff;padding:0 40px; text-align:center; color:#999;vertical-align:top; border-bottom:1px solid #eee;\">                \r\n				<table width=\"100%\" cellspacing=\"0\" cellpadding=\"0\" border=\"0\" align=\"center\">                    \r\n					<tbody>                        \r\n						<tr>                            \r\n							<td style=\"padding:20px 0;\">                                \r\n								<h5 style=\"margin: 0;padding: 0; text-transform: uppercase; font-size: 16px;font-weight: 500;color: #333;\"></h5>                                                                \r\n								<h2 style=\"margin:8px 0 0;padding: 0; font-size:30px;font-weight: 700;color: {primary-color};text-align:center;\">دعوة للانضمام!</h2>                            </td>                        \r\n						</tr>                    \r\n					</tbody>                \r\n				</table>            </td>        \r\n		</tr>        \r\n		<tr>            \r\n			<td style=\"background:#fff;padding:0 40px; text-align:left; color:#999;vertical-align:top; border-bottom:1px solid #eee; \">                \r\n				<table width=\"100%\" cellspacing=\"0\" cellpadding=\"0\" border=\"0\" align=\"center\">                    \r\n					<tbody>                        \r\n						<tr>                            \r\n							<td style=\"padding:40px 0 60px;\">                                \r\n								<h3 style=\"margin: 0 0 10px;font-size: 24px; font-weight: 500; padding: 0;color: #333;text-align:center;\">مرحبًا بكم!</h3>                                \r\n								<p style=\"font-size: 14px; line-height: 20px;color: #676767;\">دعاك {user_full_name} للانضمام إلى {website_url}. منصة&nbsp;تعلم إلكتروني بسيطة وآمنة</p>                                                                \r\n								<p style=\"font-size: 14px; line-height: 20px;color: #676767;\">فقط اضغط على الرابط أدناه ل procced.</p>                                                                <a href=\"{referral_url}\" style=\"background:{secondary-color}; color:{secondary-inverse-color}; text-decoration:none;font-size:16px; font-weight:500;padding:10px 30px;display:inline-block;border-radius:3px;\">ينضم</a>                                                                \r\n								<p style=\"font-size: 14px;line-height: 20px;color: #676767;\">أو انسخ عنوان url هذا والصقه في متصفح الويب الخاص بك: <a style=\"color:{primary-color};\" href=\"javascript:void(0);\">{referral_url}</a></p>                            </td>                        \r\n						</tr>                    \r\n					</tbody>                \r\n				</table>            </td>        \r\n		</tr>    \r\n	</tbody>\r\n</table>  ', '', 0, 0);
INSERT INTO `tbl_configurations` (`conf_name`, `conf_val`, `conf_common`) VALUES ('CONF_ENABLE_REFERRAL_REWARDS', '0', '0');

--
-- task_97486_admin_earnings_table
--
CREATE TABLE `tbl_admin_transactions` (
  `admtxn_id` int NOT NULL,
  `admtxn_record_id` int NOT NULL,
  `admtxn_record_type` tinyint NOT NULL,
  `admtxn_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `admtxn_datetime` datetime DEFAULT NULL,
  `admtxn_comment` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
ALTER TABLE `tbl_admin_transactions` ADD PRIMARY KEY (`admtxn_id`);
ALTER TABLE `tbl_admin_transactions` MODIFY `admtxn_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;
INSERT INTO tbl_admin_transactions (admtxn_record_id, admtxn_record_type, admtxn_amount, admtxn_datetime, admtxn_comment) SELECT ordles_id, 1, ordles_earnings, ordles_updated, CONCAT('Earnings On Lesson Id : '," ", ordles_id) AS comment FROM tbl_order_lessons WHERE ordles_earnings IS NOT NULL;
INSERT INTO tbl_admin_transactions (admtxn_record_id, admtxn_record_type, admtxn_amount, admtxn_datetime, admtxn_comment) SELECT ordcls_id, 2, 	ordcls_earnings, ordcls_updated, CONCAT('Earnings On Group Class Id : '," ", ordcls_id) AS comment FROM tbl_order_classes WHERE ordcls_earnings IS NOT NULL;
INSERT INTO tbl_admin_transactions (admtxn_record_id, admtxn_record_type, admtxn_amount, admtxn_datetime, admtxn_comment) SELECT ordcrs_id, 3, ordcrs_earnings, ordcrs_updated, CONCAT('Earnings On Course Id : '," ", ordcrs_id) AS comment FROM tbl_order_courses WHERE ordcrs_earnings IS NOT NULL;

ALTER TABLE `tbl_user_settings` CHANGE `user_credit_balance` `user_reward_points` INT NOT NULL;
ALTER TABLE `tbl_orders` CHANGE `order_credit_discount` `order_reward_value` DECIMAL(10,2) NOT NULL DEFAULT '0.00';
ALTER TABLE `tbl_user_cart` CHANGE `cart_credit_discount` `cart_reward` TINYINT NOT NULL DEFAULT '0' COMMENT '0 = Not Applied, 1 = Applied';
ALTER TABLE `tbl_order_lessons` CHANGE `ordles_credit_discount` `ordles_reward_discount` DECIMAL(10,2) NULL DEFAULT '0.00';
ALTER TABLE `tbl_order_classes` CHANGE `ordcls_credit_discount` `ordcls_reward_discount` DECIMAL(10,2) NULL DEFAULT '0.00';
ALTER TABLE `tbl_order_packages` CHANGE `ordpkg_credit_discount` `ordpkg_reward_discount` DECIMAL(10,2) NOT NULL DEFAULT '0.00';

DELETE FROM `tbl_configurations` WHERE `tbl_configurations`.`conf_name` = 'CONF_ENABLE_REFERRAL_REWARDS';
DELETE FROM `tbl_configurations` WHERE `tbl_configurations`.`conf_name` = 'CONF_REFERENT_PURCHASE_REWARDS';
DELETE FROM `tbl_configurations` WHERE `tbl_configurations`.`conf_name` = 'CONF_REFERENT_REGISTER_REWARDS';
DELETE FROM `tbl_configurations` WHERE `tbl_configurations`.`conf_name` = 'CONF_REFERRER_PURCHASE_REWARDS';
DELETE FROM `tbl_configurations` WHERE `tbl_configurations`.`conf_name` = 'CONF_REFERRER_REGISTER_REWARDS';
DELETE FROM `tbl_configurations` WHERE `tbl_configurations`.`conf_name` = 'CONF_REWARD_POINT_MINIMUM_USE';
DELETE FROM `tbl_configurations` WHERE `tbl_configurations`.`conf_name` = 'CONF_REWARD_POINT_MULTIPLIER';
INSERT INTO `tbl_configurations` (`conf_name`, `conf_val`, `conf_common`) VALUES
('CONF_ENABLE_REFERRAL_REWARDS', '1', 0),
('CONF_REFERENT_PURCHASE_REWARDS', '50', 0),
('CONF_REFERENT_REGISTER_REWARDS', '100', 0),
('CONF_REFERRER_PURCHASE_REWARDS', '50', 0),
('CONF_REFERRER_REGISTER_REWARDS', '100', 0),
('CONF_REWARD_POINT_MINIMUM_USE', '10', 0),
('CONF_REWARD_POINT_MULTIPLIER', '10', 0);
DELETE FROM `tbl_configurations` WHERE `tbl_configurations`.`conf_name` = 'CONF_REFERRAL_SETTINGS'; 

-- ----------------------------------------
-- task-106266-csv-export
-- ----------------------------------------
CREATE TABLE tbl_export_logs (
  export_id int NOT NULL,
  export_file varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  export_sql text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  export_type varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  export_records int NOT NULL,
  export_filters json DEFAULT NULL,
  export_status int NOT NULL,
  export_headers json NOT NULL,
  export_started datetime DEFAULT NULL,
  export_finished datetime DEFAULT NULL,
  export_download datetime DEFAULT NULL,
  export_created datetime NOT NULL,
  export_updated datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE tbl_export_logs  ADD PRIMARY KEY (export_id);
ALTER TABLE tbl_export_logs  MODIFY export_id int NOT NULL AUTO_INCREMENT;

-- ----------------------------------------
-- task-110120-admin-theme-intigration
-- ----------------------------------------
CREATE TABLE `tbl_pages_language_data` (
  `plang_id` int NOT NULL,
  `plang_key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `plang_lang_id` int NOT NULL,
  `plang_title` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `plang_summary` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `plang_warring_msg` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `plang_recommendations` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `plang_replacements` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `plang_helping_text` longtext COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `tbl_pages_language_data`
  ADD PRIMARY KEY (`plang_id`),
  ADD UNIQUE KEY `plang_key` (`plang_key`,`plang_lang_id`);

ALTER TABLE `tbl_pages_language_data`
  MODIFY `plang_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;
INSERT INTO `tbl_pages_language_data` (`plang_id`, `plang_key`, `plang_lang_id`, `plang_title`, `plang_summary`, `plang_warring_msg`, `plang_recommendations`, `plang_replacements`, `plang_helping_text`) VALUES
(1, 'page-lang-data', 1, 'Page lang data', 'Page lang data', 'Page lang data', 'Page lang data', '', 'Page lang data');


INSERT INTO `tbl_configurations` (`conf_name`, `conf_val`, `conf_common`) VALUES ('CONF_VIDEO_CIPHER_API_KEY', '', '0');
INSERT INTO `tbl_language_labels` (`label_id`, `label_lang_id`, `label_key`, `label_caption`) VALUES (NULL, '1', 'LBL_VIDEO_CIPHER_API_KEY_MESSAGE', 'VdoCipher Api key for uploading videos on third party.');


ALTER TABLE `tbl_courses` ADD `course_video_ready` TINYINT NOT NULL AFTER `course_preview_video`; 

ALTER TABLE `tbl_lectures_resources` ADD `lecsrc_link_name` VARCHAR(150) NOT NULL AFTER `lecsrc_link`; 

UPDATE `tbl_language_labels` SET `label_caption` = 'Students who watch a well-made promo video are 5X more likely to enroll in your course. We\'ve seen that statistic go up to 10X for exceptionally awesome videos. Important guidelines: {filesizeVideo}MB size; {extensionsVideo}.' WHERE `tbl_language_labels`.`label_id` = 1129; 
INSERT INTO `tbl_configurations` (`conf_name`, `conf_val`, `conf_common`) VALUES ('CONF_ENABLE_LIVE_VIDEO_CIPHER', '0', '0');

-- ---------------------------------
-- task-112122-ga4-and-zoom-updates
-- ---------------------------------
DELETE FROM `tbl_meeting_tools` WHERE `metool_code` = 'ZoomMeeting';
INSERT INTO `tbl_meeting_tools` (`metool_id`, `metool_code`, `metool_status`, `metool_iframe`, `metool_settings`, `metool_info`) VALUES
(null, 'ZoomMeeting', 1, 1, '[{\"oauth_account_id\":{\"type\":\"text\",\"label\":\"LBL_oauth_account_id\",\"value\":\"account id\",\"options\":[],\"helptext\":\"account id\",\"placeholder\":\"account id\"}},{\"oauth_client_id\":{\"type\":\"text\",\"label\":\"LBL_oauth_client_id\",\"value\":\"client id\",\"options\":[],\"helptext\":\"client id\",\"placeholder\":\"client id\"}},{\"oauth_client_secret\":{\"type\":\"text\",\"label\":\"LBL_oauth_client_secret\",\"value\":\"client secret\",\"options\":[],\"helptext\":\"client secret\",\"placeholder\":\"client secret\"}},{\"sdk_client_id\":{\"type\":\"text\",\"label\":\"LBL_sdk_client_id\",\"value\":\"Meeting SDK client id\",\"options\":[],\"helptext\":\"Meeting SDK client id\",\"placeholder\":\"Meeting SDK client id\"}},{\"sdk_client_secret\":{\"type\":\"text\",\"label\":\"LBL_sdk_client_secret\",\"value\":\"Meeting SDK client secret\",\"options\":[],\"helptext\":\"Meeting SDK client secret\",\"placeholder\":\"Meeting SDK client secret\"}},{\"license_count\":{\"type\":\"text\",\"label\":\"LBL_LICENSE_COUNT\",\"value\":\"10\",\"options\":[],\"helptext\":\"License Count\",\"placeholder\":\"License Count\"}},{\"free_meeting_duration\":{\"type\":\"hidden\",\"label\":\"\",\"value\":\"45\",\"options\":[],\"helptext\":\"Free Meeting Duration\",\"placeholder\":\"Free Meeting Duration\"}},{\"join_from_app\":{\"type\":\"hidden\",\"label\":\"\",\"value\":\"1\",\"options\":[],\"helptext\":\"Join From App\",\"placeholder\":\"Join From App\"}},{\"version\":{\"type\":\"text\",\"label\":\"LBL_ZOOM_VERSION\",\"value\":\"2.13.0\",\"options\":[],\"helptext\":\"Zoom Version\",\"placeholder\":\"Zoom Version\"}}]', 'The Zoom Developer Platform is an open platform that allows third-party developers to build applications and integrations upon Zoom’s video-first unified communications platform. Leverage APIs, Webhooks and SDKs to build custom applications and super-power your business with a powerful collaboration suite.');
UPDATE `tbl_configurations` SET `conf_val` = 'TV-4.6.0.20230824' WHERE `tbl_configurations`.`conf_name` = 'CONF_YOCOACH_VERSION';
-- ---------------------------------
-- task-112329-video-cipher-and-jisti-meeting
-- ---------------------------------
INSERT INTO `tbl_configurations` (`conf_name`, `conf_val`, `conf_common`) VALUES ('CONF_VIDEO_CIPHER_API_KEY', '', '0');
INSERT INTO `tbl_language_labels` (`label_id`, `label_lang_id`, `label_key`, `label_caption`) VALUES (NULL, '1', 'LBL_VIDEO_CIPHER_API_KEY_MESSAGE', 'VdoCipher Api key for uploading videos on third party.');
ALTER TABLE `tbl_courses` ADD `course_video_ready` TINYINT NOT NULL AFTER `course_preview_video`; 
ALTER TABLE `tbl_lectures_resources` ADD `lecsrc_link_name` VARCHAR(150) NOT NULL AFTER `lecsrc_link`; 
UPDATE `tbl_language_labels` SET `label_caption` = 'Students who watch a well-made promo video are 5X more likely to enroll in your course. We\'ve seen that statistic go up to 10X for exceptionally awesome videos. Important guidelines: {filesizeVideo}MB size; {extensionsVideo}.' WHERE `tbl_language_labels`.`label_id` = 1129; 
INSERT INTO `tbl_configurations` (`conf_name`, `conf_val`, `conf_common`) VALUES ('CONF_ENABLE_LIVE_VIDEO_CIPHER', '0', '0');

INSERT INTO `tbl_configurations` (`conf_name`, `conf_val`, `conf_common`) VALUES ('CONF_VIDEO_CIPHER_FOLDER_ID', '', '0');
INSERT INTO `tbl_language_labels` (`label_id`, `label_lang_id`, `label_key`, `label_caption`) VALUES (NULL, '1', 'LBL_VIDEO_CIPHER_FOLDER_ID_MESSAGE', 'Unique folder id to be retrieved from VdoCipher account where videos will be uploaded. Leave blank for root folder.');
INSERT INTO `tbl_language_labels` (`label_id`, `label_lang_id`, `label_key`, `label_caption`) VALUES (NULL, '1', 'LBL_VIDEO_CIPHER_FOLDER_ID', 'VdoCipher Folder Id');
INSERT INTO `tbl_language_labels` (`label_id`, `label_lang_id`, `label_key`, `label_caption`) VALUES (NULL, '1', 'LBL_VIDEO_CIPHER', 'VdoCipher');
UPDATE `tbl_language_labels` SET `label_caption` = 'VdoCipher Api Key' WHERE `label_key` = 'LBL_VIDEO_CIPHER_API_KEY';
UPDATE `tbl_language_labels` SET `label_caption` = 'VdoCipher Live' WHERE `label_key` = 'LBL_Video_Cipher_Live';


UPDATE `tbl_language_labels` SET `label_caption` = 'Earnings On {RECORDTYPE} Id : {RECORDID}.' WHERE `label_key` = 'LBL_EARNINGS_ON_{RECORDTYPE}_ID_:_{RECORDID}';
ALTER TABLE `tbl_threads` ADD `thread_deleted` DATETIME NULL AFTER `thread_updated`;
INSERT INTO `tbl_cron_schedules` (`cron_id`, `cron_name`, `cron_command`, `cron_duration`, `cron_active`) VALUES 
(NULL, 'auto complete class session', 'autoCompleteClassSession', '2', '1') , 
(NULL, 'auto complete lesson session', 'autoCompleteLessonSession', '2','1');
ALTER TABLE `tbl_sales_stats` ADD `slstat_crs_credit_discount` DECIMAL(10,2) NULL DEFAULT NULL AFTER `slstat_crs_earnings`;

ALTER TABLE `tbl_rating_reviews` CHANGE `ratrev_overall` `ratrev_overall` FLOAT(4,1) NULL DEFAULT NULL;
INSERT INTO `tbl_meeting_tools` (`metool_id`, `metool_code`, `metool_status`, `metool_iframe`, `metool_settings`, `metool_info`) VALUES
(null, 'JitsiMeeting', 0, 1, '[{\"app_id\":{\"type\":\"text\",\"label\":\"LBL_APP/Tenant_ID\",\"value\":\"app id\",\"options\":[],\"helptext\":\"APP/Tenant ID\",\"placeholder\":\"APP/Tenant ID\"}},{\"api_key\":{\"type\":\"text\",\"label\":\"LBL_API_KEY\",\"value\":\"app key\",\"options\":[],\"helptext\":\"API Key\",\"placeholder\":\"API Key\"}},{\"private_key\":{\"type\":\"textarea\",\"label\":\"LBL_Private_Key\",\"value\":\"private key\",\"options\":[],\"helptext\":\"Private Key\",\"placeholder\":\"Private Key\"}}]', 'Jitsi as a Service (JaaS) enables you to develop and integrate Jitsi Meetings functionality into your web applications. The JaaS integration incorporates the extensive functionality of the 8x8 Jitsi Platform so you can host meetings that leverage the distributed Meetings infrastructure from datacenters around the world.');
UPDATE `tbl_configurations` SET `conf_val` = 'TV-4.7.0.20230824' WHERE `tbl_configurations`.`conf_name` = 'CONF_YOCOACH_VERSION';

ALTER TABLE `tbl_users` ADD `user_offline_sessions` TINYINT(4) NOT NULL DEFAULT '0' AFTER `user_featured`;
ALTER TABLE `tbl_order_lessons` ADD `ordles_offline` TINYINT(4) NOT NULL DEFAULT '0' AFTER `ordles_type`;
ALTER TABLE `tbl_order_lessons` ADD `ordles_address_id` TINYINT(4) NOT NULL DEFAULT '0' AFTER `ordles_offline`;
ALTER TABLE `tbl_group_classes` ADD `grpcls_address_id` INT(11) NULL DEFAULT NULL AFTER `grpcls_added_on`;
ALTER TABLE `tbl_group_classes` ADD `grpcls_offline` TINYINT(4) NULL DEFAULT '0' AFTER `grpcls_address_id`;

CREATE TABLE `tbl_user_addresses` (
  `usradd_id` int NOT NULL,
  `usradd_user_id` int NOT NULL,
  `usradd_phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `usradd_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `usradd_city` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `usradd_state_id` int NOT NULL,
  `usradd_country_id` int NOT NULL,
  `usradd_zipcode` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `usradd_place_id` int NOT NULL,
  `usradd_place_name` int NOT NULL,
  `usradd_latitude` decimal(12,8) DEFAULT NULL,
  `usradd_longitude` decimal(12,8) DEFAULT NULL,
  `usradd_default` tinyint DEFAULT '0',
  `usradd_created` datetime DEFAULT NULL,
  `usradd_updated` datetime DEFAULT NULL,
  `usradd_type` tinyint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `tbl_user_addresses`
  ADD PRIMARY KEY (`usradd_id`);
ALTER TABLE `tbl_user_addresses`
  MODIFY `usradd_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

  CREATE TABLE `tbl_states` (
  `state_id` int NOT NULL,
  `state_country_id` int NOT NULL,
  `state_identifier` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `state_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state_status` int NOT NULL,
  `state_created` datetime NOT NULL,
  `state_updated` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `tbl_states`
  ADD PRIMARY KEY (`state_id`);
ALTER TABLE `tbl_states`
  MODIFY `state_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;
COMMIT;

CREATE TABLE `tbl_states_lang` (
  `stlang_state_id` int NOT NULL,
  `stlang_lang_id` int NOT NULL,
  `state_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
ALTER TABLE `tbl_states_lang`
  ADD PRIMARY KEY (`stlang_state_id`,`stlang_lang_id`);
COMMIT;
INSERT INTO `tbl_configurations` (`conf_name`, `conf_val`, `conf_common`) VALUES ('CONF_ENABLE_OFFLINE_LESSON', '1', '0');
INSERT INTO `tbl_configurations` (`conf_name`, `conf_val`, `conf_common`) VALUES ('CONF_ENABLE_OFFLINE_CLASS', '1', '0');