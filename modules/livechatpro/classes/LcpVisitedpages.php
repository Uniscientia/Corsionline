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

class LcpVisitedpages extends Lcp {

	public function __construct()
	{
		parent::__construct();
	}


	public function addVisitedPage($data)
	{
		$sql = 'INSERT INTO '.$this->lcp_session['db_prefix'].$this->name.'_visitedpages 
		(
			id_visitor,
			date_add,
			duration,
			url,
			referrer
		) 
		VALUES 
		(
			"'.pSQL($data['id_visitor']).'",
			DATE_FORMAT(NOW(),\'%Y-%m-%d %H:%i:%s\'),
			"00:00:10",
			"'.pSQL($data['current_page']).'",
			"'.pSQL($data['referrer']).'"
		)';

		LcpDb::getInstance()->execute($sql);		
	}

	public function getVisitorLastVisitedPageURL($id_visitor)
	{

		$sql = 'SELECT url FROM '.$this->lcp_session['db_prefix'].$this->name.'_visitedpages WHERE id_visitor = "'.pSQL($id_visitor).'" ORDER BY id_visitedpage DESC LIMIT 1';

		$result = LcpDb::getInstance()->executeS($sql);

		if ($result)
			return $result[0]['url'];
		else
			return null;
		
	}

	public function getVisitorVisitedPages($id_visitor)
	{
		return LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_visitedpages` lv WHERE lv.`id_visitor` = "'.pSQL($id_visitor).'"');
	}


	public function countVisitedPages($id_visitor = '')
	{
		$result = LcpDb::getInstance()->executeS('SELECT COUNT(*) AS nr FROM '.$this->lcp_session['db_prefix'].$this->name.'_visitedpages WHERE id_visitor = "'.pSQL($id_visitor).'"');

		$res = $result[0]['nr'];

		if (!empty($res))  
			return $result[0]['nr'];
		else 
			return 0;
	}	




	

} // end class