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

