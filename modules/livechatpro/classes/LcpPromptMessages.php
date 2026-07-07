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

class LcpPromptMessages extends Lcp {

	public function __construct()
	{
		parent::__construct();
	}

	public function getPromptMessages($decode_json = false)
	{
		$promptmessages = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_promptmessages` ORDER BY position ASC');

		if ($decode_json === true)
		{
			$arr_info = array();
			foreach($promptmessages as $value)
			{
				$value['message'] = (LcpTools::isJson($value['message']) ? LcpTools::jsonDecode(str_replace("'", "`", $value['message'])) : $value['message']);
				$arr_info[] = $value;
			}
			$promptmessages = $arr_info;
		}

		#d($promptmessages);
		return $promptmessages;
	}

	public function getPromptMessage($id)
	{
		$promptmessage = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_promptmessages` WHERE id_promptmessage = "'.pSQL($id).'"');
		$promptmessage = $promptmessage[0];
		$promptmessage['message'] = LcpTools::jsonDecode(str_replace("'", "`", $promptmessage['message']));
		return $promptmessage;
	}

	public function deletePromptMessage($id)
	{
		LcpDb::getInstance()->Execute('DELETE FROM `'.$this->lcp_session['db_prefix'].$this->name.'_promptmessages` WHERE id_promptmessage = "'.pSQL($id).'"');

		$this->updatePromptMessagesPositions();

		return true;
	}


	public function updatePromptMessagesPositions()
	{
		$prompt_messages = $this->getPromptMessages();
		foreach($prompt_messages as $key => $value)
			LcpDb::getInstance()->Execute('UPDATE `'.$this->lcp_session['db_prefix'].$this->name.'_promptmessages` SET position = "'.pSQL($key).'" WHERE id_promptmessage = "'.pSQL($value['id_promptmessage']).'"');
		return true;
	}

	public function changePromptMessageStatus($id, $enabled)
	{
		LcpDb::getInstance()->Execute('UPDATE `'.$this->lcp_session['db_prefix'].$this->name.'_promptmessages` SET enabled = "'.pSQL($enabled).'" WHERE id_promptmessage = "'.pSQL($id).'"');
		return true;
	}

	public function changePromptMessagesPositions($data)
	{
		$prompt_message_replaced = LcpDb::getInstance()->executeS('SELECT * FROM '.$this->lcp_session['db_prefix'].$this->name.'_promptmessages WHERE position = "'.pSQL($data['moved_element_new_position']).'"');

		# pozitia element vechi
		LcpDb::getInstance()->Execute('UPDATE `'.$this->lcp_session['db_prefix'].$this->name.'_promptmessages` SET position = "'.pSQL($data['moved_element_old_position']).'" WHERE id_promptmessage = "'.pSQL($prompt_message_replaced[0]['id_promptmessage']).'"');
		
		# pozitia element nou
		LcpDb::getInstance()->Execute('UPDATE `'.$this->lcp_session['db_prefix'].$this->name.'_promptmessages` SET position = "'.pSQL($data['moved_element_new_position']).'" WHERE id_promptmessage = "'.pSQL($data['moved_element_id']).'"');

		return true;
	}

	public function updatePromptMessage($data)
	{
		LcpDb::getInstance()->Execute('UPDATE `'.$this->lcp_session['db_prefix'].$this->name.'_promptmessages` SET message = "'.pSQL($data['prompt_message']).'" WHERE id_promptmessage = "'.pSQL($data['id']).'"');
		return true;
	}



	public function addPromptMessage($data)
	{	
		if ($this->isDemo() == true)
			return 'ERROR_DEMO_MODE';

		$count_rows = LcpDb::getInstance()->executeS('SELECT COUNT(*) FROM '.$this->lcp_session['db_prefix'].$this->name.'_promptmessages;');
		$count_rows = $count_rows[0]['COUNT(*)'];
		LcpDb::getInstance()->Execute('INSERT INTO '.$this->lcp_session['db_prefix'].$this->name.'_promptmessages (position, message, enabled) VALUES ("'.pSQL($count_rows).'", "'.pSQL($data['prompt_message']).'", "Y")');

		return true;
	}




} // end class