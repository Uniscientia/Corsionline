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

class LcpAutoreplyMessages extends Lcp {

	public function __construct()
	{
		parent::__construct();
	}

	public function addAutoreplyMessage($id_thread)
	{
		// get the message number
		$result = LcpDb::getInstance()->executeS('SELECT autoreply_message_number FROM '.$this->lcp_session['db_prefix'].$this->name.'_threads WHERE id_thread = "'.pSQL($id_thread).'"');
		$autoreply_message_number = empty($result[0]['autoreply_message_number']) ? 1 : $result[0]['autoreply_message_number'];

		// get the autoreply message
		$result = LcpDb::getInstance()->executeS('SELECT * FROM '.$this->lcp_session['db_prefix'].$this->name.'_autoreplymessages WHERE position > "'.pSQL($autoreply_message_number).'" ORDER BY position ASC LIMIT 1');

		if (!empty($result))
		{
			// fac update in thread
			$sql = 'UPDATE '.$this->lcp_session['db_prefix'].$this->name.'_threads
				SET messages = CONCAT(messages, "'.pSQL($result[0]['message'], true).'"),
					action = "chatMessageFromStaff",
					awaiting_response_from_staff = "N",
					last_message = "'.pSQL($result[0]['message'], true).'",
					message_status_staff = "Sent",
					is_autoreply_message = "Y",
					autoreply_message_number = "'.pSQL($result[0]['position']).'" 
				WHERE id_thread = "'.pSQL($id_thread).'"';
			LcpDb::getInstance()->execute($sql);
		}
		return true;
	}



} // end class