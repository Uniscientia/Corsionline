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

class LcpRatings extends Lcp {

	public function __construct()
	{
		parent::__construct();
	}


	public function addRating($data = array())
	{
		if ($this->threadHasRating($data['id_thread']))
			return false;

		$LcpThreads = new LcpThreads();
		$thread_details = $LcpThreads->getThread($data['id_thread']);

		$sql = 'INSERT INTO '.$this->lcp_session['db_prefix'].$this->name.'_ratings 
				(
					id_thread,
					id_staffprofile,
					id_visitor,
					status,
					internal,
					politness,
					qualification,
					date_add,
					name,
					email,
					company,
					comment
				) 
				VALUES 
				(
					"'.pSQL($thread_details['id_thread']).'",
					"'.pSQL($thread_details['id_staffprofile']).'",
					"'.pSQL($thread_details['id_visitor']).'",
					"Unread",
					"'.pSQL($thread_details['internal']).'",
					"'.pSQL($data['stars']).'",
					"'.pSQL($data['stars']).'",
					DATE_FORMAT(NOW(),\'%Y-%m-%d %H:%i:%s\'),
					"'.pSQL($thread_details['name']).'",
					"'.pSQL($thread_details['email']).'",
					"'.pSQL($thread_details['company']).'",
					"'.pSQL($data['comment']).'"
                )';

		@LcpDb::getInstance()->execute($sql);

		return true;
	}

	public function getRating($data)
	{
		$result = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_ratings` lr WHERE lr.`id_rating` = "'.(int)$data['id_rating'].'"');
		
		if ($result) 
			return $result[0];
		else
			return false;
	}


	// public function deleteRating($data)
	// {
	// 	$sql = 'DELETE FROM '.$this->lcp_session['db_prefix'].$this->name.'_ratings WHERE id_rating = "'.(int)$data['id_rating'].'"';
	// 	LcpDb::getInstance()->Execute($sql);

	// 	return true;
	// }

	public function threadHasRating($id_thread)
	{
		$result = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_ratings` lr WHERE lr.`id_thread` = "'.(int)$id_thread.'"');
		if($result)
			return true;
		return false;
	}	

	public function updateRating($data)
	{
		$table_name = $this->lcp_session['db_prefix'].$this->name.'_ratings';
		$columns = $this->getTableColumnsNames($table_name);

		$sql = 'UPDATE '.pSQL($table_name).' lr SET ';
		foreach ($data as $key => $value)
		{
			if (in_array($key, $columns))
				$sql .= pSQL($key).' = "'.pSQL($value).'"'.',';
		}
		$sql = LcpTools::substr($sql, 0, -1);
		$sql .= ' WHERE id_rating = "'.(int)$data['id_rating'].'"';
		LcpDb::getInstance()->Execute($sql);

		return true;

	}









} // end class