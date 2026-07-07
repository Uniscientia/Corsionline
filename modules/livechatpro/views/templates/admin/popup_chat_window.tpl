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
	<base target="_parent">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta charset="UTF-8"> 
	<script type="text/javascript">
	var lcp_ps_version = '{$ps_version}',
		lcp_module_name = '{$module_name}',
		lcp_module_path = '{$module_path}',
		lcp_module_url = '{$module_url}',
		lcp_ajax_token = '{$ajax_token}',
		lcp_staff_avatar = '{$staff_avatar}',
		lcp_employee_is_superadmin = '{$employee_is_superadmin}',
		lcp_http_or_https = '{$http_or_https}',
		lcp_init = 'back',
		lcp_db_prefix = '{$db_prefix}',
		lcp_id_staffprofile = '{$id_staffprofile}',
		lcp_iso_code = '{$iso_code}',
		lcp_employee_fullname = '{$employee_fullname}',
		lcp_grid_path = '{$module_url}ajax.php?token={$ajax_token}&type=',
		lcp_emoticons = JSON.parse('{$emoticons_json}'),
		lcp_primary_settings = JSON.parse('{$primary_settings_json}'),
		lcp_settings = JSON.parse('{$settings_json}');
	</script>
	{$media|escape:'quotes':'UTF-8'}
</head>
<body topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0" style="margin: 0px; padding: 0px;" bgcolor="#eff1f2">

<audio id="newchat" src=""></audio>
<audio id="newmessage" src=""></audio>

<span id="dialog_chat_window_ajax_load_span"></span>

<div id='content' class="bootstrap">

<div class="row">
	<div class="col-sm-4 col-md-3 col-lg-2" id="status_and_onlineusers" style="{if $settings.enable_standalone_integration == 'N'}display: none;{/if}">
		<div class="row lcp panel" style="padding: 5px !important;">
				<div class="lcp panel-head" style="line-height: 20px !important; display: table;">
					<div style="display: table-cell;">{lang s='Status:'}&nbsp;</div>
					<div style="display: table-cell; width: 100%; padding: 0px 5px !important;">
						<select name="status_select" id="status_select" class="form-control lcp formfield">
							<option value="Offline" style="color: #606060; background-color: white; font-weight: bolder; margin: 10px;" {if $staff_chat_status == 'offline'}selected{/if}>{lang s='Offline'}</option>
							<option value="Online" style="color: #3fc813; background-color: white; font-weight: bolder;  margin: 10px;" {if $staff_chat_status == 'online'}selected{/if}>{lang s='Online'}</option>
						</select>
					</div>
					<div style="display: table-cell; vertical-align: middle;">
						<span id="staff_status_ajax_load_span" class="pull-left"><img id="status_img" border="0" src="{$module_path|escape:'quotes':'UTF-8'}views/img/{if $staff_chat_status == 'online'}online{else}offline{/if}-ico.png"></span>
					</div>
				</div>
		</div>

		<div class="row lcp panel" style="{if $settings.enable_standalone_integration == 'N'}display: none;{/if}">
			<div id='online_users'>
				<span id="ajax_onlineusers_load_span"></span>
				<div id="ajax_onlineusers_div">
					
					<input type="hidden" name="lcp_online_users_count" id="lcp_online_users_count" value="">
					<div class="lcp panel-head border-bottom">{lang s='Online Users'} (<span id="lcp_onlineusers_count_span">0</span>) <span id="lcp_onlineusers_count_ajax_load_span" style="margin: 0px 5px;"></span></div>
					<div id="tabs-users">
						<ul>
							<li><a href="#tabs-users-external"><span class="badge" id="lcp_onlineusers_external_count_span">0</span> {lang s='External'}</a></li>
							<li><a href="#tabs-users-internal"><span class="badge" id="lcp_onlineusers_internal_count_span">0</span> {lang s='Internal'}</a></li>
						</ul>

						<div id="tabs-users-external">
							<table border="0" width="100%" cellspacing="0" cellpadding="0" class="table table-striped table-hover">
								<tbody id="lcp_onlineusers_external_tbody">
								</tbody>
							</table>
						</div>
						<div id="tabs-users-internal">
							<table border="0" width="100%" cellspacing="0" cellpadding="0" class="table table-striped table-hover">
								<tbody id="lcp_onlineusers_internal_tbody">
								</tbody>
							</table>
						</div>

					</div>

					
					
				</div>
			</div>
		</div>

	</div>

	<div class="col-sm-8 col-md-9 col-lg-10" style="{if $settings.enable_standalone_integration == 'N'}display: none;{/if}">
		<div class="row lcp panel">
			
			<div id="ajax_chats_div">
				
				<div class="row lcp panel-head border-bottom">{lang s='Chats'}</div>
						
				<div class="row">
					<div id="tabs-chat">
						<ul id="tabs-chat-ul"></ul>		
						<div id="tabs-chat-content"></div> <!-- end tabs-chat content -->
					</div> 
				</div> <!-- end row -->	

				<div class="cold-md-12" id="no_chats" style="text-align: center;">{lang s='There are not active chats!'}</div>
				
				<div class="row flex-container" id="ajax_chats_textarea_div" style="display: none; background-color: white; margin: 5px;">
					<div style="padding: 0px 5px;"><input type="text" name="msg_admin" id="msg_admin" value="" class="form-control fixed-width-xxl lcp formfield" placeholder="{lang s='message...'}"></div>
					<div style="padding: 0px 5px;"><a href="javascript:{}" name="send_msg_admin_a" id="send_msg_admin_a" class="lcp chat-button"><span class="icon-paper-plane-o fa fa-paper-plane-o"></span></a></div>
					<div style="padding: 0px 5px;"><a href="javascript:{}" name="show_hide_emoticons_admin" id="show_hide_emoticons_admin" class="lcp chat-button"><span class="icon-smile-o fa fa-smile-o"></span></a></div>
					<div style="padding: 0px 5px;"><input type="file" class="" id="send_file_upload" /></div>
					<div style="padding: 0px 5px;"><a href="javascript:{}" name="predefined_messages" id="predefined_messages" class="lcp chat-button" title="{lang s='Predefined messages'}"><span class="icon-keyboard-o fa fa-keyboard-o"></span> {lang s='Predefined messages'}</a></div>
					<div style="padding: 0px 5px;"><a href="javascript:{}" name="transfer_visitor" id="transfer_visitor" class="lcp chat-button" title="{lang s='Transfer visitor'}"><span class="icon-exchange fa fa-exchange"></span> {lang s='Transfer visitor'}</a></div>
				</div>

				<div id="tabs-visitor-details" style="display: none; margin: 5px;">
					{include file="$module_templates_back_dir/ajax.visitor_details.tpl"}
				</div>
				<div id="tabs-visitor-messages" style="display: none; margin: 5px;">
					{include file="$module_templates_back_dir/ajax.visitor_messages.tpl"}
				</div>
				<div id="tabs-visitor-visitedpageshistory" style="display: none; margin: 5px;">
					{include file="$module_templates_back_dir/ajax.visitor_visited_pages_history.tpl"}
				</div>
				<div id="tabs-visitor-archive" style="display: none; margin: 5px;">
					{include file="$module_templates_back_dir/ajax.visitor_archive.tpl"}
				</div>
				<div id="tabs-visitor-ratings" style="display: none; margin: 5px;">
					{include file="$module_templates_back_dir/ajax.visitor_ratings.tpl"}
				</div>
				<div id="tabs-visitor-logs" style="display: none; margin: 5px;">
					{include file="$module_templates_back_dir/ajax.visitor_logs.tpl"}
				</div>

			</div>

		</div>
	</div>


<div class="col-md-12">
	<div class="row lcp panel" id='statistics'>
		<div id="ajax_statistics_div">
			<div class="row lcp panel-head border-bottom">
				{lang s='Statistics'} <span id="statistics_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
			<div class="row" style="">
					<div id="tabs-statistics">
							<ul>
								<li><a id="tabs-visitors-a" href="#tabs-visitors"><span style="cursor: hand; cursor: pointer;">{lang s='Visitors online'} <!--(<span id="count_online_visitors_ajax_load_span">{* $count_online_visitors|escape:'quotes':'UTF-8' *}</span>) --></span></a><span id="online_visitors_ajax_load_span"></span></li>
								<li><a id="tabs-tickets-a" href="#tabs-tickets"><span style="cursor: hand; cursor: pointer;">{lang s='Helpdesk tickets'}</span></a><span id="tickets_ajax_load_span"></span></li>
								{if $settings.enable_standalone_integration == 'Y'}
								<li><a id="tabs-archive-a" href="#tabs-archive"><span style="cursor: hand; cursor: pointer;">{lang s='Chat history'}</span></a><span id="archive_ajax_load_span"></span></li>
								<li><a id="tabs-messages-a" href="#tabs-messages"><span style="cursor: hand; cursor: pointer;">{lang s='Offline messages'}</span></a><span id="messages_ajax_load_span"></span></li>
								<li><a id="tabs-ratings-a" href="#tabs-ratings"><span style="cursor: hand; cursor: pointer;">{lang s='Staff ratings'}</span></a><span id="ratings_ajax_load_span"></span></li>
								<li><a id="tabs-logs-a" href="#tabs-logs"><span style="cursor: hand; cursor: pointer;">{lang s='Logs'}</span></a><span id="logs_ajax_load_span"></span></li>
								{/if}
							</ul>
							<div id="tabs-visitors">
								<table id="onlinevisitors_grid" class="lcp display compact nowrap radius5" cellspacing="0" width="100%" style="border: 1px solid #dddddd;">
									<thead>
										<tr>
											<th>{lang s='ID'}</th>
											<th>{lang s='Country'}</th>
											<th>{lang s='City'}</th>
											<th>{lang s='Name'}</th>
											<th>{lang s='Email'}</th>
											<th>{lang s='Phone'}</th>
											<th>{lang s='Language'}</th>
											<th>{lang s='Visits'}</th>
											<th>{lang s='Current page'}</th>
											<th>{lang s='Host'}</th>
											<th>{lang s='IP'}</th>
											<th>{lang s='Browser'}</th>
											<th>{lang s='Timezone'}</th>
											<th>{lang s='Resolution'}</th>
											<th>{lang s='Referrer'}</th>
											<th>{lang s='Page count'}</th>
											<th>{lang s='OS'}</th>
											<th>{lang s='Last visit'}</th>
										</tr>
									</thead>
									<tfoot>
									<tr>
										<th>{lang s='ID'}</th>
										<th>{lang s='Country'}</th>
										<th>{lang s='City'}</th>
										<th>{lang s='Name'}</th>
										<th>{lang s='Email'}</th>
										<th>{lang s='Phone'}</th>
										<th>{lang s='Language'}</th>
										<th>{lang s='Visits'}</th>
										<th>{lang s='Current page'}</th>
										<th>{lang s='Host'}</th>
										<th>{lang s='IP'}</th>
										<th>{lang s='Browser'}</th>
										<th>{lang s='Timezone'}</th>
										<th>{lang s='Resolution'}</th>
										<th>{lang s='Referrer'}</th>
										<th>{lang s='Page count'}</th>
										<th>{lang s='OS'}</th>
										<th>{lang s='Last visit'}</th>
									</tr>
									</tfoot>
								</table>
							</div>
							<div id="tabs-tickets">
								<table id="tickets_grid" class="lcp display compact nowrap radius5" cellspacing="0" width="100%" style="border: 1px solid #dddddd;">
									<thead>
										<tr>
											<th>{lang s='Date add'}</th>
											<th>{lang s='Department'}</th>
											<th>{lang s='Subject'}</th>
											<th>{lang s='Staff'}</th>
											<th>{lang s='Client'}</th>
											<th>{lang s='Last reply'}</th>
											<th>{lang s='Priority'}</th>
											<th>{lang s='Status'}</th>
										</tr>
										</thead>
										<tfoot>
										<tr>
											<th>{lang s='Date add'}</th>
											<th>{lang s='Department'}</th>
											<th>{lang s='Subject'}</th>
											<th>{lang s='Staff'}</th>
											<th>{lang s='Client'}</th>
											<th>{lang s='Last reply'}</th>
											<th>{lang s='Priority'}</th>
											<th>{lang s='Status'}</th>
										</tr>
										</tfoot>
									</table>
							</div>
							{if $settings.enable_standalone_integration == 'Y'}
							<div id="tabs-archive">
								<table id="archive_grid" class="lcp display compact nowrap radius5" cellspacing="0" width="100%" style="border: 1px solid #dddddd;">
									<thead>
										<tr>
											<th>{lang s='Date add'}</th>
											<th>{lang s='ID Chat'}</th>
											<th>{lang s='Name'}</th>
											<th>{lang s='Internal'}</th>
											<th>{lang s='Department'}</th>
											<th>{lang s='Email'}</th>
											<th>{lang s='Phone'}</th>
											<th>{lang s='Company'}</th>
											<th>{lang s='Language'}</th>
											<th>{lang s='Country'}</th>
											<th>{lang s='IP'}</th>
											<th>{lang s='Host'}</th>
											<th>{lang s='Duration'}</th>
											<th>{lang s='Log entries'}</th>
										</tr>
									</thead>
									<tfoot>
									<tr>
										<th>{lang s='Date add'}</th>
										<th>{lang s='ID Chat'}</th>
										<th>{lang s='Name'}</th>
										<th>{lang s='Internal'}</th>
										<th>{lang s='Department'}</th>
										<th>{lang s='Email'}</th>
										<th>{lang s='Phone'}</th>
										<th>{lang s='Company'}</th>
										<th>{lang s='Language'}</th>
										<th>{lang s='Country'}</th>
										<th>{lang s='IP'}</th>
										<th>{lang s='Host'}</th>
										<th>{lang s='Duration'}</th>
										<th>{lang s='Log entries'}</th>
									</tr>
									</tfoot>
								</table>
							</div>
							<div id="tabs-messages">
								<table id="messages_grid" class="lcp display compact nowrap radius5" cellspacing="0" width="100%" style="border: 1px solid #dddddd;">
									<thead>
										<tr>
											<th>{lang s='Date add'}</th>
											<th>{lang s='Name'}</th>
											<th>{lang s='Email'}</th>
											<th>{lang s='Phone'}</th>
											<th>{lang s='Department'}</th>
											<th>{lang s='Question'}</th>
											<th>{lang s='IP'}</th>
											<th>{lang s='Status'}</th>
										</tr>
										</thead>
										<tfoot>
										<tr>
											<th>{lang s='Date add'}</th>
											<th>{lang s='Name'}</th>
											<th>{lang s='Email'}</th>
											<th>{lang s='Phone'}</th>
											<th>{lang s='Department'}</th>
											<th>{lang s='Question'}</th>
											<th>{lang s='IP'}</th>
											<th>{lang s='Status'}</th>
										</tr>
										</tfoot>
									</table>
								</div>
								<div id="tabs-ratings">
									<table id="ratings_grid" class="lcp display compact nowrap radius5" cellspacing="0" width="100%" style="border: 1px solid #dddddd;">
										<thead>
											<tr>
												<th>{lang s='Politness'}</th>
												<th>{lang s='Qualification'}</th>
												<th>{lang s='Date add'}</th>
												<th>{lang s='Internal'}</th>
												<th>{lang s='Name'}</th>
												<th>{lang s='Email'}</th>
												<th>{lang s='Company'}</th>
												<th>{lang s='Comment'}</th>
												<th>{lang s='Status'}</th>
											</tr>
											</thead>
											<tfoot>
											<tr>
												<th>{lang s='Politness'}</th>
												<th>{lang s='Qualification'}</th>
												<th>{lang s='Date add'}</th>
												<th>{lang s='Internal'}</th>
												<th>{lang s='Name'}</th>
												<th>{lang s='Email'}</th>
												<th>{lang s='Company'}</th>
												<th>{lang s='Comment'}</th>
												<th>{lang s='Status'}</th>
											</tr>
											</tfoot>
										</table>
									</div>
									<div id="tabs-logs">
										<table id="logs_grid" class="lcp display compact nowrap radius5" cellspacing="0" width="100%" style="border: 1px solid #dddddd;">
											<thead>
												<tr>
													<th>{lang s='Date add'}</th>
													<th align="left">{lang s='Message'}</th>
												</tr>
												</thead>
												<tfoot>
												<tr>
													<th>{lang s='Date add'}</th>
													<th align="left">{lang s='Message'}</th>
												</tr>
												</tfoot>
											</table>
									</div>
								{/if}
						</div>
			
			</div>



		</div>
	</div>
</div>




<div id="dialog-form-visitordetails" title="{lang s='View visitor details'}" style="display:none" class="bootstrap">
	<div id="tabs-visitordetails">
		<ul>
			<li>
				<a href="#tabs-visitordetails-details">{lang s='Details:'}</a> 
			</li>
			<li>
				<a href="#tabs-visitordetails-visitedpageshistory">{lang s='Visited pages history'}</a>
			</li>
			<!-- <li>
				<a href="#tabs-visitordetails-geotracking" id="tabs-visitordetails-geotracking-a">{lang s='GeoTracking'}</a>
			</li> -->
		</ul>
		<div id="tabs-visitordetails-details">
			{assign var="full_width" value='Y'}
			{include file="$module_templates_back_dir/ajax.visitor_details.tpl"}
		</div>
		<div id="tabs-visitordetails-visitedpageshistory">
			{include file="$module_templates_back_dir/ajax.visitor_visited_pages_history.tpl"}
		</div>
		<!--
		<div id="tabs-visitordetails-geotracking">
			{include file="$module_templates_back_dir/ajax.visitor_geotracking.tpl"}
		</div>
		-->
	</div>
</div>


<div id="dialog-form-archive" title="{lang s='View archive details'}" style="display:none">
	<div style="width: 50%; height:300px; overflow-y: scroll; background: white;" class="bootstrap">
		<table border="0" width="100%" height="100%">
			<tr>
				<td valign="top"><div id="archive_message">&nbsp;</div></td>
			</tr>
		</table>
	</div>
</div>

<div id="dialog-form-messages" title="{lang s='View Message'}" style="display:none" class="bootstrap">
	
	
	<div class="row">
		<div class="col-xs-8 col-sm-8 col-md-8 col-lg-8 lcp panel">
			<div class="lcp panel-head border-bottom">{lang s='Date'}</div>
			<div id="messages_date">&nbsp;</div>
		</div>

		<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 lcp panel">
			<div class="lcp panel-head border-bottom">{lang s='Department'}</div>
			<div id="messages_department">&nbsp;</div>
		</div>
	</div>
	<div class="row">
		<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 lcp panel">
			<div class="lcp panel-head border-bottom">{lang s='Sender'}</div>
			<div>{lang s='Name:'} <b><span id="messages_sender_name"></span></b></div>
			<div>{lang s='Email:'} <b><span id="messages_sender_email"></span></b></div>
			<div>{lang s='Phone:'} <b><span id="messages_sender_phone"></span></b></div>
			<div>{lang s='Company:'} <b><span id="messages_sender_company"></span></b></div>
			<div>{lang s='Message:'} <b><span id="messages_message"></span></b></div>
		</div>
	</div>

	<div class="row">
		<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 lcp panel" id="messages_reply_tr">
			<div class="lcp panel-head border-bottom">{lang s='Reply'}</div>
			<textarea id="messages_reply" name="messages_reply" rows="2" class="form-control lcp formfield" style="width: 100%;"></textarea><br>
			<a href="javascript:{}" name="messages_reply_send_a" id="messages_reply_send_a" class="lcp button" title="{lang s='Send'}"><span class="fa fa-paper-plane"></span> {lang s='Send'}</a>
		</div>
	</div>

</div>

<div id="dialog-form-ticket-details" title="{lang s='View ticket details'}" style="display:none">
	<div style="" id="ajax_ticket_details_div" class="bootstrap">
		{include file="$module_templates_back_dir/ajax.ticket_details.tpl"}
	</div>
</div>

<div id="dialog-form-ratings" title="{lang s='View Rating'}" style="display:none" class="bootstrap">
	
	<div class="row">
		<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 lcp panel">
			<div class="lcp panel-head">{lang s='Politness'}</div>
			<div id="ratings_politness">&nbsp;</div>
		</div>
		<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 lcp panel">
			<div class="lcp panel-head">{lang s='Qualification'}</div>
			<div id="ratings_qualification">&nbsp;</div>
		</div>
	</div>
	
	<div class="row">
		<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 lcp panel">
			<div class="lcp panel-head border-bottom">{lang s='Date'}</div>
			<div id="ratings_date">&nbsp;</div>
		</div>
		<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 lcp panel">
			<div class="lcp panel-head border-bottom">{lang s='Internal'}</div>
			<div id="ratings_internal">&nbsp;</div>
		</div>
	</div>

	<div class="row">
		<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 lcp panel">
			<div class="lcp panel-head border-bottom">{lang s='Sender'}</div>
			<div>{lang s='Name:'} <b><span id="ratings_sender_name"></span></b></div>
			<div>{lang s='Email:'} <b><span id="ratings_sender_email"></span></b></div>
			<div>{lang s='Phone:'} <b><span id="ratings_sender_phone"></span></b></div>
			<div>{lang s='Company:'} <b><span id="ratings_sender_company"></span></b></div>
			<div>{lang s='Comment:'} <b><span id="ratings_comment"></span></b></div>
		</div>
	</div>

</div>

<div id="dialog-online-internal-users" title="{lang s='Online Staff'}" style="display:none">
	<div id="ajax_online_internal_users_div">
		{include file="$module_templates_back_dir/ajax.online_internal_users.tpl"}
	</div>
</div>

<div id="dialog-predefined-messages" title="{lang s='Predefined Messages'}" style="display:none">
	{if (!empty($predefined_messages))}
	<select name="predefined_messages_select" id="predefined_messages_select" class="lcp formfield form-control">
		{foreach from=$predefined_messages key=key item=value}
			<option value="{$value.id_predefinedmessage|escape:'quotes':'UTF-8'}" style="color: #606060; background-color: white;">{$value.title|escape:'quotes':'UTF-8'}</option>
		{/foreach}
	</select>
	<br><br>
	{foreach from=$predefined_messages key=key item=value}
	<div id="predefined_messages_div_{$value.id_predefinedmessage|escape:'quotes':'UTF-8'}" style="display: none;">
		{$value.message|escape:'quotes':'UTF-8'}
	</div>
	{/foreach}
	<span id="predefinedmessages_ajax_load_span" style="margin: 0px 5px;"></span>
	{else}
		{lang s='There are no predefined messages.'}
	{/if}
</div>

	<div id="menu-emoticons" class="lcp panel" style="display: none;">
		
		<table border="0" width="100%" cellspacing="0" cellpadding="0" class="lcp emoticon-table">
		<tr>
		{section loop=$emoticons name=id}
		   <td align="center" style="text-align: center; width: 40px;">
		   	<input type="hidden" name="emoticon_code" id="emoticon_code_{$emoticons[id].id_emoticon|escape:'quotes':'UTF-8'}" value='{$emoticons[id].code|escape:'quotes':'UTF-8'}'>
		   	<img title='{$emoticons[id].code|escape:'quotes':'UTF-8'}' border="0" src="{$module_path|escape:'quotes':'UTF-8'}views/img/emoticons/{$emoticons[id].filename|escape:'quotes':'UTF-8'}" id="emoticon_img_admin_{$emoticons[id].id_emoticon|escape:'quotes':'UTF-8'}" class="lcp emoticon-img"></td>
		   {if $smarty.section.id.iteration % 5 == 0}
		       </tr><tr>
		   {/if}
		{/section}
		</tr>
		</table> 	
		
	</div>

</div> <!-- END root -->

</div>


	</body>
</html>


<script type="text/javascript">
/*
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
*/

{literal}
$(document).ready(function()
{
	// init the tabs
	$("#tabs-chat").tabs();
	$("#tabs-users").tabs();
	$("#tabs-statistics").tabs();
	$("#tabs-visitordetails").tabs();	
	$('#tabs-visitors-a').trigger('click');
	
	lcp.initUploadifive({
		'id_file_input': '#send_file_upload',
		'location': 'uploads',
	}, function(data) {
		var e = $.Event("keydown"); e.which = 13; e.keyCode = 13;
		if (lcp_init == 'front') 
			var lcp_msg_id = 'msg';
		else 
			var lcp_msg_id = 'msg_admin';
		$('#'+lcp_msg_id).val(lcp_module_url+"uploads/"+data).trigger(e);
	});

	$(document).on('click', 'a[id^="show_hide_emoticons_admin"]', function()
	{
		var position = $('#' + $(this).attr('id')).offset(); /*//console.log( position );*/
		var posX = position.left;
		var posY = position.top - $("#menu-emoticons").height() - 3;
		$("#menu-emoticons").toggle();
		$("#menu-emoticons").offset({left: posX,top: posY});
	});
	

	$('#predefined_messages_select').on('change', function()
	{
		var key = $(this).val();
		$('div[id^="predefined_messages_div_"]').hide();
		$('#predefined_messages_div_'+key).show();
	});
	
	$(document).on('click', 'img[id^="emoticon_img_admin"]', function()
	{
		var textarea_val = $('#msg_admin').val();
		$('#msg_admin').val('');
		$('#msg_admin').val(textarea_val + $(this).prev().val());

		//console.log(key);
		$('#menu-emoticons').hide();
	});

	$(document).on('mouseleave', '#menu-emoticons', function()
	{
		var _this = this;
		setTimeout(function()
		{
			var hovered = $(_this).find("li:hover").length;
			if ($(_this).is(':visible') && !hovered) $(_this).hide();
		}, 300);
	});
	
	
	
		$(document).on('click', '[id^="send_msg_admin_a"]', function()
	//$(document).on('click', '#send_msg_admin_a', function()
	{
		var key = $("#tabs-chat li.ui-state-active").data('id_thread');
		
		if (lcp_primary_settings.show_names == 'Y')
		{
			if (lcp_primary_settings.display_shop_name_instead_of_employee_name == 'Y') var staff_name = '<b>('+lcp_primary_settings.shop_name+')</b>';
			else var staff_name = '<b>('+lcp_employee_fullname+')</b>';
		}
		else
			var staff_name = '';
		
		var msg_admin_val = $('#msg_admin').val();
		var action = $('#action_' + key).val();
		var msg_time = (lcp_primary_settings.display_message_time == 'Y') ? lcp.getDateTime(false, false, false) : '';

		var html = '<div style="margin-left: 40px;" align="right"> \
				<table border="0" cellspacing="0" cellpadding="0"> \
					<tr> \
						<td style="padding: 2px !important; width: 100%; text-align: right !important; border-radius: 5px !important; background-color: #'+ lcp_primary_settings.chat_bubble_staff_background +' !important; color: #'+ lcp_primary_settings.chat_bubble_staff_foreground +' !important;"> \
						'+ lcp.parseChatText( msg_admin_val ) +' \
						</td>';
			if (lcp_primary_settings.show_avatars == 'Y')
			{
				html +=	'<td valign="top" style="width: 40px; height: 40px; vertical-align: top;"> \
							<img style="vertical-align: top;" border="0" src="' + lcp_module_path + 'views/img/avatars/' + lcp_staff_avatar + '" width="40" height="40"> \
						</td>';
			}
			html += '</tr> \
				<tr> \
					<td style="text-align: left; color: #AAAAAA; font-size: x-small;" colspan="2">'+ lcp.l('Staff') + ' '+ staff_name + ': ' + msg_time +' <span class="fa fa-check-circle" style="'+((lcp_primary_settings.display_message_statuses_sent == 'Y' || lcp_primary_settings.display_message_statuses_delivered == 'Y') ? '' : 'display: none')+'"></span></td> \
				</tr> \
				</table> \
				</div>';


		$('#chat_messages_' + key).append(html);

		$('#content-' + key).scrollTop($('#content-' + key).prop('scrollHeight'));

		// stergem seen-ul
		//$('#message_status_icon_'+key).removeClass();

		var data = {
			'msg': msg_admin_val,
			'messages': html, //$('#chat_messages_'+key).html(),
			'id_visitor': $('#id_visitor_' + key).val(),
			'id_thread': $('#id_thread_' + key).val(),
			'staff_avatar': lcp_staff_avatar,
			'action': 'chatMessageFromStaff',
		};
		var params = {
			'load': 'chatMessageFromStaff',
			'divs': null,
			//'async': false,
			'params':
			{
				'data': data,
			},
		};

		$('[id^="msg_admin"]').val('');
	
		lcp.connectionController(params, function(result) {}, true);	

	});
	
	
	
	$(document).on('keydown', 'input[id^="msg_admin"]', function(event)
	{
		var key = $("#tabs-chat li.ui-state-active").data('id_thread');
		var keypressed = event.keyCode || event.which;

		if (keypressed == 13)
		{
			lcp_message_status = {
				'id_thread': $('#id_thread_'+$("#tabs-chat li.ui-state-active").data('id_thread')).val(),
				'staff': 'Sent'
			};

			$('#send_msg_admin_a').trigger('click');

			return false;
		}
		else
		{
			lcp_message_status = {
				'id_thread': $('#id_thread_'+$("#tabs-chat li.ui-state-active").data('id_thread')).val(),
				'staff': 'Writing'
			};
		}

	});
	
	$(document).on('focus', 'input[id^="msg_admin"]', function()
	{
		if ($(this).val() == '')
		{
			lcp_message_status = {
				'id_thread': $('#id_thread_'+$("#tabs-chat li.ui-state-active").data('id_thread')).val(),
				'staff': 'Seen'
			};
		}
	
	});
	
	
	$(document).on('click', "#messages_reply_send_a", function()
	{
		var data = {
			'id_message': lcp_messages_id,
			'messages_reply': $('#messages_reply').val(),
		};
		var params = {
			'load': 'replyToMessage',
			'divs': null,
			'params':
			{
				'data': data,
			},
			'preloader':
			{
				'divs':
				{
					0: 'statistics_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);
			try
			{
				messages_datatable.api().ajax.reload();
			}
			catch (e)
			{}
			alert(lcp.l('The reply has been succesfully sent!'))
		});
	});
	
	
		$(document).on('click', '[id^="predefined_messages"]', function()
	//$(document).on('click', '#predefined_messages', function()
	{
		var _this = this;
		$( "#dialog-predefined-messages" ).dialog({
					autoOpen: false,
					/*height: 300,*/
					width: 400,
					modal: false,
					buttons: [
						{
							text: lcp.l("Insert message"),
							click: function () {
				
										var data = {
											'id_predefinedmessage' : $('#predefined_messages_select').val(),
									};
							
									var params = {
							
										'load' : 'getPredefinedMessage',
										'divs' : null,
										'params' : {
											'data' : data,
										},
										/*'preloader' : {
											'divs' : {
												0 : 'predefinedmessages_ajax_load_span',
											},
											'type' : 2,
											'style' : 3,
										}*/
									};
							
									lcp.ajaxController(params, function(result){
							
										var res = JSON.parse(result);
										var key = $("#tabs-chat li.ui-state-active").data('id_thread');

										var textarea_val = $('#msg_admin').val();
										$('#msg_admin').val('');
										$('#msg_admin').val( textarea_val + res.message );

										$( "#dialog-predefined-messages" ).dialog( "close" );
							
									});
								},
					class:"",
					style:"color: black"
					},
					],
					close : function() {
						/*allFields.val( "" ).removeClass( "ui-state-error" );*/
					}
				});

		$("#dialog-predefined-messages").dialog("open");

		$('#predefined_messages_select').trigger('change');
	});
	


	
	$(document).on('click', '[id^="transfer_visitor"]', function()
	//$(document).on('click', '#transfer_visitor', function()
	{
		var key = $("#tabs-chat li.ui-state-active").data('id_thread');
		var id_visitor = $('#id_visitor_' + key).val();
		var id_thread = $('#id_thread_' + key).val();
		
		if (!$.isNumeric(id_visitor)) 
			return alert(lcp.l('You cannot transfer a staff member!'));

				$( "#dialog-online-internal-users" ).dialog({
					autoOpen: false,
					/*height: 300,*/
					width: 200,
					modal: false,
					buttons: [
						{
							text: lcp.l("Transfer"),
							click: function () {
							
									var id_visitor = $('#id_visitor_'+key).val();
							
										var data = {
											'id_visitor' : id_visitor,
											'id_thread' : id_thread,
											'id_staffprofile_destination' : $('#online_internal_users_select').val(),
									};
							
									var params = {
							
										'load' : 'transferVisitor',
										'divs' : null,
										'params' : {
											'data' : data,
										},
										/*'preloader' : {
											'divs' : {
												0 : 'transfervisitor_ajax_load_span',
											},
											'type' : 2,
											'style' : 3,
										}*/
									};
							
									lcp.ajaxController(params, function(result){
							
										//var res = JSON.parse(result);
										/*console.log(res); return;*/
										var e = $.Event("keydown");
										e.which = 13;
										e.keyCode = 13;

										var key = $("#tabs-chat li.ui-state-active").data('id_thread');

										var textarea_val = $('#msg_admin').val();
										$('#msg_admin').val( lcp.l('You will be transfered to another staff member, please wait...') ).trigger(e);
										
										$( "#dialog-online-internal-users" ).dialog( "close" );
							
									});
								},
					class:"",
					style:"color: black"
					},
					],
					close : function() {
						/*allFields.val( "" ).removeClass( "ui-state-error" );*/
					}
				});

		$("#dialog-online-internal-users").dialog("open");


		var data = {
			'id_visitor': id_visitor,
		};
		var params = {
			'load': 'showOnlineInternalUsers',
			'divs':
			{
				0: 'ajax_online_internal_users_div',
			},
			'params':
			{
				'data': data,
			},
			'preloader':
			{
				'divs':
				{
					0: 'ajax_online_internal_users_div',
				},
				'type': 1,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result) {});
	});
	
	
	
	$(document).on('change', '#status_select', function()
	{
		var data = {
			'status': $(this).val(),
		};
		var params = {
			'load': 'changeStaffStatus',
			'divs': null,
			'params':
			{
				'data': data,
			},
			'preloader':
			{
				'divs':
				{
					0: 'staff_status_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		var staff_chat_status = $(this).val();

		lcp.connectionController(params, function(result)
		{
			var res = JSON.parse(result);
			//console.log(res);
			if (res.success == true)
			{
				$("#staff_status_ajax_load_span").html('<img id="status_img" border="0" src="' + lcp_module_path + 'views/img/' + $('#status_select').val().toLowerCase() + '-ico.png">');

				if (staff_chat_status == 'Offline')
				{
					if (lcp_ps_version == '1.5') 
						$('#lcp_chatwidget_dialog_a', window.parent.document).css('color', '#ffffff');
					else 
						$('#lcp_chatwidget_dialog_a', window.parent.document).css('color', '#b3b3b3');
				}
				else 
					$('#lcp_chatwidget_dialog_a', window.parent.document).css('color', '#7ab726');
			}
			else {
				$('#status_select').val('Offline');
				//alert(lcp.l('You can`t change the status of an inactive profile!'));
			}
			lcp.renderBackendOnlineUsers(res);

		}, true);

	});

	
	
	//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
	
	
	
		//$("#tabs-visitors-a").on('click', function()
	$(document).on('click', '#tabs-visitors-a, #tabs-visitors', function()
	{		
	
	// initializam datagridurile
	if (!$.fn.DataTable.isDataTable('#onlinevisitors_grid'))
	{
		var onlinevisitors_table = lcp_db_prefix + lcp_module_name + '_onlinevisitors';
		var threads_table = lcp_db_prefix + lcp_module_name + '_threads';
		var is_visible_columns = true;
		var onlinevisitors_datatable_dom = "Bfrtip";
		onlinevisitors_datatable = $('#onlinevisitors_grid').dataTable(
		{
			dom: onlinevisitors_datatable_dom,
			//"processing": true,
			//"serverSide": true,
			"scrollX": true,
			"pageLength": 50,
			"autoWidth": false,
			"language": {
                "url": lcp_module_url+"libraries/datatables/translations/"+lcp_iso_code+".txt"
            },
			ajax:
			{
				url: lcp_grid_path + 'onlinevisitors',
				type: 'POST',
			},
			columns: [
				{
					data: onlinevisitors_table + ".id_visitor",
					className: "dt-body-center",
					visible: is_visible_columns,
				},
				//{ data: onlinevisitors_table+".country", className: "dt-body-center" },
				{
					data: onlinevisitors_table + ".country",
					className: "dt-body-center",
					render: function(data, type, row, meta)
					{
						return '<table style="border: 0px !important;"><tr><td><img id="county_flag" border="0" style="width:16px;height:16px;vertical-align:middle;" src="' + lcp_module_path + 'views/img/country_flags/' + data + '.png"></td><td><span style="">' + data + '</span></td></tr></table>';
					},
				},
				//{ data: onlinevisitors_table+".in_chat", className: "dt-body-center" },
				{
					data: onlinevisitors_table + ".city",
					className: "dt-body-center",
					visible: is_visible_columns,
				},
				{
					data: onlinevisitors_table + ".name",
					className: "dt-body-center",
					visible: is_visible_columns,
				},
				{
					data: onlinevisitors_table + ".email",
					className: "dt-body-center",
					visible: is_visible_columns,
				},
				{
					data: onlinevisitors_table + ".phone",
					className: "dt-body-center",
					visible: is_visible_columns,
				},
				{
					data: onlinevisitors_table + ".language",
					className: "dt-body-center",
					visible: is_visible_columns,
				},
				{
					data: onlinevisitors_table + ".visits",
					className: "dt-body-center",
					visible: is_visible_columns,
				},
				{
					data: onlinevisitors_table + ".current_page",
					visible: is_visible_columns,
					render: function(data, type, row, meta) {
						return '<a href="'+ data +'" target="_blank">' + data + '</span>';
					}
				},
				{
					data: onlinevisitors_table + ".host",
					visible: is_visible_columns,
				},
				{
					data: onlinevisitors_table + ".ip",
					className: "dt-body-center"
				},
				{
					data: onlinevisitors_table + ".browser",
					visible: is_visible_columns,
				},
				{
					data: onlinevisitors_table + ".timezone",
					className: "dt-body-center",
					visible: is_visible_columns,
				},
				{
					data: onlinevisitors_table + ".resolution",
					className: "dt-body-center",
					visible: is_visible_columns,
				},
				{
					data: onlinevisitors_table + ".referrer",
					visible: is_visible_columns,
					render: function(data, type, row, meta) {
						return '<a href="'+ data +'" target="_blank">' + data + '</span>';
					}
				},
				{
					data: onlinevisitors_table + ".page_count",
					className: "dt-body-center",
					visible: is_visible_columns,
				},
				{
					data: onlinevisitors_table + ".os",
					visible: is_visible_columns,
				},
				{
					data: onlinevisitors_table + ".last_visit",
					className: "dt-body-center",
					visible: is_visible_columns,
				},
			],
			select: true,
			buttons: [
			/*{
				extend: 'selectedSingle',
				//sButtonClass: 'marginLeft',
				text: lcp.l('Invite to chat'),
				action: function(e, dt, node, config)
				{
					if (onlinevisitors_datatable.api().row('.selected').length !== 0)
					{
						var id_visitor = onlinevisitors_datatable.api().row('.selected').data()[onlinevisitors_table].id_visitor;
						var data = {
							'id_visitor': id_visitor,
						};
						var params = {
							'load': 'chatRequestFromStaff',
							'divs': null,
							'params':
							{
								'data': data,
							},
							'preloader':
							{
								'divs':
								{
									0: 'statistics_ajax_load_span',
								},
								'type': 2,
								'style': 3,
							}
						};

						if (lcp_primary_settings.browser_notifications_on_new_chat == 'Y')
						{
							// send notification
							lcp.sendNotification(
								lcp.l('Chat Request'), 
								lcp_module_path+'logo.png', 
								lcp.l('Incoming chat request from other staff!'),
								function(notification) {
									notification.onclick = function () {
										return; //window.open("http://");      
									};
								}, 5000);
						}

						lcp.connectionController(params, function(result)
						{
							var res = JSON.parse(result);

							lcp.renderBackendChatTabs(res);
						}, true);

					}
				}
			},*/

			{
				extend: 'selectedSingle',
				//sButtonClass: 'marginLeft',
				text: lcp.l('View details'),
				action: function(e, dt, node, config)
				{
					if (onlinevisitors_datatable.api().row('.selected').length !== 0)
					{                      
						var id_visitor = onlinevisitors_datatable.api().row('.selected').data()[onlinevisitors_table].id_visitor;
						lcp.showVisitorDetails(id_visitor);
						lcp.showVisitorVisitedPagesHistory(id_visitor);
						lcp.initDialog('visitor_details');
						$("#dialog-form-visitordetails").dialog("open");
					}
				}
			}, ],
		});
		
	}
	else
	{
		lcp.preload({0: 'online_visitors_ajax_load_span'}, 'on', 3);
		onlinevisitors_datatable.api().ajax.reload(function(json)
		{
			if (parseInt(localStorage.getItem('lcp_onlinevisitors')) < parseInt(json.data.length))
			{
				if (lcp_settings.browser_notifications_on_new_visitors == 'Y')
				{
					lcp.sendNotification(
							lcp.l('New Visitor(s)'), 
							lcp_module_path+'logo.png', 
							lcp.l('Incoming visitor(s)!'),
							function(notification) {
								notification.onclick = function () {
									return; //window.open("http://");      
								};
							}, 5000);
				}
			}
			localStorage.setItem('lcp_onlinevisitors', json.data.length);
			//console.log(json.data.length +' == ' + localStorage.getItem('lcp_onlinevisitors'));
			lcp.preload({0: 'online_visitors_ajax_load_span'}, 'off', 3); //$('#myInput').val( json.lastInput );
		});
	}
	//$('#onlinevisitors_grid_wrapper').css({'width': parseInt($(window).width()) - 80 + 'px',});
	});
	
	
	//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
	
	
			//$("#tabs-archive-a").on('click', function()
		$(document).on('click', '#tabs-archive-a', function()
		{
			if (!$.fn.DataTable.isDataTable('#archive_grid'))
			{
				var threads_table = lcp_db_prefix + lcp_module_name + '_threads';
				var departments_table = lcp_db_prefix + lcp_module_name + '_departments';
				var archive_editor = new $.fn.dataTable.Editor(
				{
					//ajax: lcp_grid_path + 'archive',
					ajax:
					{
						url: lcp_grid_path + 'archive',
						type: 'POST',
					},
					table: "#archive_grid",
					fields: [
					{
						label: lcp.l("Name:"),
						name: threads_table + ".name",
					}, ],
			i18n: {
            create: {
                button: lcp.l("New"),
                title:  lcp.l("Create new entry"),
                submit: lcp.l("Create")
            },
            edit: {
                button: lcp.l("Edit"),
                title:  lcp.l("Edit entry"),
                submit: lcp.l("Update")
            },
            remove: {
                button: lcp.l("Delete"),
                title:  lcp.l("Delete"),
                submit: lcp.l("Delete"),
                confirm: {
                    _: lcp.l("Are you sure you want to delete")+" %d "+lcp.l("entries?"),
                    1: lcp.l("Are sure you want to delete this entry?")
                }
            },
            error: {
                system: lcp.l("An error has occured, please contact the system administrator")
            },
            datetime: {
                previous: lcp.l('Previous'),
                next:     lcp.l('Next'),
                //months:   [ 'Janvier', 'F�vrier', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Ao�t', 'Septembre', 'Octobre', 'Novembre', 'D�cembre' ],
                //weekdays: [ 'Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam' ]
            }
        }
				});
				var archive_editor_view_button = {
					extend: 'selectedSingle',
					//sButtonClass: 'marginLeft',
					text: lcp.l('View details'),
					action: function(e, dt, node, config)
					{
						if (archive_datatable.api().row('.selected').length !== 0)
						{
							var id_thread = archive_datatable.api().row('.selected').data()[threads_table].id_thread;
							//$( "#dialog-form-archive" ).dialog( "open" );
							var data = {
								'id_thread': id_thread,
							};
							var params = {
								'load': 'getThread',
								'divs': null,
								'params':
								{
									'data': data,
								},
								'preloader':
								{
									'divs':
									{
										0: 'statistics_ajax_load_span',
									},
									'type': 2,
									'style': 3,
								}
							};
							lcp.ajaxController(params, function(result)
							{
								var res = JSON.parse(result);
								$("#archive_message").html(res.messages);

								if (!$("#dialog-form-archive").hasClass("ui-dialog-content")) 
									lcp.initDialog('archive');
								$("#dialog-form-archive").dialog("open");
							}, true);
						}
					}
				};
				var archive_editor_remove_button = {
					extend: "remove",
					editor: archive_editor
				};
				var archive_editor_buttons = [];
				if (lcp_employee_is_superadmin == 'Y')
				{
					archive_editor_buttons.push(archive_editor_view_button);
					archive_editor_buttons.push(archive_editor_remove_button);
				}
				else
				{
					archive_editor_buttons.push(archive_editor_view_button);
				}
				archive_datatable = $('#archive_grid').dataTable(
				{
					dom: "Bfrtip",
					//"processing": true,
					//"serverSide": true,
					"scrollX": true,
					"pageLength": 10,
					"autoWidth": false,
					"language": {
		                "url": lcp_module_url+"libraries/datatables/translations/"+lcp_iso_code+".txt"
		            },
					ajax:
					{
						url: lcp_grid_path + 'archive',
						type: 'POST',
					},
					columns: [
					{
						data: threads_table + ".date_add",
						className: "dt-body-center"
					},
					{
						data: threads_table + ".id_chat",
						className: "dt-body-center"
					},
					{
						data: threads_table + ".name",
						className: "dt-body-center"
					},
					{
						data: threads_table + ".internal",
						className: "dt-body-center"
					},
					{
						data: departments_table + ".name",
						className: "dt-body-center"
					},
					{
						data: threads_table + ".email",
						className: "dt-body-center"
					},
					{
						data: threads_table + ".phone",
						className: "dt-body-center"
					},
					{
						data: threads_table + ".company",
						className: "dt-body-center"
					},
					{
						data: threads_table + ".language",
						className: "dt-body-center"
					},
					{
						data: threads_table + ".country",
						className: "dt-body-center"
					},
					{
						data: threads_table + ".ip",
						className: "dt-body-center"
					},
					{
						data: threads_table + ".host",
						className: "dt-body-center"
					},
					{
						data: threads_table + ".duration",
						className: "dt-body-center"
					},
					{
						data: threads_table + ".log_entries",
						className: "dt-body-center"
					}, ],
					select: true,
					buttons: archive_editor_buttons,
				});
							
			}
			else
			{
				lcp.preload({0: 'archive_ajax_load_span'}, 'on', 3);
				archive_datatable.api().ajax.reload(function(json)
				{
					lcp.preload({0: 'archive_ajax_load_span'}, 'off', 3); //$('#myInput').val( json.lastInput );
				});
			}
			//$('#archive_grid_wrapper').css({'width': parseInt($(window).width()) - 80 + 'px',});
		});

	
		//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
	
	
				//$("#tabs-messages-a").on('click', function()
		$(document).on('click', '#tabs-messages-a', function()
		{
			if (!$.fn.DataTable.isDataTable('#messages_grid'))
			{
				var messages_table = lcp_db_prefix + lcp_module_name + '_messages';
				var messages_editor = new $.fn.dataTable.Editor(
				{
					//ajax: lcp_grid_path + 'messages',
					ajax:
					{
						url: lcp_grid_path + 'messages',
						type: 'POST',
					},
					table: "#messages_grid",
					fields: [
					{
						label: lcp.l("Name:"),
						name: messages_table + ".name",
					}, ],
			i18n: {
            create: {
                button: lcp.l("New"),
                title:  lcp.l("Create new entry"),
                submit: lcp.l("Create")
            },
            edit: {
                button: lcp.l("Edit"),
                title:  lcp.l("Edit entry"),
                submit: lcp.l("Update")
            },
            remove: {
                button: lcp.l("Delete"),
                title:  lcp.l("Delete"),
                submit: lcp.l("Delete"),
                confirm: {
                    _: lcp.l("Are you sure you want to delete")+" %d "+lcp.l("entries?"),
                    1: lcp.l("Are sure you want to delete this entry?")
                }
            },
            error: {
                system: lcp.l("An error has occured, please contact the system administrator")
            },
            datetime: {
                previous: lcp.l('Previous'),
                next:     lcp.l('Next'),
                //months:   [ 'Janvier', 'F�vrier', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Ao�t', 'Septembre', 'Octobre', 'Novembre', 'D�cembre' ],
                //weekdays: [ 'Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam' ]
            }
        }
				});
				var messages_editor_remove_button = {
					extend: "remove",
					editor: messages_editor
				};
				var messages_editor_reply_button = {
					extend: 'selectedSingle',
					//sButtonClass: 'marginLeft',
					text: lcp.l('Reply'),
					action: function(e, dt, node, config)
					{
						if (messages_datatable.api().row('.selected').length !== 0)
						{
							var id_message = messages_datatable.api().row('.selected').data()[messages_table].id_message;
							var data = {
								'id_message': id_message,
							};
							var params = {
								'load': 'replyToMessage',
								'divs': null,
								'params':
								{
									'data': data,
								},
								'preloader':
								{
									'divs':
									{
										0: 'statistics_ajax_load_span',
									},
									'type': 2,
									'style': 3,
								}
							};
							lcp.ajaxController(params, function(result)
							{
								var res = JSON.parse(result);
								lcp_messages_id = res.id_message;
								$("#messages_date").html(res.date_add);
								$("#messages_department").html(res.department_name);
								$("#messages_sender_name").html(res.name);
								$("#messages_sender_email").html(res.email);
								$("#messages_sender_phone").html(res.phone);
								$("#messages_sender_company").html(res.company);
								$("#messages_message").html(res.question);
								$("#messages_reply_tr").show();
								if (!$("#dialog-form-messages").hasClass("ui-dialog-content")) 
									lcp.initDialog('messages');
								$("#dialog-form-messages").dialog("open");
							});
						}
					}
				};
				var messages_editor_view_button = {
					extend: 'selectedSingle',
					//sButtonClass: 'marginLeft',
					text: lcp.l('View details'),
					action: function(e, dt, node, config)
					{
						if (messages_datatable.api().row('.selected').length !== 0)
						{
							var id_message = messages_datatable.api().row('.selected').data()[messages_table].id_message;
							var data = {
								'id_message': id_message,
							};
							var params = {
								'load': 'getMessage',
								'divs': null,
								'params':
								{
									'data': data,
								},
								'preloader':
								{
									'divs':
									{
										0: 'statistics_ajax_load_span',
									},
									'type': 2,
									'style': 3,
								}
							};
							lcp.ajaxController(params, function(result)
							{
								var res = JSON.parse(result);
								/*console.log(res); return;*/
								lcp_messages_id = res.id_message;
								$("#messages_date").html(res.date_add);
								$("#messages_department").html(res.department_name);
								$("#messages_sender_name").html(res.name);
								$("#messages_sender_email").html(res.email);
								$("#messages_sender_phone").html(res.phone);
								$("#messages_sender_company").html(res.company);
								$("#messages_message").html(res.question);
								if (!$("#dialog-form-messages").hasClass("ui-dialog-content")) 
									lcp.initDialog('messages');
								$("#dialog-form-messages").dialog("open");
							});
						}
					}
				};
				var messages_editor_mark_as_read_button = {
					extend: 'selectedSingle',
					//sButtonClass: 'marginLeft',
					text: lcp.l('Mark as read'),
					action: function(e, dt, node, config)
					{
						if (messages_datatable.api().row('.selected').length !== 0)
						{
							var id_message = messages_datatable.api().row('.selected').data()[messages_table].id_message;
							//console.log(messages_datatable.api().row('.selected').data()); 
							var data = {
								'id_message': id_message,
								'status': 'Read',
							};
							var params = {
								'load': 'updateMessage',
								'divs': null,
								'params':
								{
									'data': data,
								},
								'preloader':
								{
									'divs':
									{
										0: 'statistics_ajax_load_span',
									},
									'type': 2,
									'style': 3,
								}
							};
							lcp.ajaxController(params, function(result)
							{
								messages_datatable.api().ajax.reload();
							});
						}
					}
				};
				var messages_editor_mark_as_unread_button = {
					extend: 'selectedSingle',
					//sButtonClass: 'marginLeft',
					text: lcp.l('Mark as unread'),
					action: function(e, dt, node, config)
					{
						if (messages_datatable.api().row('.selected').length !== 0)
						{
							var id_message = messages_datatable.api().row('.selected').data()[messages_table].id_message;
							var data = {
								'id_message': id_message,
								'status': 'Unread',
							};
							var params = {
								'load': 'updateMessage',
								'divs': null,
								'params':
								{
									'data': data,
								},
								'preloader':
								{
									'divs':
									{
										0: 'statistics_ajax_load_span',
									},
									'type': 2,
									'style': 3,
								}
							};
							lcp.ajaxController(params, function(result)
							{
								messages_datatable.api().ajax.reload();
							});
						}
					}
				};
				var messages_editor_buttons = [];
				if (lcp_employee_is_superadmin == 'Y')
				{
					messages_editor_buttons.push(messages_editor_remove_button);
					messages_editor_buttons.push(messages_editor_view_button);
					//messages_editor_buttons.push(messages_editor_reply_button);
					messages_editor_buttons.push(messages_editor_mark_as_read_button);
					messages_editor_buttons.push(messages_editor_mark_as_unread_button);
				}
				else
				{
					messages_editor_buttons.push(messages_editor_view_button);
					//messages_editor_buttons.push(messages_editor_reply_button);
					messages_editor_buttons.push(messages_editor_mark_as_read_button);
					messages_editor_buttons.push(messages_editor_mark_as_unread_button);
				}
				messages_datatable = $('#messages_grid').dataTable(
				{
					dom: "Bfrtip",
					//"processing": true,
					//"serverSide": true,
					"scrollX": true,
					"pageLength": 10,
					"autoWidth": false,
					"language": {
		                "url": lcp_module_url+"libraries/datatables/translations/"+lcp_iso_code+".txt"
		            },
					ajax:
					{
						url: lcp_grid_path + 'messages',
						type: 'POST',
					},
					columns: [
					{
						data: messages_table + ".date_add",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							if (row[messages_table].status == 'Unread') return '<span style="font-weight: bold;">' + data + '</span>';
							else return data;
						}
					},
					{
						data: messages_table + ".name",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							if (row[messages_table].status == 'Unread') return '<span style="font-weight: bold;">' + data + '</span>';
							else return data;
						}
					},
					{
						data: messages_table + ".email",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							if (row[messages_table].status == 'Unread') return '<span style="font-weight: bold;">' + data + '</span>';
							else return data;
						}
					},
					{
						data: messages_table + ".phone",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							if (row[messages_table].status == 'Unread') return '<span style="font-weight: bold;">' + data + '</span>';
							else return data;
						}
					},
					{
						data: messages_table + ".department",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							if (row[messages_table].status == 'Unread') return '<span style="font-weight: bold;">' + data + '</span>';
							else return data;
						}
					},
					{
						data: messages_table + ".question",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							if (row[messages_table].status == 'Unread') return '<span style="font-weight: bold;">' + data.substring(0, 20) + ' [...]</span>';
							else return data.substring(0, 20) + ' [...]';
						}
					},
					{
						data: messages_table + ".ip",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							if (row[messages_table].status == 'Unread') return '<span style="font-weight: bold;">' + data + '</span>';
							else return data;
						}
					},
					{
						data: messages_table + ".status",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							if (row[messages_table].status == 'Unread') return '<span style="font-weight: bold;">' + lcp.l(data) + '</span>';
							else return lcp.l(data);
						}
					}, ],
					select: true,
					buttons: messages_editor_buttons,
				});
								
			}
			else
			{
				lcp.preload({0: 'messages_ajax_load_span'}, 'on', 3);
				messages_datatable.api().ajax.reload(function(json)
				{
					lcp.preload({0: 'messages_ajax_load_span'}, 'off', 3); //$('#myInput').val( json.lastInput );
				});
			}
			//$('#messages_grid_wrapper').css({'width': parseInt($(window).width()) - 80 + 'px',});
		});	


		//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
		
		
				//$("#tabs-tickets-a").on('click', function()
		$(document).on('click', '#tabs-tickets-a', function()
		{
			if (!$.fn.DataTable.isDataTable('#tickets_grid'))
			{
				var tickets_table = lcp_db_prefix + lcp_module_name + '_tickets';
				var staffprofiles_table = lcp_db_prefix + lcp_module_name + '_staffprofiles';
				var employee_table = lcp_db_prefix + 'employee';
				var customer_table = lcp_db_prefix + 'customer';
				var departments_table = lcp_db_prefix + lcp_module_name + '_departments';

				var tickets_editor = new $.fn.dataTable.Editor(
				{
					//ajax: lcp_grid_path + 'tickets',
					ajax:
					{
						url: lcp_grid_path + 'tickets',
						type: 'POST',
					},
					table: "#tickets_grid",
					fields: [
					{
						label: lcp.l("Department:"),
						name: tickets_table + ".id_department",
						type: "select",
					}, 
					{
						label: lcp.l("Status:"),
						name: tickets_table + ".status",
						type: "select",
						options: [
						{
							label: lcp.l("Open"),
							value: "Open"
						},
						{
							label: lcp.l("Answered"),
							value: "Answered"
						}, 
						{
							label: lcp.l("Customer-Reply"),
							value: "Customer-Reply"
						}, 
						{
							label: lcp.l("In-Progress"),
							value: "In-Progress"
						}, 
						{
							label: lcp.l("Closed"),
							value: "Closed"
						}, 
						]
					}, 
					{
						label: lcp.l("Priority:"),
						name: tickets_table + ".priority",
						type: "select",
						options: [
						{
							label: lcp.l("Low"),
							value: "Low"
						},
						{
							label: lcp.l("Medium"),
							value: "Medium"
						}, 
						{
							label: lcp.l("High"),
							value: "High"
						}, 
						]
					}, 
					{
						label: lcp.l("Client ID:"),
						name: tickets_table + ".id_customer",
						type: "autoComplete",
						fieldInfo: lcp.l("Type the client name."),
					},
					{
						label: lcp.l("Staff ID:"),
						name: tickets_table + ".id_employee",
						type: "autoComplete",
						fieldInfo: lcp.l("Type the staff name."),
					}, 
					{
						label: lcp.l("Subject:"),
						name: tickets_table + ".subject",
					}, 
					{
						label: lcp.l("Message:"),
						name: 'message',
						type:  "textarea",
					}, 
					{
						name: 'reply_from',
						default: 'Staff',
						type: "hidden",
					},
					],
			i18n: {
            create: {
                button: lcp.l("New"),
                title:  lcp.l("Create new entry"),
                submit: lcp.l("Create")
            },
            edit: {
                button: lcp.l("Edit"),
                title:  lcp.l("Edit entry"),
                submit: lcp.l("Update")
            },
            remove: {
                button: lcp.l("Delete"),
                title:  lcp.l("Delete"),
                submit: lcp.l("Delete"),
                confirm: {
                    _: lcp.l("Are you sure you want to delete")+" %d "+lcp.l("entries?"),
                    1: lcp.l("Are sure you want to delete this entry?")
                }
            },
            error: {
                system: lcp.l("An error has occured, please contact the system administrator")
            },
            datetime: {
                previous: lcp.l('Previous'),
                next:     lcp.l('Next'),
                //months:   [ 'Janvier', 'F�vrier', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Ao�t', 'Septembre', 'Octobre', 'Novembre', 'D�cembre' ],
                //weekdays: [ 'Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam' ]
            }
        }
				});
				var tickets_editor_create_button = {
					extend: "create",
					editor: tickets_editor
				};
				var tickets_editor_remove_button = {
					extend: "remove",
					editor: tickets_editor
				};
				var tickets_editor_view_button = {
					extend: 'selectedSingle',
					//sButtonClass: 'marginLeft',
					text: lcp.l('View details'),
					action: function(e, dt, node, config)
					{
						if (tickets_datatable.api().row('.selected').length !== 0)
						{
							var id_ticket = tickets_datatable.api().row('.selected').data()[tickets_table].id_ticket;
							var data = {
								'from' : 'Staff',
								'id_ticket': id_ticket,
							};
							var params = {
								'load': 'getTicket',
								'divs': 
								{
									0: 'ajax_ticket_details_div',
								},
								'params':
								{
									'data': data,
								},
								'preloader':
								{
									'divs':
									{
										0: 'statistics_ajax_load_span',
									},
									'type': 2,
									'style': 3,
								}
							};
							lcp.ajaxController(params, function(result)
							{
								if (!$("#dialog-form-ticket-details").hasClass("ui-dialog-content")) 
									lcp.initDialog('ticket_details');

								$("#dialog-form-ticket-details").dialog("open");
							});
						}
					}
				};
				var tickets_editor_close_ticket_button = {
					extend: 'selectedSingle',
					//sButtonClass: 'marginLeft',
					text: lcp.l('Close ticket'),
					action: function(e, dt, node, config)
					{
						if (tickets_datatable.api().row('.selected').length !== 0)
						{
							var id_ticket = tickets_datatable.api().row('.selected').data()[tickets_table].id_ticket;
							//console.log(tickets_datatable.api().row('.selected').data()); 
							var data = {
								'id_ticket': id_ticket,
								'status': 'Closed',
							};
							var params = {
								'load': 'updateTicket',
								'divs': null,
								'params':
								{
									'data': data,
								},
								'preloader':
								{
									'divs':
									{
										0: 'statistics_ajax_load_span',
									},
									'type': 2,
									'style': 3,
								}
							};
							lcp.ajaxController(params, function(result)
							{
								tickets_datatable.api().ajax.reload();
							});
						}
					}
				};
				var tickets_editor_buttons = [];
				if (lcp_employee_is_superadmin == 'Y')
				{
					tickets_editor_buttons.push(tickets_editor_create_button);
					tickets_editor_buttons.push(tickets_editor_remove_button);
					tickets_editor_buttons.push(tickets_editor_view_button);
					tickets_editor_buttons.push(tickets_editor_close_ticket_button);
				}
				else
				{
					tickets_editor_buttons.push(tickets_editor_create_button);
					tickets_editor_buttons.push(tickets_editor_view_button);
					tickets_editor_buttons.push(tickets_editor_close_ticket_button);
				}
				tickets_datatable = $('#tickets_grid').dataTable(
				{
					dom: "Bfrtip",
					//"processing": true,
					//"serverSide": true,
					"scrollX": true,
					"pageLength": 10,
					"autoWidth": false,
					"language": {
		                "url": lcp_module_url+"libraries/datatables/translations/"+lcp_iso_code+".txt"
		            },
					ajax:
					{
						url: lcp_grid_path + 'tickets',
						type: 'POST',
						data: {
							'loaded_from': 'back',
						}
					},
					columns: [
					{
						data: tickets_table + ".date_add",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							if (row[tickets_table].status == 'Open' || row[tickets_table].status == 'Customer-Reply') return '<span style="font-weight: bold;">' + data + '</span>';
							else return data;
						}
					},
					{
						data: departments_table + ".name",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							if (row[tickets_table].status == 'Open' || row[tickets_table].status == 'Customer-Reply') return '<span style="font-weight: bold;">' + data + '</span>';
							else return data;
						}
					},
					{
						data: tickets_table + ".subject",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							if (row[tickets_table].status == 'Open' || row[tickets_table].status == 'Customer-Reply') return '<span style="font-weight: bold;">' + data.substring(0, 20) + ' [...]</span>';
							else return data.substring(0, 20) + ' [...]';
						}
					},
					{
						data: employee_table + ".firstname",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							if (row[tickets_table].status == 'Open' || row[tickets_table].status == 'Customer-Reply') return '<span style="font-weight: bold;">' + '#' + row[employee_table].id_employee + ' - ' + row[employee_table].firstname + ' ' + row[employee_table].lastname + '</span>';
							else return '#' + row[employee_table].id_employee + ' - ' + row[employee_table].firstname + ' ' + row[employee_table].lastname;
						}
					},
					{
						data: customer_table + ".firstname",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							if (row[tickets_table].status == 'Open' || row[tickets_table].status == 'Customer-Reply') return '<span style="font-weight: bold;">' + '#' + row[customer_table].id_customer + ' - ' + row[customer_table].firstname + ' ' + row[customer_table].lastname + '</span>';
							else return '#' + row[customer_table].id_customer + ' - ' + row[customer_table].firstname + ' ' + row[customer_table].lastname;
						}
					},
					{
						data: tickets_table + ".last_update",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							if (row[tickets_table].status == 'Open' || row[tickets_table].status == 'Customer-Reply') return '<span style="font-weight: bold;">' + data + '</span>';
							else return data;
						}
					},
					{
						data: tickets_table + ".priority",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							if (row[tickets_table].status == 'Open' || row[tickets_table].status == 'Customer-Reply') return '<span style="font-weight: bold;">' + data + '</span>';
							else return data;
						}
					},
					{
						data: tickets_table + ".status",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							if (row[tickets_table].status == 'Open' || row[tickets_table].status == 'Customer-Reply') return '<span style="font-weight: bold;">' + lcp.l(data) + '</span>';
							else return lcp.l(data);
						}
					}, ],
					select: true,
					buttons: tickets_editor_buttons,
				});
								
			}
			else
			{
				lcp.preload({0: 'tickets_ajax_load_span'}, 'on', 3);
				tickets_datatable.api().ajax.reload(function(json)
				{
					lcp.preload({0: 'tickets_ajax_load_span'}, 'off', 3); //$('#myInput').val( json.lastInput );
				});
			}
			//$('#tickets_grid_wrapper').css({'width': parseInt($(window).width()) - 80 + 'px',});
		});	
		
		
		//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
	
	
				//$("#tabs-ratings-a").on('click', function()
		$(document).on('click', '#tabs-ratings-a', function()
		{
			if (!$.fn.DataTable.isDataTable('#ratings_grid'))
			{
				var ratings_table = lcp_db_prefix + lcp_module_name + '_ratings';
				var ratings_editor = new $.fn.dataTable.Editor(
				{
					//ajax: lcp_grid_path + 'ratings',
					ajax:
					{
						url: lcp_grid_path + 'ratings',
						type: 'POST',
					},
					table: "#ratings_grid",
					fields: [
					{
						label: lcp.l("Name:"),
						name: ratings_table + ".name",
					}, ],
			i18n: {
            create: {
                button: lcp.l("New"),
                title:  lcp.l("Create new entry"),
                submit: lcp.l("Create")
            },
            edit: {
                button: lcp.l("Edit"),
                title:  lcp.l("Edit entry"),
                submit: lcp.l("Update")
            },
            remove: {
                button: lcp.l("Delete"),
                title:  lcp.l("Delete"),
                submit: lcp.l("Delete"),
                confirm: {
                    _: lcp.l("Are you sure you want to delete")+" %d "+lcp.l("entries?"),
                    1: lcp.l("Are sure you want to delete this entry?")
                }
            },
            error: {
                system: lcp.l("An error has occured, please contact the system administrator")
            },
            datetime: {
                previous: lcp.l('Previous'),
                next:     lcp.l('Next'),
                //months:   [ 'Janvier', 'F�vrier', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Ao�t', 'Septembre', 'Octobre', 'Novembre', 'D�cembre' ],
                //weekdays: [ 'Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam' ]
            }
        }
				});
				var ratings_editor_remove_button = {
					extend: "remove",
					editor: ratings_editor
				};
				var ratings_editor_view_button = {
					extend: 'selectedSingle',
					//sButtonClass: 'marginLeft',
					text: lcp.l('View details'),
					action: function(e, dt, node, config)
					{
						if (ratings_datatable.api().row('.selected').length !== 0)
						{
							var id_rating = ratings_datatable.api().row('.selected').data()[ratings_table].id_rating;
							var data = {
								'id_rating': id_rating,
							};
							var params = {
								'load': 'getRating',
								'divs': null,
								'params':
								{
									'data': data,
								},
								'preloader':
								{
									'divs':
									{
										0: 'statistics_ajax_load_span',
									},
									'type': 2,
									'style': 3,
								}
							};
							lcp.ajaxController(params, function(result)
							{
								var res = JSON.parse(result);
								/*console.log(res); return;*/
								$("#ratings_politness").html(lcp.generateRatingStars(res.politness));
								$("#ratings_qualification").html(lcp.generateRatingStars(res.qualification));
								$("#ratings_date").html(res.date_add);
								$("#ratings_internal").html(res.internal);
								$("#ratings_sender_name").html(res.name);
								$("#ratings_sender_email").html(res.email);
								$("#ratings_sender_phone").html(res.phone);
								$("#ratings_sender_company").html(res.company);
								$("#ratings_comment").html(res.comment);
								if (!$("#dialog-form-ratings").hasClass("ui-dialog-content")) 
									lcp.initDialog('ratings');
								$("#dialog-form-ratings").dialog("open");
							});
						}
					}
				};
				var ratings_editor_mark_as_read_button = {
					extend: 'selectedSingle',
					//sButtonClass: 'marginLeft',
					text: lcp.l('Mark as read'),
					action: function(e, dt, node, config)
					{
						if (ratings_datatable.api().row('.selected').length !== 0)
						{
							var id_rating = ratings_datatable.api().row('.selected').data()[ratings_table].id_rating;
							var data = {
								'id_rating': id_rating,
								'status': 'Read',
							};
							var params = {
								'load': 'updateRating',
								'divs': null,
								'params':
								{
									'data': data,
								},
								'preloader':
								{
									'divs':
									{
										0: 'statistics_ajax_load_span',
									},
									'type': 2,
									'style': 3,
								}
							};
							lcp.ajaxController(params, function(result)
							{
								ratings_datatable.api().ajax.reload();
							});
						}
					}
				};
				var ratings_editor_mark_as_unread_button = {
					extend: 'selectedSingle',
					//sButtonClass: 'marginLeft',
					text: lcp.l('Mark as unread'),
					action: function(e, dt, node, config)
					{
						if (ratings_datatable.api().row('.selected').length !== 0)
						{
							var id_rating = ratings_datatable.api().row('.selected').data()[ratings_table].id_rating;
							var data = {
								'id_rating': id_rating,
								'status': 'Unread',
							};
							var params = {
								'load': 'updateRating',
								'divs': null,
								'params':
								{
									'data': data,
								},
								'preloader':
								{
									'divs':
									{
										0: 'statistics_ajax_load_span',
									},
									'type': 2,
									'style': 3,
								}
							};
							lcp.ajaxController(params, function(result)
							{
								ratings_datatable.api().ajax.reload();
							});
						}
					}
				};
				var ratings_editor_view_matching_chat_button = {
					extend: 'selectedSingle',
					//sButtonClass: 'marginLeft',
					text: lcp.l('View matching chat'),
					action: function(e, dt, node, config)
					{
						if (ratings_datatable.api().row('.selected').length !== 0)
						{
							var id_rating = ratings_datatable.api().row('.selected').data()[ratings_table].id_rating;
							var data = {
								'id_rating': id_rating,
							};
							var params = {
								'load': 'getRating',
								'divs': null,
								'params':
								{
									'data': data,
								},
								'preloader':
								{
									'divs':
									{
										0: 'statistics_ajax_load_span',
									},
									'type': 2,
									'style': 3,
								}
							};
							lcp.ajaxController(params, function(result)
							{
								var res = JSON.parse(result);
								var id_thread = res.id_thread;
								var data2 = {
									'id_thread': id_thread,
								};
								var params2 = {
									'load': 'getThread',
									'divs': null,
									'params':
									{
										'data': data2,
									},
									'preloader':
									{
										'divs':
										{
											0: 'statistics_ajax_load_span',
										},
										'type': 2,
										'style': 3,
									}
								};
								lcp.ajaxController(params2, function(result2)
								{
									var res2 = JSON.parse(result2);
									$("#archive_message").html(res2.messages);
									if (!$("#dialog-form-archive").hasClass("ui-dialog-content")) 
										lcp.initDialog('archive');
									$("#dialog-form-archive").dialog("open");
								});
							});
						}
					}
				};
				var ratings_editor_buttons = [];
				if (lcp_employee_is_superadmin == 'Y')
				{
					ratings_editor_buttons.push(ratings_editor_remove_button);
					ratings_editor_buttons.push(ratings_editor_view_button);
					ratings_editor_buttons.push(ratings_editor_mark_as_read_button);
					ratings_editor_buttons.push(ratings_editor_mark_as_unread_button);
					ratings_editor_buttons.push(ratings_editor_view_matching_chat_button);
				}
				else
				{
					ratings_editor_buttons.push(ratings_editor_view_button);
					ratings_editor_buttons.push(ratings_editor_mark_as_read_button);
					ratings_editor_buttons.push(ratings_editor_mark_as_unread_button);
					ratings_editor_buttons.push(ratings_editor_view_matching_chat_button);
				}
				ratings_datatable = $('#ratings_grid').dataTable(
				{
					dom: "Bfrtip",
					//"processing": true,
					//"serverSide": true,
					"scrollX": true,
					"pageLength": 10,
					"autoWidth": false,
					"language": {
		                "url": lcp_module_url+"libraries/datatables/translations/"+lcp_iso_code+".txt"
		            },
					ajax:
					{
						url: lcp_grid_path + 'ratings',
						type: 'POST',
					},
					columns: [
					{
						data: ratings_table + ".politness",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							return lcp.generateRatingStars(data);
						}
					},
					{
						data: ratings_table + ".qualification",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							return lcp.generateRatingStars(data);
						}
					},
					{
						data: ratings_table + ".date_add",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							if (row[ratings_table].status == 'Unread') return '<span style="font-weight: bold;">' + data + '</span>';
							else return data;
						}
					},
					{
						data: ratings_table + ".internal",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							if (row[ratings_table].status == 'Unread') return '<span style="font-weight: bold;">' + data + '</span>';
							else return data;
						}
					},
					{
						data: ratings_table + ".name",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							if (row[ratings_table].status == 'Unread') return '<span style="font-weight: bold;">' + data + '</span>';
							else return data;
						}
					},
					{
						data: ratings_table + ".email",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							if (row[ratings_table].status == 'Unread') return '<span style="font-weight: bold;">' + data + '</span>';
							else return data;
						}
					},
					{
						data: ratings_table + ".company",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							if (row[ratings_table].status == 'Unread') return '<span style="font-weight: bold;">' + data + '</span>';
							else return data;
						}
					},
					{
						data: ratings_table + ".comment",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							if (row[ratings_table].status == 'Unread') return '<span style="font-weight: bold;">' + data.substring(0, 20) + ' [...]</span>';
							else return data.substring(0, 20) + ' [...]';
						}
					},
					{
						data: ratings_table + ".status",
						className: "dt-body-center",
						render: function(data, type, row, meta)
						{
							if (row[ratings_table].status == 'Unread') return '<span style="font-weight: bold;">' + lcp.l(data) + '</span>';
							else return lcp.l(data);
						}
					}, ],
					select: true,
					buttons: ratings_editor_buttons,
				});
				
			}
			else
			{
				lcp.preload({0: 'ratings_ajax_load_span'}, 'on', 3);
				ratings_datatable.api().ajax.reload(function(json)
				{
					lcp.preload({0: 'ratings_ajax_load_span'}, 'off', 3); //$('#myInput').val( json.lastInput );
				});
			}
			//$('#ratings_grid_wrapper').css({'width': parseInt($(window).width()) - 80 + 'px',});
		});
	
		//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
	
	
		
		//$("#tabs-logs-a").on('click', function()
		$(document).on('click', '#tabs-logs-a', function()
		{

			if (!$.fn.DataTable.isDataTable('#logs_grid'))
			{
				var logs_table = lcp_db_prefix + lcp_module_name + '_logs';
				var logs_editor = new $.fn.dataTable.Editor(
				{
					//ajax: lcp_grid_path + 'logs',
					ajax:
					{
						url: lcp_grid_path + 'logs',
						type: 'POST',
					},
					table: "#logs_grid",
					fields: [
					{
						label: lcp.l("Name:"),
						name: logs_table + ".name",
					}, ],
			i18n: {
            create: {
                button: lcp.l("New"),
                title:  lcp.l("Create new entry"),
                submit: lcp.l("Create")
            },
            edit: {
                button: lcp.l("Edit"),
                title:  lcp.l("Edit entry"),
                submit: lcp.l("Update")
            },
            remove: {
                button: lcp.l("Delete"),
                title:  lcp.l("Delete"),
                submit: lcp.l("Delete"),
                confirm: {
                    _: lcp.l("Are you sure you want to delete")+" %d "+lcp.l("entries?"),
                    1: lcp.l("Are sure you want to delete this entry?")
                }
            },
            error: {
                system: lcp.l("An error has occured, please contact the system administrator")
            },
            datetime: {
                previous: lcp.l('Previous'),
                next:     lcp.l('Next'),
                //months:   [ 'Janvier', 'F�vrier', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Ao�t', 'Septembre', 'Octobre', 'Novembre', 'D�cembre' ],
                //weekdays: [ 'Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam' ]
            }
        }
				});
				var logs_editor_create_button = {};
				var logs_editor_edit_button = {};
				var logs_editor_remove_button = {
					extend: "remove",
					editor: logs_editor
				};
				var logs_editor_buttons = [];
				if (lcp_employee_is_superadmin == 'Y')
				{
					logs_editor_buttons.push(logs_editor_remove_button);
				}
				else
				{
					logs_editor_buttons = [];
				}
				logs_datatable = $('#logs_grid').dataTable(
				{
					dom: "Bfrtip",
					//"processing": true,
					//"serverSide": true,
					"scrollX": true,
					"pageLength": 10,
					"autoWidth": false,
					"language": {
		                "url": lcp_module_url+"libraries/datatables/translations/"+lcp_iso_code+".txt"
		            },
					ajax:
					{
						url: lcp_grid_path + 'logs',
						type: 'POST',
					},
					columns: [
					{
						data: logs_table + ".date_add",
						className: "dt-body-center",
					},
					{
						data: logs_table + ".message"
					}, ],
					select: true,
					buttons: logs_editor_buttons,
				});
				
			}
			else
			{
				lcp.preload({0: 'logs_ajax_load_span'}, 'on', 3);
				logs_datatable.api().ajax.reload(function(json)
				{
					lcp.preload({0: 'logs_ajax_load_span'}, 'off', 3); //$('#myInput').val( json.lastInput );
				});
			}
			//$('#logs_grid_wrapper').css({'width': parseInt($(window).width()) - 80 + 'px',});
		});	

	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
});
{/literal}
</script>	