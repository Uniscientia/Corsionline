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

class LcpIntegrationsSettings extends Lcp {

	public function __construct()
	{
		parent::__construct();
	}


	public function getIntegrationsSettings()
	{
		$result = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_integrations_settings`');

		$arr_info = array();
		foreach ($result as $value)
		{
			if (LcpTools::isJson($value['setting_value']))
				$arr_info[$value['setting_key']] = LcpTools::jsonDecode(str_replace("'", "`", $value['setting_value']));
			else
				$arr_info[$value['setting_key']] = $value['setting_value'];
		}

		$device_type = $this->getDeviceType();

		$whatsapp_url = (($device_type == 'computer') ? 'web' : 'api').'.whatsapp.com';
		
		$arr_info['device_type'] = $device_type;
		$arr_info['whatsapp_url'] = $whatsapp_url;
		return $arr_info;
	}

	public function saveIntegrationsSettings($data)
	{	
		if ($this->isDemo() == true)
			return 'ERROR_DEMO_MODE';

		foreach($data as $key => $value)
			LcpDb::getInstance()->Execute('UPDATE '.$this->lcp_session['db_prefix'].$this->name.'_integrations_settings SET setting_value = "'.pSQL($value, true).'" WHERE setting_key = "'.pSQL($key).'"');

		return true;
	}


} // end class