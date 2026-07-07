{assign var=template value="`$smarty.current_dir`\\`$smarty.template`"}
<div id="tabs-prompt-messages-settings" class="tab-content" style="display: none;">
	<div class="row lcp panel-head border-bottom">
		{lang s='Prompt messages'}<span id="show_prompt_message_dialog_ajax_load_span" style="margin: 0px 5px;"></span>
	</div>
	<br>
	<a href="javascript:{}" name="show_prompt_message_dialog" id="show_prompt_message_dialog" class="lcp button" title="Add"><span class="icon-plus fa fa-plus"></span> {lang s='Add'}</a>

	<form class="form-horizontal">
	<br>
		<div class="table-responsive clearfix" id="prompt_messages_list">
			{include file="$module_templates_back_dir/ajax.prompt_messages.tpl"}
		</div>
			
		<div class="row lcp panel-head border-bottom">
			{lang s='Prompt messages settings'}
		</div>
		<br>

		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Enable prompt:'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="prompt_messages_enabled" id="prompt_messages_enabled_y" value="Y">
					<label class="radioCheck" for="prompt_messages_enabled_y">{lang s='Yes'}</label>
					<input type="radio" name="prompt_messages_enabled" id="prompt_messages_enabled_n" value="N">
					<label class="radioCheck" for="prompt_messages_enabled_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
			</div>
		</div>

		<div class="form-group" id="">
			<label for="prompt_delay_first_message" class="col-sm-3 control-label">{lang s='Delay first message:'}</label>
			<div class="col-sm-9">
				<input type="text" class="form-control fixed-width-xs pull-left lcp formfield" name="prompt_delay_first_message" id="prompt_delay_first_message" placeholder="2">&nbsp;seconds
			</div>
		</div>

		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Loop messages:'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="prompt_loop_messages" id="prompt_loop_messages_y" value="Y">
					<label class="radioCheck" for="prompt_loop_messages_y">{lang s='Yes'}</label>
					<input type="radio" name="prompt_loop_messages" id="prompt_loop_messages_n" value="N">
					<label class="radioCheck" for="prompt_loop_messages_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
			</div>
		</div>

		<div class="form-group" id="">
			<label for="prompt_typing_animation_time" class="col-sm-3 control-label">{lang s='Typing animation time:'}</label>
			<div class="col-sm-9">
				<input type="text" class="form-control fixed-width-xs pull-left lcp formfield" name="prompt_typing_animation_time" id="prompt_typing_animation_time" placeholder="2">&nbsp;seconds
			</div>
		</div>

		<div class="form-group" id="">
			<label for="prompt_message_show_time" class="col-sm-3 control-label">{lang s='Message show time:'}</label>
			<div class="col-sm-9">
				<input type="text" class="form-control fixed-width-xs pull-left lcp formfield" name="prompt_message_show_time" id="prompt_message_show_time" placeholder="4">&nbsp;seconds
			</div>
		</div>

		<!--
		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Show on page refresh after closed:'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="prompt_show_on_page_refresh_after_closed" id="prompt_show_on_page_refresh_after_closed_y" value="Y">
					<label class="radioCheck" for="prompt_show_on_page_refresh_after_closed_y">{lang s='Yes'}</label>
					<input type="radio" name="prompt_show_on_page_refresh_after_closed" id="prompt_show_on_page_refresh_after_closed_n" value="N">
					<label class="radioCheck" for="prompt_show_on_page_refresh_after_closed_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
			</div>
		</div>
		-->
		<hr>
			<div class="row">
			<div class="col-sm-6 col-sm-offset-3">
				<a href="javascript:{}" name="save_prompt_settings" id="save_prompt_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_prompt_settings_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
			</div>
		<br>
	</form>
	

<div id="dialog-add-edit-prompt-message" title="{lang s='Add / Edit prompt message'}" style="display: none; background: white;" class="bootstrap">
	<input type="hidden" name="prompt_message_dialog_action" id="prompt_message_dialog_action" value="add">
	<input type="hidden" name="prompt_message_dialog_edit_id" id="prompt_message_dialog_edit_id" value="">
	<form class="form-horizontal">
		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Prompt message:'}</label>
			<div class="col-sm-9">
				<div class="pull-left">
				{foreach from=$languages key=key item=value}
					<input type="text" class="form-control fixed-width-xxl lcp formfield" name="pm_{$value.iso_code|escape:'quotes':'UTF-8'}" id="pm_{$value.iso_code|escape:'quotes':'UTF-8'}" style="{if $value.id_lang != '1'}display: none;{/if}" value="">
				{/foreach}
				</div>
				<div class="pull-left" style="margin: 0px 5px;">
				<select name="pm_languages" id="pm_languages" class="form-control lcp formfield">
					{foreach from=$languages key=key item=value}
						<option value="{$value.id_lang|escape:'quotes':'UTF-8'}">{$value.iso_code|escape:'quotes':'UTF-8'}</option>
					{/foreach}
				</select>
				<span id="pm_languages_ajax_load_span" style="margin: 0px 5px;"></span>
				</div>
			</div>
		</div>
		<hr>
		<div class="row">
		<div class="col-sm-6 col-sm-offset-3">
			<a href="javascript:{}" name="save_prompt_message" id="save_prompt_message" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_prompt_message_ajax_load_span" style="margin: 0px 5px;"></span>
		</div>
		</div>
		<br>
	</form>
</div>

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
	var window_width = $(window).width();
	var dialog_width = window_width * 0.5;

	$( "#dialog-add-edit-prompt-message" ).dialog({
		autoOpen: false,
		/*height: 300,*/
		width: dialog_width,
		modal: false,
		close: function() {
			/*allFields.val( "" ).removeClass( "ui-state-error" );*/
		}
	});

	$(document).on('click', "#show_prompt_message_dialog", function()
	{
		$('#prompt_message_dialog_action').val('add');
		$('input[id^="pm"]').each(function() {
			$(this).val('');
		});
		$( "#dialog-add-edit-prompt-message" ).dialog("open");	
	});

	$("#save_prompt_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;
		
		var params = {
			'load': 'saveSettings',
			'divs': null,
			'params':
			{
				'data': {
					'prompt_messages_enabled': $('input[name=prompt_messages_enabled]:checked').val(),
					'prompt_delay_first_message': $('#prompt_delay_first_message').val(),
					'prompt_loop_messages': $('input[name=prompt_loop_messages]:checked').val(),
					'prompt_typing_animation_time': $('#prompt_typing_animation_time').val(),
					'prompt_message_show_time': $('#prompt_message_show_time').val(),
					'prompt_show_on_page_refresh_after_closed': $('input[name=prompt_show_on_page_refresh_after_closed]:checked').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_prompt_settings_ajax_load_span',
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

	$("#save_prompt_message").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;
		
		var action = ($('#prompt_message_dialog_action').val() == 'add') ? 'addPromptMessage' : 'updatePromptMessage';
		var pm = {}, iso_code = null;

		$('input[id^="pm"]').each(function()
		{
			iso_code = $(this).attr('id').split('_')[1];
			pm[iso_code] = $(this).val();
			$(this).val('');
		});

		var params = {
			'load': action,
			'divs': {
				0: 'prompt_messages_list',
			},
			'params':
			{
				'data': {
					'id': $('#prompt_message_dialog_edit_id').val(),
					'prompt_message': JSON.stringify(pm),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_prompt_message_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			$( "#dialog-add-edit-prompt-message" ).dialog("close");	
		});
	});




});
{/literal}
</script>