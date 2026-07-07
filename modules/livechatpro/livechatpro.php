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

ini_set('max_execution_time', '2880');

if (!defined('_PS_VERSION_'))
	exit;
 

// if (Tools::substr(_PS_VERSION_, 0, 3) == '1.7')
// {
// 	$defines = include dirname(__FILE__).'/../../app/config/parameters.php';
// 	@define('$this->lcp_session['db_prefix']', $defines['parameters']['database_prefix']);
// }

require_once dirname(__FILE__).'/classes/Lcp.php';

class LiveChatPro extends Module
{
	public $ps_version;
	public $context;
	public $module_token;
	public $id_product;
	public $lcp;
	public $lcp_session;

	public function dev()
	{
		#d($_SERVER['REMOTE_ADDR']);
		#$this->registerHook('displayProductAdditionalInfo');
	}

	public function __construct()
	{
		$this->name                   = 'livechatpro';
		$this->tab                    = 'front_office_features';
		$this->version                = '10.5.0';
		$this->author                 = 'ProQuality';
		$this->module_key             = '6391aed91fe8d0f835635bad4919563e';
		$this->need_instance          = 0;
		$this->bootstrap              = true;
		$this->ps_versions_compliancy = array(
			'min' => '1.5',
			'max' => '1.7'
		);

		parent::__construct();
		
		$this->id_product = '18967';
		$this->displayName = $this->l('Live Chat Pro');
		$this->description = $this->l('Professional live chat with visitor tracking, browser tracking, geolocation.');
		$this->confirmUninstall = $this->l('Are you sure you want to uninstall?');
		$this->ps_version = (Tools::substr(_PS_VERSION_, 0, 3));

		try { $this->context->smarty->registerPlugin('function', 'lang', 'smartyFunctionTranslate'); } 
		catch (Exception $e) { unset($e); }

		//ban the ips in the blacklist
		$LcpBannedIps = new LcpBannedIps();
		$LcpBannedIps->banBlacklistedIps();
		
		$this->setVisitorSession();
		
		$this->dev();
	}


	public function install()
	{
		#$this->uninstall();
		$this->lcp = new Lcp();
		$sql_array = array();
		$sql_execution = array();

		include(dirname(__FILE__).'/sql/install.php');

		foreach ($sql_array as $sql)
			$sql_execution[] = Db::getInstance()->Execute($sql);

		$sql_execution = $sql_execution; // workaround for ps validator

		return parent::install()
			&& $this->registerHook('displayCustomerAccount')		
			&& $this->registerHook('displayHeader')
			&& $this->registerHook('displayTop')
			&& $this->registerHook('displayProductAdditionalInfo')
			&& $this->registerHook('displayFooter')
			&& $this->registerHook('displayBackOfficeHeader')
			&& $this->registerHook('displayBackOfficeTop')
			&& $this->registerHook('actionAdminControllerSetMedia')
			&& $this->registerHook('actionFrontControllerSetMedia')
			&& (!in_array(false, $sql_execution))
			&& $this->lcp->syncEmailTemplates()
			&& $this->lcp->setFilePermissions();
	}

	public function uninstall()
	{
		$sql_array = array();
		$sql_execution = array();

		include(dirname(__FILE__).'/sql/uninstall.php');

		foreach ($sql_array as $sql)
			$sql_execution[] = Db::getInstance()->Execute($sql);

		return parent::uninstall() && Configuration::deleteByName($this->name);
	}

	public function setVisitorSession()
	{
		$link = new Link();
		$LcpStaffprofiles = new LcpStaffprofiles();
		$admin_cookie = new Cookie('psAdmin');
		
		$languages = Language::getLanguages(false);
		$i=0;
		$languages_details = array();
		foreach ($languages as $value)
		{
			$languages_details[$i]['id_lang'] = $value['id_lang'];
			$languages_details[$i]['iso_code'] = $value['iso_code'];
			$i++;
		}
		
		$lcp_session = array(
			'languages' => $languages_details,
			'module_token' => Tools::getAdminToken( 'AdminModules'.(int)Tab::getIdFromClassName('AdminModules').(int)$admin_cookie->id_employee),
			'shop_domain' => Tools::getShopDomain(),
			'_path' => $this->_path,
			'ps_version' => $this->ps_version,
			'module_version' => $this->version,
			'my_account_link' => $link->getPageLink('my-account', true),
			'contact_link' => $link->getPageLink('contact', true),
			'db_prefix' => _DB_PREFIX_,
			'iso_code' =>  Language::getIsoById($this->context->cookie->id_lang),
		);	
		
			
		if (!empty($this->context->cookie->id_customer))
			$lcp_session['id_customer'] = $this->context->cookie->id_customer;

		if (!empty($this->context->cookie->id_guest))
			$lcp_session['id_guest'] = $this->context->cookie->id_guest;

		if (!empty($this->context->cookie->customer))
			$lcp_session['customer'] = $this->context->cookie->customer;

		if (!empty($admin_cookie->id_employee))
		{
			$lcp_session['id_employee'] = $admin_cookie->id_employee;
			$lcp_session['id_staffprofile'] = $LcpStaffprofiles->getCurrentStaffProfileId($admin_cookie->id_employee);
		}
		
		$this->lcp_session = $lcp_session;

		$visitor_details = LcpDb::getInstance()->executeS('SELECT * FROM '.$this->lcp_session['db_prefix'].$this->name.'_onlinevisitors WHERE ip = "'.pSQL(Tools::getRemoteAddr()).'" LIMIT 1');

		if (empty($visitor_details))
		{
			//p('INSERT INTO '.$this->lcp_session['db_prefix'].$this->name."_onlinevisitors (ip, session, last_visit) VALUES ('".Tools::getRemoteAddr()."', '".Tools::jsonEncode($lcp_session)."', DATE_FORMAT(NOW(),'%Y-%m-%d %H:%i:%s'))");
			LcpDb::getInstance()->execute('INSERT INTO '.$this->lcp_session['db_prefix'].$this->name."_onlinevisitors (ip, session, last_visit) VALUES ('".Tools::getRemoteAddr()."', '".Tools::jsonEncode($lcp_session)."', DATE_FORMAT(NOW(),'%Y-%m-%d %H:%i:%s'))");
		}
		else
		{
			//p('UPDATE '.$this->lcp_session['db_prefix'].$this->name."_onlinevisitors SET session = '".Tools::jsonEncode($lcp_session)."', last_visit = DATE_FORMAT(NOW(),'%Y-%m-%d %H:%i:%s') WHERE id_visitor = '".pSQL($visitor_details[0]['id_visitor'])."' ");
			LcpDb::getInstance()->execute('UPDATE '.$this->lcp_session['db_prefix'].$this->name."_onlinevisitors SET session = '".Tools::jsonEncode($lcp_session)."', last_visit = DATE_FORMAT(NOW(),'%Y-%m-%d %H:%i:%s') WHERE id_visitor = '".pSQL($visitor_details[0]['id_visitor'])."' ");
		}
		return $lcp_session;
	}

	public function getContent()
	{
		$LcpBannedIps = new LcpBannedIps();
		$LcpMenuItems = new LcpMenuItems();
		$LcpPromptMessages = new LcpPromptMessages();
		$LcpStaffprofiles = new LcpStaffprofiles();
		$this->lcp = new Lcp();
		

		$module_dir = dirname(__FILE__).'/';
		$doc_iso = file_exists($module_dir.$this->name.'/readme_'.$this->lcp_session['iso_code'].'.pdf') ? $this->lcp_session['iso_code'] : 'en';
		$avatars_datatable = $this->lcp->getAvatars('for_datatables');
		
		$vars = $this->lcp->getModuleVars('back');

        $vars['dev_modules_link'] = 'http://addons.prestashop.com/'.$this->lcp_session['iso_code'].'/93_proquality';
        $vars['support_link'] = 'http://addons.prestashop.com/'.$this->lcp_session['iso_code'].'/contact-community.php?id_product='.$this->id_product;
        $vars['doc_link'] = '../modules/'.$this->name.'/readme_'.$doc_iso.'.pdf';
		$vars['video_link'] = 'https://www.youtube.com/watch?v=YWo1dP_x_rU';
		$vars['avatars'] = $avatars_datatable;
		$vars['avatars_datatable_json'] = LcpTools::jsonEncode($avatars_datatable);
		$vars['module_version'] = $this->lcp_session['module_version'];
		$vars['employees_token'] = Tools::getAdminToken( 'AdminEmployees'.(int)Tab::getIdFromClassName('AdminEmployees').(int)$this->context->cookie->id_employee);
		$vars['sounds'] = $this->lcp->getSounds();
		$vars['chatbox_background_images'] = $this->lcp->getChatboxBackgroundImages();
		$vars['predefined_images'] = $this->lcp->getPredefinedImages();
		$vars['blacklisted_ips'] = $LcpBannedIps->getBlacklistedIps();
		$vars['button_icons'] = $this->lcp->getButtonIcons();
		$vars['menuitems'] = $LcpMenuItems->getMenuItems(true);
		$vars['promptmessages'] = $LcpPromptMessages->getPromptMessages(true);
		$vars['autoreply_messages_table'] = $this->lcp_session['db_prefix'].$this->name.'_autoreplymessages';

		//d($vars);
	
		$LcpStaffprofiles->syncStaffProfiles();

		$this->context->smarty->assign($vars);

		return $this->display(dirname(__FILE__), '/views/templates/admin/index.tpl');
	}


	public function hookActionAdminControllerSetMedia()
	{
		#$this->context->controller->addJquery();
		$this->context->controller->addJqueryUI('ui.tabs');
		$this->context->controller->addJqueryUI('ui.dialog');
		$this->context->controller->addJS($this->_path.'views/js/iframe.actions.js');

		if ((Tools::isSubmit('configure') && Tools::getValue('configure') == $this->name))
		{
			$this->context->controller->addJqueryUI('ui.sortable');
			$this->context->controller->addJS($this->_path.'libraries/datatables/datatables.min.js');
			$this->context->controller->addJS($this->_path.'views/js/lcp.class.js');
			$this->context->controller->addJS($this->_path.'views/js/back.js');
			$this->context->controller->addCSS($this->_path.'libraries/datatables/datatables.min.css', 'all');
			$this->context->controller->addCSS($this->_path.'views/css/lcp.css', 'all');
		}
	}

	public function hookBackOfficeHeader()
	{
		if ((Tools::isSubmit('configure') && Tools::getValue('configure') == $this->name))
			return "<script type='text/javascript'>".$this->context->smarty->fetch(dirname(__FILE__).'/views/templates/hook/translations.js.tpl')."</script>";
	}



	public function hookBackOfficeTop()
	{
		$this->lcp = new Lcp();
		$LcpIntegrationsSettings = new LcpIntegrationsSettings();
		$primary_settings = $LcpIntegrationsSettings->getIntegrationsSettings();

		$vars = $this->lcp->getModuleVars('back');
	
		// exit if there no integration...
		//if ($vars['settings']['enable_standalone_integration'] == 'N')
			//return;
	
		$this->context->smarty->assign($vars);

		if ($primary_settings['display_on_dashboard_only'] == 'Y' && $this->context->controller->controller_name != 'AdminDashboard') 
			return;

		$html = $this->context->smarty->fetch(dirname(__FILE__).'/views/templates/admin/iframe.dialog.tpl');
		//$html = str_replace("\r\n", "", $html); // make all in one line
		$html = str_ireplace(array("\r","\n",'\r','\n'), '', $html);

		if ($this->ps_version == '1.7') $js = "<script>$('#header_infos').append('".$html."');</script>";
		else $js = "<script>$('#header_infos .navbar-header').append('".$html."');</script>";
	
		return $js;
	}



	public function hookDisplayCustomerAccount()
	{
		$this->lcp = new Lcp();
		$vars = $this->lcp->getModuleVars('front');
		$this->context->smarty->assign($vars);

		$inline_js = "<script type='text/javascript'>".$this->context->smarty->fetch(dirname(__FILE__).'/views/templates/hook/translations.js.tpl')."</script>";
		#$this->context->controller->addJquery();
		$this->context->controller->addJqueryUI('ui.tabs');
		$this->context->controller->addJqueryUI('ui.dialog');
		$this->context->controller->addJS($this->_path.'views/js/lcp.class.js');
		$this->context->controller->addJS($this->_path.'libraries/datatables/datatables.min.js');
		$this->context->controller->addJS($this->_path.'libraries/datatables/Editor-1.9.1/plugins/editor.autoComplete.js');
		$this->context->controller->addCSS($this->_path.'libraries/datatables/datatables.min.css', 'all');

		return $inline_js.$this->display(dirname(__FILE__), '/views/templates/front/ajax.tickets_list.tpl');
	}

	public function hookDisplayHeader()
	{
		if ($this->ps_version == '1.7')
			return '<script src="'.$this->_path.'views/js/jqShim.min.js"></script>';
	}


	public function hookDisplayProductAdditionalInfo()
	{
		// for ps 1.7 only because of the hook name
		$this->lcp = new Lcp();
		$LcpIntegrationsSettings = new LcpIntegrationsSettings();
		$primary_settings = $LcpIntegrationsSettings->getIntegrationsSettings();
		$show = true;

		// afisam chatul doar la grupurile selectate
		if ($this->context->customer->id_default_group == 1) $group_name = 'visitor';
		elseif ($this->context->customer->id_default_group == 2) $group_name = 'guest';
		elseif ($this->context->customer->id_default_group == 3) $group_name = 'customer';
		else $group_name = 'all';

		$customer_groups = !empty($primary_settings['customer_groups'])  ? LcpTools::jsonDecode($primary_settings['customer_groups']) : array('all');
		if (in_array($group_name, $customer_groups) || in_array('all', $customer_groups) ) $show = true;
		else $show = false;

		if ($show == false)
			return;

		$LcpMenuItems = new LcpMenuItems();
		$menu_items = $LcpMenuItems->getMenuItems(true);

		$product_menu_items_active = array();
		foreach($menu_items as $item)
		{
			if ($item['menu_item_status'] == 'not_closed' && $item['show_in_product'] == 'Y')
				$product_menu_items_active[] = $item;
		}

		$smarty_vars = array(
			'menu_items' => $menu_items,
			'product_menu_items_active' => $product_menu_items_active,
		);
		$this->context->smarty->assign($smarty_vars);

		$vars = $this->lcp->getModuleVars('front');
		$this->context->smarty->assign($vars);
	
		$html = $this->context->smarty->fetch(dirname(__FILE__).'/views/templates/front/product_button.tpl');

		return $html;

	}


	public function hookDisplayFooter()
	{
		$this->lcp = new Lcp();
		$LcpIntegrationsSettings = new LcpIntegrationsSettings();
		$primary_settings = $LcpIntegrationsSettings->getIntegrationsSettings();

		$this->context->controller->addJqueryUI('ui.draggable');

		$show = true;

		// afisam chatul doar la grupurile selectate
		if ($this->context->customer->id_default_group == 1) $group_name = 'visitor';
		elseif ($this->context->customer->id_default_group == 2) $group_name = 'guest';
		elseif ($this->context->customer->id_default_group == 3) $group_name = 'customer';
		else $group_name = 'all';

		$customer_groups = !empty($primary_settings['customer_groups'])  ? LcpTools::jsonDecode($primary_settings['customer_groups']) : array('all');
		if (in_array($group_name, $customer_groups) || in_array('all', $customer_groups) ) $show = true;
		else $show = false;

		if ($show == false)
			return;

		$LcpMenuItems = new LcpMenuItems();
		$menu_items = $LcpMenuItems->getMenuItems(true);

		$menu_items_active = array();
		foreach($menu_items as $item)
		{
			if ($item['menu_item_status'] == 'not_closed' && $item['show_in_menu'] == 'Y')
				$menu_items_active[] = $item;
		}

		$LcpPromptMessages = new LcpPromptMessages();
		$prompt_messages = LcpTools::jsonEncode($LcpPromptMessages->getPromptMessages(true));

		$smarty_vars = array(
			'menu_items' => $menu_items,
			'menu_items_active' => $menu_items_active,
			'prompt_messages' => $prompt_messages,
		);
		$this->context->smarty->assign($smarty_vars);
		
		$vars = $this->lcp->getModuleVars('front');
		$this->context->smarty->assign($vars);
	
		$html = $this->context->smarty->fetch(dirname(__FILE__).'/views/templates/front/button.tpl');

		return $html;
	}




} /* end class */


?>