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

class LcpSettings extends Lcp {

	public function __construct()
	{
		parent::__construct();
	}


	public function saveSettings($data)
	{	
		if ($this->isDemo() == true)
			return 'ERROR_DEMO_MODE';

		foreach($data as $key => $value)
			LcpDb::getInstance()->Execute('UPDATE '.$this->lcp_session['db_prefix'].$this->name.'_settings SET setting_value = "'.pSQL(str_replace("'", "`", $value)).'" WHERE setting_key = "'.pSQL($key).'"');

		return true;
	}



	public function getSettings($decode_json = true)
	{
		$settings = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_settings`');

		$arr_info = array();
		foreach ($settings as $value)
		{
			if (LcpTools::isJson($value['setting_value']) && $decode_json == true)
				$arr_info[$value['setting_key']] = LcpTools::jsonDecode($value['setting_value']);
			else
				$arr_info[$value['setting_key']] = $value['setting_value'];
		}

		$device_type = $this->getDeviceType();

		$whatsapp_url = (($device_type == 'computer') ? 'web' : 'api').'.whatsapp.com';

		$arr_info['device_type'] = $device_type;
		$arr_info['whatsapp_url'] = $whatsapp_url;

		$arr_info['button_icon_svg_code'] = LcpTools::file_get_contents(dirname(__FILE__).'/../views/img/button_icons/'.$arr_info['button_icon']);

		return $arr_info;
	}

	public function getActiveIntegrations()
	{
		$settings = $this->getSettings();

		$arr_info = array();
		foreach($settings as $key => $value)
		{
			if (strpos($key, 'integration') !== false && $value == 'Y')
			{
				$exp = explode('_', $key);
				$arr_info[] = $exp[1];
			}
		}
		return $arr_info;
	}



} // end class