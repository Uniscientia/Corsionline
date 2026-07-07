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

class LcpOnlinevisitors extends Lcp {

	public function __construct()
	{
		parent::__construct();
	}


	public function checkIfIpInOnlineVisitors($ip='')
	{
		$result = LcpDb::getInstance()->executeS('SELECT id_visitor FROM '.$this->lcp_session['db_prefix'].$this->name.'_onlinevisitors lov WHERE ip = "'.pSQL($ip).'"');

		if ($result)
			return $result[0]['id_visitor'];
		else
			return false;
	}


	public function getVisitorLastThread($id_visitor)
	{
		$sql = 'SELECT *
			FROM `'.$this->lcp_session['db_prefix'].$this->name.'_threads` lt
			LEFT JOIN `'.$this->lcp_session['db_prefix'].$this->name.'_staffprofiles` lsp ON (lt.`id_staffprofile` = lsp.`id_staffprofile`)
			WHERE lt.id_visitor = "'.pSQL($id_visitor).'" ORDER BY lt.id_thread DESC LIMIT 1';

		$result = LcpDb::getInstance()->executeS($sql);

		if ($result)
			return $result[0];

		return false;
	}

	public function showVisitorVisitedPagesHistory($data = array())
	{
		$LcpVisitedpages = new LcpVisitedpages();
		return $LcpVisitedpages->getVisitorVisitedPages($data['id_visitor']);
	}
	
	public function showVisitorGeoTracking($data = array())
	{
		$visitor_details = $this->getVisitor($data['id_visitor']);

		$geo_tracking = $this->getGeoTracking($visitor_details['ip']);
		$geo_tracking_json = LcpTools::jsonEncode($geo_tracking);
		#d($geo_tracking_json);

		return $this->smarty->assign(array(
			'tracking_info' => @$geo_tracking,
			'tracking_info_json' => @$geo_tracking_json,
		));
	}	

	public function showVisitorDetails($data = array())
	{
		return $this->getVisitor($data['id_visitor']);
	}


	public function getVisitorIpById($id_visitor)
	{
		$ip = LcpDb::getInstance()->executeS('SELECT ip FROM '.$this->lcp_session['db_prefix'].$this->name.'_onlinevisitors WHERE id_visitor = "'.pSQL($id_visitor).'"');	

		return @$ip[0]['ip'];
	}

	public function updateVisitor($id_visitor, $data)
	{
		$table_name = $this->lcp_session['db_prefix'].$this->name.'_onlinevisitors';
		$columns = $this->getTableColumnsNames($table_name);
		
		$tracking_info = $this->getGeoTracking($this->ip);
		$data['country'] = $tracking_info['country'];
		$data['city'] = $tracking_info['city'];

		$sql = 'UPDATE '.pSQL($table_name).' lov SET ';
		foreach ($data as $key => $value)
		{
			if (in_array($key, $columns))
				$sql .= pSQL($key).' = "'.pSQL($value).'"'.',';
		}
		$sql = LcpTools::substr($sql, 0, -1);
		$sql .= ' WHERE id_visitor = "'.(int)$id_visitor.'"';
		LcpDb::getInstance()->Execute($sql);

		return $id_visitor;
	}

	public function getVisitor($id_visitor)
	{
		//LEFT JOIN `'.$this->lcp_session['db_prefix'].$this->name.'_threads` lt ON (lov.`id_visitor` = lt.`id_visitor`)
		$result = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_onlinevisitors` lov 
			WHERE lov.`id_visitor` = "'.pSQL($id_visitor).'" ORDER BY lov.`id_visitor` DESC LIMIT 1');
		
		if ($result) 
			return $result[0];
		else
			return false;	
	}


	public function addVisitor($data)
	{
		$LcpOnlineusers = new LcpOnlineusers();
		$tracking_info = $this->getGeoTracking($this->ip);
		// add the visitor into the database
		$sql = 'INSERT INTO '.$this->lcp_session['db_prefix'].$this->name.'_onlinevisitors 
			(
				id_customer,
				id_session,
				type,
				country,
				city,
				language,
				visits,
				current_page,
				host,
				ip,
				browser,
				timezone,
				resolution,
				online_time,
				referrer,
				page_count,
				os,
				session,
				last_visit
            ) 
			VALUES 
			(
				"'.pSQL(@$data['id_customer']).'",
				"'.pSQL(@$data['id_session']).'",
				"'.pSQL(@$data['type']).'",
				"'.pSQL(@$tracking_info['country']).'",
				"'.pSQL(@$tracking_info['city']).'",
				"'.pSQL(@$data['language']).'",
				"0",
				"'.pSQL(@$data['current_page']).'",
				"'.pSQL(@$_SERVER['HTTP_HOST']).'",
				"'.pSQL(@$this->ip).'",
				"'.pSQL(@$data['browser']).'",
				"GMT '.pSQL(@$data['timezone']).':00",
				"'.pSQL(@$data['resolution']).'",
				"00:00:10",
				"'.pSQL(@$data['referrer']).'",
				"0",
				"'.pSQL(@$data['os']).'",
				"'.pSQL(@$data['session']).'",
				DATE_FORMAT(NOW(),\'%Y-%m-%d %H:%i:%s\') 
            )';
		
		@LcpDb::getInstance()->execute($sql);

		$id_visitor = $this->getVisitorIdByIp($this->ip);

		return $id_visitor;
	}

	public function getVisitorIdByIp($ip='')
	{	
		$result = LcpDb::getInstance()->executeS('SELECT id_visitor FROM '.$this->lcp_session['db_prefix'].$this->name.'_onlinevisitors WHERE ip = "'.pSQL($ip).'" ORDER BY id_visitor DESC LIMIT 1');	
		#d('SELECT id_visitor FROM '.$this->lcp_session['db_prefix'].$this->name.'_onlinevisitors WHERE ip = "'.pSQL($ip).'" ORDER BY id_visitor DESC LIMIT 1');
		
		if ($result)
			return $result[0]['id_visitor'];

		return false;
	}

} // end class