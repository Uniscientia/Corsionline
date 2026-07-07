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

class LcpEmoticons extends Lcp {

	public function __construct()
	{
		parent::__construct();
	}

	public function getEmoticons($with_aliases = false)
	{
		if ($with_aliases == false)
			$emoticons = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_emoticons` le WHERE le.alias = "N"');
		else
			$emoticons = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_emoticons`');

		return $emoticons;
	}



} // end class