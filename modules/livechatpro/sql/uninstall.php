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

$sql_array = array();
$sql_array[] = 'DROP TABLE IF EXISTS `'.$this->lcp_session['db_prefix'].$this->name.'_autoreplymessages`;';
$sql_array[] = 'DROP TABLE IF EXISTS `'.$this->lcp_session['db_prefix'].$this->name.'_bannedips`;';
$sql_array[] = 'DROP TABLE IF EXISTS `'.$this->lcp_session['db_prefix'].$this->name.'_departments`;';
$sql_array[] = 'DROP TABLE IF EXISTS `'.$this->lcp_session['db_prefix'].$this->name.'_emoticons`;';
$sql_array[] = 'DROP TABLE IF EXISTS `'.$this->lcp_session['db_prefix'].$this->name.'_integrations_settings`;';
$sql_array[] = 'DROP TABLE IF EXISTS `'.$this->lcp_session['db_prefix'].$this->name.'_logs`;';
$sql_array[] = 'DROP TABLE IF EXISTS `'.$this->lcp_session['db_prefix'].$this->name.'_menuitems`;';
$sql_array[] = 'DROP TABLE IF EXISTS `'.$this->lcp_session['db_prefix'].$this->name.'_messages`;';
$sql_array[] = 'DROP TABLE IF EXISTS `'.$this->lcp_session['db_prefix'].$this->name.'_mousetracking`;';
$sql_array[] = 'DROP TABLE IF EXISTS `'.$this->lcp_session['db_prefix'].$this->name.'_onlineusers`;';
$sql_array[] = 'DROP TABLE IF EXISTS `'.$this->lcp_session['db_prefix'].$this->name.'_onlinevisitors`;';
$sql_array[] = 'DROP TABLE IF EXISTS `'.$this->lcp_session['db_prefix'].$this->name.'_predefinedmessages`;';
$sql_array[] = 'DROP TABLE IF EXISTS `'.$this->lcp_session['db_prefix'].$this->name.'_promptmessages`;';
$sql_array[] = 'DROP TABLE IF EXISTS `'.$this->lcp_session['db_prefix'].$this->name.'_ratings`;';
$sql_array[] = 'DROP TABLE IF EXISTS `'.$this->lcp_session['db_prefix'].$this->name.'_settings`;';
$sql_array[] = 'DROP TABLE IF EXISTS `'.$this->lcp_session['db_prefix'].$this->name.'_staffprofiles`;';
$sql_array[] = 'DROP TABLE IF EXISTS `'.$this->lcp_session['db_prefix'].$this->name.'_threads`;';
$sql_array[] = 'DROP TABLE IF EXISTS `'.$this->lcp_session['db_prefix'].$this->name.'_tickets`;';
$sql_array[] = 'DROP TABLE IF EXISTS `'.$this->lcp_session['db_prefix'].$this->name.'_ticketsreplyes`;';
$sql_array[] = 'DROP TABLE IF EXISTS `'.$this->lcp_session['db_prefix'].$this->name.'_triggeractions`;';
$sql_array[] = 'DROP TABLE IF EXISTS `'.$this->lcp_session['db_prefix'].$this->name.'_triggerconditions`;';
$sql_array[] = 'DROP TABLE IF EXISTS `'.$this->lcp_session['db_prefix'].$this->name.'_triggers`;';
$sql_array[] = 'DROP TABLE IF EXISTS `'.$this->lcp_session['db_prefix'].$this->name.'_visitedpages`;';