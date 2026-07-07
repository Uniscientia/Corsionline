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

require_once dirname(__FILE__).'/LcpDb.php';
require_once dirname(__FILE__).'/LcpTools.php';
require_once dirname(__FILE__).'/LcpAutoreplyMessages.php'; 
require_once dirname(__FILE__).'/LcpBannedIps.php'; 
require_once dirname(__FILE__).'/LcpDepartments.php'; 
require_once dirname(__FILE__).'/LcpEmoticons.php'; 
require_once dirname(__FILE__).'/LcpLogs.php'; 
require_once dirname(__FILE__).'/LcpMenuItems.php'; 
require_once dirname(__FILE__).'/LcpMessages.php'; 
require_once dirname(__FILE__).'/LcpMousetracking.php'; 
require_once dirname(__FILE__).'/LcpOnlineusers.php'; 
require_once dirname(__FILE__).'/LcpOnlinevisitors.php'; 
require_once dirname(__FILE__).'/LcpPredefinedmessages.php'; 
require_once dirname(__FILE__).'/LcpPromptMessages.php'; 
require_once dirname(__FILE__).'/LcpRatings.php'; 
require_once dirname(__FILE__).'/LcpSettings.php'; 
require_once dirname(__FILE__).'/LcpIntegrationsSettings.php'; 
require_once dirname(__FILE__).'/LcpStaffprofiles.php'; 
require_once dirname(__FILE__).'/LcpThreads.php'; 
require_once dirname(__FILE__).'/LcpTickets.php'; 
require_once dirname(__FILE__).'/LcpTriggers.php'; 
require_once dirname(__FILE__).'/LcpVisitedpages.php'; 

class Lcp
{
	public $id_staffprofile;
	public $name = 'livechatpro';
	public $smarty;
	public $lcp_session;
	public $ip;

	public function __construct()
	{
        $this->lcp_session = $this->getDbSession();
		$this->id_staffprofile = @$this->lcp_session['id_staffprofile'];
        $this->ip = LcpTools::getRemoteAddr();

		if (!class_exists('Smarty'))
		{
			require_once dirname(__FILE__).'/../libraries/smarty/Smarty.class.php';
			$this->smarty = new Smarty;
			$this->smarty->force_compile = true;
			$this->smarty->debugging = false;
			$this->smarty->caching = true;
			$this->smarty->cache_lifetime = 120;
			#$this->smarty->error_reporting = E_ALL & ~E_NOTICE;
			$this->smarty->setCompileDir(dirname(__FILE__).'/../libraries/smarty/compile');
			$this->smarty->setCacheDir(dirname(__FILE__).'/../libraries/smarty/cache');	
		}
		else
			$this->smarty = new Smarty;
			
		try { $this->smarty->registerPlugin('function', 'lang', 'smartyFunctionTranslate'); } 
		catch (Exception $e) { unset($e); }
		
	}

	public function fetch($tpl)
	{
		return $this->smarty->fetch($tpl);
	}

	public function display($tpl)
	{
		return $this->smarty->display($tpl);
	}


	public function l($string = '', $filename = '')
	{
		$iso_code = $this->lcp_session['iso_code'];

		if (file_exists(dirname(__FILE__).'/../translations/lang_'.$iso_code.'.php'))
			require(dirname(__FILE__).'/../translations/lang_'.$iso_code.'.php');
		else
			require(dirname(__FILE__).'/../translations/lang_en.php');

		if (empty($filename))
			$filename = __FILE__;

		if (!empty($string))
		{
			$key = '{hook/translations.js.tpl}{'.md5($string).'}';

			$_LANG = @$_LANG;

			if (!empty($_LANG[$key]))
				return $_LANG[$key];
			else
				return $string;
		}
		else
			return $string;
	}


	public function getButtonIcons()
	{
		$files = array();

		foreach (glob(dirname(__FILE__).'/../views/img/button_icons/*') as $key => $filename)
		{
			$filename_exp = explode('/../views/img/button_icons/', $filename);

			if ($filename_exp[1] != 'index.php')
			{
				$files[$key]['full'] = $filename;
				$files[$key]['ext'] = $filename_exp[1];
				$files[$key]['svg'] = LcpTools::file_get_contents($filename);

				if (strpos($filename_exp[1], 'facebook') !== false) $files[$key]['svg'] = str_replace('<path', '<path fill="#38539b"', $files[$key]['svg']);
				else if (strpos($filename_exp[1], 'messenger') !== false) $files[$key]['svg'] = str_replace('<path', '<path fill="#0f84fd"', $files[$key]['svg']);
				else if (strpos($filename_exp[1], 'skype') !== false) $files[$key]['svg'] = str_replace('<path', '<path fill="#00adf1"', $files[$key]['svg']);
				else if (strpos($filename_exp[1], 'slack') !== false) $files[$key]['svg'] = str_replace('<path', '<path fill="#551856"', $files[$key]['svg']);
				else if (strpos($filename_exp[1], 'twitter') !== false) $files[$key]['svg'] = str_replace('<path', '<path fill="#50abf1"', $files[$key]['svg']);
				else if (strpos($filename_exp[1], 'viber') !== false) $files[$key]['svg'] = str_replace('<path', '<path fill="#7c529c"', $files[$key]['svg']);
				else if (strpos($filename_exp[1], 'whatsapp') !== false) $files[$key]['svg'] = str_replace('<path', '<path fill="#23b17f"', $files[$key]['svg']);
				else if (strpos($filename_exp[1], 'wechat') !== false) $files[$key]['svg'] = str_replace('<path', '<path fill="#2dc100"', $files[$key]['svg']);
				else if (strpos($filename_exp[1], 'vk') !== false) $files[$key]['svg'] = str_replace('<path', '<path fill="#5181b8"', $files[$key]['svg']);
				else if (strpos($filename_exp[1], 'telegram') !== false) $files[$key]['svg'] = str_replace('<path', '<path fill="#2da5e1"', $files[$key]['svg']);
				else if (strpos($filename_exp[1], 'email') !== false) $files[$key]['svg'] = str_replace('<path', '<path fill="#ed4335"', $files[$key]['svg']);
				else if (strpos($filename_exp[1], 'line') !== false) $files[$key]['svg'] = str_replace('<path', '<path fill="#1ad14c"', $files[$key]['svg']);
				else if (strpos($filename_exp[1], 'odnoklassniki') !== false) $files[$key]['svg'] = str_replace('<path', '<path fill="#ff7e00"', $files[$key]['svg']);
				else if (strpos($filename_exp[1], 'intercom') !== false) $files[$key]['svg'] = str_replace('<path', '<path fill="#1f8ded"', $files[$key]['svg']);
			}
		}

		return $files;
	}


	public function getAvatars($type = 'all')
	{
		$files = array();

		foreach (glob(dirname(__FILE__).'/../views/img/avatars/*') as $key => $filename)
		{
			$filename_exp = explode('/../views/img/avatars/', $filename);

			if ($filename_exp[1] != 'index.php')
			{
				if (empty($type) || $type == 'all')
				{
					$files[$key]['full'] = $filename;
					$files[$key]['ext'] = $filename_exp[1];
				}
				elseif ($type == 'for_datatables')
				{
					//$files[$key] = $filename_exp[1];
					$files[$filename_exp[1]] = $filename_exp[1];
				}
			}
		}

		return $files;
	}


	public function checkModuleConflict()
	{
		if (LcpTools::substr(LcpTools::getValue('configure'), 0, 3) == 'pm_')
			return false;
		else
			return true;
	}


	public function http_or_https()
	{
		return LcpTools::getProtocol(LcpTools::usingSecureMode()); 
	}


	public function getDeviceType()
	{
		require_once(dirname(__FILE__).'/../libraries/Mobile_Detect2.php');
		$mobile_detect = new Mobile_Detect2;
		$device_type = ($mobile_detect->isMobile() ? ($mobile_detect->isTablet() ? 'tablet' : 'phone') : 'computer');
		return $device_type;
	}


	public function syncEmailTemplates()
	{	
		$status = array();

		foreach ($this->lcp_session['languages'] as $value)
		{
			if ($value['iso_code'] != 'en')
				$status[] = $this->copyr(dirname(__FILE__).'/../mails/en/', dirname(__FILE__).'/../mails/'.$value['iso_code'].'/');
		}

		return true;
	}


	public function copyr($src, $dst) 
	{
		$dir = opendir($src); 
		
		@mkdir($dst); 
		
		while (false !== ($file = readdir($dir))) 
		{
			if (($file != '.' ) && ( $file != '..')) 
			{
				if (is_dir($src.'/'.$file)) 
					$this->copyr($src.'/'.$file, $dst.'/'.$file); 
				else 
					copy($src.'/'.$file, $dst.'/'.$file); 
			} 
		} 
		closedir($dir);
	}




	public function frontChat()
	{
		$this->getModuleVars('front');
		$translations_js = '<script>'.$this->smarty->fetch(dirname(__FILE__).'/../views/templates/hook/translations.js.tpl').'</script>';

		$media = '<script src="'.$this->lcp_session['_path'].'libraries/jquery/jquery-1.10.2.js" type="text/javascript"></script>
		<script src="'.$this->lcp_session['_path'].'libraries/jquery/ui/jquery-ui-1.10.4.custom.min.js" type="text/javascript"></script>'.
		$translations_js.
		'<script src="'.$this->lcp_session['_path'].'views/js/lcp.class.js" type="text/javascript"></script>
		<script src="'.$this->lcp_session['_path'].'views/js/front.js" type="text/javascript"></script>
		<link rel="stylesheet" type="text/css" href="'.$this->lcp_session['_path'].'views/css/lcp.css">
		<link rel="stylesheet" type="text/css" href="'.$this->lcp_session['_path'].'views/css/theme-1.6.css">
		<link rel="stylesheet" type="text/css" href="'.$this->lcp_session['_path'].'libraries/jquery/ui/themes/base/jquery.ui.all.css">';
	
		$this->smarty->assign('media', $media);

		return $this->smarty->fetch(dirname(__FILE__).'/../views/templates/front/chat_window.tpl');
	}



	public function adminChat()
	{
		//d($this->lcp_session);
		$this->getModuleVars('back');
		$translations_js = '<script>'.$this->smarty->fetch(dirname(__FILE__).'/../views/templates/hook/translations.js.tpl').'</script>';

		$media = '<script src="'.$this->lcp_session['_path'].'libraries/jquery/jquery-1.10.2.js" type="text/javascript"></script>
		<script src="'.$this->lcp_session['_path'].'libraries/jquery/ui/jquery-ui-1.10.4.custom.min.js" type="text/javascript"></script>'.
		$translations_js.'
		<script src="'.$this->lcp_session['_path'].'libraries/datatables/datatables.min.js" type="text/javascript"></script>
		<script src="'.$this->lcp_session['_path'].'libraries/datatables/Editor-1.9.1/plugins/editor.autoComplete.js" type="text/javascript"></script>
		<script src="'.$this->lcp_session['_path'].'views/js/lcp.class.js" type="text/javascript"></script>
		<script src="'.$this->lcp_session['_path'].'views/js/back.js" type="text/javascript"></script>
		<link rel="stylesheet" type="text/css" href="'.$this->lcp_session['_path'].'libraries/datatables/datatables.min.css">
		<link rel="stylesheet" type="text/css" href="'.$this->lcp_session['_path'].'views/css/lcp.css">
		<link rel="stylesheet" type="text/css" href="'.$this->lcp_session['_path'].'views/css/theme-1.6.css">
		<link rel="stylesheet" type="text/css" href="'.$this->lcp_session['_path'].'libraries/jquery/ui/themes/base/jquery.ui.all.css">';
		$this->smarty->assign('media', $media);

		return $this->smarty->fetch(dirname(__FILE__).'/../views/templates/admin/popup_chat_window.tpl');
	}

	public function getSounds()
	{
		$files = array();

		foreach (glob(dirname(__FILE__).'/../sounds/*') as $key => $filename)
		{
			$filename_exp = explode('/../sounds/', $filename);

			if ($filename_exp[1] != 'index.php')
			{
				#$files[$key]['full'] = $filename;
				$files[$key] = $filename_exp[1];
			}
		}

		return $files;
	}

	public function getPredefinedImages()
	{
		$files = array();

		foreach (glob(dirname(__FILE__).'/../views/img/iconsets/*') as $key => $filename)
		{
			$filename_exp = explode('/../views/img/iconsets/', $filename);

			if ($filename_exp[1] != 'index.php')
			{
				#$files[$key]['full'] = $filename;
				$files[$key] = $filename_exp[1];
			}
		}
		natsort($files);
		return $files;
	}

	public function getChatboxBackgroundImages()
	{
		$files = array();

		foreach (glob(dirname(__FILE__).'/../views/img/backgrounds/*') as $key => $filename)
		{
			$filename_exp = explode('/../views/img/backgrounds/', $filename);

			if ($filename_exp[1] != 'index.php')
			{
				#$files[$key]['full'] = $filename;
				$files[$key] = $filename_exp[1];
			}
		}
		natsort($files);
		return $files;
	}

    public function getModuleVars($init)
    {
		$LcpDepartments = new LcpDepartments();
		$LcpEmoticons = new LcpEmoticons();
		$LcpOnlineusers = new LcpOnlineusers();
		$LcpPredefinedmessages = new LcpPredefinedmessages();
		$LcpStaffprofiles = new LcpStaffprofiles();
		$LcpTriggers = new LcpTriggers();
		$LcpSettings = new LcpSettings();
		$LcpIntegrationsSettings = new LcpIntegrationsSettings();

        $module_templates_front_dir = dirname(__FILE__).'/../views/templates/front/';
        $http_or_https = $this->http_or_https();
        $emoticons = $LcpEmoticons->getEmoticons();
        $triggers = $LcpTriggers->getTriggers();
		$departments = $LcpDepartments->getDepartments('Active');
		$departments_datatable  = $LcpDepartments->getDepartments('all', 'for_datatables');
		$chat_status = $LcpOnlineusers->getChatStatus();
		$primary_settings = $LcpIntegrationsSettings->getIntegrationsSettings();
		$settings = $settings2 = $LcpSettings->getSettings();
		unset($settings2['button_icon_svg_code']);

		if ($primary_settings['show_captcha'] == 'Y')
		{
		// FIXME: aici activez captcha...
		/*	
			if (session_status() == PHP_SESSION_NONE) 
				call_user_func('session_start');

			require_once(dirname(__FILE__)."/../libraries/captcha/simple-php-captcha.php");
			$_SESSION['captcha'] = $captcha = simple_php_captcha( array(
			    //'min_length' => 5,
			    //'max_length' => 5,
			    'backgrounds' => array('backgrounds/45-degree-fabric-small.png'),
			    //'fonts' => array('font.ttf'),
			    //'characters' => 'ABCDEFGHJKLMNPRSTUVWXYZabcdefghjkmnprstuvwxyz23456789',
			    'min_font_size' => 16,
			    'max_font_size' => 16,
			    //'color' => '#666',
			    //'angle_min' => 0,
			    //'angle_max' => 10,
			    //'shadow' => true,
			    //'shadow_color' => '#fff',
			    //'shadow_offset_x' => -1,
			    //'shadow_offset_y' => 1
			));
			*/
			$captcha['code'] = '';
		}
		else
			$captcha['code'] = '';
		

        $vars = array(
			'emoticons' => $emoticons,
			'emoticons_json' => LcpTools::jsonEncode($emoticons),
			'visitor_details' => '',
			'departments' => $departments,
			'departments_json' => LcpTools::jsonEncode($departments),
			'departments_datatable_json' => LcpTools::jsonEncode($departments_datatable),
			'settings' => $settings,
			'settings_json' => LcpTools::jsonEncode($settings2),
            'primary_settings' => $primary_settings,
            'primary_settings_json' => LcpTools::jsonEncode($primary_settings),
            'triggers_json' => LcpTools::jsonEncode($triggers),
            'ps_version' => $this->lcp_session['ps_version'],
			'module_name' => $this->name,
            'module_path' => $this->lcp_session['_path'],
            'module_url' => $http_or_https.$this->lcp_session['shop_domain'].$this->lcp_session['_path'],
            'module_templates_back_dir' => dirname(__FILE__).'/../views/templates/admin/',
            'module_templates_front_dir' => $module_templates_front_dir,
			'ajax_token' => md5('livechatpro'),
            'db_prefix' => $this->lcp_session['db_prefix'],
            'id_customer' => @$this->lcp_session['id_customer'],
            'captcha' => $captcha['code'],
            'predefined_messages' => $LcpPredefinedmessages->getPredefinedMessages(),
			'iso_code' => $this->lcp_session['iso_code'],
			'http_or_https' => $http_or_https,
			'lcp_session' => $this->lcp_session,
			'chat_status' => $chat_status,
        );

		if ($init == 'back')
		{
			$employee_details = $this->getEmployeeById($this->lcp_session['id_employee']);

			$vars['employee_is_superadmin'] = ($LcpStaffprofiles->checkIfEmployeeIsSuperAdmin($this->id_staffprofile) == true) ? 'Y' : 'N';
			$vars['contact_link'] = $this->lcp_session['contact_link'];
			$vars['id_staffprofile'] = $this->id_staffprofile;
			$vars['staff_avatar'] = $LcpStaffprofiles->getAvatar(array('id_employee' => $this->lcp_session['id_employee']));
			$vars['employee_fullname'] = $employee_details['firstname'].' '.$employee_details['lastname'];
			$vars['staff_chat_status'] = $LcpOnlineusers->getStaffChatStatus();
			$vars['languages'] = $this->lcp_session['languages'];
			$vars['languages_json'] = LcpTools::jsonEncode($this->lcp_session['languages']);
 		}
		#d($vars);
		$this->smarty->assign($vars);
	   	return $vars;
    }




	public function whatsappInvitation($id, $type='id_visitor')
	{
		$LcpOnlinevisitors = new LcpOnlinevisitors();
		if ($type == 'id_visitor')
		{
			$visitor_details = $LcpOnlinevisitors->getVisitor($id);
			$customer_details = $this->getCustomerDetails($visitor_details['id_customer']);
		}
		else
			$customer_details = $this->getCustomerDetails($id);

		if ($customer_details)
			return $customer_details;

		return false;
	}




	public function syncChatMessages($data = array())
	{
		$LcpOnlinevisitors = new LcpOnlinevisitors();
		$LcpThreads = new LcpThreads();
		$LcpIntegrationsSettings = new LcpIntegrationsSettings();

		$primary_settings = $LcpIntegrationsSettings->getIntegrationsSettings();
		// update thread message status
		$LcpThreads->updateThreadMessageStatus($data);

		if ($data['init'] == 'front')
		{
			$thread_details = array();
			$thread_details['thread_details'] = $LcpOnlinevisitors->getVisitorLastThread($data['id_visitor']);

			$data['is_chat_invitation'] = $LcpThreads->isChatInvitation($data['id_visitor']);

			$arr = array_merge($data, $thread_details);
			#$this->smarty->assign($arr);

			// FIXME: aici fac acest feature ca nu merge...			
			/*if (!empty($thread_details['thread_details'])) 
			{
					if ( ($primary_settings['send_email_to_admin_on_first_message'] == 'Y') && 
					$thread_details['thread_details']['messages'] == $thread_details['thread_details']['last_message'] &&
					$thread_details['thread_details']['in_chat'] != 'N')
				{
					$params = array(
						'{name}' => $thread_details['thread_details']['name'],
						'{email}' => $thread_details['thread_details']['email'],
						'{phone}' => $thread_details['thread_details']['phone'],
						'{department}' => @$thread_details['thread_details']['department'],
						'{question}' => mb_convert_encoding($thread_details['thread_details']['last_message'], "auto"),
						'{current_url}' => '',
						'{ip_address}' => pSQL($this->ip),
					);
					
					$subject = $this->l('Livechat first message from new chat:').' '.$thread_details['thread_details']['email'];

					$this->sendMail($this->getShopEmail(), $this->getWhereEmailsGo(), $subject, 'lcp_offline_message.html', $params);		
					
				}		
			}*/

			return $arr;
		}
		else
		{
			$LcpThreads = new LcpThreads();

			$count_staff_chats = $LcpThreads->countStaffOpenedThreads($this->id_staffprofile);
			$count_staff_new_chats = LcpDb::getInstance()->executeS('SELECT COUNT(*) AS nr FROM '.$this->lcp_session['db_prefix'].$this->name.'_threads lt WHERE lt.in_chat = "P" AND lt.awaiting_response_from_staff = "Y" AND (lt.id_staffprofile = "'.(int)$this->id_staffprofile.'" OR lt.id_staffprofile = "0")');
			$count_staff_new_messages = LcpDb::getInstance()->executeS('SELECT COUNT(*) AS nr FROM '.$this->lcp_session['db_prefix'].$this->name.'_threads lt WHERE lt.in_chat = "Y" AND lt.awaiting_response_from_staff = "Y" AND (lt.id_staffprofile = "'.(int)$this->id_staffprofile.'" OR lt.id_staffprofile = "0")');
			$count_staff_new_chats_and_messages = ($count_staff_new_chats[0]['nr'] + $count_staff_new_messages[0]['nr']);

			$opened_threads = array_merge($LcpThreads->getThreads('Y'), $LcpThreads->getThreads('P'), $LcpThreads->getThreads('N', false, true));
			
			$arr = array(
				'opened_threads' => $opened_threads,
				'count_staff_chats' => $count_staff_chats,
				'count_staff_new_chats' => $count_staff_new_chats[0]['nr'],
				'count_staff_new_messages' => $count_staff_new_messages[0]['nr'],
				'count_staff_new_chats_and_messages' => $count_staff_new_chats_and_messages,
			);

			return $arr;
		}

	}


	public function getTranslations($data)
	{
		return $this->smarty->assign('sections', $this->getLanguageVars($data['iso_code']));
	}



	public function getLanguageVars($iso_code)
	{
		$iso_code = (empty($iso_code)) ? $this->lcp_session['iso_code'] : $iso_code;

		if (!file_exists(dirname(__FILE__).'/../translations/lang_'.$iso_code.'.php'))
			@fopen(dirname(__FILE__).'/../translations/lang_'.$iso_code.'.php', 'w');

		require_once(dirname(__FILE__).'/../translations/lang_'.$iso_code.'.php');
		require_once(dirname(__FILE__).'/../libraries/filetree/php_file_tree.php');

		$location = str_replace('\\', '/', dirname(__FILE__).'/../views/templates/');
		$allowed_ext = array('tpl');
		$excluded_dirs = array();//array($location."_temp_");
		
		php_file_tree($location, "javascript:alert('You clicked on [link]');", $allowed_ext, $excluded_dirs);
		$array_file_tree = ${'_SESSION'}['array_file_tree'];
		unset(${'_SESSION'}['array_file_tree']);

		$match = $match2 = array();
		#d($array_file_tree);
		// citesc toate fisierele si din fisiere iau variabilele de limba
		$language_file_contents = '<?php '."\n";
		foreach ($array_file_tree as $key => $value) 
		{
			//linux
			$value = str_replace('\/', '/', $value);
			$value = str_replace('\\', '/', $value);
			//windows
			//$value = str_replace('/', '\\', $value);
			#echo $value."<br>";
			#echo substr($value, -3)."<br>";
			
			$content = LcpTools::file_get_contents($value);
			$website_dir_count = LcpTools::strlen($location);
			$section_file_name = LcpTools::substr($value, $website_dir_count);
			#d($content);
			#d(LcpTools::substr($value, 3));
			if (LcpTools::substr($value, -3) == 'php') 
			{
				preg_match_all("/(lang\(')(.*)(', \$filename)/sU", $content, $patterns);
				#preg_match_all('/(lang\(")(.*)(", basename\(__FILE__\))/sU',$content,$patterns); //lang cu ghilimele duble
			} 
			elseif (LcpTools::substr($value, -3) == 'tpl' || LcpTools::substr($value, -3) == 'htm') 
			{
				preg_match_all("/({lang s=')(.*)(')/sU", $content, $patterns);
				#preg_match_all('/({lang s=")(.*)("})/sU',$content,$patterns); //lang cu ghilimele duble
				
			}

			$match[$section_file_name] = $patterns[2];
			$match[$section_file_name]['section_file_name'] = $section_file_name;
			$match[$section_file_name]['section_expressions'] = count($patterns[2]);

			////////////////////////////////////////////////////////////////////////////////////////////////////
			/*foreach($match[$section_file_name] as $key2 => $value2) {
				$match2[$section_file_name][] = $value2;
				// doar daca este numeric aici il trec in fisierul de limba
				if (is_numeric($key2)) 
					$language_file_contents .= '$_LANG[\'{'.$section_file_name.'}{'.md5($value2).'}\'] = \''.$value2.'\';'."\n";
			}*/
			////////////////////////////////////////////////////////////////////////////////////////////////////

		} //end foreach

		#d($match);
		////////////////////////////////////////////////////////////////////////////////////////////////////
		//o singura data populez fisierul de limba cu variabilele din fisiere
		/*$file_write = dirname(__FILE__)."/../translations/lang_en.php";
		$handle = fopen($file_write, 'w') or die("can't open file");
		fwrite($handle, $language_file_contents);
		fclose($handle);*/
		////////////////////////////////////////////////////////////////////////////////////////////////////
		$_LANG  = @$_LANG;
		// se verifica in fisierele de limba daca exista traducerile si la alea care exista le afisam
		foreach ($match as $key => $value) 
		{			
			foreach ($value as $key2 => $value2) 
			{
				$key3 = '{'.$value['section_file_name'].'}{'.md5($value2).'}';
				
				if (is_numeric($key2)) 
				{
					$value3 = @$_LANG[$key3];
					$match2[$value['section_file_name']][$key2]['text_from_files'] = $value2;
					$match2[$value['section_file_name']][$key2]['text_from_lang_file'] = LcpTools::stripslashes( preg_replace('#<br\s*/?>#i', '', $value3) );
				} 
				else 
					$match2[$value['section_file_name']][$key2] = $value2;
			}
		}
		return $match2;
		#$this->smarty->assign("sections", $match2);
	}


	public function getIdByIso($iso_code)
	{
		$id_lang = '';
		foreach ($this->lcp_session['languages'] as $key => $value)
		{
			if ($iso_code == $value['iso_code'])
			{
				$id_lang = $value['id_lang'];
				break;
			}
		}
		return $id_lang;
	}

	public function saveTranslations($data)
	{
		if (!empty($data['language_variables']))
		{
			$language_file_contents = '<?php '."\n";

			foreach ($data['section_file_name'] as $key => $value) 
			{
				$section_file_name          = $value;
				$section_text_from_files    = $data['section_text_from_files'][$key];

				$language_file_contents .= '$_LANG[\'{'.$section_file_name.'}{'.md5($section_text_from_files).'}\'] = \'';
				if ($value == 'hook/translations.js.tpl')
				{
					$text = str_replace(array("\n", "\r"), ' ', $data['language_variables'][$key]);
					$text = addslashes($text);
					$language_file_contents .= nl2br($text);
				}
				else
				{
					$text = addslashes($data['language_variables'][$key]);
					$language_file_contents .= nl2br($text);
				}
				$language_file_contents .= '\';'."\n";
			} 

			if (($handle = fopen(dirname(__FILE__).'/../translations/lang_'.$data['iso_code'].'.php', 'w')) !== false) 
			{ 
				fwrite($handle, $language_file_contents);
				fclose($handle);
			}

			return true;
		}
		else
			return false;

	}


	public function isDemo()
	{
		$is_demo = (stristr($_SERVER['SERVER_NAME'], 'prestashopaddonsmodules.com') || stristr($_SERVER['SERVER_NAME'], '4prestashop.com')) ? true : false;
		//$is_demo = ( stristr($_SERVER['SERVER_NAME'], 'prestashopaddonsmodules.com') || stristr($_SERVER['SERVER_NAME'], '4prestashop.com') ) ? false : true;
		
		return $is_demo;
	}


	public function getPSConfiguration()
	{
		$sql = 'SELECT * FROM '.$this->lcp_session['db_prefix'].'configuration';
		$configuration = LcpDb::getInstance()->executeS($sql);	

		$arr_info = array();
		foreach ($configuration as $value)
			$arr_info[$value['name']] = $value['value'];

		return $arr_info;
	}

	public function replaceParams($file_path, $params = '')
	{
		$file_content = LcpTools::file_get_contents($file_path);
	
		foreach($params as $key => $value)
			$file_content = str_replace($key, $value, $file_content);

		return $file_content;
	}


	public function sendMail($from, $to, $subject, $template_name, $params)
	{
		$ps_configuration = $this->getPSConfiguration();

		require_once dirname(__FILE__).'/../libraries/phpmailer/PHPMailerAutoload.php';
		$mail = new PHPMailer;

		$LcpIntegrationsSettings = new LcpIntegrationsSettings();
		$primary_settings = $LcpIntegrationsSettings->getIntegrationsSettings();


		//$mail->SMTPDebug = 3; 
		//is_SMTP
		//if ($ps_configuration['PS_MAIL_METHOD'] == 2)
		if ($primary_settings['send_emails_method'] == 'smtp' && $ps_configuration['PS_MAIL_METHOD'] == 2)
		{
			$mail->isSMTP();
			$mail->Host = $ps_configuration['PS_MAIL_SERVER'];
			$mail->SMTPAuth = true;
			$mail->Username = $ps_configuration['PS_MAIL_USER'];
			$mail->Password = $ps_configuration['PS_MAIL_PASSWD'];
			if (!empty($ps_configuration['PS_MAIL_SMTP_ENCRYPTION']) && $ps_configuration['PS_MAIL_SMTP_ENCRYPTION'] != 'off')
				$mail->SMTPSecure = LcpTools::strtolower($ps_configuration['PS_MAIL_SMTP_ENCRYPTION']);
			$mail->Port = $ps_configuration['PS_MAIL_SMTP_PORT'];

			$mail->SMTPOptions = array(
				'ssl' => array(
					'verify_peer' => false,
					'verify_peer_name' => false,
					'allow_self_signed' => true
				)
			);

		}			
		$mail->setFrom($from, '');
		
		if (is_array($to))
		{
			foreach($to as $value) 
				$mail->addAddress($value, '');
		}
		else
			$mail->addAddress($to, '');

		$mail->isHTML(true);
		$mail->Subject = $subject;
		$mail->Body    = $this->replaceParams(dirname(__FILE__).'/../mails/'.$this->lcp_session['iso_code'].'/'.$template_name, $params);
		#$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

		if(!$mail->send()) 
		{
			echo 'Message could not be sent: '.$mail->ErrorInfo;
			return false;
		} 
		else 
		{
			return true;
		    #echo 'Message has been sent';
		}

	}

	public function getShopEmail()
	{
		$ps_configuration = $this->getPSConfiguration();
		return $ps_configuration['PS_SHOP_EMAIL'];
	}


	public function getWhereEmailsGo($default = false)
	{
		$LcpIntegrationsSettings = new LcpIntegrationsSettings();
		$primary_settings = $LcpIntegrationsSettings->getIntegrationsSettings();

		$emails = array();
		if ($primary_settings['offline_messages_go_to_shop_email'] == 'Y')
			$emails[] = $this->getShopEmail();

		if ($primary_settings['offline_messages_go_to_all_employees'] == 'Y')
		{
			$result = LcpDb::getInstance()->executeS('SELECT email FROM `'.$this->lcp_session['db_prefix'].'employee` WHERE `active` = 1');
			foreach($result as $value)
				$emails[] = $value['email'];
		}

		if ($primary_settings['offline_messages_go_to_custom_emails'] == 'Y')
		{
			$emails_exp = explode(',', $primary_settings['offline_messages_go_to']);
			$emails = array_merge($emails, $emails_exp);
		}

		$emails_trimmed = array_map('trim', $emails);

		return array_unique($emails_trimmed);
	}



	public function clearDatabase($data)
	{
		$sql_array = array();
		$sql_execution = array();

		$from_date = date("Y-m-d", strtotime('- '.$data['from']));

		$sql_array[] = 'DELETE FROM `'.$this->lcp_session['db_prefix'].$this->name.'_threads` WHERE date_add > "'.$from_date.'";';
		$sql_array[] = 'DELETE FROM `'.$this->lcp_session['db_prefix'].$this->name.'_logs` WHERE date_add > "'.$from_date.'";';
		$sql_array[] = 'DELETE FROM `'.$this->lcp_session['db_prefix'].$this->name.'_messages` WHERE date_add > "'.$from_date.'";';
		$sql_array[] = 'DELETE FROM `'.$this->lcp_session['db_prefix'].$this->name.'_ratings` WHERE date_add > "'.$from_date.'";';
		$sql_array[] = 'DELETE FROM `'.$this->lcp_session['db_prefix'].$this->name.'_tickets` WHERE date_add > "'.$from_date.'";';
		$sql_array[] = 'DELETE FROM `'.$this->lcp_session['db_prefix'].$this->name.'_ticketreplyes` WHERE date_add > "'.$from_date.'";';
		$sql_array[] = 'DELETE FROM `'.$this->lcp_session['db_prefix'].$this->name.'_visitedpages` WHERE date_add > "'.$from_date.'";';
		#d($sql_array);

		foreach ($sql_array as $sql)
			$sql_execution[] = LcpDb::getInstance()->Execute($sql);	

		return true;
	}


	public function setFilePermissions()
	{
		$classes_folder = realpath(dirname(__FILE__));
		$module_folder = str_replace('/classes', '', $classes_folder);
		chmod($module_folder, 0755);
		chmod($module_folder.'/ajax.php', 0644);
		return true;
	}


	public function getTableColumnsNames($table_name)
	{
		$result = LcpDb::getInstance()->executeS('SHOW COLUMNS FROM '.$table_name.';');
		$arr_info = array();
		foreach($result as $value)
			$arr_info[] = $value['Field'];

		return $arr_info;
	}



	public function chatAcceptedFromClient($data = array())
	{
		$LcpOnlineusers = new LcpOnlineusers();
		$LcpLogs = new LcpLogs();
		$LcpThreads = new LcpThreads();

		$data['type'] = 'External';
		$data['log_message'] = 'Chat-Request accepted by (Client).';
		$data['thread_details'] = $LcpThreads->updateThread($data['id_thread'], array(
			'action' => 'chatAcceptedFromClient',
			'awaiting_response_from_staff' => 'Y',
			'in_chat' => 'Y',
			'is_archive' => 'N',
		));
		$data['id_staffprofile'] = $data['thread_details']['id_staffprofile'];

		$LcpOnlineusers->addOnlineUser($data);

		$LcpLogs->addLog($data);

		return $data;
	}


	public function chatAcceptedFromStaff($data = array())
	{
		$LcpOnlineusers = new LcpOnlineusers();
		$LcpLogs = new LcpLogs();
		$LcpThreads = new LcpThreads();

		$data['id_staffprofile'] = $this->id_staffprofile;
		$data['type'] = 'External';
		$data['log_message'] = 'Chat-Request accepted by (Staff).';
		
		$LcpThreads->updateThread($data['id_thread'], array(
			'id_staffprofile' => $data['id_staffprofile'],
			'action' => 'chatAcceptedFromStaff',
			'awaiting_response_from_staff' => 'Y',
			'internal' => $data['internal'],
			'in_chat' => 'Y',
			'is_archive' => 'N',
		)); 

		$LcpOnlineusers->addOnlineUser($data);

		$LcpLogs->addLog($data);

		$data['opened_threads'] = array_merge($LcpThreads->getThreads('Y'), $LcpThreads->getThreads('P'), $LcpThreads->getThreads('N', false, true));

		return $data;
	}

	public function chatDeniedFromClient($data = array())
	{
		$LcpOnlineusers = new LcpOnlineusers();
		$LcpLogs = new LcpLogs();
		$LcpThreads = new LcpThreads();

		$data['log_message'] = 'Chat-Request denied by (Client).'; 
		$data['thread_details'] = $LcpThreads->updateThread($data['id_thread'], array(
			'action' => 'chatDeniedFromClient',
			'awaiting_response_from_staff' => 'N',
			'in_chat' => 'N',
			'is_archive' => 'Y',
		)); #$this->closeFileThread($thread_details[0]['id_thread'], $data);
		$data['id_staffprofile'] = $data['thread_details']['id_staffprofile'];

		$LcpLogs->addLog($data);

		// DELETE ONLINE USER
		LcpDb::getInstance()->Execute('DELETE FROM '.$this->lcp_session['db_prefix'].$this->name.'_onlineusers WHERE id_visitor = "'.pSQL($data['id_visitor']).'" AND type = "External"');

		return $data;

	}


	public function chatClosedFromStaff($data = array())
	{
		$LcpOnlineusers = new LcpOnlineusers();
		$LcpLogs = new LcpLogs();
		$LcpThreads = new LcpThreads();

		$data['thread_details'] = $LcpThreads->updateThread($data['id_thread'], array(
			'id_staffprofile' => (int)$this->id_staffprofile,
			'action' => 'chatClosedFromStaff',
			'awaiting_response_from_staff' => 'N',
			'internal' => pSQL($data['internal']),
			'in_chat' => 'N',
			'is_archive' => 'Y',
		));
		$data['log_message'] = 'Chat-Request closed by (Staff).';
		$data['id_staffprofile'] = $data['thread_details']['id_staffprofile'];

		$LcpLogs->addLog($data);

		$LcpOnlineusers->removeExternalByIdVisitor($data['id_visitor']);

		return $data;
	}


	public function chatClosedFromClient($data = array())
	{
		$LcpOnlineusers = new LcpOnlineusers();
		$LcpLogs = new LcpLogs();
		$LcpThreads = new LcpThreads();

		$data['thread_details'] = $LcpThreads->updateThread($data['id_thread'], array(
			'action' => 'chatClosedFromClient',
			'awaiting_response_from_staff' => 'N',
			'in_chat' => 'N',
			'is_archive' => 'Y',
		));
		$data['log_message'] = 'Chat-Request closed by '.pSQL($data['thread_details']['name']).' (Client).';
		$data['id_staffprofile'] = $data['thread_details']['id_staffprofile'];

		$LcpLogs->addLog($data);

		// delete the user
		$LcpOnlineusers->removeExternalByIdVisitor($data['id_visitor']);
		#LcpDb::getInstance()->Execute('DELETE FROM '.$this->lcp_session['db_prefix'].$this->name.'_onlineusers WHERE id_visitor = "'.pSQL($data['id_visitor']).'" AND type = "External"');
	
		return $data;
	}
	
	public function chatRequestFromStaff($data = array())
	{
		$LcpOnlineusers = new LcpOnlineusers();
		$LcpLogs = new LcpLogs();
		$LcpThreads = new LcpThreads();

		$data['action'] = 'chatRequestFromStaff';
		$data['in_chat'] = 'P';
		$data['chat_request_from'] = 'Staff';
		$data['awaiting_response_from_staff'] = 'N';
		$data['messages'] = $this->l('Chat invitation from staff');
		$data['is_archive'] = 'N';
		$data['id_staffprofile'] = $this->id_staffprofile;
		$data['log_message'] = 'Chat-Request from (Staff).';

		$id_thread = $LcpThreads->checkIfVisitorIdInThread($data['id_visitor']);
		$data['thread_details'] = ($id_thread == false) ? $LcpThreads->addThread($data) : $LcpThreads->updateThread($id_thread, $data);

		$LcpLogs->addLog($data);

		return $data;
	}


	public function chatRequestFromStaffToStaff($data = array())
	{
		$LcpOnlineusers = new LcpOnlineusers();
		$LcpLogs = new LcpLogs();
		$LcpStaffprofiles = new LcpStaffprofiles();
		$LcpThreads = new LcpThreads();

		$visitor_id_staff_profile = str_replace('id_staffprofile:', '', $data['id_visitor']);
		$staffprofile_details = $LcpStaffprofiles->getStaffProfileByIdStaffProfile($visitor_id_staff_profile);
		$data['action'] = 'chatRequestFromStaffToStaff';
		$data['in_chat'] = 'Y';
		$data['chat_request_from'] = 'Staff';
		$data['awaiting_response_from_staff'] = 'N';
		$data['messages'] = $this->l('Chat invitation from staff to staff');
		$data['is_archive'] = 'N';
		$data['name'] = 'Staff: '.$staffprofile_details['firstname'].' '.$staffprofile_details['lastname'];
		$data['id_staffprofile'] = $this->id_staffprofile;
		$data['log_message'] = 'Chat request from staff to staff';

		$id_thread = $LcpThreads->checkIfVisitorIdInThread($data['id_visitor']);
		$data['thread_details'] = ($id_thread == false) ? $LcpThreads->addThread($data) : $LcpThreads->updateThread($id_thread, $data);

		$LcpLogs->addLog($data);

		return $data;
	}

	public function getDbSession()
	{
		$ps_version = (file_exists(dirname(__FILE__).'/../../../app/config/parameters.php')) ? '1.7' : '1.6';

		if ($ps_version == '1.7') 
		{
			$defines = include dirname(__FILE__).'/../../../app/config/parameters.php';
			$db_prefix = $defines['parameters']['database_prefix'];
		}
		else
		{
			require_once dirname(__FILE__).'/../../../config/settings.inc.php';
			$db_prefix = _DB_PREFIX_;
		}

		$result = LcpDb::getInstance()->executeS('SELECT * FROM `'.$db_prefix.$this->name.'_onlinevisitors` WHERE ip = "'.LcpTools::getRemoteAddr().'" LIMIT 1');
		#d($result);
		#d(objectToArray(LcpTools::jsonDecode($result[0]['session'])));
		if ($result)
			return objectToArray(LcpTools::jsonDecode($result[0]['session']));
	}

	public function chatRequestFromClient($data = array())
	{
		$LcpAutoreplyMessages = new LcpAutoreplyMessages();
		$LcpOnlineusers = new LcpOnlineusers();
		$LcpLogs = new LcpLogs();
		$LcpOnlinevisitors = new LcpOnlinevisitors();
		$LcpThreads = new LcpThreads();
		$LcpIntegrationsSettings = new LcpIntegrationsSettings();

		$primary_settings = $LcpIntegrationsSettings->getIntegrationsSettings();

		//daca force online este yes si nu exista niciun memmbru online atunci trimit email catre offlinemessagesgoto
		$internal_users = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_onlineusers` lou WHERE lou.type = "Internal"');
		$chat_status = empty($internal_users) ? 'offline' : 'online';

		$data['action'] = 'chatRequestFromClient';
		$data['in_chat'] = 'P';
		$data['chat_request_from'] = 'Client';
		$data['awaiting_response_from_staff'] = 'Y';
		$data['id_staffprofile'] = $LcpOnlineusers->getMostAvailableStaffMemberId($data['id_department']);
		$data['messages'] = $data['question'];
		$data['is_archive'] = 'N';
		$data['log_message'] = 'Chat-Request from (Client).';

		$LcpOnlinevisitors->updateVisitor($data['id_visitor'], array(
			'name' => $data['name'], 
			'email' => $data['email'], 
			'phone' => $data['phone']
		));

		$id_thread = $LcpThreads->checkIfVisitorIdInThread($data['id_visitor']);
		$data['thread_details'] = ($id_thread == false) ? $LcpThreads->addThread($data) : $LcpThreads->updateThread($id_thread, $data);

		// add autoreply message
		if ($primary_settings['autoreply_messages'] == 'Y')
			$LcpAutoreplyMessages->addAutoreplyMessage($data['thread_details']['id_thread']);

		// daca statusul e offline si exista force online
		if ($chat_status == 'offline' && $primary_settings['force_online'] == 'Y')
		{
			$params = array(
				'{name}' => $data['name'],
				'{email}' => $data['email'],
				'{phone}' => $data['phone'],
				'{department}' => $data['department'],
				'{question}' => mb_convert_encoding($data['question'], "auto"),
				'{current_url}' => $data['current_url'],
				'{ip_address}' => pSQL($this->ip),
			);
				
			$subject = $this->l('Livechat: someone is trying to enter the chat and all staff members are offline (force online mode):').' '.$data['email'];
			return $this->sendMail($this->getShopEmail(), $this->getWhereEmailsGo(), $subject, 'lcp_offline_message.html', $params);
		}

		$LcpLogs->addLog($data);

		return $data;
	}

	


	public function transferVisitor($data = array())
	{
		if (!empty($data['id_visitor']) && !empty($data['id_staffprofile_destination']))
		{
			$LcpLogs = new LcpLogs();
			$LcpThreads = new LcpThreads();
			$LcpOnlineusers = new LcpOnlineusers();

			$data['id_staffprofile'] = $data['id_staffprofile_destination'];

			$data['thread_details'] = $LcpThreads->updateThread($data['id_thread'], array(
				'id_staffprofile' => (int)$data['id_staffprofile_destination'],
				'action' => 'chatRequestFromClient',
				'awaiting_response_from_staff' => 'Y',
				'in_chat' => 'P',
			));

			$data['log_message'] = 'Chat-Transfer to another staff (Staff).';

			// DELETE ONLINE USER
			$LcpOnlineusers->removeExternalByIdVisitor($data['id_visitor']);
			#LcpDb::getInstance()->Execute('DELETE FROM '.$this->lcp_session['db_prefix'].$this->name.'_onlineusers WHERE id_visitor = "'.pSQL($data['id_visitor']).'" AND type = "External"');	

			$LcpLogs->addLog($data);

			return true;
		}
		else
			return false;
	}




	public function getGeoTracking($ip='')
	{
		if (empty($ip))
			$ip = $this->ip;

		require_once dirname(__FILE__).'/../libraries/geoplugin/geoplugin.class.php';

		$geoplugin = new geoPlugin();
		$geoplugin->locate($ip);

		$city = empty($geoplugin->city) ? 'unknown' : $geoplugin->city;
		$country = empty($geoplugin->countryName) ? 'unknown' : $geoplugin->countryName;

		if ($country != 'unknown')
		{
			if ($city != 'unknown')
				$coordinates_precision = 7;
			else
				$coordinates_precision = 2;
		}
		else
			$coordinates_precision = 1;

		$tracking_info = array(
			'city' => $city,
			'country' => $country,
			'latitude' => number_format($geoplugin->latitude, $coordinates_precision, '.', ''),
			'longitude' => number_format($geoplugin->longitude, $coordinates_precision, '.', '')
		);

		return $tracking_info;
	}


	


	public function replaceVars($template, $variables = array())
	{
		$this->replace_vars = $variables;
		$template           = preg_replace_callback('/{(?P<tag>[^}]+)}/', '$this->replaceCallback', $template);

		return $template;
	}

	public function replaceCallback($matches)
	{
		$tag = $matches['tag'];
		return (isset($this->replace_vars['{'.$tag.'}'])) ? $this->replace_vars['{'.$tag.'}'] : '{'.$tag.'}';
	}


	public function getCustomerDetails($id_customer)
	{
		$customer = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].'customer` c LEFT JOIN `'.$this->lcp_session['db_prefix'].'address` a ON (c.`id_customer` = a.`id_customer`) WHERE c.`id_customer` = "'.pSQL($id_customer).'" LIMIT 1');
		if ($customer)
			return $customer[0];
		return false;
	}





	public function fillGridDataTables($type, $data = array())
	{ 
		$db = '';		

		include('libraries/datatables/Editor-1.9.1/lib/DataTables.php');

			if ($type == 'departments')
			{
				//$editor = DataTables\Editor::inst( $db, $this->lcp_session['db_prefix'].$this->name.'_departments',  'id_department');
				return DataTables\Editor::inst( $db, $this->lcp_session['db_prefix'].$this->name.'_departments', 'id_department')->fields(
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_departments.id_department' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_departments.position' )->validator( 'Validate::numeric' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_departments.status' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_departments.name' )->validator( 'Validate::notEmpty' )
					)
					->on( 'preRemove', function ( $editor, $id, $values ) {
						// On remove, the sequence needs to be updated to decrement all rows beyond the deleted row. Get the current reading order by id (don't use the submitted value in case of a multi-row delete).
						$order = $editor->db()->select( $this->lcp_session['db_prefix'].$this->name.'_departments', $this->lcp_session['db_prefix'].$this->name.'_departments.position', array($this->lcp_session['db_prefix'].$this->name.'_departments.id_department' => $id) )->fetch();
				 
						$editor->db()
							->query( 'update', $this->lcp_session['db_prefix'].$this->name.'_departments' )
							->set( $this->lcp_session['db_prefix'].$this->name.'_departments.position', $this->lcp_session['db_prefix'].$this->name.'_departments.position-1', false )
							->where( $this->lcp_session['db_prefix'].$this->name.'_departments.position', $order[$this->lcp_session['db_prefix'].$this->name.'_departments.position'], '>' )
							->exec();
					} )
					->process( $data )->json();
			}
			elseif ($type == 'triggers')
			{
				$datatable = DataTables\Editor::inst( $db, $this->lcp_session['db_prefix'].$this->name.'_triggers', 'id_trigger')->fields(
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_triggers.id_trigger' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_triggers.type' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_triggers.name' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_triggers.delay' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_triggers.visitor_page_url_contains' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_triggers.staff_name' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_triggers.trigger_message' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_triggers.status' )->validator( 'Validate::notEmpty' )
					)->process( $data )->json();

				#d($data);
/*				if (!empty($data['action']))
				{
					if ($data['action'] == 'remove')
					{
						$id_row = key($data['data']);
						$sql = 'DELETE FROM '.$this->lcp_session['db_prefix'].$this->name.'_triggerconditions WHERE id_trigger = "'.pSQL($data['data'][$id_row][$this->lcp_session['db_prefix'].$this->name.'_triggers']['id_trigger']).'"';
						LcpDb::getInstance()->Execute($sql);
						$sql = 'DELETE FROM '.$this->lcp_session['db_prefix'].$this->name.'_triggeractions WHERE id_trigger = "'.pSQL($data['data'][$id_row][$this->lcp_session['db_prefix'].$this->name.'_triggers']['id_trigger']).'"';
						LcpDb::getInstance()->Execute($sql);
					}
				}*/

				return $datatable;
			}
			elseif ($type == 'staffprofiles')
			{
				return DataTables\Editor::inst( $db, $this->lcp_session['db_prefix'].$this->name.'_staffprofiles', 'id_staffprofile')->fields(
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_staffprofiles.id_staffprofile' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_staffprofiles.is_active' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].'employee.firstname' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].'employee.lastname' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_staffprofiles.avatar' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_staffprofiles.departments' )->validator( 'Validate::notEmpty' )->getFormatter( 

							function ( $val, $data, $opts ) { // from server for client
									
									$departments_names = '';
									$departments_ids_array = @explode(',', $val);

									foreach ($departments_ids_array as $value)
									{
										$department_name = LcpDb::getInstance()->executeS('SELECT name FROM `'.$this->lcp_session['db_prefix'].'livechatpro_departments` ld WHERE ld.id_department = "'.pSQL($value).'"');
										if (!empty($department_name))
											$departments_names .= $department_name[0]['name'].',';
									}
									return LcpTools::substr(trim($departments_names), 0, -1);
								
								} )->setFormatter( 
							
							function ( $val, $data, $opts ) { // from client for server

									$departments_ids = '';
									$departments_names_array = @explode(',', $val);

									foreach ($departments_names_array as $value)
									{
										$department_id = LcpDb::getInstance()->executeS('SELECT id_department FROM `'.$this->lcp_session['db_prefix'].'livechatpro_departments` ld WHERE ld.name = "'.pSQL($value).'"');
										if (!empty($department_id))
											$departments_ids .= $department_id[0]['id_department'].',';
									}
									return LcpTools::substr(trim($departments_ids), 0, -1);
								} ),
						//Field::inst( $this->lcp_session['db_prefix'].$this->name.'_departments.name' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_staffprofiles.welcome_message' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_staffprofiles.signature' )->validator( 'Validate::notEmpty' )
					)->leftJoin( $this->lcp_session['db_prefix'].'employee', $this->lcp_session['db_prefix'].'employee.id_employee', '=', $this->lcp_session['db_prefix'].$this->name.'_staffprofiles.id_employee' )->process( $data )->json();
			}
			elseif ($type == 'predefinedmessages')
			{
				return DataTables\Editor::inst( $db, $this->lcp_session['db_prefix'].$this->name.'_predefinedmessages', 'id_predefinedmessage')->fields(
					DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_predefinedmessages.id_predefinedmessage' )->validator( 'Validate::notEmpty' ),
					DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_predefinedmessages.position' )->validator( 'Validate::numeric' ),
					DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_predefinedmessages.title' )->validator( 'Validate::notEmpty' ),
					DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_predefinedmessages.message' )->validator( 'Validate::notEmpty' ),
					DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_predefinedmessages.last_update' )->validator( 'Validate::notEmpty' )
					)
					->on( 'preRemove', function ( $editor, $id, $values ) {
						// On remove, the sequence needs to be updated to decrement all rows beyond the deleted row. Get the current reading order by id (don't use the submitted value in case of a multi-row delete).
						$order = $editor->db()->select( $this->lcp_session['db_prefix'].$this->name.'_predefinedmessages', $this->lcp_session['db_prefix'].$this->name.'_predefinedmessages.position', array($this->lcp_session['db_prefix'].$this->name.'_predefinedmessages.id_predefinedmessage' => $id) )->fetch();
				 
						$editor->db()
							->query( 'update', $this->lcp_session['db_prefix'].$this->name.'_predefinedmessages' )
							->set( $this->lcp_session['db_prefix'].$this->name.'_predefinedmessages.position', $this->lcp_session['db_prefix'].$this->name.'_predefinedmessages.position-1', false )
							->where( $this->lcp_session['db_prefix'].$this->name.'_predefinedmessages.position', $order[$this->lcp_session['db_prefix'].$this->name.'_predefinedmessages.position'], '>' )
							->exec();
					} )
					->process( $data )->json();
			}
			elseif ($type == 'autoreplymessages')
			{
				return DataTables\Editor::inst( $db, $this->lcp_session['db_prefix'].$this->name.'_autoreplymessages', 'id_autoreplymessage')->fields(
					DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_autoreplymessages.id_autoreplymessage' )->validator( 'Validate::notEmpty' ),
					DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_autoreplymessages.position' )->validator( 'Validate::numeric' ),
					DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_autoreplymessages.title' )->validator( 'Validate::notEmpty' ),
					DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_autoreplymessages.message' )->validator( 'Validate::notEmpty' ),
					DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_autoreplymessages.last_update' )->validator( 'Validate::notEmpty' )
					)
					->on( 'preRemove', function ( $editor, $id, $values ) {
						// On remove, the sequence needs to be updated to decrement all rows beyond the deleted row. Get the current reading order by id (don't use the submitted value in case of a multi-row delete).
						$order = $editor->db()->select( $this->lcp_session['db_prefix'].$this->name.'_autoreplymessages', $this->lcp_session['db_prefix'].$this->name.'_autoreplymessages.position', array($this->lcp_session['db_prefix'].$this->name.'_autoreplymessages.id_autoreplymessage' => $id) )->fetch();
				 
						$editor->db()
							->query( 'update', $this->lcp_session['db_prefix'].$this->name.'_autoreplymessages' )
							->set( $this->lcp_session['db_prefix'].$this->name.'_autoreplymessages.position', $this->lcp_session['db_prefix'].$this->name.'_autoreplymessages.position-1', false )
							->where( $this->lcp_session['db_prefix'].$this->name.'_autoreplymessages.position', $order[$this->lcp_session['db_prefix'].$this->name.'_autoreplymessages.position'], '>' )
							->exec();
					} )
					->process( $data )->json();
			}
			elseif ($type == 'onlinevisitors')
			{
				return DataTables\Editor::inst( $db, $this->lcp_session['db_prefix'].$this->name.'_onlinevisitors', 'id_visitor')->fields(
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_onlinevisitors.id_visitor' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_onlinevisitors.name' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_onlinevisitors.email' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_onlinevisitors.phone' )->validator( 'Validate::notEmpty' ),
						//DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_onlinevisitors.company' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_onlinevisitors.country' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_onlinevisitors.city' )->validator( 'Validate::notEmpty' ),
						//DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_onlinevisitors.province' )->validator( 'Validate::notEmpty' ),
						//DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.in_chat' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_onlinevisitors.language' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_onlinevisitors.visits' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_onlinevisitors.current_page' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_onlinevisitors.host' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_onlinevisitors.ip' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_onlinevisitors.browser' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_onlinevisitors.timezone' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_onlinevisitors.resolution' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_onlinevisitors.online_time' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_onlinevisitors.referrer' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_onlinevisitors.page_count' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_onlinevisitors.os' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_onlinevisitors.last_visit' )->validator( 'Validate::notEmpty' )
					)->process( $data )->json();
			}
			elseif ($type == 'archive')
			{
				return DataTables\Editor::inst( $db, $this->lcp_session['db_prefix'].$this->name.'_threads', 'id_thread')->fields(
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.id_thread' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.date_add' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.id_chat' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.name' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.internal' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_departments.name' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.email' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.phone' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.company' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.language' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.country' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.ip' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.host' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.duration' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.log_entries' )->validator( 'Validate::notEmpty' )
					)->leftJoin( $this->lcp_session['db_prefix'].$this->name.'_departments', $this->lcp_session['db_prefix'].$this->name.'_departments.id_department', '=', $this->lcp_session['db_prefix'].$this->name.'_threads.id_department' )->process( $data )->json();
			}
			elseif ($type == 'visitorarchive')
			{
				$LcpOnlinevisitors = new LcpOnlinevisitors();
				$ip = $LcpOnlinevisitors->getVisitorIpById($data['id_visitor']);

				return DataTables\Editor::inst( $db, $this->lcp_session['db_prefix'].$this->name.'_threads', 'id_thread')->fields(
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.id_thread' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.id_visitor' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.date_add' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.id_chat' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.name' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.internal' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_departments.name' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.email' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.phone' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.company' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.language' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.country' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.ip' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.host' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.duration' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_threads.log_entries' )->validator( 'Validate::notEmpty' )
					)->leftJoin( $this->lcp_session['db_prefix'].$this->name.'_departments', $this->lcp_session['db_prefix'].$this->name.'_departments.id_department', '=', $this->lcp_session['db_prefix'].$this->name.'_threads.id_department' )->where( $this->lcp_session['db_prefix'].$this->name.'_threads.ip', @$ip )->process( $data )->json();
			}
			elseif ($type == 'messages')
			{
				return DataTables\Editor::inst( $db, $this->lcp_session['db_prefix'].$this->name.'_messages', 'id_message')->fields(
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_messages.id_message' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_messages.date_add' )->validator( 'Validate::notEmpty'),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_messages.name' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_messages.email' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_messages.phone' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_messages.department' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_messages.question' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_messages.ip' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_messages.status' )->validator( 'Validate::notEmpty' )
					)->process( $data )->json();
			}
			elseif ($type == 'tickets' || $type == 'customertickets')
			{
				if ($type == 'customertickets')
				{
				$id_customer = @$data['id_customer'];
				$datatable = DataTables\Editor::inst( $db, $this->lcp_session['db_prefix'].$this->name.'_tickets', 'id_ticket')->fields(
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_tickets.id_ticket' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_tickets.id_employee' )->options( DataTables\Editor\Options::inst()->table( $this->lcp_session['db_prefix'].'employee' )->value( 'id_employee' )->label( array( 'id_employee', 'firstname', 'lastname' ) )->render( function ( $row ) { return '#'.$row['id_employee'].' - '.$row['firstname'].' '.$row['lastname']; } )),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_tickets.id_staffprofile' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_tickets.id_customer' )->options( DataTables\Editor\Options::inst()->table( $this->lcp_session['db_prefix'].'customer' )->value( 'id_customer' )->label( array( 'id_customer', 'firstname', 'lastname' ) )->render( function ( $row ) { return '#'.$row['id_customer'].' - '.$row['firstname'].' '.$row['lastname']; } ))->validator( 'Validate::notEmpty' ),
						//DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_tickets.id_department' )->options( $this->lcp_session['db_prefix'].$this->name.'_departments', 'id_department', 'name' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_tickets.subject' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_tickets.last_update' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_tickets.priority' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_tickets.status' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_tickets.date_add' )->validator( 'Validate::notEmpty'),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_departments.name' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].'employee.id_employee' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].'employee.firstname' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].'employee.lastname' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].'customer.id_customer' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].'customer.firstname' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].'customer.lastname' )
					)->leftJoin( $this->lcp_session['db_prefix'].$this->name.'_departments', $this->lcp_session['db_prefix'].$this->name.'_departments.id_department', '=', $this->lcp_session['db_prefix'].$this->name.'_tickets.id_department' )->leftJoin( $this->lcp_session['db_prefix'].'employee', $this->lcp_session['db_prefix'].'employee.id_employee', '=', $this->lcp_session['db_prefix'].$this->name.'_tickets.id_employee' )->leftJoin( $this->lcp_session['db_prefix'].'customer', $this->lcp_session['db_prefix'].'customer.id_customer', '=', $this->lcp_session['db_prefix'].$this->name.'_tickets.id_customer' )->where( $this->lcp_session['db_prefix'].$this->name.'_tickets.id_customer', @$id_customer )->process( $data )->json();
				}
				else
				{
				$datatable = DataTables\Editor::inst( $db, $this->lcp_session['db_prefix'].$this->name.'_tickets', 'id_ticket')->fields(
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_tickets.id_ticket' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_tickets.id_employee' )->options( DataTables\Editor\Options::inst()->table( $this->lcp_session['db_prefix'].'employee' )->value( 'id_employee' )->label( array( 'id_employee', 'firstname', 'lastname' ) )->render( function ( $row ) { return '#'.$row['id_employee'].' - '.$row['firstname'].' '.$row['lastname']; } )),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_tickets.id_staffprofile' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_tickets.id_customer' )->options( DataTables\Editor\Options::inst()->table( $this->lcp_session['db_prefix'].'customer' )->value( 'id_customer' )->label( array( 'id_customer', 'firstname', 'lastname' ) )->render( function ( $row ) { return '#'.$row['id_customer'].' - '.$row['firstname'].' '.$row['lastname']; } ))->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_tickets.id_department' )->options( $this->lcp_session['db_prefix'].$this->name.'_departments', 'id_department', 'name' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_tickets.subject' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_tickets.last_update' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_tickets.priority' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_tickets.status' )->validator( 'Validate::notEmpty' ),
						//DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_tickets.date_add' )->validator( 'Validate::dateFormat', array('format'  => DataTables\Editor\Format::DATE_ISO_8601,'message' => 'Please enter a date in the format yyyy-mm-dd') )->getFormatter( 'Format::date_sql_to_format', DataTables\Editor\Format::DATE_ISO_8601 )->setFormatter( 'Format::date_format_to_sql', DataTables\Editor\Format::DATE_ISO_8601 ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_tickets.date_add' )->validator( 'Validate::notEmpty'),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_departments.name' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].'employee.id_employee' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].'employee.firstname' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].'employee.lastname' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].'customer.id_customer' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].'customer.firstname' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].'customer.lastname' )
					)->leftJoin( $this->lcp_session['db_prefix'].$this->name.'_departments', $this->lcp_session['db_prefix'].$this->name.'_departments.id_department', '=', $this->lcp_session['db_prefix'].$this->name.'_tickets.id_department' )->leftJoin( $this->lcp_session['db_prefix'].'employee', $this->lcp_session['db_prefix'].'employee.id_employee', '=', $this->lcp_session['db_prefix'].$this->name.'_tickets.id_employee' )->leftJoin( $this->lcp_session['db_prefix'].'customer', $this->lcp_session['db_prefix'].'customer.id_customer', '=', $this->lcp_session['db_prefix'].$this->name.'_tickets.id_customer' )->process( $data )->json();
				}


				if (!empty($data['action']))
				{
					$LcpTickets = new LcpTickets();

					if ($data['action'] == 'remove')
					{
						$id_row = key($data['data']);
						$id_ticket = $data['data'][$id_row][$this->lcp_session['db_prefix'].$this->name.'_tickets']['id_ticket'];
						$LcpTickets->removeReplyByIdTicket($id_ticket);
					}
					elseif ($data['action'] == 'create')
					{
						
						$id_ticket = $LcpTickets->getLastTicketId();
						if (!empty($data['data'][0][$this->lcp_session['db_prefix'].$this->name.'_tickets']['id_employee']))
						{
							$LcpStaffprofiles = new LcpStaffprofiles();
							$id_employee = $data['data'][0][$this->lcp_session['db_prefix'].$this->name.'_tickets']['id_employee'];
							$staffprofile_details = $LcpStaffprofiles->getStaffProfileByIdEmployee($id_employee);
							$id_staffprofile = $staffprofile_details['id_staffprofile'];
						}
						else
							$id_staffprofile = 0;

						$id_customer = $data['data'][0][$this->lcp_session['db_prefix'].$this->name.'_tickets']['id_customer'];
						$message = $data['data'][0]['message'];

						$LcpTickets->updateTicket(array('id_ticket' => $id_ticket, 'id_staffprofile' => $id_staffprofile, 'date_add' => date('Y-m-d H:i:s', time())));

						$LcpTickets->addTicketReply(array(
								'id_ticket' => (int)$id_ticket,
								'id_staffprofile' => (int)$id_staffprofile,
								'id_customer' => $id_customer,
								'reply_from' => $data['data'][0]['reply_from'],
								'message' => $message,
							));
						
					}
				}

				return $datatable;

			}
			elseif ($type == 'visitormessages')
			{
				$LcpOnlinevisitors = new LcpOnlinevisitors();
				$ip = $LcpOnlinevisitors->getVisitorIpById($data['id_visitor']);

				return DataTables\Editor::inst( $db, $this->lcp_session['db_prefix'].$this->name.'_messages', 'id_message')->fields(
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_messages.id_message' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_messages.id_visitor' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_messages.date_add' )->validator( 'Validate::notEmpty'),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_messages.name' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_messages.email' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_messages.phone' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_messages.department' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_messages.question' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_messages.ip' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_messages.status' )->validator( 'Validate::notEmpty' )
					)->where( $this->lcp_session['db_prefix'].$this->name.'_messages.ip', @$ip )->process( $data )->json();
			}
			elseif ($type == 'ratings')
			{
				return DataTables\Editor::inst( $db, $this->lcp_session['db_prefix'].$this->name.'_ratings', 'id_rating')->fields(
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_ratings.id_rating' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_ratings.politness' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_ratings.qualification' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_ratings.date_add' )->validator( 'Validate::notEmpty'),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_ratings.internal' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_ratings.name' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_ratings.email' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_ratings.company' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_ratings.comment' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_ratings.status' )->validator( 'Validate::notEmpty' )
					)->process( $data )->json();
			}
			elseif ($type == 'visitorratings')
			{
				return DataTables\Editor::inst( $db, $this->lcp_session['db_prefix'].$this->name.'_ratings', 'id_rating')->fields(
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_ratings.id_rating' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_ratings.id_visitor' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_ratings.politness' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_ratings.qualification' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_ratings.date_add' )->validator( 'Validate::notEmpty'),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_ratings.internal' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_ratings.name' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_ratings.email' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_ratings.company' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_ratings.comment' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_ratings.status' )->validator( 'Validate::notEmpty' )
					)->where( $this->lcp_session['db_prefix'].$this->name.'_ratings.id_visitor', @$data['id_visitor'] )->process( $data )->json();
			}
			elseif ($type == 'logs')
			{
				return DataTables\Editor::inst( $db, $this->lcp_session['db_prefix'].$this->name.'_logs', 'id_log')->fields(
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_logs.id_log' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_logs.date_add' )->validator( 'Validate::notEmpty'),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_logs.message' )->validator( 'Validate::notEmpty' )
					)->process( $data )->json();
			}
			elseif ($type == 'visitorlogs')
			{
				return DataTables\Editor::inst( $db, $this->lcp_session['db_prefix'].$this->name.'_logs', 'id_log')->fields(
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_logs.id_log' )->validator( 'Validate::notEmpty' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_logs.id_visitor' ),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_logs.date_add' )->validator( 'Validate::notEmpty'),
						DataTables\Editor\Field::inst( $this->lcp_session['db_prefix'].$this->name.'_logs.message' )->validator( 'Validate::notEmpty' )
					)->where( $this->lcp_session['db_prefix'].$this->name.'_logs.id_visitor', @$data['id_visitor'] )->process( $data )->json();
			}
		
	}




	public function fillGrid($type)
	{
		if ($type == 'departments')
			$sql = 'SELECT * FROM '.$this->lcp_session['db_prefix'].$this->name.'_departments ld WHERE 1 ORDER BY ld.id_department ASC';
		elseif ($type == 'staffprofiles')
			$sql = 'SELECT * FROM '.$this->lcp_session['db_prefix'].'employee e LEFT JOIN `'.$this->lcp_session['db_prefix'].$this->name.'_staffprofiles` lsp ON (e.`id_employee` = lsp.`id_employee`) WHERE 1 ORDER BY e.id_employee ASC';
		elseif ($type == 'visitors')
			$sql = 'SELECT * FROM '.$this->lcp_session['db_prefix'].$this->name.'_onlinevisitors lov WHERE 1 ORDER BY lov.id_visitor ASC';
		elseif ($type == 'archive')
			$sql = 'SELECT * FROM '.$this->lcp_session['db_prefix'].$this->name.'_threads lt WHERE 1 GROUP BY lt.ip ORDER BY lt.id_thread ASC';
		elseif ($type == 'messages')
			$sql = 'SELECT * FROM '.$this->lcp_session['db_prefix'].$this->name.'_messages lm WHERE 1 ORDER BY lm.id_message ASC';
		elseif ($type == 'ratings')
			$sql = 'SELECT * FROM '.$this->lcp_session['db_prefix'].$this->name.'_ratings lr WHERE 1 ORDER BY lr.id_rating ASC';
		elseif ($type == 'logs')
			$sql = 'SELECT * FROM '.$this->lcp_session['db_prefix'].$this->name.'_logs ll WHERE 1 ORDER BY ll.id_log ASC';

		$result = LcpDb::getInstance()->executeS($sql);

		if ($type == 'staffprofiles')
		{
			$arr_info = array();
			foreach ($result as $value)
			{
				if (empty($value['departments']))
					$value['departments'] = 1;

				$departments = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].$this->name.'_departments` ld WHERE ld.id_department IN ('.pSQL($value['departments']).')');

				$value['departments_names'] = '';

				foreach ($departments as $value2)
					$value['departments_names'] .= $value2['name'].', ';

				$value['departments_names'] = LcpTools::substr(trim($value['departments_names']), 0, -1);

				$arr_info[] = $value;

			}
			$result = $arr_info;

		}

		return LcpTools::jsonEncode($result);
	}

	public function getEmployeeById($id_employee, $active_only = false)
	{
		$result = LcpDb::getInstance()->executeS('SELECT * FROM `'.$this->lcp_session['db_prefix'].'employee` WHERE `id_employee` = '.(int)$id_employee.' '.($active_only ? ' AND `active` = 1' : ''));
		
		if ($result)
			return $result[0];
		else
			return false;
			return false;
	}






} // end class


?>