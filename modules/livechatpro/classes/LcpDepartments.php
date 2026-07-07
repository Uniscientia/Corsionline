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

class LcpDepartments extends Lcp {

	public function __construct()
	{
		parent::__construct();
	}

	public function getDepartments($status = 'Active', $type = 'all')
	{
		$arr_info = array();

		if (empty($status))
			$status = 'all';

		if ($status == 'all')
			$status_condition = '';
		else
			$status_condition = 'WHERE ld.status = "'.$status.'"';

		$departments = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_departments` ld '.$status_condition.' ORDER BY ld.position ASC');

		if ($type == 'all')
			return $departments;

		elseif ($type == 'for_datatables')
		{
			foreach ($departments as $value)
				$arr_info[$value['name']] = $value['name'];

			return $arr_info;
		}
	}

} // end class