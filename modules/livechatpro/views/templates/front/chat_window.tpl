{*
* ProQuality (c) All rights reserved.
*
* DISCLAIMER
*
* Do not edit, modify or copy this file.
* If you wish to customize it, contact us at addons4prestashop@gmail.com.
*
* @author    Andrei Cimpean (ProQuality) <addons4prestashop@gmail.com>
* @copyright 2015-2019 ProQuality
* @license   Do not edit, modify or copy this file
*}
{assign var=template value="`$smarty.current_dir`\\`$smarty.template`"}

<!DOCTYPE HTML>
<html lang="en">
	<head>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta charset="UTF-8"> 
		<script type="text/javascript">
		var lcp_triggers = JSON.parse('{$triggers_json}'),
			lcp_departments = JSON.parse('{$departments_json}'),
			lcp_module_path = '{$module_path}',
			lcp_module_url = '{$module_url}',
			lcp_ajax_token = '{$ajax_token}',
			lcp_captcha = '{$captcha}',
			lcp_init = 'front',
			lcp_emoticons = JSON.parse('{$emoticons_json}'),
			lcp_id_customer = '{$id_customer}',
			lcp_primary_settings = JSON.parse('{$primary_settings_json}'),
			lcp_settings = JSON.parse('{$settings_json}');
		</script>
		{$media|escape:'quotes':'UTF-8'}
	</head>
	<body style="margin: 0px; padding: 0px; overflow: hidden;">	
	
		<audio id="newchat" src=""></audio>
		<audio id="newmessage" src=""></audio>

		<div id="dialog_chat_invitation" title="{lang s='Invitation'}" style="display:none; text-align: center; z-index: 9999 !important;">
			<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
				<img id="invitation_avatar_img" border="0" src="{$module_path|escape:'quotes':'UTF-8'}views/img/avatars/sample-40x40.png">
				<br>
				{lang s='You have been invited to chat!'}
			</div>
		</div>
			
			<div style="
				visibility: hidden;
				{if $primary_settings.chat_type == 'Slide'}
					display: block; 
					color: #000000 !important;
					background-color: #dddddd !important;
					border-radius:5px;
					bottom: 0px;
					position: absolute;
				{else}
					display: block; 
					color: #000000 !important;
					background-color: #dddddd !important;
					border-radius:5px;
				{/if}
				" class="row" id="chat_div">
			
			<div style="display: table;
				color: #000000 !important; 
				background-color: #dddddd !important;
				border-top-left-radius:5px;
				border-top-right-radius:5px;
				vertical-align: middle;
				margin: 0px;
				padding: 0px;
				width: 100%;
				" id="chat_header_table" class="row lcp blink-container">
				<div style="margin: 11px 2px 0px 70px; display: table-cell;" id="lcp_status_bubble" class="offline_status_bubble pull-left"></div>
				<div style="cursor: hand; cursor: pointer; display: table-cell;" id="header_message_td" class="pull-left"></div>
				<div onclick="closeChat(this)" style="line-height: 30px; cursor: hand; cursor: pointer; width: 16px; display: table-cell" title="Close" class="fa fa-times-circle pull-right" id="close_chat"></div>
				<div style="line-height: 30px; width: 16px; display: table-cell;" class="fa fa-pencil blinker pull-right" id="message_status_icon"></div>
			</div>
			<div id="subheader_shopinfo" style="cursor: hand; cursor: pointer;">
				<div id="subheader_logo">
					<img id="subheader_logo_img" src="{$module_path|escape:'quotes':'UTF-8'}views/img/avatars/{$primary_settings.shop_avatar|escape:'quotes':'UTF-8'}">
				</div>
				<div id="subheader_text"></div>
			</div>
			
			<div class="clearboth"></div>
		<div id="chat_inner_table" style="display: block;">
			<!-- BEGIN before_chat_div -->
			<div id="before_chat_div" style="display: block; margin: 0px 10px;">
				<div id="welcome_message_tr" style="margin: 10px 0px;">
					<span id="welcome_message_span"></span>
				</div>
				<div class="lcp validateTips" id="error_tr" style="display: none;">
					{lang s='All form fields are required'}
				</div>
				<div class="" id="name_field_tbody" style="margin: 5px 0px; display: block; width: 100%;">
					<input class="lcp form-control formfield" type="text" name="lcp_name" id="lcp_name" value="" placeholder="{lang s='Your name'}" style="width: 100%;">
				</div>
				<div class="" id="email_field_tbody" style="margin: 5px 0px; display: block; width: 100%;">
					<input class="lcp form-control formfield" type="text" name="lcp_email" id="lcp_email" value="" placeholder="{lang s='E-mail'}" style="width: 100%;">
				</div>
				<div class="" id="phone_field_tbody" style="margin: 5px 0px; display: block; width: 100%;">
					<input class="lcp form-control formfield" type="text" name="lcp_phone" id="lcp_phone" value="" placeholder="{lang s='Phone'}" style="width: 100%;">
				</div>
				<div class="" id="department_field_tbody" style="margin: 5px 0px; display: block; width: 100%;">
					<select class="lcp formfield " name="departments" id="departments" style="width: 100%;"></select>
				</div>
				<div class="" id="question_field_tbody" style="margin: 5px 0px; display: block; width: 100%;">
					<textarea class="lcp form-control formfield" rows="3" name="lcp_question" id="lcp_question" placeholder="{lang s='Question'}" style="width: 100%;"></textarea>
				</div>
				<div class="" id="captcha_field_tbody" style="text-align: center; margin: 5px 0px; display: block; width: 100%;">
					<input class="lcp form-control formfield" type="text" name="lcp_captcha" id="lcp_captcha" value="" placeholder="*{lang s='Captcha'}" style="width: 100%;">
					<img src="{$captcha.image_src|default:''|escape:'quotes':'UTF-8'}" style="margin-top: 10px;">
				</div>
				
				<div class="row-centered" style="margin: 5px 0px;">
					<a onclick="leaveMessage(this)" href="javascript:{}" name="leave_message" id="leave_message" class="lcp chat-button" style="display: inline-block; color: #000000 !important; background-color: #cccccc !important;"><span class="fa fa-envelope-o"></span>&nbsp;<span id="leave_message_span"></span></a>
					<a onclick="startChat(this)" href="javascript:{}" name="start_chat" id="start_chat" class="lcp chat-button" style="display: none; color: #000000 !important; background-color: #cccccc !important"><span class="fa fa-comment-o"></span>&nbsp;<span id="start_chat_span"></span></a>
				</div>
				
				
			</div> 
			<!-- END before_chat_div -->
			
			<!-- BEGIN start_chat  -->
			<div id="start_chat_div" style="display: none;">
			
				<div id="lcp_chat_wrapper" style="overflow-y: scroll; height: {math equation="x - y" x=$primary_settings.height y="160"}px !important; padding: 10px !important;">
					<div id="chat_accepted_by" style="display: none;"></div>
					<div id="chat_denied" style="display: none;">
						{lang s='The chat has been denied! Please reload the page to try again!'} <a href="javascript:location.reload();">{lang s='Reload page'}</a>
					</div>
					<div id="be_patient" style="display: none;">
						{lang s='A representative will be connected, please be patient.'}
					</div>
					<div id="lcp_content"></div>
				</div>
				
				<div onmouseleave="hideMenuEmoticons(this)" id="menu-emoticons" class="lcp panel" style="display: none;">
					<table border="0" width="100%" cellspacing="0" cellpadding="0" class="lcp emoticon-table">
					<tr>
					{section loop=$emoticons name=id}
					   <td align="center" style="text-align: center; width: 40px;">
					   	<input type="hidden" name="emoticon_code" id="emoticon_code_{$emoticons[id].id_emoticon|escape:'quotes':'UTF-8'}" value='{$emoticons[id].code|escape:'quotes':'UTF-8'}'>
					   	<img onclick="addEmoticon(this)" title='{$emoticons[id].code|escape:'quotes':'UTF-8'}' border="0" src="{$module_path|escape:'quotes':'UTF-8'}views/img/emoticons/{$emoticons[id].filename|escape:'quotes':'UTF-8'}" id="emoticon_img_{$emoticons[id].id_emoticon|escape:'quotes':'UTF-8'}" class="lcp emoticon-img"></td>
					   {if $smarty.section.id.iteration % 5 == 0}
					       </tr><tr>
					   {/if}
					{/section}
					</tr>
					</table> 
				</div>
			
			</div> <!-- END start_chat_div -->
			
			<div  id="chat_msg_textarea_div" style="display: none; width: 100%; ">
				<div class="row flex-container flex-space-between">
					<div style="padding: 5px;"><a onclick="toggleMenuEmoticons(this)" href="javascript:{}" name="show_hide_emoticons" id="show_hide_emoticons" class="lcp chat-button" style="color: #000000 !important; background-color: #cccccc !important;"><span class="icon-smile-o fa fa-smile-o"></span></a></div>
					<!-- <div style="padding: 5px;" id="visitors_can_upload_files_div"><input type="file" id="send_file_upload"></div> -->
					<div class="flex-grow" style="padding: 5px;"><input onfocus="setMessageStatusSeen(this)" onkeydown="sendMsgOnEnterKey(this)" class="lcp form-control formfield" type="text" name="msg" id="msg" placeholder="{lang s='message...'}" style="width: 100%"></div>
					<div style="padding: 5px;" id="display_display_send_button_div"><a onclick="sendMsg(this)" href="javascript:{}" name="send_msg_a" id="send_msg_a" class="lcp chat-button" style="color: #000000 !important; background-color: #cccccc !important;"><span class="icon-paper-plane-o fa fa-paper-plane-o"></span></a></div>
				</div>
				<div class="row flex-container flex-space-between">
					<div style="padding: 0px 5px; display: none;" id="staff_qualification_in_chat_div">
						<a onclick="addRating(this)" id="rate_small" class="lcp widget_bottom_buttons" href="javascript:{}">{lang s='Rate support:'}</a>&nbsp;<span class="pull-right" id="rating_td_small"></span>
					</div>
					<div style="padding: 0px 5px;" id="display_contact_form_link_div"><a href="{$contact_link}" class="lcp widget_bottom_buttons" target="_parent">{lang s='Send us email'}</a></div>
				</div>
			</div> 
			
			<div id="leave_message_div" style="display: block; margin: 0px 10px;">
				{lang s='Your message has been sent! We will get back to you as soon as possible. Thank you!'}
			</div>
			
		</div> <!-- END chat_inner_table --> 
	</div>


	</body>
</html>



<script type="text/javascript">
{literal}



function hideMenuEmoticons(_this)
{
	setTimeout(function()
	{
		var hovered = $(_this).find("li:hover").length;
		if ($(_this).is(':visible') && !hovered) $(_this).hide();
	}, 300);

}

function toggleMenuEmoticons(_this)
{
	var position = $('#' + $(_this).attr('id')).offset(); /*//console.log( position );*/
	var posX = position.left;
	var posY = position.top - $("#menu-emoticons").height() - 3;
	$("#menu-emoticons").toggle();
	$("#menu-emoticons").offset({left: posX,top: posY});
}

function addEmoticon(_this)
{
	var textarea_val = $('#msg').val();
	$('#msg').val('');
	$('#msg').val(textarea_val + $(_this).prev().val());
	$('#menu-emoticons').hide();
}


function closeChat(_this)
{
	/*if (lcp_chat_status == 'online')
	{
		var q = confirm(lcp.l("Are you sure you want to close the chat converstaion?"));
		if (q == false)
			return;
	}*/
	$('#livechatpro_iframe', window.parent.document).hide();

	if (lcp_chat_status == 'offline')
		return;

	//send message that the customer has left the chat conversation
	$('#msg').val(lcp.l('>>> SYSTEM: This visitor has left the chat!'));
	$('#send_msg_a').trigger('click');

	var data = {
		'id_visitor': lcp_id_visitor,
		'id_thread': lcp_id_thread,
	};

	var params = {
		'load': 'chatClosedFromClient',
		'divs': null,
		'async': false,
		'params':
		{
			'data': data,
		},
	};

	$("#start_chat_div").hide();
	$("#chat_msg_textarea_div").hide();
	$('#before_chat_div').show();
	try
	{
		clearInterval(blink_interval_id);
		$(".blink-container").removeClass("blink");
		delete blink_interval_id;
	}
	catch (e) {}

	lcp.connectionController(params, function(result) {});
}


function leaveMessage(_this)
{
	var name = $("#lcp_name"),
		email = $("#lcp_email"),
		phone = $("#lcp_phone"),
		/*department = $( "#department" ),*/
		question = $("#lcp_question"),
		captcha = $("#lcp_captcha"),
		all_fields = $([]).add(name).add(email).add(phone).add(question).add(captcha);

	all_fields.removeClass("ui-state-error");

	var valid = true;

	if (lcp_chat_status == 'offline')
	{
		if ($('#name_field_tbody').is(':visible') && lcp_primary_settings.name_field_offline_mandatory == 'Y') valid = valid && lcp.checkLength(name, lcp.l("name"), 3, 50);
		if ($('#email_field_tbody').is(':visible') && lcp_primary_settings.email_field_offline_mandatory == 'Y') valid = valid && lcp.checkLength(email, lcp.l("email"), 3, 50);
		if ($('#phone_field_tbody').is(':visible') && lcp_primary_settings.phone_field_offline_mandatory == 'Y') valid = valid && lcp.checkLength(phone, lcp.l("phone"), 3, 20);
		if ($('#question_field_tbody').is(':visible') && lcp_primary_settings.question_field_offline_mandatory == 'Y') valid = valid && lcp.checkLength(question, lcp.l("question"), 3, 500);
	}
	else
	{
		if ($('#name_field_tbody').is(':visible') && lcp_primary_settings.name_field_online_mandatory == 'Y') valid = valid && lcp.checkLength(name, lcp.l("name"), 3, 50);
		if ($('#email_field_tbody').is(':visible') && lcp_primary_settings.email_field_online_mandatory == 'Y') valid = valid && lcp.checkLength(email, lcp.l("email"), 3, 50);
		if ($('#phone_field_tbody').is(':visible') && lcp_primary_settings.phone_field_online_mandatory == 'Y') valid = valid && lcp.checkLength(phone, lcp.l("phone"), 3, 20);
		if ($('#question_field_tbody').is(':visible') && lcp_primary_settings.question_field_online_mandatory == 'Y') valid = valid && lcp.checkLength(question, lcp.l("question"), 3, 500);
	}

	if ($('#captcha_field_tbody').is(':visible')) valid = valid && lcp.checkCaptcha(captcha);

	if (valid)
	{
		var data = {
			'id_visitor': lcp_id_visitor,
			'name': $('#lcp_name').val(),
			'email': $('#lcp_email').val(),
			'phone': $('#lcp_phone').val(),
			'id_department': $('#departments').val(),
			'department': $('#departments').find('option:selected').text(),
			'question': $('#lcp_question').val(),
			'current_url': window.location.href,
		};
		var params = {
			'load': 'addMessage',
			'divs': null,
			'params':
			{
				'data': data,
			},
			'preloader':
			{
				'divs':
				{
					0: 'send_message_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			$('#lcp_name').val('');
			$('#lcp_email').val('');
			$('#lcp_phone').val('');
			$('#lcp_question').val('');
			alert(lcp.l('The message was succesfully sent!'));
		});
	}
	else
		$("#error_tr").show();

}


function startChat(_this)
{
	var name = $("#lcp_name"),
		email = $("#lcp_email"),
		phone = $("#lcp_phone"),
		/*department = $( "#department" ),*/
		question = $("#lcp_question"),
		captcha = $("#lcp_captcha"),
		all_fields = $([]).add(name).add(email).add(phone).add(question).add(captcha);
	
	all_fields.removeClass("ui-state-error");
	
	var valid = true;

	if (lcp_chat_status == 'offline')
	{
		if ($('#name_field_tbody').is(':visible') && lcp_primary_settings.name_field_offline_mandatory == 'Y') valid = valid && lcp.checkLength(name, lcp.l("name"), 3, 50);
		if ($('#email_field_tbody').is(':visible') && lcp_primary_settings.email_field_offline_mandatory == 'Y') valid = valid && lcp.checkLength(email, lcp.l("email"), 3, 50);
		if ($('#phone_field_tbody').is(':visible') && lcp_primary_settings.phone_field_offline_mandatory == 'Y') valid = valid && lcp.checkLength(phone, lcp.l("phone"), 3, 20);
		if ($('#question_field_tbody').is(':visible') && lcp_primary_settings.question_field_offline_mandatory == 'Y') valid = valid && lcp.checkLength(question, lcp.l("question"), 3, 500);
	}
	else
	{
		if ($('#name_field_tbody').is(':visible') && lcp_primary_settings.name_field_online_mandatory == 'Y') valid = valid && lcp.checkLength(name, lcp.l("name"), 3, 50);
		if ($('#email_field_tbody').is(':visible') && lcp_primary_settings.email_field_online_mandatory == 'Y') valid = valid && lcp.checkLength(email, lcp.l("email"), 3, 50);
		if ($('#phone_field_tbody').is(':visible') && lcp_primary_settings.phone_field_online_mandatory == 'Y') valid = valid && lcp.checkLength(phone, lcp.l("phone"), 3, 20);
		if ($('#question_field_tbody').is(':visible') && lcp_primary_settings.question_field_online_mandatory == 'Y') valid = valid && lcp.checkLength(question, lcp.l("question"), 3, 500);
	}

	if ($('#captcha_field_tbody').is(':visible')) valid = valid && lcp.checkCaptcha(captcha);

	if (valid)
	{
		$("#error_tr").hide();
		$("#before_chat_div").hide();
		$("#start_chat_div").show(); 
		$("#be_patient").show();
		
		var data = {
			'name': $('#lcp_name').val(),
			'email': $('#lcp_email').val(),
			'phone': $('#lcp_phone').val(),
			'department': $('#departments').val(),
			'question': $('#lcp_question').val(),
			'id_department': $('#departments').val(),
			'id_visitor': lcp_id_visitor,
		};

		var params = {
			'load': 'chatRequestFromClient',
			'divs': null,
			'params':
			{
				'data': data,
			},
		};


		if (lcp_primary_settings.browser_notifications_on_new_chat == 'Y')
		{
			// send notification
			lcp.sendNotification(
				lcp.l('Chat Request'), 
				lcp_module_path+'logo.png', 
				lcp.l('Incoming chat request from visitor!'),
				function(notification) {
					notification.onclick = function () {
						return; //window.open("http://");      
					};
				}, 5000);
		}

		lcp.connectionController(params, function(result) {}, true);	
	}
	else
		$("#error_tr").show();

}

function sendMsg(_this)
{
	var lcp_visitor_name = '';
	var visitor_name = (lcp_primary_settings.show_names == 'Y') ? '<b>('+lcp_visitor_name+')</b>' : '';
	var msg_time = (lcp_primary_settings.display_message_time == 'Y') ? lcp.getDateTime(false, false, false) : '';

			var html = '<div style="margin-right: 40px;" align="left"> \
						<table border="0" cellspacing="0" cellpadding="0"> \
							<tr>';
					if (lcp_primary_settings.show_avatars == 'Y')
					{
						html += '<td valign="top" style="width: 40px; height: 40px; vertical-align: top;"> \
									<img style="vertical-align: top;" border="0" src="' + lcp_module_path + 'views/img/avatars/sample-40x40.png" width="40" height="40"> \
								</td>';
					}
						html +=	'<td style="padding: 2px !important; width: 100%; text-align: left !important; border-radius: 5px !important; background-color: #'+ lcp_primary_settings.chat_bubble_client_background +' !important; color: #'+ lcp_primary_settings.chat_bubble_client_foreground +' !important;"> \
									'+ lcp.parseChatText($('#msg').val()) +' \
								</td> \
							</tr> \
							<tr> \
								<td style="text-align: right; color: #AAAAAA; font-size: x-small;" colspan="2">'+ lcp.l('Client') + ' '+ visitor_name + ': ' + msg_time +' <span class="fa fa-check-circle" style="'+((lcp_primary_settings.display_message_statuses_sent == 'Y' || lcp_primary_settings.display_message_statuses_delivered == 'Y') ? '' : 'display: none')+'"></span></td> \
							</tr> \
							</table> \
							</div>';

			$('#lcp_content').append(html);
			$('#lcp_chat_wrapper').scrollTop($('#lcp_chat_wrapper').prop('scrollHeight'));

			var data = {
				'msg': $('#msg').val(),
				'messages': html, //$('#content').html(),
				'id_visitor': lcp_id_visitor,
				'id_thread': lcp_id_thread,
			};

			var params = {
				'load': 'chatMessageFromClient',
				'divs': null,
				//'async': false,
				'params':
				{
					'data': data,
				},

			};
			$('#msg').val('');


			if (lcp_primary_settings.browser_notifications_on_new_message == 'Y')
			{
			// send notification
			lcp.sendNotification(
				lcp.l('Chat Message'), 
				lcp_module_path+'logo.png', 
				lcp.l('Incoming chat message from visitor!'),
				function(notification) {
					notification.onclick = function () {
						return; //window.open("http://");      
					};
				}, 5000);

			}

			lcp.connectionController(params, function(result) {}, true);	

}

function setMessageStatusSeen(_this)
{
	if (typeof(lcp_id_thread) != 'undefined' && $(_this).val() == '')
	{
		lcp_message_status = {
			'id_thread': lcp_id_thread,
			'customer': 'Seen',
		};
	}
}

function sendMsgOnEnterKey(_this)
{
	var keypressed = event.keyCode || event.which;
	if (keypressed == 13)
	{
		lcp_message_status = {
			'id_thread': lcp_id_thread,
			'customer': 'Sent',
		};

		$('#send_msg_a').trigger('click');
		return false;
	}
	else
	{
		if (typeof(lcp_id_thread) != 'undefined' )
		{
			lcp_message_status = {
				'id_thread': lcp_id_thread,
				'customer': 'Writing'
			};
		}
	}
}

function addRating(_this)
{
	if ($(_this).hasClass('chat-button-disabled')) 
		return false;
	
	var star_size = ($(_this).attr('id') == 'rate_small') ? 'small' : 'big';

	var data = {
		'id_thread': lcp_id_thread,
		'stars': lcp.getRatingStars(star_size),
		'comment': $('#rating_comment').val(),
	};
	var params = {
		'load': 'addRating',
		'divs': null,
		'params':
		{
			'data': data,
		},
		'preloader':
		{
			'divs':
			{
				0: 'rate_ajax_load_span',
			},
			'type': 2,
			'style': 3,
		}
	};
	$('#rating_comment').prop('disabled', true);
	$(_this).removeClass('chat-button');
	$(_this).addClass('chat-button-disabled');
	lcp.ajaxController(params, function(result)
	{
		alert(lcp.l('The rating was added'));
	});
}



$(document).ready(function()
{

	lcp.initUploadifive({
		'id_file_input': '#send_file_upload',
		'location': 'uploads',
	}, 
	function(data) 
	{
		var e = $.Event("keydown"); e.which = 13; e.keyCode = 13;

		if (lcp_init == 'front') 
			var lcp_msg_id = 'msg';
		else 
			var lcp_msg_id = 'msg_admin';

		$('#'+lcp_msg_id).val(lcp_module_url+"uploads/"+data).trigger(e);
	});


});
{/literal}
</script>