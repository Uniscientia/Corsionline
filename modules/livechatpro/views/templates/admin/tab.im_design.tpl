{assign var=template value="`$smarty.current_dir`\\`$smarty.template`"}
<div id="tabs-im-design" class="">

	<div class="row">
		<div class="col-xs-8 col-sm-8 col-md-8 col-lg-8 lcp border-right" id="">

	<div class="row lcp panel-head border-bottom">
		{lang s='IM design'}
	</div>
	<br>
	
	
			<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Display message statuses:'}</label>
			<div class="col-sm-9">
				<table border="0" width="100%">
					<tr>
						<td width="20">
						<input type="checkbox" name="display_message_statuses_sent" id="display_message_statuses_sent" value="Y"></td>
						<td width="20"><span class="fa fa-check"></span></td>
						<td>{lang s='Sent'}</td>
					</tr>
					<tr>
						<td width="20">
						<input type="checkbox" name="display_message_statuses_delivered" id="display_message_statuses_delivered" value="Y"></td>
						<td width="20"><span class="fa fa-check-circle"></span></td>
						<td>{lang s='Delivered'}</td>
					</tr>
					<tr>
						<td width="20">
						<input type="checkbox" name="display_message_statuses_seen" id="display_message_statuses_seen" value="Y"></td>
						<td width="20"><span class="fa fa-eye"></span></td>
						<td>{lang s='Seen'}</td>
					</tr>
					<tr>
						<td width="20">
						<input type="checkbox" name="display_message_statuses_writing" id="display_message_statuses_writing" value="Y"></td>
						<td width="20"><span class="fa fa-pencil"></span></td>
						<td>{lang s='Writing'}</td>
					</tr>
				</table>
		    </div>
		</div>
	

		
	
		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Display shop name (instead of employee name) when chatting with customer:'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-lg">
		    		<input type="radio" name="display_shop_name_instead_of_employee_name" id="display_shop_name_instead_of_employee_name_y" value="Y">
		    		<label class="radioCheck" for="display_shop_name_instead_of_employee_name_y">{lang s='Yes'}</label>
		    		<input type="radio" name="display_shop_name_instead_of_employee_name" id="display_shop_name_instead_of_employee_name_n" value="N">
		    		<label class="radioCheck" for="display_shop_name_instead_of_employee_name_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
		    	</span>
		    </div>
		</div>
		
		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Display message time:'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-lg">
		    		<input type="radio" name="display_message_time" id="display_message_time_y" value="Y">
		    		<label class="radioCheck" for="display_message_time_y">{lang s='Yes'}</label>
		    		<input type="radio" name="display_message_time" id="display_message_time_n" value="N">
		    		<label class="radioCheck" for="display_message_time_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
		    	</span>
		    </div>
		</div>
		
		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Display contact form link:'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-lg">
		    		<input type="radio" name="display_contact_form_link" id="display_contact_form_link_y" value="Y">
		    		<label class="radioCheck" for="display_contact_form_link_y">{lang s='Yes'}</label>
		    		<input type="radio" name="display_contact_form_link" id="display_contact_form_link_n" value="N">
		    		<label class="radioCheck" for="display_contact_form_link_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
		    	</span>
		    </div>
		</div>
		
		<!--
		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Enable "send this message trough email" option:'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-lg">
		    		<input type="radio" name="send_message_trough_email" id="send_message_trough_email_y" value="Y">
		    		<label class="radioCheck" for="send_message_trough_email_y">{lang s='Yes'}</label>
		    		<input type="radio" name="send_message_trough_email" id="send_message_trough_email_n" value="N">
		    		<label class="radioCheck" for="send_message_trough_email_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
		    	</span>
		    </div>
		</div>
		-->
	
		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Display "Send" button (in chat):'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-lg">
		    		<input type="radio" name="display_send_button" id="display_send_button_y" value="Y">
		    		<label class="radioCheck" for="display_send_button_y">{lang s='Yes'}</label>
		    		<input type="radio" name="display_send_button" id="display_send_button_n" value="N">
		    		<label class="radioCheck" for="display_send_button_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
		    	</span>
		    </div>
		</div>
		
		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Press "enter" key to send message:'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-lg">
		    		<input type="radio" name="press_enter_to_send" id="press_enter_to_send_y" value="Y">
		    		<label class="radioCheck" for="press_enter_to_send_y">{lang s='Yes'}</label>
		    		<input type="radio" name="press_enter_to_send" id="press_enter_to_send_n" value="N">
		    		<label class="radioCheck" for="press_enter_to_send_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
		    	</span>
		    </div>
		</div>
	
		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Allow customer to rate a conversation:'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-lg">
		    		<input type="radio" name="staff_qualification" id="staff_qualification_y" value="Y">
		    		<label class="radioCheck" for="staff_qualification_y">{lang s='Yes'}</label>
		    		<input type="radio" name="staff_qualification" id="staff_qualification_n" value="N">
		    		<label class="radioCheck" for="staff_qualification_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
		    	</span>
		    </div>
		</div>
	
		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Enable emoticons:'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-lg">
		    		<input type="radio" name="show_emoticons" id="show_emoticons_y" value="Y">
		    		<label class="radioCheck" for="show_emoticons_y">{lang s='Yes'}</label>
		    		<input type="radio" name="show_emoticons" id="show_emoticons_n" value="N">
		    		<label class="radioCheck" for="show_emoticons_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
		    	</span>
		    </div>
		</div>
		
		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Show staff / client names:'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-lg">
		    		<input type="radio" name="show_names" id="show_names_y" value="Y">
		    		<label class="radioCheck" for="show_names_y">{lang s='Yes'}</label>
		    		<input type="radio" name="show_names" id="show_names_n" value="N">
		    		<label class="radioCheck" for="show_names_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
		    	</span>
		    	<p class="help-block">{lang s='This option gives the possibility to display or hide the customer / staff names when they write a message in the chat box.'}</p>
		    </div>
		</div>
		
		
		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Show staff / client avatars:'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-lg">
		    		<input type="radio" name="show_avatars" id="show_avatars_y" value="Y">
		    		<label class="radioCheck" for="show_avatars_y">{lang s='Yes'}</label>
		    		<input type="radio" name="show_avatars" id="show_avatars_n" value="N">
		    		<label class="radioCheck" for="show_avatars_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
		    	</span>
		    	<p class="help-block">{lang s='This option gives the possibility to display or hide the customer / staff avatars when they write a message in the chat box.'}</p>
		    </div>
		</div>



		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Visitors can upload files:'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-lg">
		    		<input type="radio" name="visitors_can_upload_files" id="visitors_can_upload_files_y" value="Y">
		    		<label class="radioCheck" for="visitors_can_upload_files_y">{lang s='Yes'}</label>
		    		<input type="radio" name="visitors_can_upload_files" id="visitors_can_upload_files_n" value="N">
		    		<label class="radioCheck" for="visitors_can_upload_files_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
		    	</span>
		    	<p class="help-block">{lang s='Permit or restrict the possibility for the visitors to upload files in chat conversations.'}</p>
		    </div>
		</div>
		
		<hr>

			<div class="row">
			<div class="col-sm-6 col-sm-offset-3">
				<a href="javascript:{}" name="save_im_settings" id="save_im_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_im_settings_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
			</div>
	<br>
	
	</div><!-- end col 8 -->
	
	
	<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
		<div style="padding: 0px 10px;">
			<div id="preview_im">
				
				<div class="lcp panel-head border-bottom">{lang s='Preview chat (chatting...)'}</div>
					<br>
						<div class="" id="preview_chatting_chat_table">

						<div id="preview_chatting_chat_header_table" class="row" style="">
							<div style="margin-left: 70px; margin-top: 11px; line-height: 30px;" class="online_status_bubble pull-left"></div>
							<div id="preview_chatting_header_message" class="pull-left">&nbsp;&nbsp;{lang s='Talk to us'}</div>
							<div style="line-height: 30px; cursor: hand; cursor: pointer;" title="Close" class="fa fa-times-circle pull-right"></div>
							<div id="preview_chatting_display_message_statuses_writing" style="line-height: 30px; cursor: hand; cursor: pointer;" title="" class="fa fa-pencil pull-right"></div>
							<div id="preview_chatting_display_message_statuses_seen" style="line-height: 30px; cursor: hand; cursor: pointer;" title="" class="fa fa-eye pull-right"></div>
						</div>
						
						<div id="preview_chatting_subheader_shopinfo">
							<div id="preview_chatting_subheader_logo">
								<img id="preview_chatting_subheader_logo_img" src="{$module_path|escape:'quotes':'UTF-8'}views/img/avatars/{$primary_settings.shop_avatar}">
							</div>
							<div id="preview_chatting_subheader_text"><b>Test shop name.</b><br>Ask whatever you want!</div>
						</div>

						<div id="preview_chatting_chat_inner_table" style="">

							<br>
							<div style="margin-left: 40px;" align="right"> 
								<table border="0" cellspacing="0" cellpadding="0"> 
									
									<tr> 
										<td id="preview_chatting_chat_bubble_staff_td" align="center" style="text-align: center !important; border-radius: 5px !important; background-color: white !important; padding: 2px !important;"> 
											Hi, how can I help you sir?
										</td>
										<td id="preview_chatting_chat_avatar_staff_td" valign="top" style="width: 40px; height: 40px; vertical-align: top; padding: 2px;"> 
											<img style="vertical-align: top;" border="0" src="{$module_path|escape:'quotes':'UTF-8'}views/img/avatars/male9-40x40.png" width="40" height="40"> 
										</td>
									</tr> 
									<tr> 
										<td style="text-align: left; color: #AAAAAA; font-size: x-small;" colspan="2"> 
											Staff: <b><span id="preview_chatting_chat_bubble_staff_name">Staff Name</span></b> <span id="preview_chatting_staff_message_time">(9:45 AM)</span> <span id="preview_chatting_display_message_statuses_sent_staff" class="fa fa-check"></span>
										</td>
									</tr> 
									
								</table> 
							</div>
							<!-- --------------------------------------------------- -->
							<br>
							<div style="margin-right: 40px;" align="left"> 
								<table border="0" cellspacing="0" cellpadding="0"> 
									
									<tr> 
										<td id="preview_chatting_chat_avatar_client_td" valign="top" style="width: 40px; height: 40px; vertical-align: top; padding: 2px;"> 
											<img style="vertical-align: top;" border="0" src="{$module_path|escape:'quotes':'UTF-8'}views/img/avatars/sample-40x40.png" width="40" height="40"> 
										</td>
										<td id="preview_chatting_chat_bubble_client_td" align="center" style="text-align: center !important; border-radius: 5px !important; background-color: white !important; padding: 2px !important;"> 
											Hello, i need help with my purchase, can you please check the order no. ?
										</td>
									</tr> 
									<tr> 
										<td style="text-align: right; color: #AAAAAA; font-size: x-small;" colspan="2"> 
											Client: <b><span id="preview_chatting_chat_bubble_client_name">Client Name</span></b> <span id="preview_chatting_client_message_time">(9:46 AM)</span> <span id="preview_chatting_display_message_statuses_sent_client" class="fa fa-check"></span>
										</td>
									</tr> 
								</table> 
							</div>
							
							
							

						</div>
						
						<div id="preview_chatting_footer" class="" style="height: 55px; padding: 5px;">
							<table border="0" width="100%" cellspacing="0" cellpadding="0">
								<tr>
									<td style="width: 35px; padding: 0px 2px !important" id="preview_chatting_footer_emoticons_btn"><a href="javascript:{}" class="lcp chat-button"><span class="icon-smile fa fa-smile"></span></a></td>
									<td style="width: 35px; padding: 0px 2px !important" id="preview_chatting_footer_upload_files_btn"><a href="javascript:{}" class="lcp chat-button"><span class="icon-paperclip fa fa-paperclip"></span></a></td>
									<td style="padding: 0px 2px !important;"><input class="form-control lcp formfield" type="text" name="" placeholder="{lang s='message...'}"></td>
									<td style="padding: 0px 2px !important"><a style="display: inline-block; width: 60px;" id="preview_chatting_footer_send_btn" href="javascript:{}" class="lcp chat-button"><span class="fa fa-paper-plane"></span>&nbsp;<span id="preview_button_label_when_chatting"></span></span></a></td>
								</tr>
							</table>
							<table border="0" width="100%">
								<tr>
									<td align="left">
										<div id="preview_chatting_footer_staff_qualification">
											<div class="pull-left">{lang s='Rate support:'}</div>
											<img class="pull-left" style="margin: 2px 0px; cursor: hand; cursor: pointer;" border="0" src="{$module_path|escape:'quotes':'UTF-8'}views/img/star-full-small.png">
											<img class="pull-left" style="margin: 2px 0px; cursor: hand; cursor: pointer;" border="0" src="{$module_path|escape:'quotes':'UTF-8'}views/img/star-full-small.png">
											<img class="pull-left" style="margin: 2px 0px; cursor: hand; cursor: pointer;" border="0" src="{$module_path|escape:'quotes':'UTF-8'}views/img/star-full-small.png">
											<img class="pull-left" style="margin: 2px 0px; cursor: hand; cursor: pointer;" border="0" src="{$module_path|escape:'quotes':'UTF-8'}views/img/star-full-small.png">
											<img class="pull-left" style="margin: 2px 0px; cursor: hand; cursor: pointer;" border="0" src="{$module_path|escape:'quotes':'UTF-8'}views/img/star-full-small.png">
										</div>
									</td>
									<td align="right" style="cursor: hand; cursor: pointer;"><span id="preview_chatting_footer_contact_form">{lang s='Send us email'}</span></td>
								</tr>
							</table>
						</div>


					</div>
					
					
				
				
			</div>
		</div>
	</div>	<!-- end col 4 -->
	
	
	</div><!-- end row -->
	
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

	$('#display_message_statuses_sent, #display_message_statuses_delivered').on('change', function()
	{
		if ($(this).is(':checked'))
		{
			$('#preview_chatting_display_message_statuses_sent_staff, \
				#preview_chatting_display_message_statuses_sent_client').show();
		}
		else
		{
			$('#preview_chatting_display_message_statuses_sent_staff, \
				#preview_chatting_display_message_statuses_sent_client').hide();
		}
	});
	
	$('#display_message_statuses_seen').on('change', function()
	{
		if ($(this).is(':checked'))
			$('#preview_chatting_display_message_statuses_seen').show();
		else
			$('#preview_chatting_display_message_statuses_seen').hide();

	});
	
	$('#display_message_statuses_writing').on('change', function()
	{
		if ($(this).is(':checked'))
			$('#preview_chatting_display_message_statuses_writing').show();
		else
			$('#preview_chatting_display_message_statuses_writing').hide();
	});
	
	
	$('input[type=radio][name=display_shop_name_instead_of_employee_name]').on('change', function()
	{
		if ($(this).val() == 'Y')
			$("#preview_chatting_chat_bubble_staff_name").html($('#shop_name_'+$('#shop_name_languages option:selected').text()).val());
		else
			$("#preview_chatting_chat_bubble_staff_name").html('Staff Name');
	});
	
	$('input[type=radio][name=display_message_time]').on('change', function()
	{
		if ($(this).val() == 'Y')
		{
			$("#preview_chatting_staff_message_time").show();
			$("#preview_chatting_client_message_time").show();
		}
		else
		{
			$("#preview_chatting_staff_message_time").hide();
			$("#preview_chatting_client_message_time").hide();
		}
	});
	
	$('input[type=radio][name=display_contact_form_link]').on('change', function()
	{
		if ($(this).val() == 'Y')
			$("#preview_chatting_footer_contact_form").show();
		else
			$("#preview_chatting_footer_contact_form").hide();
	});
	
	$('input[type=radio][name=send_message_trough_email]').on('change', function()
	{
		//TODO: nu este facut...
	});
	
	$('input[type=radio][name=display_send_button]').on('change', function()
	{
		if ($(this).val() == 'Y')
		{
			$("#preview_chatting_footer_send_btn").show();
			$('input[name=press_enter_to_send]').prop('disabled', false).val(['Y']).filter('[value=Y]').prop('checked', true).trigger('change');
		}
		else
		{
			$("#preview_chatting_footer_send_btn").hide();
			$('input[name=press_enter_to_send]').prop('disabled', true).val(['Y']).filter('[value=Y]').prop('checked', true).trigger('change');
		}
	});
	
	$('input[type=radio][name=press_enter_to_send]').on('change', function()
	{
		//TODO: nu este facut...
	});
	
	$('input[type=radio][name=staff_qualification]').on('change', function()
	{
		if ($(this).val() == 'Y')
			$("#preview_chatting_footer_staff_qualification").show();
		else
			$("#preview_chatting_footer_staff_qualification").hide();
	});

	$('input[type=radio][name=show_emoticons]').on('change', function()
	{
		if ($(this).val() == 'Y')
			$("#preview_chatting_footer_emoticons_btn").show();
		else
			$("#preview_chatting_footer_emoticons_btn").hide();
	});
	
	$('input[type=radio][name=show_names]').on('change', function()
	{
		if ($(this).val() == 'Y')
		{
			$("#preview_chatting_chat_bubble_staff_name").show();
			$("#preview_chatting_chat_bubble_client_name").show();
		}
		else
		{
			$("#preview_chatting_chat_bubble_staff_name").hide();
			$("#preview_chatting_chat_bubble_client_name").hide();
		}
	});
	
	$('input[type=radio][name=show_avatars]').on('change', function()
	{
		if ($(this).val() == 'Y')
		{
			$("#preview_chatting_chat_avatar_staff_td").show();
			$("#preview_chatting_chat_avatar_client_td").show();
		}
		else
		{
			$("#preview_chatting_chat_avatar_staff_td").hide();
			$("#preview_chatting_chat_avatar_client_td").hide();
		}
	});

	$('input[type=radio][name=visitors_can_upload_files]').on('change', function()
	{
		if ($(this).val() == 'Y')
			$("#preview_chatting_footer_upload_files_btn").show();
		else
			$("#preview_chatting_footer_upload_files_btn").hide();
	});



	$("#save_im_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;
		
		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': {
					'display_message_statuses_sent': ( $('#display_message_statuses_sent').is(':checked') ? 'Y' : 'N' ),
					'display_message_statuses_delivered': ( $('#display_message_statuses_delivered').is(':checked') ? 'Y' : 'N' ),
					'display_message_statuses_seen': ( $('#display_message_statuses_seen').is(':checked') ? 'Y' : 'N' ),
					'display_message_statuses_writing': ( $('#display_message_statuses_writing').is(':checked') ? 'Y' : 'N' ),
					'display_shop_name_instead_of_employee_name': $('input[name=display_shop_name_instead_of_employee_name]:checked').val(),
					'display_message_time': $('input[name=display_message_time]:checked').val(),
					'display_contact_form_link': $('input[name=display_contact_form_link]:checked').val(),
					'send_message_trough_email': $('input[name=send_message_trough_email]:checked').val(),
					'display_send_button': $('input[name=display_send_button]:checked').val(),
					'press_enter_to_send': $('input[name=press_enter_to_send]:checked').val(),
					'staff_qualification': $('input[type=radio][name=staff_qualification]:checked').val(),
					'show_emoticons': $('input[type=radio][name=show_emoticons]:checked').val(),
					'show_names': $('input[type=radio][name=show_names]:checked').val(),
					'show_avatars': $('input[type=radio][name=show_avatars]:checked').val(),
					'visitors_can_upload_files': $('input[type=radio][name=visitors_can_upload_files]:checked').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_im_settings_ajax_load_span',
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


});
{/literal}
</script>	

