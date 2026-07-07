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

class LcpStaffprofiles extends Lcp {

	public function __construct($id_employee = null)
	{
		parent::__construct();
	}

	public function getAvatar($data = array())
	{
		if (empty($data['id_employee']))
			return false;
		else
		{
			$result = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_staffprofiles` lsp WHERE lsp.`id_employee` = "'.(int)$data['id_employee'].'"');
			
			if ($result) 
				return $result[0]['avatar'];
			else 
				return false;
		}
	}

	public function getEmployeeIdByStaffProfile($id_staffprofile = '')
	{
		$result = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_staffprofiles` lsp WHERE lsp.id_staffprofile = "'.(int)$id_staffprofile.'"');
		
		if ($result) 
			return $result[0]['id_employee'];
		else
			return false;
	}

	public function checkIfEmployeeIsSuperAdmin($id_staffprofile)
	{
		$result = LcpDb::getInstance()->executeS(
			'SELECT COUNT(*) AS nr FROM '.$this->lcp_session['db_prefix'].$this->name.'_staffprofiles lsp 
			LEFT JOIN `'.$this->lcp_session['db_prefix'].'employee` e ON (lsp.`id_employee` = e.`id_employee`)
			WHERE lsp.id_staffprofile = "'.(int)$id_staffprofile.'" AND e.id_profile = "1"'
			);

		$res = $result[0]['nr'];

		if (empty($res))
			return false;
		else
			return true;
	}

	public function checkIfStaffProfileIsActive($id_staffprofile)
	{
		#d('SELECT COUNT(*) AS nr FROM '.$this->lcp_session['db_prefix'].$this->name.'_staffprofiles lsp WHERE id_staffprofile = "'.(int)$id_staffprofile.'" AND is_active = "Y"');
		$result = LcpDb::getInstance()->executeS('SELECT COUNT(*) AS nr FROM '.$this->lcp_session['db_prefix'].$this->name.'_staffprofiles lsp WHERE id_staffprofile = "'.(int)$id_staffprofile.'" AND is_active = "Y"');

		$res = $result[0]['nr'];

		if (empty($res))
			return false;
		else
			return true;
	}

	public function syncStaffProfiles()
	{
		$employees = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].'employee`');
		$employees_ids = array();

		$employees_ids_list = '';
		foreach ($employees as $value)
		{
			if ($this->checkIfEmployeeInStaffProfile($value['id_employee']) == false)
			{
				//adaugam staffprofile-ul
				$this->addStaffProfile(array(
					'id_employee' => $value['id_employee'],
					'avatar' => 'sample-40x40.png',
					'departments' => '1',
					'welcome_message' => 'Hello!',
					'signature' => '',
					'is_active' => 'Y',
				));

			}	
			$employees_ids_list .= $value['id_employee'].',';
		}

		$employees_ids_list = LcpTools::substr($employees_ids_list, 0, -1);
		$staffprofiles_ids_to_delete = LcpDb::getInstance()->executeS('SELECT * FROM '.$this->lcp_session['db_prefix'].$this->name.'_staffprofiles lsp WHERE id_employee NOT IN ('.pSQL($employees_ids_list).')');
		
		if (!empty($staffprofiles_ids_to_delete))
		{
			foreach ($staffprofiles_ids_to_delete as $value)
				$this->deleteStaffProfileById($value);
		}

		return true;
	}

	public function getStaffProfileByIdEmployee($id_employee)
	{
		$result = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].'employee` e
			LEFT JOIN `'.$this->lcp_session['db_prefix'].$this->name.'_staffprofiles` lsp ON (e.`id_employee` = lsp.`id_employee`)
			WHERE e.id_employee = "'.(int)$id_employee.'"');
		return $result[0];
	}


	public function getStaffProfileByIdStaffProfile($id_staffprofile)
	{
		$result = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].'employee` e
			LEFT JOIN `'.$this->lcp_session['db_prefix'].$this->name.'_staffprofiles` lsp ON (e.`id_employee` = lsp.`id_employee`)
			WHERE lsp.id_staffprofile = "'.(int)$id_staffprofile.'"');
		return $result[0];
	}

	public function getActiveStaffProfiles()
	{
		$LcpOnlineusers = new LcpOnlineusers();
		$result = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_staffprofiles` lsp
			LEFT JOIN `'.$this->lcp_session['db_prefix'].'employee` e ON (lsp.`id_employee` = e.`id_employee`)
			WHERE lsp.is_active = "Y"');

		$arr_info = array();
		foreach($result as $value)
		{
			$value['status'] = ($LcpOnlineusers->checkIfStaffProfileIdInOnlineUsers($value['id_staffprofile']) == true) ? 'online' : 'offline';
			$arr_info[] = $value;
		}

		return $arr_info;
	}

	public function getCurrentStaffProfileId($id_employee)
	{
		$result = LcpDb::getInstance()->executeS('SELECT id_staffprofile FROM `'.$this->lcp_session['db_prefix'].$this->name.'_staffprofiles` lsp WHERE lsp.id_employee = "'.(int)$id_employee.'"');

		if ($result) 
			return $result[0]['id_staffprofile'];
		else
			return false;
	}

	public function deleteStaffProfileById($id_staffprofile)
	{
		$sql = 'DELETE FROM '.$this->lcp_session['db_prefix'].$this->name.'_staffprofiles WHERE id_staffprofile = "'.(int)$id_staffprofile.'"';
		LcpDb::getInstance()->Execute($sql);

		return true;
	}

	public function addStaffProfile($data)
	{
		$sql = 'INSERT INTO '.$this->lcp_session['db_prefix'].$this->name.'_staffprofiles 
				(
					id_employee,
					avatar,
					departments,
					welcome_message,
					signature,
					is_active
				) 
				VALUES 
				(
					"'.(int)$data['id_employee'].'",
					"'.pSQL($data['avatar']).'",
					"'.pSQL($data['departments']).'",
					"'.pSQL($data['welcome_message'], true).'",
					"'.pSQL($data['signature'], true).'",
					"'.pSQL($data['is_active']).'"
                )';

		@LcpDb::getInstance()->execute($sql);

		return true;
	}

	public function checkIfEmployeeInStaffProfile($id_employee)
	{
		$result = LcpDb::getInstance()->executeS('SELECT COUNT(*) AS nr FROM '.$this->lcp_session['db_prefix'].$this->name.'_staffprofiles lsp WHERE id_employee = "'.(int)$id_employee.'"');

		$res = $result[0]['nr'];

		if (empty($res))
			return false;
		else
			return true;
	}



} // end class