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

class LcpBannedIps extends Lcp {

	public function __construct()
	{
		parent::__construct();
	}

	public function banBlacklistedIps()
	{
		$ips = LcpDb::getInstance()->executeS('SELECT ip FROM '.$this->lcp_session['db_prefix'].$this->name.'_bannedips');	

		foreach($ips as $value)
		{
			if(@strpos($this->ip, $value['ip']) === 0)
			    die();
		}
		return true;
	}

	public function getBlacklistedIps()
	{
		$result = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_bannedips`');

		$list = '';
		foreach($result as $value)
			$list .= $value['ip']."\n";

		#d($list);
		return $list;
	}

	
	public function saveIpsBlacklist($data)
	{
		//delete old list 
		LcpDb::getInstance()->Execute('DELETE FROM `'.$this->lcp_session['db_prefix'].$this->name.'_bannedips`');	

		$ips_array = explode("\n", $data['list_of_ips']);
		#d($ips_array);
		foreach($ips_array as $value)
			LcpDb::getInstance()->execute('INSERT INTO '.$this->lcp_session['db_prefix'].$this->name.'_bannedips (ip) VALUES ("'.pSQL($value).'")');

		return true;
	}




} // end class