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
 
	chatRequestFromStaffToStaff
	chatRequestFromStaff
	chatRequestFromClient
	chatAcceptedFromStaff
	chatAcceptedFromClient
	chatDeniedFromClient
	chatMessageFromStaff
	chatMessageFromClient
	chatClosedFromStaff
	chatClosedFromClient
	changeStaffStatus

 */

#error_reporting(E_ALL ^ (E_NOTICE | E_WARNING | E_DEPRECATED));
#if(session_id() == '' || session_status() == PHP_SESSION_NONE) 
	#call_user_func('session_start');

header('Access-Control-Allow-Origin: *');
ini_set('max_execution_time', '2880');

require_once (dirname(__FILE__).'/classes/Lcp.php'); 
$Lcp = new Lcp();

$type = LcpTools::isSubmit('type') ? LcpTools::getValue('type') : false;
$filename = __FILE__; # pathinfo(__FILE__, PATHINFO_FILENAME);
$data = LcpTools::getValue('data');
// pentru menuitems si promptmessages
$Lcp->smarty->assign('iso_code', $Lcp->lcp_session['iso_code']);

if ($type != 'frontChat' && $type != 'adminChat' && $type != 'newChatAlert') 
{
	if (LcpTools::isSubmit('token')) 
	{
		if (md5('livechatpro') != LcpTools::getValue('token'))
			die('Invalid Token!');
	} 
	else 
		die('Invalid Token!');
}

switch ($type) 
{
	case 'departments':
	case 'staffprofiles':
	case 'predefinedmessages':
	case 'autoreplymessages':
	case 'onlinevisitors':
	case 'archive':
	case 'visitorarchive':
	case 'messages':
	case 'tickets':
	case 'customertickets':
	case 'visitormessages':
	case 'ratings':
	case 'visitorratings':
	case 'logs':
	case 'visitorlogs':
	case 'triggers':
		$response = $Lcp->fillGridDataTables($type, $_POST);
		break;

	case 'syncStaffProfiles':
		$LcpStaffprofiles = new LcpStaffprofiles();
		$response = $LcpStaffprofiles->syncStaffProfiles();
		die($response);

	case 'transferVisitor':
		$response = $Lcp->transferVisitor($data);
		die(LcpTools::jsonEncode($response));


	case 'getSettings':
		$LcpSettings = new LcpSettings();
		$response = $LcpSettings->getSettings();
		die(LcpTools::jsonEncode($response));

	case 'getIntegrationsSettings':
		$LcpIntegrationsSettings = new LcpIntegrationsSettings();
		$response = $LcpIntegrationsSettings->getIntegrationsSettings();
		die(LcpTools::jsonEncode($response));

	case 'showMenuItemDialog':
		#$Lcp->smarty->error_reporting = E_ALL & ~E_NOTICE;
		$LcpSettings = new LcpSettings();
		$Lcp->smarty->assign(array(
			'button_icons' => $Lcp->getButtonIcons(),
			'module_path' => $Lcp->lcp_session['_path'],
			'languages' => $Lcp->lcp_session['languages'],
			'active_integrations' => $LcpSettings->getActiveIntegrations(),
		));
		
	die($Lcp->fetch(dirname(__FILE__).'/views/templates/admin/ajax.dialog_add_edit_menuitem.tpl'));

	case 'showVisitorDetails':
		$LcpOnlinevisitors = new LcpOnlinevisitors();
		$visitor_details = $LcpOnlinevisitors->showVisitorDetails($data);		

		$Lcp->smarty->assign(array(
			'visitor_details' => $visitor_details,
		));

		die($Lcp->fetch(dirname(__FILE__).'/views/templates/admin/ajax.visitor_details.tpl'));

	case 'showVisitorVisitedPagesHistory':
		$LcpOnlinevisitors = new LcpOnlinevisitors();
		$visited_pages = $LcpOnlinevisitors->showVisitorVisitedPagesHistory($data);

		$Lcp->smarty->assign(array(
			'visited_pages' => $visited_pages,
		));

		die($Lcp->fetch(dirname(__FILE__).'/views/templates/admin/ajax.visitor_visited_pages_history.tpl'));

	case 'showVisitorGeoTracking':
		$LcpOnlinevisitors = new LcpOnlinevisitors();
		$LcpOnlinevisitors->showVisitorGeoTracking($data);	
		die($Lcp->fetch(dirname(__FILE__).'/views/templates/admin/ajax.visitor_geotracking.tpl'));	

	case 'showOnlineInternalUsers':
		$LcpOnlineusers = new LcpOnlineusers();
		$response = $LcpOnlineusers->showOnlineInternalUsers($data);
		die($response);

	case 'addRating':
		$LcpRatings = new LcpRatings();
		$response = $LcpRatings->addRating($data);
		die('001');

	case 'getRating':
		$LcpRatings = new LcpRatings();
		$response = $LcpRatings->getRating($data);
		die(LcpTools::jsonEncode($response));

	case 'replyToMessage':
		$LcpMessages = new LcpMessages();
		$response = $LcpMessages->replyToMessage($data, $Lcp->lcp_session);
		die(LcpTools::jsonEncode($response));

	case 'getMessage':
		$LcpMessages  = new LcpMessages();
		$response = $LcpMessages->getMessage($data);
		die(LcpTools::jsonEncode($response));

	case 'getTicket':
		$LcpTickets = new LcpTickets();
		$LcpDepartments = new LcpDepartments();

		$Lcp->smarty->assign(array(
			'departments' => $LcpDepartments->getDepartments(),
			'ticket_details' => $LcpTickets->getTicket($data)
		));

		if ($data['from'] == 'Customer') $response = $Lcp->fetch(dirname(__FILE__).'/views/templates/front/ajax.ticket_details.tpl');
		else $response = $Lcp->fetch(dirname(__FILE__).'/views/templates/admin/ajax.ticket_details.tpl');
		die($response);

	case 'getPredefinedMessage':
		$LcpPredefinedmessages = new LcpPredefinedmessages();
		$response = $LcpPredefinedmessages->getPredefinedMessage($data);
		die(LcpTools::jsonEncode($response));

	case 'getPromptMessage':

		$LcpPromptMessages  = new LcpPromptMessages();
		$response = $LcpPromptMessages->getPromptMessage($data['id']);
		die(LcpTools::jsonEncode($response));

		case 'getMenuItem':
		$LcpMenuItems  = new LcpMenuItems();
		$response = $LcpMenuItems->getMenuItem($data['id']);
		die(LcpTools::jsonEncode($response));

	case 'deletePromptMessage':
		$LcpPromptMessages  = new LcpPromptMessages();
		$response = $LcpPromptMessages->deletePromptMessage($data['id']);
		$Lcp->smarty->assign(array('promptmessages' => $LcpPromptMessages->getPromptMessages(true)));
		die($Lcp->fetch(dirname(__FILE__).'/views/templates/admin/ajax.prompt_messages.tpl'));

	case 'removeMenuItemByIntegration':
		$LcpMenuItems = new LcpMenuItems();
		$response = $LcpMenuItems->removeMenuItemByIntegration($data['integration_name']);
		$Lcp->smarty->assign(array('menuitems' => $LcpMenuItems->getMenuItems(true)));
		die($Lcp->fetch(dirname(__FILE__).'/views/templates/admin/ajax.menu_items.tpl'));

	case 'deleteMenuItem':
		$LcpMenuItems = new LcpMenuItems();
		$response = $LcpMenuItems->deleteMenuItem($data['id']);
		$Lcp->smarty->assign(array('menuitems' => $LcpMenuItems->getMenuItems(true)));
		die($Lcp->fetch(dirname(__FILE__).'/views/templates/admin/ajax.menu_items.tpl'));

	case 'changePromptMessageStatus':
		$LcpPromptMessages  = new LcpPromptMessages();
		$response = $LcpPromptMessages->changePromptMessageStatus($data['id'], $data['enabled']);
		$Lcp->smarty->assign(array('promptmessages' => $LcpPromptMessages->getPromptMessages(true)));
		die($Lcp->fetch(dirname(__FILE__).'/views/templates/admin/ajax.prompt_messages.tpl'));

	case 'changeMenuItemShowInProduct':
		$LcpMenuItems  = new LcpMenuItems();
		$response = $LcpMenuItems->changeMenuItemShowInProduct($data['id'], $data['show_in_product']);
		$Lcp->smarty->assign(array('menuitems' => $LcpMenuItems->getMenuItems(true)));
		die($Lcp->fetch(dirname(__FILE__).'/views/templates/admin/ajax.menu_items.tpl'));

	case 'changeMenuItemShowInMenu':
		$LcpMenuItems  = new LcpMenuItems();
		$response = $LcpMenuItems->changeMenuItemShowInMenu($data['id'], $data['show_in_menu']);
		$Lcp->smarty->assign(array('menuitems' => $LcpMenuItems->getMenuItems(true)));
		die($Lcp->fetch(dirname(__FILE__).'/views/templates/admin/ajax.menu_items.tpl'));


	case 'changePromptMessagesPositions':
		$LcpPromptMessages  = new LcpPromptMessages();
		$response = $LcpPromptMessages->changePromptMessagesPositions($data);
		$Lcp->smarty->assign(array('promptmessages' => $LcpPromptMessages->getPromptMessages(true)));
		die($Lcp->fetch(dirname(__FILE__).'/views/templates/admin/ajax.prompt_messages.tpl'));

	case 'changeMenuItemsPositions':
		$LcpMenuItems  = new LcpMenuItems();
		$response = $LcpMenuItems->changeMenuItemsPositions($data);
		$Lcp->smarty->assign(array(
			'menuitems' => $LcpMenuItems->getMenuItems(true),
		));
		die($Lcp->fetch(dirname(__FILE__).'/views/templates/admin/ajax.menu_items.tpl'));

	case 'addTrigger':
		$LcpTriggers = new LcpTriggers();
		$response = $LcpTriggers->addTrigger($data);
		die('002');

	case 'addMessage':
		$LcpMessages  = new LcpMessages();
		$response = $LcpMessages->addMessage($data);
		die('002');

	case 'addPromptMessage':
		$LcpPromptMessages  = new LcpPromptMessages();
		$response = $LcpPromptMessages->addPromptMessage($data);
		$Lcp->smarty->assign(array(
			'promptmessages' => $LcpPromptMessages->getPromptMessages(true),
		));
		die($Lcp->fetch(dirname(__FILE__).'/views/templates/admin/ajax.prompt_messages.tpl'));

	case 'addMenuItem':
		$LcpMenuItems = new LcpMenuItems();
		$response = $LcpMenuItems->addMenuItem($data);
		$Lcp->smarty->assign(array(
			'menuitems' => $LcpMenuItems->getMenuItems(true), 
		));
		//d($LcpMenuItems->getMenuItems(true));
		die($Lcp->fetch(dirname(__FILE__).'/views/templates/admin/ajax.menu_items.tpl'));

	case 'updateMenuItem':
		$LcpMenuItems  = new LcpMenuItems();
		#d($Lcp->lcp_session);
		$response = $LcpMenuItems->updateMenuItem($data);
		$Lcp->smarty->assign(array(
			'menuitems' => $LcpMenuItems->getMenuItems(true),
		));
		die($Lcp->fetch(dirname(__FILE__).'/views/templates/admin/ajax.menu_items.tpl'));

	case 'updatePromptMessage':
		$LcpPromptMessages  = new LcpPromptMessages();
		$response = $LcpPromptMessages->updatePromptMessage($data);
		$Lcp->smarty->assign(array(
			'promptmessages' => $LcpPromptMessages->getPromptMessages(true),
		));
		die($Lcp->fetch(dirname(__FILE__).'/views/templates/admin/ajax.prompt_messages.tpl'));

	case 'clearDatabase':
		$response = $Lcp->clearDatabase($data);
		die('003');

	case 'saveIpsBlacklist':
		$LcpBannedIps = new LcpBannedIps();
		$response = $LcpBannedIps->saveIpsBlacklist($data);
		die('004');


	case 'saveIntegrationsSettings':
		$LcpIntegrationsSettings = new LcpIntegrationsSettings();
		$result = $LcpIntegrationsSettings->saveIntegrationsSettings($data);
		if ($result === true) 
			$response = array(
				'success' => true,
				'response' => '005',
			);
		elseif ($result == 'ERROR_DEMO_MODE') 
			$response = array(
				'success' => false,
				'response' => '006',
			);
		die(LcpTools::jsonEncode($response));

	case 'saveSettings':
		$LcpSettings = new LcpSettings();
		$result = $LcpSettings->saveSettings($data);
		if ($result === true) 
			$response = array(
				'success' => true,
				'response' => '005',
			);
		elseif ($result == 'ERROR_DEMO_MODE') 
			$response = array(
				'success' => false,
				'response' => '006',
			);
		die(LcpTools::jsonEncode($response));


	case 'getTranslations':
		$Lcp->getTranslations($data);
		die($Lcp->fetch(dirname(__FILE__).'/views/templates/admin/ajax.translations.tpl'));

	case 'saveTranslations':
		$result = $Lcp->saveTranslations($data);
		$response = array(
			'success' => $result,
		);
		die(LcpTools::jsonEncode($response));

	case 'updateMessage':
		$LcpMessages = new LcpMessages();
		$response = $LcpMessages->updateMessage($data);
		die('013');

	case 'updateTicket':
		$LcpTickets = new LcpTickets();
		$response = $LcpTickets->updateTicket($data);
		die('014');

	case 'addTicketReply':
		$LcpTickets = new LcpTickets();
		$response = $LcpTickets->addTicketReply($data);
		die('015');	

	case 'updateRating':
		$LcpRatings = new LcpRatings();
		$response = $LcpRatings->updateRating($data);
		die('016');

	case 'getThread':
		$LcpThreads = new LcpThreads();
		$response = $LcpThreads->getThread($data['id_thread']);
		die(LcpTools::jsonEncode($response));

	case 'whatsappInvitation':
		if (!empty($data['id_visitor'])) { $t = 'id_visitor'; $id = $data['id_visitor']; }
		else { $t = 'id_customer'; $id = $data['id_customer']; }
		$res = $Lcp->whatsappInvitation($id, $t);
		$response = array(
			'success' => true,
			'response' => $res,
		);

		die(LcpTools::jsonEncode($response));

	case 'chatRequestFromStaffToStaff':
		$res = $Lcp->chatRequestFromStaffToStaff($data);
		$response = array(
			'success' => true,
			'response' => $res,
		);

		die(LcpTools::jsonEncode($response));

	case 'chatAcceptedFromStaff':
		$res = $Lcp->chatAcceptedFromStaff($data);

		$response = array(
			'success' => true,
			'response' => $res,
		);
		
		die(LcpTools::jsonEncode($response));
	
	case 'chatAcceptedFromClient':
		$server_data = $Lcp->chatAcceptedFromClient($data);
		$response = array(
			'success' => true,
		);
		die(LcpTools::jsonEncode($response));

	case 'chatDeniedFromClient':
		$server_data = $Lcp->chatDeniedFromClient($data);
		$response = array('success' => true);
		die(LcpTools::jsonEncode($response));

	case 'chatClosedFromStaff':
		$Lcp->chatClosedFromStaff($data);
		$response = array(
			'success' => true,
		);
		die(LcpTools::jsonEncode($response));

	case 'chatMessageFromStaff':
		$LcpThreads = new LcpThreads();
		$LcpThreads->chatMessageFromStaff($data);
		$response = array('success' => true);
		die(LcpTools::jsonEncode($response));

	case 'chatMessageFromClient':
		$LcpThreads = new LcpThreads();
		$server_data = $LcpThreads->chatMessageFromClient($data);
		$response = array('success' => true);
		die(LcpTools::jsonEncode($response));

	case 'chatRequestFromStaff':
		$res = $Lcp->chatRequestFromStaff($data);
		$response = array(
			'success' => true,
			'response' => $res,
		);
		die(LcpTools::jsonEncode($response));

	case 'chatRequestFromClient':
		$server_data = $Lcp->chatRequestFromClient($data);
		$response = array(
			'success' => true,
			'response' => $server_data,
		);
		die(LcpTools::jsonEncode($response));

	case 'chatClosedFromClient':
		$server_data = $Lcp->chatClosedFromClient($data);
		$response = array('success' => true);
		die(LcpTools::jsonEncode($response));

	case 'changeStaffStatus':
		$LcpOnlineusers = new LcpOnlineusers();
		$res = $LcpOnlineusers->changeStaffStatus($data);
		//d($Lcp->lcp_session);
		if ($res === false)
			$success = false;
		else 
			$success = true;

		$response = array(
			'success' => $success,
			'response' => $res,
		);
		die(LcpTools::jsonEncode($response));

	case 'syncOnlineUsers':
		$LcpOnlineusers = new LcpOnlineusers();
		$res = $LcpOnlineusers->syncOnlineUsers($data);
		
		$response = array(
			'success' => true,
			'response' => $res,
		);
		die(LcpTools::jsonEncode($response));
	break;
	
	case 'syncChatMessages':
		$res = $Lcp->syncChatMessages($data);

		$response = array(
			'success' => true,
			'response' => $res,
		);
		die(LcpTools::jsonEncode($response));
	break;

	case 'frontChat':
		die($Lcp->frontChat());
	break;

	case 'adminChat':
		die($Lcp->adminChat());
	break;

	case 'newChatAlert':
		die('You have new incoming chat request!');
	default:
		break;
}

?>