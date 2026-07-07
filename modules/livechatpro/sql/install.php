<?php
/**
* ProQuality (c) All rights reserved.
*
* DISCLAIMER
*
* Do not edit, modify or copy this file.
* If you wish to customize it, contact us at addons4prestashop@gmail.com.
*
* @author    Andrei Cimpean (ProQuality) <addons4prestashop@gmail.com>
* @copyright 2015-2016 ProQuality
* @license   Do not edit, modify or copy this file
*/

$languages = Language::getLanguages(false);

$sql_array = array();
$sql_array[] = 'CREATE TABLE IF NOT EXISTS `'.$this->lcp_session['db_prefix'].$this->name."_autoreplymessages` (
	`id_autoreplymessage` INT(11) NOT NULL AUTO_INCREMENT,
	`position` INT(11) NULL DEFAULT NULL,
	`title` TEXT NULL COLLATE 'utf8_unicode_ci',
	`message` LONGTEXT NULL COLLATE 'utf8_unicode_ci',
	`last_update` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`id_autoreplymessage`)
)
COLLATE='utf8_unicode_ci'
ENGINE=InnoDB
AUTO_INCREMENT=1;
";


//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


$sql_array[] = 'CREATE TABLE IF NOT EXISTS `'.$this->lcp_session['db_prefix'].$this->name."_bannedips` (
	`id_bannedip` INT(11) NOT NULL AUTO_INCREMENT,
	`ip` TINYTEXT NULL,
	`last_update` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`id_bannedip`)
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB
AUTO_INCREMENT=1;
";


//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


$sql_array[] = 'CREATE TABLE IF NOT EXISTS `'.$this->lcp_session['db_prefix'].$this->name."_departments` (
	`id_department` INT(11) NOT NULL AUTO_INCREMENT,
	`position` INT(11) NULL DEFAULT NULL,
	`status` ENUM('Active','Inactive') NULL DEFAULT NULL,
	`name` TINYTEXT NULL,
	PRIMARY KEY (`id_department`)
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB
AUTO_INCREMENT=1;
";

# inserting departments
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_departments` (`id_department`, `position`, `status`, `name`) VALUES (1, 0, 'Active', '".$this->lcp->l('Support')."');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_departments` (`id_department`, `position`, `status`, `name`) VALUES (2, 1, 'Inactive', '".$this->lcp->l('Sales')."');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_departments` (`id_department`, `position`, `status`, `name`) VALUES (3, 2, 'Active', '".$this->lcp->l('Billing')."');";


//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


$sql_array[] = 'CREATE TABLE IF NOT EXISTS `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (
	`id_emoticon` INT(11) NOT NULL AUTO_INCREMENT,
	`code` TINYTEXT NULL,
	`filename` TINYTEXT NULL,
	`alias` ENUM('Y','N') NULL DEFAULT 'N',
	PRIMARY KEY (`id_emoticon`)
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB
AUTO_INCREMENT=1;
";

# inserting emoticons
$sql_array[]  = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (1, ':)', 'happy.gif', 'N');";
$sql_array[]  = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (2, ':-)', 'happy.gif', 'Y');";
$sql_array[]  = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (3, ':(', 'sad.gif', 'N');";
$sql_array[]  = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (4, ':-(', 'sad.gif', 'Y');";
$sql_array[]  = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (5, ';)', 'winking.gif', 'N');";
$sql_array[]  = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (6, ':d', 'big-grin.gif', 'N');";
$sql_array[]  = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (7, ';;)', 'batting-eyelashes.gif', 'N');";
$sql_array[]  = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (8, '>:d<', 'big-hug.gif', 'N');";
$sql_array[]  = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (9, ':-/', 'confused.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (10, ':x', 'love-struck.gif', 'N');";
#$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (11, ':\">', 'blushing.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (12, ':p', 'tongue.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (13, ':*', 'kiss.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (14, '=((', 'broken-heart.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (15, ':-0', 'surprise.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (16, 'x(', 'angry.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (17, ':>', 'smug.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (18, 'b-)', 'cool.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (19, ':-s', 'worried.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (20, '#:-s', 'whew.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (21, '>:)', 'devil.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (22, ':((', 'crying.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (23, ':))', 'laughing.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (24, ':|', 'straight-face.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (25, '/:)', 'raised-eyebrows.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (26, '=))', 'rolling-on-the-floor.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (27, 'o:-)', 'angel.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (28, ':-b', 'nerd.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (29, '=;', 'talk-to-the-hand.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (30, ':-c', 'call-me.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (31, ':)]', 'on-the-phone.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (32, '~x(', 'at-wits-end.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (33, ':-h', 'wave.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (34, ':-t', 'time-out.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (35, '8->', 'day-dreaming.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (36, 'i-)', 'sleepy.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (37, '8-|', 'rolling-eyes.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (38, 'l-)', 'loser.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (39, ':-&', 'sick.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (40, ':-$', 'dont-tell-anyone.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (41, '[-(', 'no-talking.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (42, ':o)', 'clown.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (43, '8-}', 'silly.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (44, '<:-p', 'party.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (45, '(:|', 'yawn.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (46, '=p~', 'drooling.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (47, ':-?', 'thinking.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (48, '#-o', 'doh.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (49, '=d>', 'applause.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (50, ':-ss', 'nail-biting.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (51, '@-)', 'hypnotized.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (52, ':^o', 'liar.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (53, ':-w', 'waiting.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (54, ':-<', 'sigh.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (55, '>:p', 'phbbbbt.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (56, '<):)', 'cowboy.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (57, 'x_x', 'i-dont-want-to-see.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (58, ':!!', 'hurry-up.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (59, '\\m/', 'rock-on.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (60, ':-q', 'thumbs-down.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (61, ':-bd', 'thumbs-up.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (62, '^#(^', 'it-wasnt-me.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (63, ':ar!', 'pirate.gif', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_emoticons` (`id_emoticon`, `code`, `filename`, `alias`) VALUES (64, ':-*', 'kiss.gif', 'Y');";


//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


$sql_array[] = 'CREATE TABLE IF NOT EXISTS `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (
	`id_integration_setting` INT(11) NOT NULL AUTO_INCREMENT,
	`id_integration` INT(11) NULL DEFAULT NULL,
	`integration_name` TINYTEXT NULL,
	`setting_key` TINYTEXT NULL,
	`setting_value` TEXT NULL,
	PRIMARY KEY (`id_integration_setting`)
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB
AUTO_INCREMENT=1;
";

# inserting integrations settings: (LIVECHATPRO)
## settings
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'host_type', 'LocalViaAjax');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'browser_notifications_on_new_chat', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'browser_notifications_on_new_message', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'send_emails_method', 'phpmail');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'send_email_to_admin_on_first_message', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'show_captcha', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'gogole_maps_api_key', '');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'offline_messages_go_to_shop_email', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'offline_messages_go_to_all_employees', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'offline_messages_go_to_custom_emails', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'offline_messages_go_to', '');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'end_inactive_chat_session_after', '22');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'force_online', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'display_on_dashboard_only', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'sync_chat_interval_backend', '5');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'sync_chat_interval_frontend', '5');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'new_chat_sound', 'new-chat-default.mp3');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'new_message_sound', 'new-message-default.mp3');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'sound_in_frontend', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'sound_in_backend', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'new_chat_rings_to', 'most-available');";
## chatbox design
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'name_field_online', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'name_field_online_mandatory', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'email_field_online', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'email_field_online_mandatory', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'phone_field_online', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'phone_field_online_mandatory', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'department_field_online', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'department_field_online_mandatory', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'question_field_online', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'question_field_online_mandatory', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'name_field_offline', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'name_field_offline_mandatory', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'email_field_offline', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'email_field_offline_mandatory', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'phone_field_offline', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'phone_field_offline_mandatory', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'department_field_offline', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'department_field_offline_mandatory', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'question_field_offline', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'question_field_offline_mandatory', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'chat_type', 'Slide');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'display_shop_info_in_frontend', 'Y');";
$shop_name_lang = array();
foreach ($languages as $value) {
	$shop_name_lang[$value['iso_code']] = '<b>Test shop name</b><br>Test description';
}
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'shop_name', '".LcpTools::jsonEncode($shop_name_lang)."');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'shop_avatar', 'big_avatar_men.png');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'display_avatar_on_top_of_chatbox', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'avatar_image_type_frontend', 'rounded');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'allow_customer_to_update_his_contact', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'allow_customer_to_close_the_chatbox', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'allow_customer_to_minimize_maximize_the_chatbox', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'width', '300');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'height', '350');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'corners_radius', '10');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'chat_box_border', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'chat_box_border_width', '1');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'chat_box_background_image', 'none');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'chat_box_border_color', 'CCCCCC');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'chat_box_background', 'FFFFFF');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'chat_box_foreground', '222222');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'chat_bubble_staff_background', 'CCCBD1');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'chat_bubble_staff_foreground', '222222');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'chat_bubble_client_background', 'E0E3E7');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'chat_bubble_client_foreground', '222222');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'header_offline_background', 'BF3723');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'header_online_background', '3A99D1');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'header_offline_foreground', 'FFFFFF');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'header_online_foreground', 'FFFFFF');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'subheader_background', 'DFE2E6');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'subheader_foreground', '565656');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'textfields_background', 'FFFFFF');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'textfields_foreground', '565656');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'submit_button_background', '3A99D1');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'submit_button_foreground', 'FFFFFF');";

$button_label_when_chatting_lang = $button_label_when_offline_lang = $button_label_when_online_lang = $offline_header_message_lang = $online_header_message_lang = $offline_welcome_message_lang = $online_welcome_message_lang = array();
foreach ($languages as $value) {
	$button_label_when_chatting_lang[$value['iso_code']] = 'Send';
	$button_label_when_offline_lang[$value['iso_code']] = 'Send mail';
	$button_label_when_online_lang[$value['iso_code']] = 'Chat now';
	$offline_header_message_lang[$value['iso_code']] = 'Contact us';
	$online_header_message_lang[$value['iso_code']] = 'Talk to us';
	$offline_welcome_message_lang[$value['iso_code']] = 'We`re not around right now. But you can send us an email and we`ll get back to you, asap.';
	$online_welcome_message_lang[$value['iso_code']] = 'Questions? We`re here. Send us a message!';
}
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'button_label_when_chatting', '".LcpTools::jsonEncode($button_label_when_chatting_lang)."');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'button_label_when_offline', '".LcpTools::jsonEncode($button_label_when_offline_lang)."');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'button_label_when_online', '".LcpTools::jsonEncode($button_label_when_online_lang)."');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'offline_header_message', '".LcpTools::jsonEncode($offline_header_message_lang)."');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'online_header_message', '".LcpTools::jsonEncode($online_header_message_lang)."');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'offline_welcome_message', '".LcpTools::jsonEncode($offline_welcome_message_lang)."');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'online_welcome_message', '".LcpTools::jsonEncode($online_welcome_message_lang)."');";

## IM design
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'display_message_statuses_sent', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'display_message_statuses_delivered', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'display_message_statuses_seen', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'display_message_statuses_writing', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'display_shop_name_instead_of_employee_name', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'display_message_time', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'display_contact_form_link', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'send_message_trough_email', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'display_send_button', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'press_enter_to_send', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'staff_qualification', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'show_emoticons', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'show_names', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'show_avatars', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'visitors_can_upload_files', 'Y');";
## autoreply messages
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'autoreply_messages', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (1, 'Self integration', 'autoreply_only_on_force_online', 'N');";

# inserting integrations settings: (TAWK.TO)
$tawkto_site_id_lang = $tawkto_widget_lang = array();
foreach ($languages as $value) {
	$tawkto_site_id_lang[$value['iso_code']] = '5e26d9c18e78b86ed8aa56ac';
	$tawkto_widget_lang[$value['iso_code']] = 'default';
}
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (2, 'Tawk.to integration', 'tawkto_site_id', '".LcpTools::jsonEncode($tawkto_site_id_lang)."');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (2, 'Tawk.to integration', 'tawkto_widget', '".LcpTools::jsonEncode($tawkto_widget_lang)."');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (2, 'Tawk.to integration', 'send_customer_info_to_tawkto', 'Y');";

# inserting integrations settings: (FACEBOOK MESSENGER)
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (3, 'Facebook messenger integration', 'facebook_page_id', '247409325304786');";
$facebook_language_lang = array();
foreach ($languages as $value) {
	$facebook_language_lang[$value['iso_code']] = $value['iso_code'].'_US';
}
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (3, 'Facebook messenger integration', 'facebook_language', '".LcpTools::jsonEncode($facebook_language_lang)."');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (3, 'Facebook messenger integration', 'facebook_color_scheme', 'FFFFFF');";

# inserting integrations settings: (SMARTSUPP)
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (4, 'SmartSupp integration', 'smartsupp_key', '7f5282d5eff90a0a6053298366f553e1780b6eb8');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (4, 'SmartSupp integration', 'send_customer_info_to_smartsupp', 'Y');";

# inserting integrations settings: (CRISP)
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (5, 'Crisp integration', 'crisp_site_id', 'a9ace73a-cdbb-44fa-84cd-2a39ac90dba1');";

# inserting integrations settings: (VK)
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (6, 'Intercom integration', 'intercom_app_id', 'm76vxz73');";

# inserting integrations settings: (INTERCOM)
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (7, 'VK integration', 'vk_page_id', '');";

# inserting integrations settings: (ZENDESK)
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (8, 'ZenDesk integration', 'zendesk_widget_id', '');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (8, 'ZenDesk integration', 'send_customer_info_to_zendesk', 'Y');";

# inserting integrations settings: (SKYPE)
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (9, 'Skype integration', 'skype_id', 'andreislim');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (9, 'Skype integration', 'skype_message_color', '000000');";

# inserting integrations settings: (ZALO)
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (10, 'Zalo integration', 'zalo_account_id', '');";
$zalo_welcome_message_lang = array();
foreach ($languages as $value) {
	$zalo_welcome_message_lang[$value['iso_code']] = '';
}
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (10, 'Zalo integration', 'zalo_welcome_message', '".LcpTools::jsonEncode($zalo_welcome_message_lang)."');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (10, 'Zalo integration', 'zalo_width', '350');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (10, 'Zalo integration', 'zalo_height', '420');";

# inserting integrations settings: (LIVE HELPER)
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (11, 'LiveHelper integration', 'livehelper_installation_url', '');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (11, 'LiveHelper integration', 'livehelper_width', '300');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (11, 'LiveHelper integration', 'livehelper_height', '190');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (11, 'LiveHelper integration', 'livehelper_popup_width', '500');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (11, 'LiveHelper integration', 'livehelper_popup_height', '500');";

# inserting integrations settings: (LIVE CHAT)
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (12, 'LiveChat integration', 'livechat_license_id', '');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (12, 'LiveChat integration', 'send_customer_info_to_livechat', 'Y');";

# inserting integrations settings: (TIDIO)
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (13, 'Tidio integration', 'tidio_public_key', 'pdixlqwlzv9zslqimx612l7c8cbhotfy');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (13, 'Tidio integration', 'send_customer_info_to_tidio', 'Y');";

# inserting integrations settings: (LIVEZILLA)
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (14, 'LiveZilla integration', 'livezilla_script_url', '');";

# inserting integrations settings: (JIVOSITE)
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (15, 'JivoSite integration', 'jivosite_id', '');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (15, 'JivoSite integration', 'send_customer_info_to_jivosite', 'Y');";

# inserting integrations settings: (ZOHO)
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (16, 'Zoho integration', 'zoho_widget_id', '');";

# inserting integrations settings: (FRESHCHAT)
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (17, 'FreshChat integration', 'freshchat_token', '');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (17, 'FreshChat integration', 'freshchat_host', '');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (17, 'FreshChat integration', 'send_customer_info_to_freshchat', 'Y');";

# inserting integrations settings: (PHPLIVE)
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (18, 'PHPLive integration', 'phplive_widget_url', '');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (18, 'PHPLive integration', 'send_customer_info_to_phplive', 'Y');";

# inserting integrations settings: (PALDESK)
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (19, 'PalDesk integration', 'paldesk_api_key', '');";

# inserting integrations settings: (HUBSPOT)
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (20, 'HubSpot integration', 'hubspot_id', '');";

# inserting integrations settings: (SOCIALINTENTS)
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (21, 'SocialIntents integration', 'socialintents_id', '');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_integrations_settings` (`id_integration`, `integration_name`, `setting_key`, `setting_value`) VALUES (21, 'SocialIntents integration', 'send_customer_info_to_socialintents', 'Y');";

//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


$sql_array[] = 'CREATE TABLE IF NOT EXISTS `'.$this->lcp_session['db_prefix'].$this->name."_logs` (
	`id_log` INT(11) NOT NULL AUTO_INCREMENT,
	`id_staffprofile` INT(11) NOT NULL DEFAULT '0',
	`id_visitor` TINYTEXT NULL,
	`message` TEXT NULL,
	`date_add` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`id_log`)
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB
AUTO_INCREMENT=1;
";


//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


$sql_array[] = 'CREATE TABLE IF NOT EXISTS `'.$this->lcp_session['db_prefix'].$this->name."_menuitems` (
	`id_menuitem` INT(11) NOT NULL AUTO_INCREMENT,
	`position` INT(11) NOT NULL,
	`show_in_product` ENUM('Y','N') NULL DEFAULT NULL,
	`show_in_menu` ENUM('Y','N') NULL DEFAULT NULL,
	`menu_item_button_icon` TINYTEXT NULL,
	`menu_item_icon_color` TINYTEXT NULL,
	`menu_item_title` TEXT NULL,
	`menu_item_subtitle` TEXT NULL,
	`menu_item_show_in_hooks` TEXT NULL,
	`menu_item_hide_on_mobile` ENUM('Y','N') NULL DEFAULT NULL,
	`menu_item_show_in_customer_groups` TEXT NULL,
	`menu_item_action` TINYTEXT NULL,
	`menu_item_link` TEXT NULL,
	`menu_item_target` TINYTEXT NULL,
	`menu_item_integration` TINYTEXT NULL,
	`menu_item_working_hours_enabled` ENUM('Y','N') NULL DEFAULT NULL,
	`menu_item_working_hours` TEXT NULL,
	`menu_item_custom_js` TEXT NULL,
	`date_add` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`id_menuitem`)
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB
AUTO_INCREMENT=1;
";

$title1_lang = array();
$title2_lang = array();
$title3_lang = array();
$title4_lang = array();
$title5_lang = array();
$title6_lang = array();
$title7_lang = array();
$title8_lang = array();
$subtitle_lang = array();

foreach ($languages as $value) 
{
	$title1_lang[$value['iso_code']] = 'Standalone (integration)';
	$title2_lang[$value['iso_code']] = 'Facebook messenger (link)';
	$title3_lang[$value['iso_code']] = 'WhatsApp (link)';
	$title4_lang[$value['iso_code']] = 'Viber (link)';
	$title5_lang[$value['iso_code']] = 'Skype (link)';
	$title6_lang[$value['iso_code']] = 'Send an email (link)';
	$title7_lang[$value['iso_code']] = 'Telegram (link)';
	$title8_lang[$value['iso_code']] = 'Tawk.to (integration)';
	$title9_lang[$value['iso_code']] = 'Facebook messenger (integration)';
	$title10_lang[$value['iso_code']] = 'SmartSupp (integration)';
	$title11_lang[$value['iso_code']] = 'Crisp (integration)';
	$title12_lang[$value['iso_code']] = 'Intercom (integration)';
	$title13_lang[$value['iso_code']] = 'Skype (integration)';
	$title14_lang[$value['iso_code']] = 'Tidio (integration)';
	$subtitle_lang[$value['iso_code']] = 'Contact us';
}

# inserting menuitem
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_menuitems` (`id_menuitem`, `position`, `show_in_product`, `show_in_menu`,  `menu_item_button_icon`, `menu_item_icon_color`, `menu_item_title`, `menu_item_subtitle`, `menu_item_show_in_hooks`, `menu_item_hide_on_mobile`, `menu_item_show_in_customer_groups`, `menu_item_action`, `menu_item_link`, `menu_item_target`, `menu_item_integration`, `menu_item_working_hours_enabled`, `menu_item_working_hours`, `menu_item_custom_js`, `date_add` ) VALUES ( 1, 0, 'Y', 'Y', 'livechatpro.svg', '2DA5E1', '".LcpTools::jsonEncode($title1_lang)."', '".LcpTools::jsonEncode($subtitle_lang)."', '[\"displayFooter\"]', 'N', '[\"all\"]', 'integration', '', '', 'standalone', 'N', '', '', '2019-10-31 14:00:35' );";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_menuitems` (`id_menuitem`, `position`, `show_in_product`, `show_in_menu`,  `menu_item_button_icon`, `menu_item_icon_color`, `menu_item_title`, `menu_item_subtitle`, `menu_item_show_in_hooks`, `menu_item_hide_on_mobile`, `menu_item_show_in_customer_groups`, `menu_item_action`, `menu_item_link`, `menu_item_target`, `menu_item_integration`, `menu_item_working_hours_enabled`, `menu_item_working_hours`, `menu_item_custom_js`, `date_add` ) VALUES ( 2, 1, 'Y', 'Y', 'messenger-1.svg', '0084ff', '".LcpTools::jsonEncode($title2_lang)."', '".LcpTools::jsonEncode($subtitle_lang)."', '[\"displayFooter\"]', 'N', '[\"all\"]', 'link', 'https://m.me/YOURFACEBOOKMESSENGERNAME', 'new_window', '', 'N', '', '', '2019-10-31 14:00:35' );";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_menuitems` (`id_menuitem`, `position`, `show_in_product`, `show_in_menu`,  `menu_item_button_icon`, `menu_item_icon_color`, `menu_item_title`, `menu_item_subtitle`, `menu_item_show_in_hooks`, `menu_item_hide_on_mobile`, `menu_item_show_in_customer_groups`, `menu_item_action`, `menu_item_link`, `menu_item_target`, `menu_item_integration`, `menu_item_working_hours_enabled`, `menu_item_working_hours`, `menu_item_custom_js`, `date_add` ) VALUES ( 3, 2, 'Y', 'Y', 'whatsapp-1.svg', '1ebea5', '".LcpTools::jsonEncode($title3_lang)."', '".LcpTools::jsonEncode($subtitle_lang)."', '[\"displayFooter\"]', 'N', '[\"all\"]', 'link', 'https://web.whatsapp.com/send?l=en&phone=YOURPHONENUMBER', 'new_window', '', 'N', '', '', '2019-10-31 14:00:35' );";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_menuitems` (`id_menuitem`, `position`, `show_in_product`, `show_in_menu`,  `menu_item_button_icon`, `menu_item_icon_color`, `menu_item_title`, `menu_item_subtitle`, `menu_item_show_in_hooks`, `menu_item_hide_on_mobile`, `menu_item_show_in_customer_groups`, `menu_item_action`, `menu_item_link`, `menu_item_target`, `menu_item_integration`, `menu_item_working_hours_enabled`, `menu_item_working_hours`, `menu_item_custom_js`, `date_add` ) VALUES ( 4, 3, 'Y', 'Y', 'viber-1.svg', '7c529d', '".LcpTools::jsonEncode($title4_lang)."', '".LcpTools::jsonEncode($subtitle_lang)."', '[\"displayFooter\"]', 'N', '[\"all\"]', 'link', 'viber://pa?chatURI=YOURVIBERNAME', 'new_window', '', 'N', '', '', '2019-10-31 14:00:35' );";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_menuitems` (`id_menuitem`, `position`, `show_in_product`, `show_in_menu`,  `menu_item_button_icon`, `menu_item_icon_color`, `menu_item_title`, `menu_item_subtitle`, `menu_item_show_in_hooks`, `menu_item_hide_on_mobile`, `menu_item_show_in_customer_groups`, `menu_item_action`, `menu_item_link`, `menu_item_target`, `menu_item_integration`, `menu_item_working_hours_enabled`, `menu_item_working_hours`, `menu_item_custom_js`, `date_add` ) VALUES ( 5, 4, 'Y', 'Y', 'skype-1.svg', '31c4ed', '".LcpTools::jsonEncode($title5_lang)."', '".LcpTools::jsonEncode($subtitle_lang)."', '[\"displayFooter\"]', 'N', '[\"all\"]', 'link', 'https://join.skype.com/YOURSKYPEID', 'new_window', '', 'N', '', '', '2019-10-31 14:00:35' );";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_menuitems` (`id_menuitem`, `position`, `show_in_product`, `show_in_menu`,  `menu_item_button_icon`, `menu_item_icon_color`, `menu_item_title`, `menu_item_subtitle`, `menu_item_show_in_hooks`, `menu_item_hide_on_mobile`, `menu_item_show_in_customer_groups`, `menu_item_action`, `menu_item_link`, `menu_item_target`, `menu_item_integration`, `menu_item_working_hours_enabled`, `menu_item_working_hours`, `menu_item_custom_js`, `date_add` ) VALUES ( 6, 5, 'Y', 'Y', 'email-1.svg', 'ff8400', '".LcpTools::jsonEncode($title6_lang)."', '".LcpTools::jsonEncode($subtitle_lang)."', '[\"displayFooter\"]', 'N', '[\"all\"]', 'link', 'mailto:YOUREMAIL@YOURDOMAIN.EXT', 'new_window', '', 'N', '', '', '2019-10-31 14:00:35' );";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_menuitems` (`id_menuitem`, `position`, `show_in_product`, `show_in_menu`,  `menu_item_button_icon`, `menu_item_icon_color`, `menu_item_title`, `menu_item_subtitle`, `menu_item_show_in_hooks`, `menu_item_hide_on_mobile`, `menu_item_show_in_customer_groups`, `menu_item_action`, `menu_item_link`, `menu_item_target`, `menu_item_integration`, `menu_item_working_hours_enabled`, `menu_item_working_hours`, `menu_item_custom_js`, `date_add` ) VALUES ( 7, 6, 'Y', 'Y', 'telegram-1.svg', '2ca5e0', '".LcpTools::jsonEncode($title7_lang)."', '".LcpTools::jsonEncode($subtitle_lang)."', '[\"displayFooter\"]', 'N', '[\"all\"]', 'link', 'https://t.me/YOURTELEGRAMNAME', 'new_window', '', 'N', '', '', '2019-10-31 14:00:35' );";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_menuitems` (`id_menuitem`, `position`, `show_in_product`, `show_in_menu`,  `menu_item_button_icon`, `menu_item_icon_color`, `menu_item_title`, `menu_item_subtitle`, `menu_item_show_in_hooks`, `menu_item_hide_on_mobile`, `menu_item_show_in_customer_groups`, `menu_item_action`, `menu_item_link`, `menu_item_target`, `menu_item_integration`, `menu_item_working_hours_enabled`, `menu_item_working_hours`, `menu_item_custom_js`, `date_add` ) VALUES ( 8, 7, 'Y', 'Y', 'tawkto-1.svg', '', '".LcpTools::jsonEncode($title8_lang)."', '".LcpTools::jsonEncode($subtitle_lang)."', '[\"displayFooter\"]', 'N', '[\"all\"]', 'integration', '', '', 'tawkto', 'N', '', '', '2019-10-31 14:00:35' );";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_menuitems` (`id_menuitem`, `position`, `show_in_product`, `show_in_menu`,  `menu_item_button_icon`, `menu_item_icon_color`, `menu_item_title`, `menu_item_subtitle`, `menu_item_show_in_hooks`, `menu_item_hide_on_mobile`, `menu_item_show_in_customer_groups`, `menu_item_action`, `menu_item_link`, `menu_item_target`, `menu_item_integration`, `menu_item_working_hours_enabled`, `menu_item_working_hours`, `menu_item_custom_js`, `date_add` ) VALUES ( 9, 8, 'Y', 'Y', 'messenger-4.svg', '0084ff', '".LcpTools::jsonEncode($title9_lang)."', '".LcpTools::jsonEncode($subtitle_lang)."', '[\"displayFooter\"]', 'N', '[\"all\"]', 'integration', '', '', 'facebookmessenger', 'N', '', '', '2019-10-31 14:00:35' );";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_menuitems` (`id_menuitem`, `position`, `show_in_product`, `show_in_menu`,  `menu_item_button_icon`, `menu_item_icon_color`, `menu_item_title`, `menu_item_subtitle`, `menu_item_show_in_hooks`, `menu_item_hide_on_mobile`, `menu_item_show_in_customer_groups`, `menu_item_action`, `menu_item_link`, `menu_item_target`, `menu_item_integration`, `menu_item_working_hours_enabled`, `menu_item_working_hours`, `menu_item_custom_js`, `date_add` ) VALUES ( 10, 9, 'Y', 'Y', 'smartsupp-1.svg', '', '".LcpTools::jsonEncode($title10_lang)."', '".LcpTools::jsonEncode($subtitle_lang)."', '[\"displayFooter\"]', 'N', '[\"all\"]', 'integration', '', '', 'smartsupp', 'N', '', '', '2019-10-31 14:00:35' );";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_menuitems` (`id_menuitem`, `position`, `show_in_product`, `show_in_menu`,  `menu_item_button_icon`, `menu_item_icon_color`, `menu_item_title`, `menu_item_subtitle`, `menu_item_show_in_hooks`, `menu_item_hide_on_mobile`, `menu_item_show_in_customer_groups`, `menu_item_action`, `menu_item_link`, `menu_item_target`, `menu_item_integration`, `menu_item_working_hours_enabled`, `menu_item_working_hours`, `menu_item_custom_js`, `date_add` ) VALUES ( 11, 10, 'Y', 'Y', 'crisp-1.svg', '', '".LcpTools::jsonEncode($title11_lang)."', '".LcpTools::jsonEncode($subtitle_lang)."', '[\"displayFooter\"]', 'N', '[\"all\"]', 'integration', '', '', 'crisp', 'N', '', '', '2019-10-31 14:00:35' );";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_menuitems` (`id_menuitem`, `position`, `show_in_product`, `show_in_menu`,  `menu_item_button_icon`, `menu_item_icon_color`, `menu_item_title`, `menu_item_subtitle`, `menu_item_show_in_hooks`, `menu_item_hide_on_mobile`, `menu_item_show_in_customer_groups`, `menu_item_action`, `menu_item_link`, `menu_item_target`, `menu_item_integration`, `menu_item_working_hours_enabled`, `menu_item_working_hours`, `menu_item_custom_js`, `date_add` ) VALUES ( 12, 11, 'N', 'N', 'intercom.svg', '1f8ded', '".LcpTools::jsonEncode($title12_lang)."', '".LcpTools::jsonEncode($subtitle_lang)."', '[\"displayFooter\"]', 'N', '[\"all\"]', 'integration', '', '', 'intercom', 'N', '', '', '2019-10-31 14:00:35' );";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_menuitems` (`id_menuitem`, `position`, `show_in_product`, `show_in_menu`,  `menu_item_button_icon`, `menu_item_icon_color`, `menu_item_title`, `menu_item_subtitle`, `menu_item_show_in_hooks`, `menu_item_hide_on_mobile`, `menu_item_show_in_customer_groups`, `menu_item_action`, `menu_item_link`, `menu_item_target`, `menu_item_integration`, `menu_item_working_hours_enabled`, `menu_item_working_hours`, `menu_item_custom_js`, `date_add` ) VALUES ( 13, 12, 'Y', 'Y', 'skype-4.svg', '31c4ed', '".LcpTools::jsonEncode($title13_lang)."', '".LcpTools::jsonEncode($subtitle_lang)."', '[\"displayFooter\"]', 'N', '[\"all\"]', 'integration', '', '', 'skype', 'N', '', '', '2019-10-31 14:00:35' );";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_menuitems` (`id_menuitem`, `position`, `show_in_product`, `show_in_menu`,  `menu_item_button_icon`, `menu_item_icon_color`, `menu_item_title`, `menu_item_subtitle`, `menu_item_show_in_hooks`, `menu_item_hide_on_mobile`, `menu_item_show_in_customer_groups`, `menu_item_action`, `menu_item_link`, `menu_item_target`, `menu_item_integration`, `menu_item_working_hours_enabled`, `menu_item_working_hours`, `menu_item_custom_js`, `date_add` ) VALUES ( 14, 13, 'Y', 'Y', 'tidio-1.svg', '', '".LcpTools::jsonEncode($title14_lang)."', '".LcpTools::jsonEncode($subtitle_lang)."', '[\"displayFooter\"]', 'N', '[\"all\"]', 'integration', '', '', 'tidio', 'N', '', '', '2019-10-31 14:00:35' );";
 
//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


$sql_array[] = 'CREATE TABLE IF NOT EXISTS `'.$this->lcp_session['db_prefix'].$this->name."_messages` (
	`id_message` INT(11) NOT NULL AUTO_INCREMENT,
	`id_visitor` TINYTEXT NOT NULL,
	`id_department` INT(11) NULL DEFAULT NULL,
	`date_add` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	`status` ENUM('Read','Unread') NULL DEFAULT NULL,
	`name` TINYTEXT NULL,
	`email` TINYTEXT NULL,
	`phone` TINYTEXT NULL,
	`department` TINYTEXT NULL,
	`question` MEDIUMTEXT NULL,
	`ip` TINYTEXT NULL,
	PRIMARY KEY (`id_message`)
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB
AUTO_INCREMENT=1;
";


//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


$sql_array[] = 'CREATE TABLE IF NOT EXISTS `'.$this->lcp_session['db_prefix'].$this->name."_mousetracking` (
	`id_mousetracking` INT(11) NOT NULL AUTO_INCREMENT,
	`id_visitor` TINYTEXT NULL,
	`tracking_data` LONGTEXT NOT NULL,
	`last_update` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`id_mousetracking`)
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB
AUTO_INCREMENT=1;
";


//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


$sql_array[] = 'CREATE TABLE IF NOT EXISTS `'.$this->lcp_session['db_prefix'].$this->name."_onlineusers` (
	`id_user` INT(11) NOT NULL AUTO_INCREMENT,
	`id_staffprofile` INT(11) NOT NULL,
	`id_visitor` TINYTEXT NULL,
	`type` ENUM('Internal','External') NULL DEFAULT NULL,
	`last_update` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`id_user`)
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB
AUTO_INCREMENT=1;
";



//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


$sql_array[] = 'CREATE TABLE IF NOT EXISTS `'.$this->lcp_session['db_prefix'].$this->name."_onlinevisitors` (
	`id_visitor` INT(11) NOT NULL AUTO_INCREMENT,
	`id_customer` TINYTEXT NULL,
	`id_session` TINYTEXT NULL,
	`type` ENUM('Staff','Visitor') NULL DEFAULT NULL,
	`name` TINYTEXT NULL,
	`email` TINYTEXT NULL,
	`phone` TINYTEXT NULL,
	`country` TINYTEXT NULL,
	`city` TINYTEXT NULL,
	`language` TINYTEXT NULL,
	`visits` TINYTEXT NULL,
	`current_page` TINYTEXT NULL,
	`host` TINYTEXT NULL,
	`ip` TINYTEXT NULL,
	`browser` TINYTEXT NULL,
	`timezone` TINYTEXT NULL,
	`resolution` TINYTEXT NULL,
	`online_time` TINYTEXT NULL,
	`referrer` TINYTEXT NULL,
	`page_count` TINYTEXT NULL,
	`os` TINYTEXT NULL,
	`session` LONGTEXT NULL,
	`last_visit` DATETIME NULL DEFAULT NULL,
	`last_update` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`id_visitor`)
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB
AUTO_INCREMENT=1;
";


//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


$sql_array[] = 'CREATE TABLE IF NOT EXISTS `'.$this->lcp_session['db_prefix'].$this->name."_predefinedmessages` (
	`id_predefinedmessage` INT(11) NOT NULL AUTO_INCREMENT,
	`position` INT(11) NULL DEFAULT NULL,
	`title` TEXT NULL COLLATE 'utf8_unicode_ci',
	`message` LONGTEXT NULL COLLATE 'utf8_unicode_ci',
	`last_update` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`id_predefinedmessage`)
)
COLLATE='utf8_unicode_ci'
ENGINE=InnoDB
AUTO_INCREMENT=1;
";


//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


$sql_array[] = 'CREATE TABLE IF NOT EXISTS `'.$this->lcp_session['db_prefix'].$this->name."_promptmessages` (
	`id_promptmessage` INT(11) NOT NULL AUTO_INCREMENT,
	`position` INT(11) NULL DEFAULT NULL,
	`message` TEXT NULL,
	`enabled` ENUM('Y','N') NULL DEFAULT NULL,
	PRIMARY KEY (`id_promptmessage`)
)
COLLATE='utf8_unicode_ci'
ENGINE=InnoDB;
";

$predefinedmessage1_lang = $predefinedmessage2_lang = $predefinedmessage3_lang = array();
foreach ($languages as $value) {
	$predefinedmessage1_lang[$value['iso_code']] = 'Hello!';
	$predefinedmessage2_lang[$value['iso_code']] = 'How can I help you?';
	$predefinedmessage3_lang[$value['iso_code']] = 'Please use this button to contact us!';
}

$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_promptmessages` (`id_promptmessage`, `position`, `message`, `enabled`) VALUES ( 1, 0, '".LcpTools::jsonEncode($predefinedmessage1_lang)."', 'Y' );";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_promptmessages` (`id_promptmessage`, `position`, `message`, `enabled`) VALUES ( 2, 1, '".LcpTools::jsonEncode($predefinedmessage2_lang)."', 'Y' );";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_promptmessages` (`id_promptmessage`, `position`, `message`, `enabled`) VALUES ( 3, 2, '".LcpTools::jsonEncode($predefinedmessage3_lang)."', 'Y' );";

//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


$sql_array[] = 'CREATE TABLE IF NOT EXISTS `'.$this->lcp_session['db_prefix'].$this->name."_ratings` (
	`id_rating` INT(11) NOT NULL AUTO_INCREMENT,
	`id_thread` INT(11) NULL DEFAULT NULL,
	`id_staffprofile` INT(11) NULL DEFAULT NULL,
	`id_visitor` TINYTEXT NULL,
	`status` ENUM('Read','Unread') NULL DEFAULT NULL,
	`internal` TINYTEXT NULL,
	`politness` DECIMAL(10,1) NULL DEFAULT NULL,
	`qualification` DECIMAL(10,1) NULL DEFAULT NULL,
	`date_add` DATETIME NULL DEFAULT NULL,
	`name` TINYTEXT NULL,
	`email` TINYTEXT NULL,
	`company` TINYTEXT NULL,
	`comment` MEDIUMTEXT NULL,
	PRIMARY KEY (`id_rating`)
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB
AUTO_INCREMENT=1;
";


//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


$sql_array[] = 'CREATE TABLE IF NOT EXISTS `'.$this->lcp_session['db_prefix'].$this->name."_settings` (
	`id_setting` INT(11) NOT NULL AUTO_INCREMENT,
	`setting_key` TINYTEXT NULL,
	`setting_value` TEXT NULL,
	PRIMARY KEY (`id_setting`)
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB
AUTO_INCREMENT=1;
";

# inserting settings
## general settings
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('whatsapp_button_in_customers_list', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('browser_notifications_on_new_visitors', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('enable_standalone_integration', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('enable_tawkto_integration', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('enable_facebookmessenger_integration', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('enable_smartsupp_integration', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('enable_crisp_integration', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('enable_intercom_integration', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('enable_vk_integration', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('enable_zendesk_integration', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('enable_skype_integration', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('enable_zalo_integration', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('enable_livehelper_integration', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('enable_livechat_integration', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('enable_tidio_integration', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('enable_livezilla_integration', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('enable_jivosite_integration', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('enable_zoho_integration', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('enable_freshchat_integration', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('enable_phplive_integration', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('enable_paldesk_integration', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('enable_hubspot_integration', 'N');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('enable_socialintents_integration', 'N');";


## button settings
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('button_icon', 'livechatpro.svg');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('button_color', '00ADF1');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('button_size', 'large');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('button_orientation', 'right');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('button_offset_x', '50');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('button_offset_y', '50');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('button_pulsate_speed', '2');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('button_icon_slide_speed', '0.8');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('button_enable_drag', 'Y');";
## menu settings
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('menu_size', 'large');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('menu_width', '300');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('menu_item_style', 'icon_with_circle');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('menu_item_border', 'solid');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('menu_item_border_color', 'dddddd');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('menu_show_header', 'Y');";
$menu_header_text_lang = array();
foreach ($languages as $value) {
	$menu_header_text_lang[$value['iso_code']] = 'Contact us';
}
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('menu_header_text', '".LcpTools::jsonEncode($menu_header_text_lang)."');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('menu_show_close_button_in_header', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('menu_close_button_background_color', '9d3f59');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('menu_close_button_foreground_color', 'ffffff');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('menu_background_color', 'FFFFFF');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('menu_item_title_color', '3b3b3b');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('menu_item_subtitle_color', '787878');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('menu_hovered_item_background_color', 'f0f0f0');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('menu_hovered_item_title_color', '3b3b3b');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('menu_hovered_item_subtitle_color', '787878');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('menu_shadow_size', '30');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('menu_shadow_opacity', '0.2');";
## prompt messages settings
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('prompt_messages_enabled', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('prompt_delay_first_message', '2');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('prompt_loop_messages', 'Y');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('prompt_typing_animation_time', '1');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('prompt_message_show_time', '4');";
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_settings` (`setting_key`, `setting_value`) VALUES ('prompt_show_on_page_refresh_after_closed', 'Y');";

//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


$sql_array[] = 'CREATE TABLE IF NOT EXISTS `'.$this->lcp_session['db_prefix'].$this->name."_staffprofiles` (
	`id_staffprofile` INT(11) NOT NULL AUTO_INCREMENT,
	`id_employee` INT(11) NOT NULL,
	`avatar` TINYTEXT NOT NULL,
	`departments` TINYTEXT NOT NULL,
	`welcome_message` TEXT NULL,
	`signature` TEXT NULL,
	`is_active` ENUM('Y','N') NULL DEFAULT NULL,
	PRIMARY KEY (`id_staffprofile`)
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB
AUTO_INCREMENT=1;
";

# inserting staffprofile
$sql_array[] = 'INSERT INTO `'.$this->lcp_session['db_prefix'].$this->name."_staffprofiles` (`id_staffprofile`, `id_employee`, `avatar`, `departments`, `welcome_message`, `signature`, `is_active`) VALUES (1, 1, 'male9-40x40.png', '1,2', '".$this->lcp->l('Hello!')."', '".$this->lcp->l('Good Bye!')."', 'Y');";


//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


$sql_array[] = 'CREATE TABLE IF NOT EXISTS `'.$this->lcp_session['db_prefix'].$this->name."_threads` (
	`id_thread` INT(11) NOT NULL AUTO_INCREMENT,
	`id_chat` INT(11) NULL DEFAULT NULL,
	`id_visitor` TINYTEXT NULL,
	`id_staffprofile` INT(11) NULL DEFAULT NULL,
	`id_department` INT(11) NULL DEFAULT NULL,
	`action` TINYTEXT NULL,
	`internal` TINYTEXT NULL,
	`date_add` DATETIME NULL DEFAULT NULL,
	`in_chat` ENUM('Y','N','P') NULL DEFAULT NULL,
	`chat_request_from` ENUM('Staff','Client') NULL DEFAULT NULL,
	`awaiting_response_from_staff` ENUM('Y','N') NULL DEFAULT NULL,
	`name` TINYTEXT NULL,
	`email` TINYTEXT NULL,
	`phone` TINYTEXT NULL,
	`company` TINYTEXT NULL,
	`country` TINYTEXT NULL,
	`city` TINYTEXT NULL,
	`language` TINYTEXT NULL,
	`host` TINYTEXT NULL,
	`ip` TINYTEXT NULL,
	`duration` TIME NULL DEFAULT NULL,
	`messages` LONGTEXT NULL,
	`last_message` LONGTEXT NULL,
	`is_autoreply_message` ENUM('Y','N') NULL DEFAULT NULL,
	`autoreply_message_number` INT(11) NULL DEFAULT NULL,
	`message_status_customer` ENUM('Sent','Delivered','Seen','Writing') NULL DEFAULT NULL,
	`message_status_staff` ENUM('Sent','Delivered','Seen','Writing') NULL DEFAULT NULL,
	`log_entries` INT(11) NULL DEFAULT NULL,
	`is_archive` ENUM('Y','N') NULL DEFAULT NULL,
	`last_update` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`id_thread`)
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB
AUTO_INCREMENT=1;
";


//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


$sql_array[] = 'CREATE TABLE IF NOT EXISTS `'.$this->lcp_session['db_prefix'].$this->name."_tickets` (
	`id_ticket` INT(11) NOT NULL AUTO_INCREMENT,
	`id_employee` INT(11) NOT NULL DEFAULT '0',
	`id_staffprofile` INT(11) NULL DEFAULT NULL,
	`id_customer` TINYTEXT NULL,
	`id_department` INT(11) NULL DEFAULT NULL,
	`subject` TEXT NULL,
	`priority` ENUM('Low','Medium','High') NULL DEFAULT NULL,
	`status` ENUM('Open','Answered','Customer-Reply','In-Progress','Closed') NULL DEFAULT NULL,
	`date_add` DATETIME NULL DEFAULT NULL,
	`last_update` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`id_ticket`)
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB
AUTO_INCREMENT=1;
";

//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


$sql_array[] = 'CREATE TABLE IF NOT EXISTS `'.$this->lcp_session['db_prefix'].$this->name."_ticketsreplyes` (
	`id_reply` INT(11) NOT NULL AUTO_INCREMENT,
	`id_ticket` INT(11) NULL DEFAULT NULL,
	`id_staffprofile` INT(11) NULL DEFAULT NULL,
	`id_customer` TINYTEXT NULL,
	`reply_from` ENUM('Customer','Staff') NULL DEFAULT NULL,
	`message` LONGTEXT NULL,
	`date_add` DATETIME NULL DEFAULT NULL,
	PRIMARY KEY (`id_reply`)
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB
AUTO_INCREMENT=1;
";


//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


$sql_array[] = 'CREATE TABLE IF NOT EXISTS `'.$this->lcp_session['db_prefix'].$this->name."_triggeractions` (
	`id_triggeraction` INT(11) NOT NULL AUTO_INCREMENT,
	`id_trigger` INT(11) NOT NULL DEFAULT '0',
	`name` TINYTEXT NULL,
	`field1` TEXT NULL,
	`field2` TEXT NULL,
	PRIMARY KEY (`id_triggeraction`)
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB
AUTO_INCREMENT=1;
";


//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


$sql_array[] = 'CREATE TABLE IF NOT EXISTS `'.$this->lcp_session['db_prefix'].$this->name."_triggerconditions` (
	`id_triggercondition` INT(11) NOT NULL AUTO_INCREMENT,
	`id_trigger` INT(11) NOT NULL,
	`field1` TINYTEXT NOT NULL,
	`field2` ENUM('Equals','Not equal','Less than','Greater than','Less than or Equals to','Greater than or Equals to','Contains','Does not contain','Is True','Is False') NOT NULL,
	`field3` TINYTEXT NOT NULL,
	PRIMARY KEY (`id_triggercondition`)
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB
AUTO_INCREMENT=1;
";


//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


$sql_array[] = 'CREATE TABLE IF NOT EXISTS `'.$this->lcp_session['db_prefix'].$this->name."_triggers` (
	`id_trigger` INT(11) NOT NULL AUTO_INCREMENT,
	`name` TINYTEXT NULL,
	`type` ENUM('A','BPN','BCI') NULL DEFAULT NULL,
	`status` ENUM('Enabled','Disabled') NULL DEFAULT NULL,
	`delay` TINYTEXT NULL,
	`visitor_page_url_contains` TEXT NULL,
	`staff_name` TINYTEXT NULL,
	`trigger_message` LONGTEXT NULL,
	`only_once_for_each_visitor` ENUM('Y','N') NULL DEFAULT NULL,
	`run_when` ENUM('0','1','2','3') NULL DEFAULT NULL,
	`check_conditions` ENUM('ALL','ANY') NULL DEFAULT NULL,
	PRIMARY KEY (`id_trigger`)
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB
AUTO_INCREMENT=1;
";


//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


$sql_array[] = 'CREATE TABLE IF NOT EXISTS `'.$this->lcp_session['db_prefix'].$this->name."_visitedpages` (
	`id_visitedpage` INT(11) NOT NULL AUTO_INCREMENT,
	`id_visitor` TINYTEXT NULL,
	`date_add` DATETIME NOT NULL,
	`duration` TINYTEXT NOT NULL,
	`url` TEXT NOT NULL,
	`referrer` TEXT NOT NULL,
	`last_update` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (`id_visitedpage`)
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB
AUTO_INCREMENT=1;
";


//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


