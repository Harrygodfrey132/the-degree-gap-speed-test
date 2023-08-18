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