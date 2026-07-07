{assign var=template value="`$smarty.current_dir`\\`$smarty.template`"}
<div id="tabs-standalone-integration-settings" class="">
	<div class="row lcp panel-head border-bottom">
		{lang s='Settings'}</span>
	</div>


		<br>

		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Enable browser notifications on new chat request:'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="browser_notifications_on_new_chat" id="browser_notifications_on_new_chat_y" value="Y">
					<label class="radioCheck" for="browser_notifications_on_new_chat_y">{lang s='Yes'}</label>
					<input type="radio" name="browser_notifications_on_new_chat" id="browser_notifications_on_new_chat_n" value="N">
					<label class="radioCheck" for="browser_notifications_on_new_chat_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
			</div>
		</div>

		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Enable browser notifications on new message:'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="browser_notifications_on_new_message" id="browser_notifications_on_new_message_y" value="Y">
					<label class="radioCheck" for="browser_notifications_on_new_message_y">{lang s='Yes'}</label>
					<input type="radio" name="browser_notifications_on_new_message" id="browser_notifications_on_new_message_n" value="N">
					<label class="radioCheck" for="browser_notifications_on_new_message_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
			</div>
		</div>

		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Send emails method:'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-xl">
					<input type="radio" name="send_emails_method" id="send_emails_method_smtp" value="smtp">
					<label class="radioCheck" for="send_emails_method_smtp">{lang s='SMTP'}</label>
					<input type="radio" name="send_emails_method" id="send_emails_method_phpmail" value="phpmail">
					<label class="radioCheck" for="send_emails_method_phpmail">{lang s='PHP Mail'}</label>
					<a class="slide-button btn"></a>
				</span>
				<p class="help-block">{lang s='If you select SMTP it will use the prestashop SMTP settings that you setuped.'}</p>
			</div>
		</div>

		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Send email to admin on first chat message:'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="send_email_to_admin_on_first_message" id="send_email_to_admin_on_first_message_y" value="Y">
					<label class="radioCheck" for="send_email_to_admin_on_first_message_y">{lang s='Yes'}</label>
					<input type="radio" name="send_email_to_admin_on_first_message" id="send_email_to_admin_on_first_message_n" value="N">
					<label class="radioCheck" for="send_email_to_admin_on_first_message_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
			</div>
		</div>

		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Enable CAPTCHA when customer enters the chat conversation:'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="show_captcha" id="show_captcha_y" value="Y">
					<label class="radioCheck" for="show_captcha_y">{lang s='Yes'}</label>
					<input type="radio" name="show_captcha" id="show_captcha_n" value="N">
					<label class="radioCheck" for="show_captcha_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
			</div>
		</div>
		<!--
		<div class="form-group">
			<label for="gogole_maps_api_key" class="col-sm-3 control-label">{lang s='Google maps api key:'}</label>
			<div class="col-sm-9">
				<input type="text" class="form-control fixed-width-xxl lcp formfield" name="gogole_maps_api_key" id="gogole_maps_api_key" placeholder="">
				<p class="help-block">{lang s='In order to get your google maps key please follow the steps from this link:'}<br><a href="https://developers.google.com/maps/documentation/javascript/get-api-key" target="_blank">https://developers.google.com/maps/documentation/javascript/get-api-key</a></p>
			</div>
		</div>
		-->
		<div class="form-group">
			<label for="offline_messages_go_to" class="col-sm-3 control-label">{lang s='Where should offline messages go?:'}</label>
			<div class="col-sm-9">
				<table border="0" width="100%">
				<tr>
					<td width="20">
					<input type="checkbox" name="offline_messages_go_to_shop_email" id="offline_messages_go_to_shop_email" value="Y"></td>
					<td>{lang s='Shop Email'}</td>
				</tr>
				<tr>
					<td width="20">
					<input type="checkbox" name="offline_messages_go_to_all_employees" id="offline_messages_go_to_all_employees" value="Y"></td>
					<td>{lang s='All employees'}</td>
				</tr>
				<tr>
					<td width="20">
					<input type="checkbox" name="offline_messages_go_to_custom_emails" id="offline_messages_go_to_custom_emails" value="Y"></td>
					<td>{lang s='Custom emails'}</td>
				</tr>
				</table>
				<div id="offline_messages_go_to_div">	
					<input type="text" class="form-control fixed-width-xxl lcp formfield" name="offline_messages_go_to" id="offline_messages_go_to" placeholder="demo@demo.com">
					<p class="help-block">{lang s='This field support multiple emails separated by comma.'}</p>
				</div>
			</div>
		</div>

		<div class="form-group">
			<label for="end_inactive_chat_session_after" class="col-sm-3 control-label">{lang s='Automatically end chat session if customer is not active for more than:'}</label>
			<div class="col-sm-9">
				<input type="text" class="form-control fixed-width-xs lcp formfield" name="end_inactive_chat_session_after" id="end_inactive_chat_session_after" placeholder="30">minutes
			</div>
		</div>

		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Force "online":'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="force_online" id="force_online_y" value="Y">
					<label class="radioCheck" for="force_online_y">{lang s='Yes'}</label>
					<input type="radio" name="force_online" id="force_online_n" value="N">
					<label class="radioCheck" for="force_online_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
				<p class="help-block">{lang s='Always display online even if all staff members are offline.'}</p>
			</div>
		</div>

		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Display chat on backend dashboard only:'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="display_on_dashboard_only" id="display_on_dashboard_only_y" value="Y">
					<label class="radioCheck" for="display_on_dashboard_only_y">{lang s='Yes'}</label>
					<input type="radio" name="display_on_dashboard_only" id="display_on_dashboard_only_n" value="N">
					<label class="radioCheck" for="display_on_dashboard_only_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
			</div>
		</div>

		<div id="local_ajax_settings_tbody" style=""> 
			<div class="form-group">
				<label for="lcp_sync_chat_interval_backend" class="col-sm-3 control-label">{lang s='Sync Chat Interval Backend:'}</label>
				<div class="col-sm-9">
					<input {if $employee_is_superadmin != 'Y'}disabled{/if} type="text" class="form-control fixed-width-xs pull-left lcp formfield" name="lcp_sync_chat_interval_backend" id="lcp_sync_chat_interval_backend" placeholder="7">
					<div class="pull-left">&nbsp;{lang s='seconds'}</div>
					<div class="pull-left help-block" style="margin: 0px; padding: 0px;">&nbsp;{lang s='(default is 5 seconds) - only SuperAdmin user can change this'}</div>
				</div>
			</div>
		
			<div class="form-group">
				<label for="lcp_sync_chat_interval_frontend" class="col-sm-3 control-label">{lang s='Sync Chat Interval Frontend:'}</label>
				<div class="col-sm-9">
					<input {if $employee_is_superadmin != 'Y'}disabled{/if} type="text" class="form-control fixed-width-xs pull-left lcp formfield" name="lcp_sync_chat_interval_frontend" id="lcp_sync_chat_interval_frontend" placeholder="7">
					<div class="pull-left">&nbsp;{lang s='seconds'}</div>
					<div class="pull-left help-block" style="margin: 0px; padding: 0px;">&nbsp;{lang s='(default is 5 seconds) - only SuperAdmin user can change this'}</div>
				</div>
			</div>
		</div>

		<div class="form-group">
			<label for="new_chat_sound" class="col-sm-3 control-label">{lang s='New chat request sound'}</label>
			<div class="col-sm-9">
				<select name="new_chat_sound" id="new_chat_sound" class="form-control fixed-width-xl lcp formfield">
					<option value="none">{lang s='--no sound--'}</option>
					{foreach from=$sounds key=key item=value}
						<option value="{$value|escape:'quotes':'UTF-8'}">{$value|escape:'quotes':'UTF-8'}</option>
					{/foreach}
				</select>
				<p class="help-block">{lang s='If you want more sounds you can put .mp3 files in:'} {$module_path|escape:'quotes':'UTF-8'}sounds/</p>
			</div>
		</div>

		<div class="form-group">
			<label for="new_message_sound" class="col-sm-3 control-label">{lang s='New message sound'}</label>
			<div class="col-sm-9">
				<select name="new_message_sound" id="new_message_sound" class="form-control fixed-width-xl lcp formfield">
					<option value="none">{lang s='--no sound--'}</option>
					{foreach from=$sounds key=key item=value}
						<option value="{$value|escape:'quotes':'UTF-8'}">{$value|escape:'quotes':'UTF-8'}</option>
					{/foreach}
				</select>
				<p class="help-block">{lang s='If you want more sounds you can put .mp3 files in:'} {$module_path|escape:'quotes':'UTF-8'}sounds/</p>
			</div>
		</div>


		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Enable sound in frontend:'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="sound_in_frontend" id="sound_in_frontend_y" value="Y">
					<label class="radioCheck" for="sound_in_frontend_y">{lang s='Yes'}</label>
					<input type="radio" name="sound_in_frontend" id="sound_in_frontend_n" value="N">
					<label class="radioCheck" for="sound_in_frontend_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
			</div>
		</div>
		
		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Enable sound in backend:'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="sound_in_backend" id="sound_in_backend_y" value="Y">
					<label class="radioCheck" for="sound_in_backend_y">{lang s='Yes'}</label>
					<input type="radio" name="sound_in_backend" id="sound_in_backend_n" value="N">
					<label class="radioCheck" for="sound_in_backend_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
			</div>
		</div>


		
		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='New chat rings to staff:'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-xxl">
					<input type="radio" name="new_chat_rings_to" id="new_chat_rings_to_most_available" value="most-available">
					<label class="radioCheck" for="new_chat_rings_to_most_available">{lang s='Most Available'}</label>
					<input type="radio" name="new_chat_rings_to" id="new_chat_rings_to_all" value="all">
					<label class="radioCheck" for="new_chat_rings_to_all">{lang s='All'}</label>
					<a class="slide-button btn"></a>
				</span>
				<p class="help-block">{lang s='If you set to `All`, the new chats will ring to all staff until someone answers the chat, if you set `Most Available` it will ring to the staff with fewer online chats.'}</p>
			</div>
		</div>
		
		<hr>
			<div class="row">
			<div class="col-sm-6 col-sm-offset-3">
				<a href="javascript:{}" name="save_standalone_settings" id="save_standalone_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_menu_settings_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
			</div>

		<br>


</div>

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

	$("#save_standalone_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;
		
		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': {
					'browser_notifications_on_new_chat': $('input[name=browser_notifications_on_new_chat]:checked').val(),
					'browser_notifications_on_new_message': $('input[name=browser_notifications_on_new_message]:checked').val(),
					'send_emails_method': $('input[name=send_emails_method]:checked').val(),
					'send_email_to_admin_on_first_message': $('input[name=send_email_to_admin_on_first_message]:checked').val(),
					'show_captcha': $('input[name=show_captcha]:checked').val(),
					'gogole_maps_api_key': $('#gogole_maps_api_key').val(),
					'offline_messages_go_to_shop_email': ( $('#offline_messages_go_to_shop_email').is(':checked') ? 'Y' : 'N' ),
					'offline_messages_go_to_all_employees': ( $('#offline_messages_go_to_all_employees').is(':checked') ? 'Y' : 'N' ),
					'offline_messages_go_to_custom_emails': ( $('#offline_messages_go_to_custom_emails').is(':checked') ? 'Y' : 'N' ),
					'offline_messages_go_to': $('#offline_messages_go_to').val(),
					'end_inactive_chat_session_after': $('#end_inactive_chat_session_after').val(),
					'force_online': $('input[name=force_online]:checked').val(),
					'display_on_dashboard_only': $('input[name=display_on_dashboard_only]:checked').val(),
					'sync_chat_interval_backend': $('#lcp_sync_chat_interval_backend').val(),
					'sync_chat_interval_frontend': $('#lcp_sync_chat_interval_frontend').val(),
					'new_chat_sound': $('#new_chat_sound').val(),
					'new_message_sound': $('#new_message_sound').val(),
					'sound_in_frontend': $('input[name=sound_in_frontend]:checked').val(),
					'sound_in_backend': $('input[name=sound_in_backend]:checked').val(),
					'new_chat_rings_to': $('input[type=radio][name=new_chat_rings_to]:checked').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_standalone_settings_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);
			if (res.success == true)
				alert(lcp.l('The settings save was successful!'));
			else
				alert(lcp.l('You can`t save settings in DEMO MODE!'));
		});
	});


	$(document).on('change', "#offline_messages_go_to_custom_emails", function()
	{
		if ($(this).is(':checked'))
		{
			$('#offline_messages_go_to_div').show();
		}
		else
		{
			$('#offline_messages_go_to_div').hide();
		}
	});

	$(document).on('blur', 'input[id^="lcp_sync"]', function()
	{
		var number  = $(this).val();
		
		if (number == '' || number == 0) 
			number = 2;
		else
			number = parseInt(number);

		$(this).val(number);

	});

});
{/literal}
</script>