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

class LcpThreads extends Lcp {

	public function __construct()
	{
		parent::__construct();
	}

	public function getThread($id_thread)
	{
		$result = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_threads` lt 
			LEFT JOIN `'.$this->lcp_session['db_prefix'].$this->name.'_staffprofiles` lsp ON (lt.`id_staffprofile` = lsp.`id_staffprofile`) 
			WHERE lt.id_thread = "'.(int)$id_thread.'" LIMIT 1');

		if ($result)
			return $result[0];

		return false;
	}

	public function isChatInvitation($id_visitor)
	{
		$result = LcpDb::getInstance()->executeS('SELECT COUNT(*) AS nr FROM '.$this->lcp_session['db_prefix'].$this->name.'_threads lt WHERE lt.in_chat = "P" AND lt.chat_request_from = "Staff" AND lt.id_visitor = "'.pSQL($id_visitor).'"');

		$res = $result[0]['nr'];

		if (!empty($res)) 
			return true;
		else 
			return false;
	}
	
	public function getThreads($in_chat = 'Y', $group_by_ip = false, $newly_closed = false)
	{
		$LcpOnlinevisitors = new LcpOnlinevisitors();
		$LcpVisitedpages = new LcpVisitedpages();
		$LcpIntegrationsSettings = new LcpIntegrationsSettings();
		$primary_settings = $LcpIntegrationsSettings->getIntegrationsSettings();
		
		$threads = LcpDb::getInstance()->executeS(
		'SELECT *, 
		(
			SELECT `name` FROM  `'.$this->lcp_session['db_prefix'].$this->name.'_departments` ld WHERE ld.`id_department` = lt.`id_department`
		) `department_name` 
		FROM `'.$this->lcp_session['db_prefix'].$this->name.'_threads` lt 
		WHERE 
		'.(($primary_settings['new_chat_rings_to'] == 'all') ? 
			'(lt.id_staffprofile = "'.(int)$this->id_staffprofile.'" OR lt.id_visitor = "id_staffprofile:'.(int)$this->id_staffprofile.'" OR lt.id_staffprofile = "0")' : 
			'(lt.id_staffprofile = "'.(int)$this->id_staffprofile.'" OR lt.id_visitor = "id_staffprofile:'.(int)$this->id_staffprofile.'")').' 
		'.(!empty($in_chat) ? 'AND (lt.in_chat = "'.pSQL($in_chat).'")' : '').' 
		'.(($newly_closed == true) ? 'AND (UNIX_TIMESTAMP(lt.last_update) > '.pSQL(strtotime('-60 minutes')).' AND lt.action = "chatClosedFromClient")' : '').'
		'.(($group_by_ip == true) ? ' GROUP BY lt.ip ' : '').' 
		');

		$arrInfo = array();
		foreach($threads as $key => $value)
		{
			$value['visitor_details'] = $LcpOnlinevisitors->getVisitor($value['id_visitor']);
			$value['visited_pages_history'] = $LcpVisitedpages->getVisitorVisitedPages($value['id_visitor']);
			$arrInfo[] = $value;
		}
		$threads = $arrInfo;

		return $threads;
	}

	public function chatMessageFromStaff($data = array())
	{
		$sql = 'UPDATE '.$this->lcp_session['db_prefix'].$this->name.'_threads
			SET messages = CONCAT(messages, "'.pSQL($data['messages'], true).'"),
				action = "chatMessageFromStaff",
				awaiting_response_from_staff = "N",
				last_message = "'.pSQL($data['msg'], true).'",
				message_status_staff = "Sent"
			WHERE id_thread = "'.pSQL($data['id_thread']).'"';

		return LcpDb::getInstance()->execute($sql);
	}

	public function chatMessageFromClient($data = array())
	{
		$LcpAutoreplyMessages = new LcpAutoreplyMessages();
		$LcpIntegrationsSettings = new LcpIntegrationsSettings();
		$primary_settings = $LcpIntegrationsSettings->getIntegrationsSettings();

		$sql = 'UPDATE '.$this->lcp_session['db_prefix'].$this->name.'_threads
			SET messages = CONCAT(messages, "'.pSQL($data['messages'], true).'"),
				awaiting_response_from_staff = "Y",
				action = "chatMessageFromClient",
				last_message = "'.pSQL($data['msg'], true).'",
				message_status_customer = "Sent"
			WHERE id_thread = "'.pSQL($data['id_thread']).'"';

		LcpDb::getInstance()->execute($sql);

		// add autoreply message
		if ($primary_settings['autoreply_messages'] == 'Y')
			$LcpAutoreplyMessages->addAutoreplyMessage($data['id_thread']);

		return null;
	}

	public function updateThreadMessageStatus($data)
	{
		if (!empty($data['message_status']['id_thread']))
		{
			if (!empty($data['message_status']['customer']))
				LcpDb::getInstance()->Execute('UPDATE '.$this->lcp_session['db_prefix'].$this->name.'_threads lt SET message_status_customer = "'.pSQL($data['message_status']['customer']).'" WHERE id_thread = "'.(int)$data['message_status']['id_thread'].'"');

			if (!empty($data['message_status']['staff']))
				LcpDb::getInstance()->Execute('UPDATE '.$this->lcp_session['db_prefix'].$this->name.'_threads lt SET message_status_staff = "'.pSQL($data['message_status']['staff']).'" WHERE id_thread = "'.(int)$data['message_status']['id_thread'].'"');
		}
		return true;
	}

	public function addThread($data = array())
	{
		$LcpOnlinevisitors = new LcpOnlinevisitors();
		$LcpStaffprofiles = new LcpStaffprofiles();

		if (empty($data['id_employee']))
			$data['id_employee'] = $LcpStaffprofiles->getEmployeeIdByStaffProfile($data['id_staffprofile']);

		$employee_details = $this->getEmployeeById($data['id_employee']);

		$visitor_details = $LcpOnlinevisitors->getVisitor($data['id_visitor']);

		$data['id_department']                = ifsetor($data['id_department'], 1);
		$data['name']                         = ifsetor($data['name'], '');
		$data['email']                        = ifsetor($data['email'], '');
		$data['phone']                        = ifsetor($data['phone'], '');
		
		$id_chat = $this->getLastThreadId() + 1;

		$sql = 'INSERT INTO '.$this->lcp_session['db_prefix'].$this->name.'_threads
			(
				id_chat,
				id_visitor,
				id_staffprofile,
				id_department,
				action,
				internal,
				date_add,
				in_chat,
				chat_request_from,
				awaiting_response_from_staff,
				name,
				email,
				phone,
				company,
				country,
				city,
				language,
				host,
				ip,
				duration,
				messages,
				last_message,
				log_entries,
				is_archive
			) 
			VALUES 
			(
				"'.(int)$id_chat.'",
				"'.pSQL(@$data['id_visitor']).'",
				"'.(int)@$data['id_staffprofile'].'",
				"'.pSQL(@$data['id_department']).'",
				"'.pSQL(@$data['action']).'",
				"'.pSQL(@$employee_details['firstname'].' '.@$employee_details['lastname']).'",
				DATE_FORMAT(NOW(),\'%Y-%m-%d %H:%i:%s\'),
				"'.pSQL(@$data['in_chat']).'",
				"'.pSQL(@$data['chat_request_from']).'",
				"'.pSQL(@$data['awaiting_response_from_staff']).'",
				"'.pSQL(@$visitor_details['name']).'",
				"'.pSQL(@$visitor_details['email']).'",
				"'.pSQL(@$visitor_details['phone']).'",
				"'.pSQL(@$visitor_details['company']).'",
				"'.pSQL(@$visitor_details['country']).'",
				"'.pSQL(@$visitor_details['city']).'",
				"'.pSQL(@$visitor_details['language']).'",
				"'.pSQL(@$visitor_details['host']).'",
				"'.pSQL(@$visitor_details['ip']).'",
				"0",
				"'.pSQL(@$data['messages'], true).'",
				"'.pSQL(@$data['messages'], true).'",
				"0",
				"'.pSQL(@$data['is_archive']).'"
			)';

		@LcpDb::getInstance()->execute($sql);

		$thread_details = $LcpOnlinevisitors->getVisitorLastThread($data['id_visitor']);

		return $thread_details;
	}


	public function getLastThreadId()
	{
		$sql = 'SELECT id_chat FROM '.$this->lcp_session['db_prefix'].$this->name.'_threads ORDER BY id_thread DESC LIMIT 1';

		$result = LcpDb::getInstance()->executeS($sql);

		if ($result)
			return $result[0]['id_chat'];
		else
			return 0;
	}


	public function countStaffOpenedThreads($id_staffprofile)
	{
		$result = LcpDb::getInstance()->executeS('SELECT COUNT(*) AS nr FROM '.$this->lcp_session['db_prefix'].$this->name.'_threads lt WHERE lt.id_staffprofile = "'.pSQL($id_staffprofile).'" AND lt.is_archive = "N"');

		$res = $result[0]['nr'];

		if (!empty($res)) 
			return $result[0]['nr'];
		else 
			return 0;
	}


	public function countStaffPendingThreads($id_staffprofile)
	{
		$result = LcpDb::getInstance()->executeS('SELECT COUNT(*) AS nr FROM '.$this->lcp_session['db_prefix'].$this->name.'_threads lt WHERE lt.id_staffprofile = "'.pSQL($id_staffprofile).'" AND lt.in_chat = "P"');

		$res = $result[0]['nr'];

		if (!empty($res)) 
			return $result[0]['nr'];
		else 
			return 0;
	}

	public function checkIfVisitorIdInThread($id_visitor)
	{
		$result = LcpDb::getInstance()->executeS('SELECT id_thread FROM '.$this->lcp_session['db_prefix'].$this->name.'_threads lt WHERE id_visitor = "'.pSQL($id_visitor).'" AND is_archive != "Y" LIMIT 1');

		if ($result)
			return $result[0]['id_thread'];
		else
			return false;
	}

	// public function checkIfVisitorIdNotOffline($id_visitor)
	// {
	// 	$result = LcpDb::getInstance()->executeS('SELECT COUNT(*) AS nr FROM '.$this->lcp_session['db_prefix'].$this->name.'_threads lt WHERE id_visitor = "'.pSQL($id_visitor).'" AND is_archive != "Y" AND in_chat != "N"');

	// 	$res = $result[0]['nr'];

	// 	if (empty($res))
	// 		return false;
	// 	else
	// 		return true;
	// }


	public function updateThread($id_thread, $data)
	{
		$table_name = $this->lcp_session['db_prefix'].$this->name.'_threads';
		$columns = $this->getTableColumnsNames($table_name);

		$sql = 'UPDATE '.pSQL($table_name).' lt SET ';
		foreach ($data as $key => $value)
		{
			if (in_array($key, $columns))
				$sql .= pSQL($key).' = "'.pSQL($value).'"'.',';
		}
		$sql = LcpTools::substr($sql, 0, -1);
		$sql .= ' WHERE id_thread = "'.(int)$id_thread.'"';
		LcpDb::getInstance()->Execute($sql);
		$thread_details = $this->getThread($id_thread);

		return $thread_details;
	}






} // end class