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

class LcpOnlineusers extends Lcp {

	public $timeout;

	public function __construct()
	{
		parent::__construct();
		$this->timeout = $this->setTimeout('offline');
	}

	public function getStaffChatStatus($id_staffprofile = '')
	{
		$id_staffprofile = empty($id_staffprofile) ? $this->id_staffprofile : $id_staffprofile;

		$internal_users = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_onlineusers` lou WHERE lou.type = "Internal" AND lou.id_staffprofile = "'.pSQL($id_staffprofile).'"');
		
		if (empty($internal_users))
			$status = 'offline';
		else
			$status = 'online';
		
		return $status;
	}

	public function showOnlineInternalUsers()
	{	
		$online_internal_users = $this->getOnlineUsers('Internal');
		$count_online_internal_users = $this->countOnlineUsers('Internal');

		$this->smarty->assign(array(
			'online_internal_users' => $online_internal_users,
			'count_online_internal_users' => $count_online_internal_users,
			'id_staffprofile' => $this->id_staffprofile,
		));

		return $this->smarty->display(dirname(__FILE__).'/../views/templates/admin/ajax.online_internal_users.tpl');
	}

	public function addOnlineUser($data = array())
	{
		$sql = 'INSERT INTO '.$this->lcp_session['db_prefix'].$this->name.'_onlineusers
			(
				id_staffprofile,
				id_visitor,
				type
			) 
			VALUES 
			(
				"'.pSQL($data['id_staffprofile']).'", 
				"'.pSQL($data['id_visitor']).'", 
				"'.pSQL($data['type']).'"
			)';

		@LcpDb::getInstance()->execute($sql);
	}

	public function getChatStatus()
	{
		$LcpIntegrationsSettings = new LcpIntegrationsSettings();
		$primary_settings = $LcpIntegrationsSettings->getIntegrationsSettings();

		if ($primary_settings['force_online'] == 'Y')
			return 'online';
		else
		{
			$internal_users = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_onlineusers` lou WHERE lou.type = "Internal"');
			
			if (empty($internal_users))
				return 'offline';
			else
				return 'online';
		}
	}

	public function changeStaffStatus($data = array())
	{
		$LcpStaffprofiles = new LcpStaffprofiles();
		
		if ($LcpStaffprofiles->checkIfStaffProfileIsActive($this->id_staffprofile) == false)
			return false;

		if ($data['status'] == 'Offline')
			LcpDb::getInstance()->Execute('DELETE FROM '.$this->lcp_session['db_prefix'].$this->name.'_onlineusers WHERE id_staffprofile = "'.(int)$this->id_staffprofile.'"');
		else
		{
			if ($this->checkIfStaffProfileIdInOnlineUsers($this->id_staffprofile) == false)
			{
				$LcpOnlinevisitors = new LcpOnlinevisitors();
				$data['id_staffprofile'] = $this->id_staffprofile;
				$data['id_visitor'] = $LcpOnlinevisitors->getVisitorIdByIp($this->ip);
				$data['type'] = 'Internal';
				$this->addOnlineUser($data);
			}
		}

		$data['online_external_users']         = $this->getOnlineUsers('External');
		$data['online_internal_users']         = $this->getOnlineUsers('Internal');
		$data['count_online_external_users']   = $this->countOnlineUsers('External');
		$data['count_online_internal_users']   = $this->countOnlineUsers('Internal');
		$data['count_total_online_users']      = $this->countOnlineUsers('Internal') + $this->countOnlineUsers('External');

		return $data;
	}

	public function removeExternalByIdVisitor($id_visitor)
	{
		return LcpDb::getInstance()->Execute('DELETE FROM '.$this->lcp_session['db_prefix'].$this->name.'_onlineusers WHERE id_visitor = "'.pSQL($id_visitor).'" AND type = "External"');
	}


	public function checkIfStaffProfileIdInOnlineUsers($id_staffprofile)
	{
		$result = LcpDb::getInstance()->executeS('SELECT COUNT(*) AS nr FROM '.$this->lcp_session['db_prefix'].$this->name.'_onlineusers lou WHERE id_staffprofile = "'.(int)$id_staffprofile.'"');

		$res = $result[0]['nr'];

		if (empty($res))
			return false;
		else
			return true;
	}

	public function setTimeout($for_users = 'offline')
	{
		/*$user_agents = array(
			'android'    => 'Mozilla/5.0 (Linux; Android 4.2; Nexus 7 Build/JOP40C) AppleWebKit/535.19 (KHTML, like Gecko) Chrome/18.0.1025.166 Safari/535.19',
			'iphone6'    => 'Mozilla/5.0 (iPhone; CPU iPhone OS 6_0_1 like Mac OS X) AppleWebKit/536.26 (KHTML, like Gecko) Version/6.0 Mobile/10A523 Safari/8536.25',
			'blackberry' => 'Mozilla/5.0 (BB10; Touch) AppleWebKit/537.10+ (KHTML, like Gecko) Version/10.0.9.2372 Mobile Safari/537.10+',
			'pc'         => 'Mozilla/5.0 (Windows NT 6.3; WOW64; Trident/7.0; Touch; rv:11.0) like Gecko',
		);*/

		$device_type = $this->getDeviceType();
		
		if ($for_users == 'offline')
		{
			if ($device_type == 'computer') $timeout = 60;
			else $timeout = 86400;
		}
		else
		{
			if ($device_type == 'computer') $timeout = 120;
			else $timeout = 86400;
		}
		return $timeout;
	}


	public function getOnlineUsers($type = 'External')
	{
		if ($type == 'External')
		{
			return LcpDb::getInstance()->executeS('SELECT *
				FROM `'.$this->lcp_session['db_prefix'].$this->name.'_onlineusers` lou
				LEFT JOIN `'.$this->lcp_session['db_prefix'].$this->name.'_onlinevisitors` lov ON (lou.`id_visitor` = lov.`id_visitor`)
				LEFT JOIN `'.$this->lcp_session['db_prefix'].$this->name.'_threads` lt ON (lou.`id_visitor` = lt.`id_visitor`)
				WHERE lou.type = "'.pSQL(LcpTools::ucfirst($type)).'" AND lt.is_archive != "Y"');
		}
		else
		{
			$online_internal_users = LcpDb::getInstance()->executeS('SELECT *
				FROM `'.$this->lcp_session['db_prefix'].$this->name.'_onlineusers` lou
				LEFT JOIN `'.$this->lcp_session['db_prefix'].$this->name.'_staffprofiles` lsp ON (lou.`id_staffprofile` = lsp.`id_staffprofile`)
				LEFT JOIN `'.$this->lcp_session['db_prefix'].'employee` e ON (lsp.`id_employee` = e.`id_employee`)
				WHERE lou.type = "'.pSQL(LcpTools::ucfirst($type)).'"');

			$arr_info = array();

			if ($online_internal_users)
			{
				$LcpThreads = new LcpThreads();
				foreach ($online_internal_users as $value)
				{
					$value['count_staff_chats'] = $LcpThreads->countStaffOpenedThreads($value['id_staffprofile']);
					$value['count_staff_new_chats'] = $LcpThreads->countStaffPendingThreads($value['id_staffprofile']);

					$arr_info[] = $value;
				}
			}

			return $arr_info;
		}
	}


	public function countOnlineUsers($type = 'External')
	{
		$result = LcpDb::getInstance()->executeS('SELECT COUNT(*) AS nr FROM '.$this->lcp_session['db_prefix'].$this->name.'_onlineusers lou WHERE lou.type = "'.pSQL(LcpTools::ucfirst($type)).'"');

		$res = $result[0]['nr'];

		if (!empty($res)) 
			return $result[0]['nr'];
		else 
			return 0;
	}


	public function syncOnlineUsers($data = array())
	{
		$LcpOnlinevisitors = new LcpOnlinevisitors();
		$LcpIntegrationsSettings = new LcpIntegrationsSettings();
		$primary_settings = $LcpIntegrationsSettings->getIntegrationsSettings();
		
		// FAC UPDATE LA VIZITATOR CU INFORMATIILE DE PE PAGINA CURENTA
		if ($data['init'] == 'front')
		{
			$data['timezone']    = 'GMT '.@$data['timezone'].':00';
			$data['last_visit']  = date('Y-m-d H:i:s', time());

			$id_visitor = $LcpOnlinevisitors->checkIfIpInOnlineVisitors($this->ip);

			if ($id_visitor == false)
			{
				$id_visitor = $LcpOnlinevisitors->addVisitor($data);
			}
			else
			{
				$LcpVisitedpages = new LcpVisitedpages();
				//$data['online_time'] = gmdate('H:i:s', time() - strtotime($visitor[0]['last_update']));
				$data['page_count'] = $LcpVisitedpages->countVisitedPages($id_visitor) + 1;

				$LcpOnlinevisitors->updateVisitor($id_visitor, $data);

				// daca ultima pagina din baza de date a vizitatorului nu este egala cu data['current_page'] atunci inseram in baza de date
				if (!empty($data['current_page']))
				{
					if ($LcpVisitedpages->getVisitorLastVisitedPageURL($id_visitor) != $data['current_page'])
					{
						$data['id_visitor'] = $id_visitor;
						$LcpVisitedpages->addVisitedPage($data);
					}
				}
			}
		}
		///////////////////////////////////////////////////////////////////////////////////////////////////////////////


		// 1. UPDATING TIMESTAMP FOR TABLE "PS_LIVECHATPRO_ONLINEVISITORS" AND PS_LIVECHATPRO_ONLINEUSERS
		LcpDb::getInstance()->Execute('UPDATE '.$this->lcp_session['db_prefix'].$this->name.'_onlinevisitors SET last_update = DATE_FORMAT(NOW(),\'%Y-%m-%d %H:%i:%s\') WHERE ip = "'.pSQL($this->ip).'"');
		LcpDb::getInstance()->Execute('UPDATE '.$this->lcp_session['db_prefix'].$this->name.'_onlineusers SET last_update = DATE_FORMAT(NOW(),\'%Y-%m-%d %H:%i:%s\') WHERE id_staffprofile = "'.(int)$this->id_staffprofile.'"');

		// 2. GETTING THE INTERNAL USERS THAT PASSED THE $this->TIMEOUT VARIABLE OF 30 SECONDS BY DEFAULT
		$onlineusers_to_delete = LcpDb::getInstance()->executeS('SELECT id_staffprofile, id_user FROM `'.$this->lcp_session['db_prefix'].$this->name.'_onlineusers` WHERE UNIX_TIMESTAMP(last_update) < '.pSQL(time() - $this->timeout));

		// 2.1 GETTING THE INTERNAL USERS THAT ARE INACTIVE FOR THE INACTIVE TIME SET IN THE DEFAULT SETTINGS (DEFAULT 20 MINUTES)
		/*$onlineusers_to_delete2 = LcpDb::getInstance()->executeS('SELECT id_staffprofile, id_user FROM `'.$this->lcp_session['db_prefix'].$this->name.'_threads` lt
			LEFT JOIN `'.$this->lcp_session['db_prefix'].$this->name.'_onlineusers` lou ON (lou.`id_staffprofile` = lt.`id_staffprofile`) WHERE (lt.in_chat = "Y" OR lt.in_chat = "P") AND (UNIX_TIMESTAMP(lt.last_update) < '. pSQL( strtotime('-'.(int)$primary_settings['end_inactive_chat_session_after'].' minutes') ) .')');

		$onlineusers_to_delete = array_merge($onlineusers_to_delete1, $onlineusers_to_delete2);*/

		foreach ($onlineusers_to_delete as $value)
		{
			LcpDb::getInstance()->Execute('UPDATE '.$this->lcp_session['db_prefix'].$this->name.'_threads SET in_chat = "N", awaiting_response_from_staff = "N", is_archive = "Y" WHERE id_staffprofile = "'.(int)$value['id_staffprofile'].'"');
			LcpDb::getInstance()->Execute('DELETE FROM '.$this->lcp_session['db_prefix'].$this->name.'_onlineusers WHERE id_user = "'.(int)$value['id_user'].'"');
		}

		// 3. GETTING THE EXTERNAL USERS THAT PASSED THE $this->TIMEOUT VARIABLE OF 30 SECONDS BY DEFAULT
		$onlinevisitors_to_delete1 = LcpDb::getInstance()->executeS('SELECT id_visitor FROM `'.$this->lcp_session['db_prefix'].$this->name.'_onlinevisitors` WHERE UNIX_TIMESTAMP(last_update) < '.pSQL(time() - $this->timeout));

		// 3.1 GETTING THE VISITORS THAT ARE INACTIVE FOR THE INACTIVE TIME SET IN THE DEFAULT SETTINGS (DEFAULT 20 MINUTES)
		$onlinevisitors_to_delete2 = LcpDb::getInstance()->executeS('SELECT id_visitor FROM `'.$this->lcp_session['db_prefix'].$this->name.'_threads` lt
			WHERE (in_chat = "Y" OR in_chat = "P") AND (UNIX_TIMESTAMP(last_update) < '. pSQL( strtotime('-'.(int)$primary_settings['end_inactive_chat_session_after'].' minutes') ) .')');

		$onlinevisitors_to_delete = array_merge($onlinevisitors_to_delete1, $onlinevisitors_to_delete2);

		foreach ($onlinevisitors_to_delete as $value)
		{
			LcpDb::getInstance()->Execute('UPDATE '.$this->lcp_session['db_prefix'].$this->name.'_threads SET in_chat = "N", awaiting_response_from_staff = "N", is_archive = "Y" WHERE id_visitor = "'.pSQL($value['id_visitor']).'"');
			LcpDb::getInstance()->Execute('DELETE FROM '.$this->lcp_session['db_prefix'].$this->name.'_onlineusers WHERE id_visitor = "'.pSQL($value['id_visitor']).'"');
			LcpDb::getInstance()->Execute('DELETE FROM '.$this->lcp_session['db_prefix'].$this->name.'_onlinevisitors WHERE id_visitor = "'.pSQL($value['id_visitor']).'"');
			LcpDb::getInstance()->Execute('DELETE FROM '.$this->lcp_session['db_prefix'].$this->name.'_visitedpages WHERE id_visitor = "'.pSQL($value['id_visitor']).'"');
		}

		if ($data['init'] == 'front') 
		{
			$data['chat_status'] = $this->getChatStatus();
			$data['thread_details'] = $LcpOnlinevisitors->getVisitorLastThread($id_visitor);
			$data['id_visitor'] = $id_visitor;
			$data['iso_code'] = $this->lcp_session['iso_code'];
		}

		return $data;
	}


	public function getMostAvailableStaffMemberId($id_department = '')
	{
		$LcpIntegrationsSettings = new LcpIntegrationsSettings();
		$primary_settings = $LcpIntegrationsSettings->getIntegrationsSettings();

		if ($primary_settings['new_chat_rings_to'] == 'all')
			return '0';

		$online_staff_members = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_onlineusers` lou
			LEFT JOIN `'.$this->lcp_session['db_prefix'].$this->name.'_staffprofiles` lsp ON (lou.`id_staffprofile` = lsp.`id_staffprofile`)
			WHERE lou.type = "Internal" AND lsp.is_active = "Y" AND FIND_IN_SET("'.(int)$id_department.'", lsp.departments)');
		#d($online_staff_members);
		if (empty($online_staff_members))
		{
			// cautam la alt departament
			$online_staff_members = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_onlineusers` lou
			LEFT JOIN `'.$this->lcp_session['db_prefix'].$this->name.'_staffprofiles` lsp ON (lou.`id_staffprofile` = lsp.`id_staffprofile`)
			WHERE lou.type = "Internal" AND lsp.is_active = "Y"');
		}
		//d($online_staff_members.':2');
		$arr_info = array();
		foreach ($online_staff_members as $value)
		{
			$result = LcpDb::getInstance()->executeS('SELECT COUNT(*) AS nr FROM '.$this->lcp_session['db_prefix'].$this->name.'_threads lt WHERE lt.in_chat = "Y" AND lt.id_visitor REGEXP("(^[0-9]+$)") AND lt.id_staffprofile = "'.(int)$value['id_staffprofile'].'"');
			$arr_info[$value['id_staffprofile']] = $result[0]['nr'];
		}

		$min = @min($arr_info);

		$id_staffprofile = array_search($min, $arr_info);

		return $id_staffprofile;
	}



} // end class