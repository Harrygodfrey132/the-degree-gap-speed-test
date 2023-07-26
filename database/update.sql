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
INSERT INTO `tbl_language_labels` (`label_lang_id`, `label_key`, `label_caption`) VALUES
(1, 'ASR_CREDIT_DISCOUNT_TOOLTIP', 'Discount provided via reward points.');
INSERT INTO `tbl_language_labels` (`label_lang_id`, `label_key`, `label_caption`) VALUES
(1, 'ASR_REFER_FRIEND_EMAIL_INFO_TEXT', "Enter friend's email addresses below. Make enter to add another email.");
INSERT INTO `tbl_language_labels` (`label_lang_id`, `label_key`, `label_caption`) VALUES
(2, 'ASR_REFER_FRIEND_EMAIL_INFO_TEXT', 'أدخل عناوين البريد الإلكتروني للصديق أدناه. أدخل لإضافة بريد إلكتروني آخر.');
INSERT INTO `tbl_language_labels` (`label_lang_id`, `label_key`, `label_caption`) VALUES
(1, 'ASR_REFER_FRIEND_INVITE_INFO_TEXT', "Invite your friends to yo-coach, if they sign-up, you and your friend will get earn rewards..!!");
INSERT INTO `tbl_language_labels` (`label_lang_id`, `label_key`, `label_caption`) VALUES
(2, 'ASR_REFER_FRIEND_INVITE_INFO_TEXT', "قم بدعوة أصدقائك إلى مدربك ، إذا قاموا بالتسجيل ، فستحصل أنت وصديقك على مكافآت .. !!");
INSERT INTO `tbl_language_labels` (`label_lang_id`, `label_key`, `label_caption`) VALUES
(1, 'ASR_SHARE_TEXT', "Hi {full_name} has invited you to join {website_url}. please join using their link to get rewards.");
INSERT INTO `tbl_language_labels` (`label_lang_id`, `label_key`, `label_caption`) VALUES
(2, 'ASR_SHARE_TEXT', "مرحبًا {full_name} دعاك للانضمام إلى {website_url}. يرجى الانضمام باستخدام الرابط الخاص بهم للحصول على مكافآت.");
INSERT INTO `tbl_email_templates` (`etpl_code`, `etpl_lang_id`, `etpl_name`, `etpl_subject`, `etpl_body`, `etpl_vars`, `etpl_status`, `etpl_quick_send`) VALUES
('referral_invitation_mail', 1, 'Referral Invitation Mail', 'Invitation to join {website_name}', '\r\n<table width=\"600\" cellspacing=\"0\" cellpadding=\"0\" border=\"0\" align=\"center\">    \r\n	<tbody>        \r\n		<tr>            \r\n			<td style=\"background:#fff;padding:0 40px; text-align:center; color:#999;vertical-align:top; border-bottom:1px solid #eee;\">                \r\n				<table width=\"100%\" cellspacing=\"0\" cellpadding=\"0\" border=\"0\" align=\"center\">                    \r\n					<tbody>                        \r\n						<tr>                            \r\n							<td style=\"padding:20px 0;\">                                \r\n								<h5 style=\"margin: 0;padding: 0; text-transform: uppercase; font-size: 16px;font-weight: 500;color: #333;\"></h5>                                                                \r\n								<h2 style=\"margin:8px 0 0;padding: 0; font-size:30px;font-weight: 700;color: {primary-color};text-align:center;\">Invitation to join!</h2>                            </td>                        \r\n						</tr>                    \r\n					</tbody>                \r\n				</table>            </td>        \r\n		</tr>        \r\n		<tr>            \r\n			<td style=\"background:#fff;padding:0 40px; text-align:left; color:#999;vertical-align:top; border-bottom:1px solid #eee; \">                \r\n				<table width=\"100%\" cellspacing=\"0\" cellpadding=\"0\" border=\"0\" align=\"center\">                    \r\n					<tbody>                        \r\n						<tr>                            \r\n							<td style=\"padding:40px 0 60px;\">                                \r\n								<h3 style=\"margin: 0 0 10px;font-size: 24px; font-weight: 500; padding: 0;color: #333;text-align:center;\">Hi There!</h3>                                \r\n								<p style=\"font-size: 14px; line-height: 20px;color: #676767;\">{user_full_name} has invited you to join {website_url}. A simple and secure e-learning platform&nbsp;</p>                                                                \r\n								<p style=\"font-size: 14px; line-height: 20px;color: #676767;\">Just click on the below link to procced.</p>                                                                <a href=\"{referral_url}\" style=\"background:{secondary-color}; color:{secondary-inverse-color}; text-decoration:none;font-size:16px; font-weight:500;padding:10px 30px;display:inline-block;border-radius:3px;\">Join</a>                                                                \r\n								<p style=\"font-size: 14px;line-height: 20px;color: #676767;\">Or copy &amp; paste this url to your web browser: <a style=\"color:{primary-color};\" href=\"javascript:void(0);\">{referral_url}</a></p>                            </td>                        \r\n						</tr>                    \r\n					</tbody>                \r\n				</table>            </td>        \r\n		</tr>    \r\n	</tbody>\r\n</table>  ', '{user_full_name} Name of the email receiver.<br> \r\n{referral_url} referral link<br> ', 1, 1),
('referral_invitation_mail', 2, 'بريد دعوة الإحالة', 'دعوة للانضمام {website_name}', '\r\n<table width=\"600\" cellspacing=\"0\" cellpadding=\"0\" border=\"0\" align=\"center\">    \r\n	<tbody>        \r\n		<tr>            \r\n			<td style=\"background:#fff;padding:0 40px; text-align:center; color:#999;vertical-align:top; border-bottom:1px solid #eee;\">                \r\n				<table width=\"100%\" cellspacing=\"0\" cellpadding=\"0\" border=\"0\" align=\"center\">                    \r\n					<tbody>                        \r\n						<tr>                            \r\n							<td style=\"padding:20px 0;\">                                \r\n								<h5 style=\"margin: 0;padding: 0; text-transform: uppercase; font-size: 16px;font-weight: 500;color: #333;\"></h5>                                                                \r\n								<h2 style=\"margin:8px 0 0;padding: 0; font-size:30px;font-weight: 700;color: {primary-color};text-align:center;\">دعوة للانضمام!</h2>                            </td>                        \r\n						</tr>                    \r\n					</tbody>                \r\n				</table>            </td>        \r\n		</tr>        \r\n		<tr>            \r\n			<td style=\"background:#fff;padding:0 40px; text-align:left; color:#999;vertical-align:top; border-bottom:1px solid #eee; \">                \r\n				<table width=\"100%\" cellspacing=\"0\" cellpadding=\"0\" border=\"0\" align=\"center\">                    \r\n					<tbody>                        \r\n						<tr>                            \r\n							<td style=\"padding:40px 0 60px;\">                                \r\n								<h3 style=\"margin: 0 0 10px;font-size: 24px; font-weight: 500; padding: 0;color: #333;text-align:center;\">مرحبًا بكم!</h3>                                \r\n								<p style=\"font-size: 14px; line-height: 20px;color: #676767;\">دعاك {user_full_name} للانضمام إلى {website_url}. منصة&nbsp;تعلم إلكتروني بسيطة وآمنة</p>                                                                \r\n								<p style=\"font-size: 14px; line-height: 20px;color: #676767;\">فقط اضغط على الرابط أدناه ل procced.</p>                                                                <a href=\"{referral_url}\" style=\"background:{secondary-color}; color:{secondary-inverse-color}; text-decoration:none;font-size:16px; font-weight:500;padding:10px 30px;display:inline-block;border-radius:3px;\">ينضم</a>                                                                \r\n								<p style=\"font-size: 14px;line-height: 20px;color: #676767;\">أو انسخ عنوان url هذا والصقه في متصفح الويب الخاص بك: <a style=\"color:{primary-color};\" href=\"javascript:void(0);\">{referral_url}</a></p>                            </td>                        \r\n						</tr>                    \r\n					</tbody>                \r\n				</table>            </td>        \r\n		</tr>    \r\n	</tbody>\r\n</table>  ', '', 0, 0);
INSERT INTO `tbl_configurations` (`conf_name`, `conf_val`, `conf_common`) VALUES ('CONF_ENABLE_REFERRAL_REWARDS', '0', '0');

INSERT INTO `tbl_configurations` (`conf_name`, `conf_val`, `conf_common`) VALUES ('CONF_VIDEO_CIPHER_API_KEY', '', '0');
INSERT INTO `tbl_language_labels` (`label_id`, `label_lang_id`, `label_key`, `label_caption`) VALUES (NULL, '1', 'LBL_VIDEO_CIPHER_API_KEY_MESSAGE', 'VdoCipher Api key for uploading videos on third party.');


--
-- task-109911-Video-Cipher 03-07-2023
--

ALTER TABLE `tbl_courses` ADD `course_video_ready` TINYINT NOT NULL AFTER `course_preview_video`; 

ALTER TABLE `tbl_lectures_resources` ADD `lecsrc_link_name` VARCHAR(150) NOT NULL AFTER `lecsrc_link`; 

UPDATE `tbl_language_labels` SET `label_caption` = 'Students who watch a well-made promo video are 5X more likely to enroll in your course. We\'ve seen that statistic go up to 10X for exceptionally awesome videos. Important guidelines: {filesizeVideo}MB size; {extensionsVideo}.' WHERE `tbl_language_labels`.`label_id` = 1129; 
INSERT INTO `tbl_configurations` (`conf_name`, `conf_val`, `conf_common`) VALUES ('CONF_ENABLE_LIVE_VIDEO_CIPHER', '0', '0');