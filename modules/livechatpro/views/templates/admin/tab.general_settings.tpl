{assign var=template value="`$smarty.current_dir`\\`$smarty.template`"}
<div id="tabs-general-settings" class="tab-content">
	<div class="row lcp panel-head border-bottom">
		{lang s='General settings'}
	</div>

		<form class="form-horizontal">
		<br>
						
			<div class="form-group" id="">
				<label class="col-sm-3 control-label">{lang s='WhatsApp button in customers list:'}</label>
				<div class="col-sm-9">
					<span class="switch prestashop-switch fixed-width-lg">
						<input type="radio" name="whatsapp_button_in_customers_list" id="whatsapp_button_in_customers_list_y" value="Y">
						<label class="radioCheck" for="whatsapp_button_in_customers_list_y">{lang s='Yes'}</label>
						<input type="radio" name="whatsapp_button_in_customers_list" id="whatsapp_button_in_customers_list_n" value="N">
						<label class="radioCheck" for="whatsapp_button_in_customers_list_n">{lang s='No'}</label>
						<a class="slide-button btn"></a>
					</span>
					<p class="help-block">{lang s='This option adds a button in backoffice menu "Customers" and gives the possibility to the staff to contact the users directly via WhatAapp.'}</p>
				</div>
			</div>	
				
			<div class="form-group" id="">
				<label class="col-sm-3 control-label">{lang s='Enable browser notifications on new visitor:'}</label>
				<div class="col-sm-9">
					<span class="switch prestashop-switch fixed-width-lg">
						<input type="radio" name="browser_notifications_on_new_visitors" id="browser_notifications_on_new_visitors_y" value="Y">
						<label class="radioCheck" for="browser_notifications_on_new_visitors_y">{lang s='Yes'}</label>
						<input type="radio" name="browser_notifications_on_new_visitors" id="browser_notifications_on_new_visitors_n" value="N">
						<label class="radioCheck" for="browser_notifications_on_new_visitors_n">{lang s='No'}</label>
						<a class="slide-button btn"></a>
					</span>
				</div>
			</div>
				
			<hr>
				<div class="row">
				<div class="col-sm-6 col-sm-offset-3">
					<a href="javascript:{}" name="save_general_settings" id="save_general_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_general_settings_ajax_load_span" style="margin: 0px 5px;"></span>
				</div>
				</div>
			<br>
		</form>
		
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
	


	$("#save_general_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;
		
		var params = {
			'load': 'saveSettings',
			'divs': null,
			'params':
			{
				'data': {
					'whatsapp_button_in_customers_list': $('input[name=whatsapp_button_in_customers_list]:checked').val(),
					'browser_notifications_on_new_visitors': $('input[name=browser_notifications_on_new_visitors]:checked').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_general_settings_ajax_load_span',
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
