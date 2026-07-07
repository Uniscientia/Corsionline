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

class LcpMenuItems extends Lcp {

	public function __construct()
	{
		parent::__construct();
	}

	public function getMenuItems($decode_json = false)
	{
		$menuitems = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_menuitems` ORDER BY position ASC');

		if ($decode_json === true)
		{
			$arr_info = array();
			foreach($menuitems as $value)
			{
				$value['menu_item_title'] = (LcpTools::isJson($value['menu_item_title']) ? LcpTools::jsonDecode(str_replace("'", "`",$value['menu_item_title'])) : $value['menu_item_title']);
				$value['menu_item_subtitle'] = (LcpTools::isJson($value['menu_item_subtitle']) ? LcpTools::jsonDecode(str_replace("'", "`",$value['menu_item_subtitle'])) : $value['menu_item_subtitle']);
				$value['menu_item_working_hours'] = (LcpTools::isJson($value['menu_item_working_hours']) ? LcpTools::jsonDecode($value['menu_item_working_hours']) : $value['menu_item_working_hours']);
				$value['menu_item_button_icon_svg_code'] = LcpTools::file_get_contents(dirname(__FILE__).'/../views/img/button_icons/'.$value['menu_item_button_icon']);
				$value['menu_item_hooks_count'] = @count(LcpTools::jsonDecode($value['menu_item_show_in_hooks']));
				
				if ($value['menu_item_working_hours_enabled'] == 'Y')
				{
					$current_day_of_week = $this->getDayOfWeek();
					$working_hours = $value['menu_item_working_hours'];
					if ($working_hours->{$current_day_of_week}->formatted != 'Closed')
					{
						$hours = explode(' - ', $working_hours->{$current_day_of_week}->formatted);
						$hour_start = str_replace(':', '', $hours[0]);
						$hour_end = str_replace(':', '', $hours[1]);
						$current_hour = str_replace(':', '', date('H:i'));

						// este in interval
						if ( ($hour_start <= $current_hour) && ($current_hour <= $hour_end) )
							$value['menu_item_status'] = 'not_closed';
						else
							$value['menu_item_status'] = 'closed';
					}
					else
						$value['menu_item_status'] = 'closed';
				}
				else 
					$value['menu_item_status'] = 'not_closed';
				
				$arr_info[] = $value;
			}
			$menuitems = $arr_info;
		}
	
		return $menuitems;
	}

	public function getDayOfWeek() 
	{
		$dow_map = array('sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday');
		$dow_numeric = date('w');
		return $dow_map[$dow_numeric];
	}


	public function getMenuItem($id)
	{
		$menuitem = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_menuitems` WHERE id_menuitem = "'.pSQL($id).'"');
		$menuitem = $menuitem[0];
		$menuitem['menu_item_title'] = LcpTools::jsonDecode($menuitem['menu_item_title']);
		$menuitem['menu_item_subtitle'] = LcpTools::jsonDecode($menuitem['menu_item_subtitle']);
		return $menuitem;
	}

	public function deleteMenuItem($id)
	{
		LcpDb::getInstance()->Execute('DELETE FROM `'.$this->lcp_session['db_prefix'].$this->name.'_menuitems` WHERE id_menuitem = "'.pSQL($id).'"');

		$this->updateMenuItemsPositions();

		return true;
	}

	public function removeMenuItemByIntegration($integration_name)
	{
		LcpDb::getInstance()->Execute('DELETE FROM `'.$this->lcp_session['db_prefix'].$this->name.'_menuitems` WHERE menu_item_integration = "'.pSQL($integration_name).'"');
	}

	public function updateMenuItemsPositions()
	{
		$menu_items = $this->getMenuItems();
		foreach($menu_items as $key => $value)
			LcpDb::getInstance()->Execute('UPDATE `'.$this->lcp_session['db_prefix'].$this->name.'_menuitems` SET position = "'.pSQL($key).'" WHERE id_menuitem = "'.pSQL($value['id_menuitem']).'"');
		return true;
	}

	public function changeMenuItemShowInProduct($id, $show_in_product)
	{
		LcpDb::getInstance()->Execute('UPDATE `'.$this->lcp_session['db_prefix'].$this->name.'_menuitems` SET show_in_product = "'.pSQL($show_in_product).'" WHERE id_menuitem = "'.pSQL($id).'"');
		return true;
	}

	public function changeMenuItemShowInMenu($id, $show_in_menu)
	{
		LcpDb::getInstance()->Execute('UPDATE `'.$this->lcp_session['db_prefix'].$this->name.'_menuitems` SET show_in_menu = "'.pSQL($show_in_menu).'" WHERE id_menuitem = "'.pSQL($id).'"');
		return true;
	}

	public function changeMenuItemsPositions($data)
	{
		#d($data);
		$menu_item_replaced = LcpDb::getInstance()->executeS('SELECT * FROM '.$this->lcp_session['db_prefix'].$this->name.'_menuitems WHERE position = "'.pSQL($data['moved_element_new_position']).'"');

		# pozitia element vechi
		LcpDb::getInstance()->Execute('UPDATE `'.$this->lcp_session['db_prefix'].$this->name.'_menuitems` SET position = "'.pSQL($data['moved_element_old_position']).'" WHERE id_menuitem = "'.pSQL($menu_item_replaced[0]['id_menuitem']).'"');
		
		# pozitia element nou
		LcpDb::getInstance()->Execute('UPDATE `'.$this->lcp_session['db_prefix'].$this->name.'_menuitems` SET position = "'.pSQL($data['moved_element_new_position']).'" WHERE id_menuitem = "'.pSQL($data['moved_element_id']).'"');

		return true;
	}

	public function updateMenuItem($data)
	{
		#d($data);
		LcpDb::getInstance()->Execute('UPDATE `'.$this->lcp_session['db_prefix'].$this->name.'_menuitems` 
			SET 
				menu_item_button_icon = "'.pSQL($data['menu_item_button_icon']).'",
				menu_item_icon_color = "'.pSQL($data['menu_item_icon_color']).'",
				menu_item_title = "'.pSQL($data['menu_item_title']).'",
				menu_item_subtitle = "'.pSQL($data['menu_item_subtitle']).'",
				menu_item_show_in_hooks = "'.@pSQL($data['menu_item_show_in_hooks']).'",
				menu_item_hide_on_mobile = "'.pSQL($data['menu_item_hide_on_mobile']).'",
				menu_item_show_in_customer_groups = "'.pSQL($data['menu_item_show_in_customer_groups']).'",
				menu_item_action = "'.pSQL($data['menu_item_action']).'",
				menu_item_link = "'.pSQL($data['menu_item_link']).'",
				menu_item_target = "'.pSQL($data['menu_item_target']).'",
				menu_item_integration = "'.pSQL($data['menu_item_integration']).'",
				menu_item_working_hours_enabled = "'.pSQL($data['menu_item_working_hours_enabled']).'",
				menu_item_working_hours = "'.pSQL($data['menu_item_working_hours']).'",
				menu_item_custom_js = "'.pSQL($data['menu_item_custom_js']).'" 
			WHERE 
				id_menuitem = "'.pSQL($data['id']).'"');
		return true;
	}

	public function addMenuItem($data)
	{	
		if ($this->isDemo() == true)
			return 'ERROR_DEMO_MODE';

		$count_rows = LcpDb::getInstance()->executeS('SELECT COUNT(*) FROM '.$this->lcp_session['db_prefix'].$this->name.'_menuitems;');
		$count_rows = $count_rows[0]['COUNT(*)'];
		LcpDb::getInstance()->Execute('INSERT INTO '.$this->lcp_session['db_prefix'].$this->name.'_menuitems 
			(
				position, 
				show_in_product, 
				show_in_menu, 
				menu_item_button_icon,
				menu_item_icon_color,
				menu_item_title,
				menu_item_subtitle,
				menu_item_show_in_hooks,
				menu_item_hide_on_mobile,
				menu_item_show_in_customer_groups,
				menu_item_action,
				menu_item_link,
				menu_item_target,
				menu_item_integration,
				menu_item_working_hours_enabled,
				menu_item_working_hours,
				menu_item_custom_js
			) 
			VALUES 
			(
				"'.pSQL($count_rows).'", 
				"Y", 
				"Y", 
				"'.pSQL($data['menu_item_button_icon']).'", 
				"'.pSQL($data['menu_item_icon_color']).'", 
				"'.pSQL($data['menu_item_title']).'", 
				"'.pSQL($data['menu_item_subtitle']).'", 
				"'.@pSQL($data['menu_item_show_in_hooks']).'", 
				"'.pSQL($data['menu_item_hide_on_mobile']).'", 
				"'.pSQL($data['menu_item_show_in_customer_groups']).'", 
				"'.pSQL($data['menu_item_action']).'",
				"'.pSQL($data['menu_item_link']).'",  
				"'.pSQL($data['menu_item_target']).'", 
				"'.pSQL($data['menu_item_integration']).'", 
				"'.pSQL($data['menu_item_working_hours_enabled']).'", 
				"'.pSQL($data['menu_item_working_hours']).'", 
				"'.pSQL($data['menu_item_custom_js']).'" 
			)');

		return true;
	}


} // end class