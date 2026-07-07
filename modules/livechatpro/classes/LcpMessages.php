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

class LcpMessages extends Lcp {

	public function __construct()
	{
		parent::__construct();
	}

	public function getMessage($data)
	{
		$result = LcpDb::getInstance()->executeS('
			SELECT *, 
			(
				SELECT `name`
				FROM  `'.$this->lcp_session['db_prefix'].$this->name.'_departments` ld
				WHERE ld.`id_department` = lm.`id_department`
			) `department_name`
			FROM `'.$this->lcp_session['db_prefix'].$this->name.'_messages` lm WHERE lm.`id_message` = "'.(int)$data['id_message'].'"');

		if ($result) 
			return $result[0];
		else
			return false;
	}

	public function replyToMessage($data, $session)
	{
		$employee = $this->getEmployeeById($session['id_employee']);

		//make mark as read message
		$this->updateMessage(array(
			'id_message' => $data['id_message'],
			'status' => 'Read',
		));

		$message = $this->getMessage(array('id_message' => $data['id_message']));

		$params = array(
			'{name}' => $employee['firstname'].' '.$employee['lastname'],
			'{from_email}' => $this->getShopEmail(), // shop email address
			'{to_email}' => $message['email'],
			'{question}' => $message['question'],
			'{message}' => $data['messages_reply'],
		);

		$subject = $this->l('Livechat reply to your message');

		// sending the email
		return $this->sendMail($this->getShopEmail(), $message['email'], $subject, 'lcp_reply.html', $params);
	}

	

	public function addMessage($data)
	{
		$sql = 'INSERT INTO '.$this->lcp_session['db_prefix'].$this->name.'_messages (
														id_visitor,
														id_department,
														date_add,
														status,
														name,
														email,
														phone,
														department,
														question,
														ip
		   											 ) 
													VALUES 
													(
														"'.pSQL($data['id_visitor']).'",
														"'.pSQL(@$data['id_department']).'",
   											 			DATE_FORMAT(NOW(),\'%Y-%m-%d %H:%i:%s\'),
   											 			"Unread",
   											 			"'.pSQL($data['name']).'",
   											 			"'.pSQL($data['email']).'",
   											 			"'.pSQL($data['phone']).'",
   											 			"'.pSQL(@$data['department']).'",
   											 			"'.pSQL($data['question']).'",
   											 			"'.pSQL($this->ip).'"
								   					)';

		LcpDb::getInstance()->execute($sql);

		//sending the email
		$params = array(
			'{name}' => $data['name'],
			'{email}' => $data['email'],
			'{phone}' => $data['phone'],
			'{department}' => $data['department'],
			'{question}' => mb_convert_encoding($data['question'], "auto"),
			'{current_url}' => $data['current_url'],
			'{ip_address}' => pSQL($this->ip),
		);
			
		
		$subject = $this->l('Livechat offline message from:').' '.$data['email'];

		return $this->sendMail($this->getShopEmail(), $this->getWhereEmailsGo(), $subject, 'lcp_offline_message.html', $params);

	}	



	public function updateMessage($data)
	{
		$table_name = $this->lcp_session['db_prefix'].$this->name.'_messages';
		$columns = $this->getTableColumnsNames($table_name);

		$sql = 'UPDATE '.pSQL($table_name).' lm SET ';
		foreach ($data as $key => $value)
		{
			if (in_array($key, $columns))
				$sql .= pSQL($key).' = "'.pSQL($value).'"'.',';
		}
		$sql = LcpTools::substr($sql, 0, -1);
		$sql .= ' WHERE id_message = "'.(int)$data['id_message'].'"';
		LcpDb::getInstance()->Execute($sql);

		return true;
	}


} // end class