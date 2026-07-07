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

<script>
	var lcp_module_path = '{$module_path}';
</script>
<input type="hidden" name="menu_item_dialog_action" id="menu_item_dialog_action" value="">
<input type="hidden" name="menu_item_dialog_edit_id" id="menu_item_dialog_edit_id" value="">
	<form class="form-horizontal">

			<br>

			<div class="form-group" id="">
				<label class="col-sm-3 control-label">{lang s='Button icon:'}</label>
				<div class="col-sm-9">
					<div style="height: 400px; overflow-y: scroll;">
					<table border="0" width="100%">
						<tr>
						{foreach name=button_icons from=$button_icons key=key item=icon}
							<td id="menu_item_button_icon_{$key}" data-icon="{$icon.ext|substr:0:-4}" class="lcp button_icons">
								{$icon.svg}<br>
								{$icon.ext|substr:0:-4}
							</td>
						{if $smarty.foreach.button_icons.iteration is div by 5}
							</tr><tr>
						{/if}
						{/foreach}
						</tr>
					</table>
				</div>
				<p class="help-block">{lang s='For more icons you can visit the site https://iconmonstr.com/ and copy the .SVG file into PS_ROOT/modules/livechatpro/views/img/button_icons/ folder.'}</p>
				</div>
			</div>	

			<div class="form-group" id="">
				<label class="col-sm-3 control-label">{lang s='Icon color:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-sm lcp color formfield" name="menu_item_icon_color" id="menu_item_icon_color" placeholder="cccccc">
				</div>
			</div>

			<div class="form-group" id="">
				<label class="col-sm-3 control-label">{lang s='Title:'}</label>
				<div class="col-sm-9">
					<div class="pull-left">
					{foreach from=$languages key=key item=value}
						<input type="text" class="form-control fixed-width-xxl lcp formfield" name="menu_item_title_{$value.iso_code|escape:'quotes':'UTF-8'}" id="menu_item_title_{$value.iso_code|escape:'quotes':'UTF-8'}" style="{if $key != '0'}display: none;{/if}" value="">
					{/foreach}
					</div>
					<div class="pull-left" style="margin: 0px 5px;">
					<select name="item" id="menu_item_title_languages" class="form-control lcp formfield">
						{foreach from=$languages key=key item=value}
							<option value="{$value.id_lang|escape:'quotes':'UTF-8'}">{$value.iso_code|escape:'quotes':'UTF-8'}</option>
						{/foreach}
					</select>
					<span id="menu_item_title_ajax_load_span" style="margin: 0px 5px;"></span>
					</div>
				</div>
			</div>

			<div class="form-group" id="">
				<label class="col-sm-3 control-label">{lang s='Subtitle:'}</label>
				<div class="col-sm-9">
					<div class="pull-left">
					{foreach from=$languages key=key item=value}
						<input type="text" class="form-control fixed-width-xxl lcp formfield" name="menu_item_subtitle_{$value.iso_code|escape:'quotes':'UTF-8'}" id="menu_item_subtitle_{$value.iso_code|escape:'quotes':'UTF-8'}" style="{if $key != '0'}display: none;{/if}" value="">
					{/foreach}
					</div>
					<div class="pull-left" style="margin: 0px 5px;">
					<select name="item" id="menu_item_subtitle_languages" class="form-control lcp formfield">
						{foreach from=$languages key=key item=value}
							<option value="{$value.id_lang|escape:'quotes':'UTF-8'}">{$value.iso_code|escape:'quotes':'UTF-8'}</option>
						{/foreach}
					</select>
					<span id="menu_item_subtitle_ajax_load_span" style="margin: 0px 5px;"></span>
					</div>
				</div>
			</div>
<!--
			<div class="form-group">
				<label for="menu_item_show_in_hooks" class="col-sm-3 control-label">{lang s='Show in hooks:'}</label>
				<div class="col-sm-9">
					<select name="menu_item_show_in_hooks" id="menu_item_show_in_hooks" class="form-control fixed-width-xxl lcp formfield" size="12" multiple>
						<option value="all">{lang s='All'}</option>
						<option value="displayBanner">{lang s='displayBanner'}</option>
						<option value="displayTop">{lang s='displayTop'}</option>
						<option value="displayHeader">{lang s='displayHeader'}</option>
						<option value="displayFooter">{lang s='displayFooter'}</option>
						<option value="displayLeftColumn">{lang s='displayLeftColumn'}</option>
						<option value="displayRightColumn">{lang s='displayRightColumn'}</option>
						<option value="displayTopColumn">{lang s='displayTopColumn'}</option>
						<option value="displayNav">{lang s='displayNav'}</option>
						<option value="displayHome">{lang s='displayHome'}</option>
						<option value="displayProductButtons">{lang s='displayProductButtons'}</option>
						<option value="displayLeftColumnProduct">{lang s='displayLeftColumnProduct'}</option>
						<option value="displayRightColumnProduct">{lang s='displayRightColumnProduct'}</option>
						<option value="displayFooterProduct">{lang s='displayFooterProduct'}</option>
						<option value="displayShoppingCart">{lang s='displayShoppingCart'}</option>
						<option value="displayShoppingCartExtra">{lang s='displayShoppingCartExtra'}</option>
						<option value="displayPaymentTop">{lang s='displayPaymentTop'}</option>
						<option value="displayBeforeCarrier">{lang s='displayBeforeCarrier'}</option>
						<option value="displayOrderConfirmation">{lang s='displayOrderConfirmation'}</option>
						<option value="displayCustomerAccount">{lang s='displayCustomerAccount'}</option>
						<option value="displayCustomerAccountForm">{lang s='displayCustomerAccountForm'}</option>
						<option value="displayCustomerAccountFormTop">{lang s='displayCustomerAccountFormTop'}</option>
						<option value="displayCustomerIdentityForm">{lang s='displayCustomerIdentityForm'}</option>
						<option value="displayMyAccountBlock">{lang s='displayMyAccountBlock'}</option>
						<option value="displayMaintenance">{lang s='displayMaintenance'}</option>
					</select>
					<p class="help-block">{lang s='Use "CTRL + click" to select multiple options.'}</p>
				</div>
			</div>
-->
			<div class="form-group" id="">
				<label class="col-sm-3 control-label">{lang s='Hide on mobile devices (phones / tablets):'}</label>
				<div class="col-sm-9">
					<span class="switch prestashop-switch fixed-width-lg">
						<input type="radio" name="menu_item_hide_on_mobile" id="menu_item_hide_on_mobile_y" value="Y">
						<label class="radioCheck" for="menu_item_hide_on_mobile_y">{lang s='Yes'}</label>
						<input type="radio" name="menu_item_hide_on_mobile" id="menu_item_hide_on_mobile_n" value="N">
						<label class="radioCheck" for="menu_item_hide_on_mobile_n">{lang s='No'}</label>
						<a class="slide-button btn"></a>
					</span>
				</div>
			</div>
			

			
			<div class="form-group">
				<label for="menu_item_show_in_customer_groups" class="col-sm-3 control-label">{lang s='Customer groups:'}</label>
				<div class="col-sm-9">
					<select name="menu_item_show_in_customer_groups" id="menu_item_show_in_customer_groups" class="form-control fixed-width-xxl lcp formfield" size="4" multiple>
						<option value="all">{lang s='All'}</option>
						<option value="visitor">{lang s='Visitor'}</option>
						<option value="guest">{lang s='Guest'}</option>
						<option value="customer">{lang s='Customer'}</option>
					</select>
					<p class="help-block">{lang s='Use "CTRL + click" to select multiple options.'}</p>
				</div>
			</div>

			<div class="form-group">
				<label for="menu_item_action" class="col-sm-3 control-label">{lang s='Action'}</label>
				<div class="col-sm-9">
					<select name="menu_item_action" id="menu_item_action" class="form-control fixed-width-md lcp formfield">
						<option value="link">{lang s='Link'}</option>
						<option value="integration">{lang s='Integration'}</option>
					</select>
					<!-- <p class="help-block">{lang s='{contact} - will be replaced to multilang contact-us form page on your site'}</p> -->
				</div>
			</div>

			<div class="form-group" id="menu_item_link_div">
				<label class="col-sm-3 control-label">{lang s='Link:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl lcp formfield" name="menu_item_link" id="menu_item_link" placeholder="">
				</div>
			</div>

			<div class="form-group" id="menu_item_target_div">
				<label for="menu_item_target" class="col-sm-3 control-label">{lang s='Target'}</label>
				<div class="col-sm-9">
					<select name="menu_item_target" id="menu_item_target" class="form-control fixed-width-md lcp formfield">
						<option value="new_window">{lang s='New window'}</option>
						<option value="same_window">{lang s='Same window'}</option>
					</select>
				</div>
			</div>

			<div class="form-group" id="menu_item_integration_div" style="display: none;">
				<label for="menu_item_integration" class="col-sm-3 control-label">{lang s='Integration'}</label>
				<div class="col-sm-9">
					<select name="menu_item_integration" id="menu_item_integration" class="form-control fixed-width-md lcp formfield">
						{foreach name=active_integrations from=$active_integrations key=key item=integration}
							<option value="{$integration}">{$integration}</option>
						{/foreach}
					</select>
				</div>
			</div>

			<div class="form-group" id="">
				<label class="col-sm-3 control-label">{lang s='Working hours:'}</label>
				<div class="col-sm-9">
					<span class="switch prestashop-switch fixed-width-lg">
						<input type="radio" name="menu_item_working_hours_enabled" id="menu_item_working_hours_enabled_y" value="Y">
						<label class="radioCheck" for="menu_item_working_hours_enabled_y">{lang s='Yes'}</label>
						<input type="radio" name="menu_item_working_hours_enabled" id="menu_item_working_hours_enabled_n" value="N">
						<label class="radioCheck" for="menu_item_working_hours_enabled_n">{lang s='No'}</label>
						<a class="slide-button btn"></a>
					</span>
					<p class="help-block">{lang s='If you enable this option the chat will be available only on the working hours that you will set below'}</p>
				</div>
			</div>


			<div class="form-group" id="menu_item_working_hours_tbody" style="">
			<label class="col-sm-3 control-label"></label>
				<div class="col-sm-5">
					<table border="0" width="100%" id="menu_item_working_hours_table">
						<tr>
							<td colspan="3" align="center">
							<table border="0" id="menu_item_working_hours_table_head">
								<tr>
									<td style="border-left: 1px solid #cccccc">00:00</td>
									<td style="border-left: 1px solid #cccccc">03:00</td>
									<td style="border-left: 1px solid #cccccc">06:00</td>
									<td style="border-left: 1px solid #cccccc">09:00</td>
									<td style="border-left: 1px solid #cccccc">12:00</td>
									<td style="border-left: 1px solid #cccccc">15:00</td>
									<td style="border-left: 1px solid #cccccc">18:00</td>
									<td style="border-left: 1px solid #cccccc; border-right: 1px solid #cccccc;">21:00</td>
								</tr>
							</table>
							</td>
						</tr>
						<tr>
							<td><input type="checkbox" name="monday_working_hours_checkbox" id="monday_working_hours_checkbox" value="Y"><span style="cursor: hand; cursor: pointer;" id="monday_working_hours_span">&nbsp;{lang s='Monday'}</span></td>
							<td width="470"><div id="monday_working_hours_slider"></div></td>
							<td id="monday_working_hours_td" align="right" width="90">Closed</td>
						</tr>
						<tr>
							<td><input type="checkbox" name="tuesday_working_hours_checkbox" id="tuesday_working_hours_checkbox" value="Y"><span style="cursor: hand; cursor: pointer;" id="tuesday_working_hours_span">&nbsp;{lang s='Tuesday'}</span></td>
							<td width="470"><div id="tuesday_working_hours_slider"></div></td>
							<td id="tuesday_working_hours_td" align="right" width="90">Closed</td>
						</tr>
						<tr>
							<td><input type="checkbox" name="wednesday_working_hours_checkbox" id="wednesday_working_hours_checkbox" value="Y"><span style="cursor: hand; cursor: pointer;" id="wednesday_working_hours_span">&nbsp;{lang s='Wednesday'}</span></td>
							<td width="470"><div id="wednesday_working_hours_slider"></div></td>
							<td id="wednesday_working_hours_td" align="right" width="90">Closed</td>
						</tr>
						<tr>
							<td><input type="checkbox" name="thursday_working_hours_checkbox" id="thursday_working_hours_checkbox" value="Y"><span style="cursor: hand; cursor: pointer;" id="thursday_working_hours_span">&nbsp;{lang s='Thursday'}</span></td>
							<td width="470"><div id="thursday_working_hours_slider"></div></td>
							<td id="thursday_working_hours_td" align="right" width="90">Closed</td>
						</tr>
						<tr>
							<td><input type="checkbox" name="friday_working_hours_checkbox" id="friday_working_hours_checkbox" value="Y"><span style="cursor: hand; cursor: pointer;" id="friday_working_hours_span">&nbsp;{lang s='Friday'}</span></td>
							<td width="470"><div id="friday_working_hours_slider"></div></td>
							<td id="friday_working_hours_td" align="right" width="90">Closed</td>
						</tr>
						<tr>
							<td><input type="checkbox" name="saturday_working_hours_checkbox" id="saturday_working_hours_checkbox" value="Y"><span style="cursor: hand; cursor: pointer;" id="saturday_working_hours_span">&nbsp;{lang s='Saturday'}</span></td>
							<td width="470"><div id="saturday_working_hours_slider"></div></td>
							<td id="saturday_working_hours_td" align="right" width="90">Closed</td>
						</tr>
						<tr>
							<td><input type="checkbox" name="sunday_working_hours_checkbox" id="sunday_working_hours_checkbox" value="Y"><span style="cursor: hand; cursor: pointer;" id="sunday_working_hours_span">&nbsp;{lang s='Sunday'}</span></td>
							<td width="470"><div id="sunday_working_hours_slider"></div></td>
							<td id="sunday_working_hours_td" align="right" width="90">Closed</td>
						</tr>
					</table>
				</div>
			</div>

			<div class="form-group">
				<label for="menu_item_custom_js" class="col-sm-3 control-label">{lang s='Custom JS:'}</label>
				<div class="col-sm-9">
					<textarea name="menu_item_custom_js" id="menu_item_custom_js" cols="40" rows="5" class="textarea-autosize" style="overflow: hidden; word-wrap: break-word; resize: none; height: 99px;"></textarea>
					<p class="help-block">{lang s='Custom JavaScript code (add without "script tag"). You can add here Google Analytics code to track chat button clicks.'}</p>
				</div>
			</div>

			<hr>
				<div class="row">
				<div class="col-sm-6 col-sm-offset-3">
					<a href="javascript:{}" name="save_menu_item" id="save_menu_item" style="display: inline-block;" class="lcp button" title="Save menu item"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save menu item'}</a><span id="save_menu_item_ajax_load_span" style="margin: 0px 5px;"></span>
				</div>
				</div>
			<br>
		
		</form>
		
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

jscolor.init();

$(document).ready(function()
{
	
	$("#menu_item_action").on('change', function()
	{
		if ($(this).val() == 'link')
		{
			$('#menu_item_link_div, #menu_item_target_div').show();
			$('#menu_item_integration_div').hide();
		}
		else
		{
			$('#menu_item_link_div, #menu_item_target_div').hide();
			$('#menu_item_integration_div').show();
		}
	});

	$("#save_menu_item").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;
		
		var action = ($('#menu_item_dialog_action').val() == 'add') ? 'addMenuItem' : 'updateMenuItem';
		var menu_item_title = {}, menu_item_subtitle = {}, working_hours = {}, iso_code = null;

		//console.log($('#dialog-add-edit-menu-item input[id^="menu_item_title"]'));
		$('#dialog-add-edit-menu-item input[id^="menu_item_title"]').each(function()
		{
			iso_code = $(this).attr('id').split('_')[3];
			//console.log(iso_code);
			menu_item_title[iso_code] = $(this).val();
			$(this).val('');
		});

		$('#dialog-add-edit-menu-item input[id^="menu_item_subtitle"]').each(function()
		{
			iso_code = $(this).attr('id').split('_')[3];
			menu_item_subtitle[iso_code] = $(this).val();
			$(this).val('');
		});

		$('[id$="_hours_checkbox"]').each(function() 
		{
			day_of_week = $(this).attr('id').split('_')[0];
			
			if ($(this).is(":checked"))
				working_hours[day_of_week] = {'formatted': $('#'+day_of_week+"_working_hours_td").html(), 'min' : $('#'+day_of_week+'_working_hours_slider').slider("values")[0], 'max' :  $('#'+day_of_week+'_working_hours_slider').slider("values")[1] };
			else
				working_hours[day_of_week] = {'formatted': 'Closed', 'min' : 540, 'max' : 1080 };
		});
		
		//console.log($('td[id^="menu_item_button_icon"].selected').data('icon'));

		var params = {
			'load': action,
			'divs': {
				0: 'menu_items_list',
			},
			'params':
			{
				'data': {
					'menu_item_button_icon': $('td[id^="menu_item_button_icon"].selected').data('icon')+'.svg',
					'menu_item_icon_color': $('#menu_item_icon_color').val(),
					'menu_item_title': JSON.stringify(menu_item_title),
					'menu_item_subtitle': JSON.stringify(menu_item_subtitle),
					'menu_item_show_in_hooks': JSON.stringify($('#menu_item_show_in_hooks').val()),
					'menu_item_hide_on_mobile': $('input[name=menu_item_hide_on_mobile]:checked').val(),
					'menu_item_show_in_customer_groups': JSON.stringify($('#menu_item_show_in_customer_groups').val()),
					'menu_item_action': $('#menu_item_action').val(),
					'menu_item_link': $('#menu_item_link').val(),
					'menu_item_target': $('#menu_item_target').val(),
					'menu_item_integration': $('#menu_item_integration').val(),
					'menu_item_working_hours_enabled': $('input[name=menu_item_working_hours_enabled]:checked').val(),
					'menu_item_working_hours': JSON.stringify(working_hours),
					'menu_item_custom_js': $('#menu_item_custom_js').val(),
					'id': $('#menu_item_dialog_edit_id').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_menu_item_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			$( "#dialog-add-edit-menu-item" ).dialog("close");	
		});
	});

$('input[type=radio][name=menu_item_working_hours_enabled]').on('change', function()
{
	if ($(this).val() == 'Y')
		$('#menu_item_working_hours_tbody').show();
	else
		$('#menu_item_working_hours_tbody').hide();
});

$( "#monday_working_hours_slider, \
	#tuesday_working_hours_slider, \
	#wednesday_working_hours_slider, \
	#thursday_working_hours_slider, \
	#friday_working_hours_slider, \
	#saturday_working_hours_slider, \
	#sunday_working_hours_slider" ).slider({
      range: true,
      min: 0,
      max: 1440,
      values: [ 540, 1080 ],
      step: 30,
      slide: function( event, ui ) {

      	var id = $(this).attr('id').split('_slider')[0];
      	$('#'+id+'_td').html(getT(ui.values[0]) + ' - ' + getT(ui.values[1]));
      }
});


function getT(t) {
	var h = parseInt(t / 60 % 24), m = parseInt(t % 60) + '';
	if (m.length == 1) m = "0" + m;
	if (h == 0) h = 24;
	return h + ":" + m;
}


$('[id$="_languages"]').on('change', function()
{
	var field = $(this).attr('id').split('_languages')[0];
	var iso_code = $(this).find('option:selected').text();
	$('[id^="' + field + '"]').hide();
	$('#' + field + '_' + iso_code).show();
	$(this).show();
	$('#' + field + '_' + iso_code).trigger('change'); //ca sa se schimbe in preview
});


$("#monday_working_hours_checkbox, \
	#tuesday_working_hours_checkbox, \
	#wednesday_working_hours_checkbox, \
	#thursday_working_hours_checkbox, \
	#friday_working_hours_checkbox, \
	#saturday_working_hours_checkbox, \
	#sunday_working_hours_checkbox").on('click change', function()
{
	var id = $(this).attr('id').split('_checkbox')[0];

	if ( $(this).is(':checked') )
	{
		$('#'+id+'_td').html( getT($('#'+id+'_slider').slider("values")[0]) + ' - ' +  getT($('#'+id+'_slider').slider("values")[1]) );
		//$(this).prev().prop('checked', false);
	}
	else
	{
		$('#'+id+'_td').html('Closed');
		$('#'+id+'_slider').slider('values', 0, 540);
		$('#'+id+'_slider').slider('values', 1, 1080);
		//$(this).prev().prop('checked', true);
	}
});



$('td[id^="menu_item_button_icon"]').on('click', function()
{
	var icon = $(this).data('icon');
	$('td[id^="menu_item_button_icon"]').each(function( el ) {  $(this).attr('style', "background-color: #ffffff"); $(this).removeClass('selected'); });
	$(this).attr('style', "background-color: #e6e6e6");
	$(this).addClass('selected');

	var color = $(this).find('path').attr('fill').substr(1).toUpperCase();

	$('#menu_item_icon_color').val( color ).trigger('focus').trigger('blur').trigger('change');

});

$("#monday_working_hours_span, \
	#tuesday_working_hours_span, \
	#wednesday_working_hours_span, \
	#thursday_working_hours_span, \
	#friday_working_hours_span, \
	#saturday_working_hours_span, \
	#sunday_working_hours_span").on('click', function()
{
	var id = $(this).attr('id').split('_span')[0];

	$('#'+id+'_checkbox').trigger('click');
	
});
	

// set the settings
$("#menu_item_icon_color").val('CCCCCC').trigger('focus').trigger('blur').trigger('change');
$('#menu_item_show_in_hooks').val('displayFooter').trigger('change');
$('input[type=radio][name=menu_item_hide_on_mobile]').val(['N']).filter('[value=N]').prop('checked', true).trigger('change');
$('#menu_item_show_in_customer_groups').val('all').trigger('change');
$('input[type=radio][name=menu_item_working_hours_enabled]').val(['N']).filter('[value=N]').prop('checked', true).trigger('change');
$('#monday_working_hours_slider').slider('values', 0, 540); $('#monday_working_hours_slider').slider('values', 1, 1080);	
$('#tuesday_working_hours_slider').slider('values', 0, 540); $('#tuesday_working_hours_slider').slider('values', 1, 1080);
$('#wednesday_working_hours_slider').slider('values', 0, 540); $('#wednesday_working_hours_slider').slider('values', 1, 1080);
$('#thursday_working_hours_slider').slider('values', 0, 540); $('#thursday_working_hours_slider').slider('values', 1, 1080);
$('#friday_working_hours_slider').slider('values', 0, 540); $('#friday_working_hours_slider').slider('values', 1, 1080);
$('#saturday_working_hours_slider').slider('values', 0, 540); $('#saturday_working_hours_slider').slider('values', 1, 1080);
$('#sunday_working_hours_slider').slider('values', 0, 540); $('#sunday_working_hours_slider').slider('values', 1, 1080);	


setTimeout(function() {
	$('#menu_item_icon_color').trigger('blur');
}, 500)

});
{/literal}
</script>
