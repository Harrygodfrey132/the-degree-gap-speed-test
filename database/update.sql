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

DELETE FROM `tbl_meeting_tools` WHERE `metool_code` = 'ZoomMeeting';
INSERT INTO `tbl_meeting_tools` (`metool_id`, `metool_code`, `metool_status`, `metool_iframe`, `metool_settings`, `metool_info`) VALUES
(NULL, 'ZoomMeeting', 1, 1, '[{\"oauth_account_id\":{\"type\":\"text\",\"label\":\"LBL_oauth_account_id\",\"value\":\"Oauth Account Id\",\"options\":[],\"helptext\":\"account id\",\"placeholder\":\"account id\"}},{\"oauth_client_id\":{\"type\":\"text\",\"label\":\"LBL_oauth_client_id\",\"value\":\"Oauth Client Id\",\"options\":[],\"helptext\":\"client id\",\"placeholder\":\"client id\"}},{\"oauth_client_secret\":{\"type\":\"text\",\"label\":\"LBL_oauth_client_secret\",\"value\":\"Oauth Client Secret\",\"options\":[],\"helptext\":\"client secret\",\"placeholder\":\"client secret\"}},{\"sdk_client_id\":{\"type\":\"text\",\"label\":\"LBL_sdk_client_id\",\"value\":\"Sdk Client Id\",\"options\":[],\"helptext\":\"Meeting SDK client id\",\"placeholder\":\"Meeting SDK client id\"}},{\"sdk_client_secret\":{\"type\":\"text\",\"label\":\"LBL_sdk_client_secret\",\"value\":\"Sdk Client Secret\",\"options\":[],\"helptext\":\"Meeting SDK client secret\",\"placeholder\":\"Meeting SDK client secret\"}},{\"license_count\":{\"type\":\"text\",\"label\":\"LBL_LICENSE_COUNT\",\"value\":\"10\",\"options\":[],\"helptext\":\"License Count\",\"placeholder\":\"License Count\"}},{\"free_meeting_duration\":{\"type\":\"hidden\",\"label\":\"\",\"value\":\"45\",\"options\":[],\"helptext\":\"Free Meeting Duration\",\"placeholder\":\"Free Meeting Duration\"}},{\"join_from_app\":{\"type\":\"hidden\",\"label\":\"\",\"value\":\"1\",\"options\":[],\"helptext\":\"Join From App\",\"placeholder\":\"Join From App\"}},{\"version\":{\"type\":\"text\",\"label\":\"LBL_ZOOM_VERSION\",\"value\":\"2.13.0\",\"options\":[],\"helptext\":\"Zoom Version\",\"placeholder\":\"Zoom Version\"}}]', 'The Zoom Developer Platform is an open platform that allows third-party developers to build applications and integrations upon Zoom’s video-first unified communications platform. Leverage APIs, Webhooks and SDKs to build custom applications and super-power your business with a powerful collaboration suite.');

UPDATE `tbl_configurations` SET `conf_val` = 'TV-4.5.0.20230818' WHERE `tbl_configurations`.`conf_name` = 'CONF_YOCOACH_VERSION';
