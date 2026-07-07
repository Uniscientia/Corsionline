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

class LcpPredefinedmessages extends Lcp {

	public function __construct()
	{
		parent::__construct();
	}

	public function getPredefinedMessages()
	{
		$result = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_predefinedmessages` pm ORDER BY pm.position ASC');
		
		if ($result) 
			return $result;
		else
			return false;
	}

	public function getPredefinedMessage($data)
	{
		$result = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_predefinedmessages` lpm WHERE lpm.`id_predefinedmessage` = "'.(int)$data['id_predefinedmessage'].'"');

		if ($result) 
			return $result[0];
		else
			return false;
	}


} // end class