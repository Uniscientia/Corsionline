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

class LcpLogs extends Lcp {

	public function __construct()
	{
		parent::__construct();
	}

	public function addLog($data)
	{
		$sql = 'INSERT INTO '.$this->lcp_session['db_prefix'].$this->name.'_logs 
		(
			id_staffprofile,
			id_visitor,
			message
		) 
		VALUES 
		(
			"'.pSQL($data['id_staffprofile']).'",
			"'.pSQL($data['id_visitor']).'",
			"'.pSQL($data['log_message']).'"
		)';
		
		@LcpDb::getInstance()->execute($sql);
		return true;
	}




} // end class