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

class LcpTriggers extends Lcp {

	public function __construct()
	{
		parent::__construct();
	}

	public function getTriggers($status = 'Enabled')
	{
		return LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_triggers` t WHERE t.status = "'.$status.'"');
	}	


	public function addTrigger($data)
	{
		$sql = 'INSERT INTO '.$this->lcp_session['db_prefix'].$this->name.'_triggers (
														name,
														type,
														status,
														delay,
														visitor_page_url_contains,
														staff_name,
														trigger_message,
														only_once_for_each_visitor,
														run_when,
														check_conditions
		   											 ) 
													VALUES 
													(
														"'.pSQL($data['name']).'",
														"'.pSQL($data['type']).'",
														"'.pSQL($data['status']).'",
														"'.pSQL($data['delay']).'",
														"'.pSQL($data['visitor_page_url_contains']).'",
														"'.pSQL($data['staff_name']).'",
														"'.pSQL($data['trigger_message']).'",
														"N",
														"0",
														"ANY"
								   					)';

		@LcpDb::getInstance()->execute($sql);
/*
		$result = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_triggers` ORDER BY id_trigger DESC LIMIT 1');
		$last_id_trigger = $result[0]['id_trigger'];

		$sql = 'INSERT INTO '.$this->lcp_session['db_prefix'].$this->name.'_triggerconditions (
														id_trigger,
														field1,
														field2,
														field3
		   											 ) 
													VALUES 
													(
														"'.pSQL($last_id_trigger).'",
														"Still on site",
														"Equals",
														"'.pSQL($data['delay']).'"
								   					)';

		LcpDb::getInstance()->execute($sql);

		$sql = 'INSERT INTO '.$this->lcp_session['db_prefix'].$this->name.'_triggeractions (
														id_trigger,
														name,
														field1,
														field2
		   											 ) 
													VALUES 
													(
														"'.pSQL($last_id_trigger).'",
														"'.pSQL($data['name']).'",
														"'.pSQL($data['staff_name']).'",
														"'.pSQL($data['trigger_message']).'"
								   					)';

		LcpDb::getInstance()->execute($sql);
*/
		return true;

	}



} // end class