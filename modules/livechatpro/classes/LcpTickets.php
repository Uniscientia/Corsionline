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

class LcpTickets extends Lcp {

	public function __construct()
	{
		parent::__construct();
	}


	public function getTicket($data)
	{
		
		$result = LcpDb::getInstance()->executeS('
			SELECT *, 
			(
				SELECT `name`
				FROM  `'.$this->lcp_session['db_prefix'].$this->name.'_departments` ld
				WHERE ld.`id_department` = lt.`id_department` 
				LIMIT 1
			) `department_name`,
			(
				SELECT CONCAT(firstname, " ", lastname)
				FROM  `'.$this->lcp_session['db_prefix'].'employee` e
				WHERE e.`id_employee` = lt.`id_employee` 
				LIMIT 1
			) `staff_name`,
			(
				SELECT `email` 
				FROM  `'.$this->lcp_session['db_prefix'].'employee` e
				WHERE e.`id_employee` = lt.`id_employee` 
				LIMIT 1
			) `staff_email`,
			(
				SELECT CONCAT(firstname, " ", lastname)  
				FROM  `'.$this->lcp_session['db_prefix'].'customer` c
				WHERE c.`id_customer` = lt.`id_customer` 
				LIMIT 1
			) `customer_name`,
			(
				SELECT `email` 
				FROM  `'.$this->lcp_session['db_prefix'].'customer` c
				WHERE c.`id_customer` = lt.`id_customer` 
				LIMIT 1
			) `customer_email` 
			FROM `'.$this->lcp_session['db_prefix'].$this->name.'_tickets` lt 
			WHERE lt.`id_ticket` = "'.(int)$data['id_ticket'].'"');

		if ($result) 
		{
			$result = $result[0];
			$result['replyes'] = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_ticketsreplyes` ltr WHERE ltr.`id_ticket` = "'.(int)$result['id_ticket'].'" ORDER BY id_reply DESC');

			return $result;
		}
		else
			return false;
	}

	public function removeReplyByIdTicket($id_ticket)
	{
		$sql = 'DELETE FROM '.$this->lcp_session['db_prefix'].$this->name.'_ticketsreplyes WHERE id_ticket = "'.pSQL($id_ticket).'"';
		return LcpDb::getInstance()->Execute($sql);
	}

	public function updateTicket($data)
	{
		$table_name = $this->lcp_session['db_prefix'].$this->name.'_tickets';
		$columns = $this->getTableColumnsNames($table_name);

		$sql = 'UPDATE '.pSQL($table_name).' lt SET ';
		foreach ($data as $key => $value)
		{
			if (in_array($key, $columns))
				$sql .= pSQL($key).' = "'.pSQL($value).'"'.',';
		}
		$sql = LcpTools::substr($sql, 0, -1);
		$sql .= ' WHERE id_ticket = "'.(int)$data['id_ticket'].'"';
		LcpDb::getInstance()->Execute($sql);

		return true;
	}	


	public function addTicketReply($data = array())
	{
		$sql = 'INSERT INTO '.$this->lcp_session['db_prefix'].$this->name.'_ticketsreplyes 
				(
					id_ticket,
					id_staffprofile,
					id_customer,
					reply_from,
					message,
					date_add
				) 
				VALUES 
				(
					"'.pSQL($data['id_ticket']).'",
					"'.pSQL($data['id_staffprofile']).'",
					"'.pSQL($data['id_customer']).'",
					"'.pSQL($data['reply_from']).'",
					"'.pSQL($data['message']).'",
					DATE_FORMAT(NOW(),\'%Y-%m-%d %H:%i:%s\')
                )';

		@LcpDb::getInstance()->execute($sql);

		// setam statusl in Answered cand e vorba de client si Customer-Reply cand vine de la client
		if ($data['reply_from'] == 'Staff')
			$this->updateTicket(array('id_ticket' => $data['id_ticket'], 'status' => 'Answered', 'id_staffprofile' => $this->id_staffprofile, 'id_employee' => $this->lcp_session['id_employee']));
		else
			$this->updateTicket(array('id_ticket' => $data['id_ticket'], 'status' => 'Customer-Reply'));

		$ticket_details = $this->getTicket(array('id_ticket' => $data['id_ticket']));

		// FIXME: s-ar putea ca pe ultimul ps sa nu imi arate bine linkul de la my account:
		$ticket_details_link = $this->lcp_session['my_account_link'].'?ticket_details='.$ticket_details['id_ticket'];

		//send email
		$params = array(
			'{staff}' => $ticket_details['staff_name'],
			'{customer}' => $ticket_details['customer_name'],
			'{department}' => $ticket_details['department_name'],
			'{subject}' => $ticket_details['subject'],
			'{priority}' => $ticket_details['priority'],
			'{status}' => $ticket_details['status'],
			'{message}' => $data['message'],
			'{ticket_details_link}' => $ticket_details_link
		);

		if ($data['reply_from'] == 'Staff')
		{
			$from_address = $this->getShopEmail();
			$to_address = $ticket_details['customer_email'];

			$subject = $this->l('Livechat new ticket reply from:').' '.$data['reply_from'];

			return $this->sendMail($from_address, $to_address, $subject, 'lcp_ticket_reply.html', $params);

		}
		else
		{
			$from_address = $this->getShopEmail();
			$to_address = $ticket_details['staff_email'];
		}

		return true;
	}


	public function getLastTicketId()
	{
		$sql = 'SELECT id_ticket FROM '.$this->lcp_session['db_prefix'].$this->name.'_tickets ORDER BY id_ticket DESC LIMIT 1';

		$result = LcpDb::getInstance()->executeS($sql);

		if ($result)
			return $result[0]['id_ticket'];
		else
			return 0;
	}	





} // end class