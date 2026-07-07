{assign var=template value="`$smarty.current_dir`\\`$smarty.template`"}
<div id="tabs-menu-settings" class="tab-content" style="display: none;">
	<div class="row lcp panel-head border-bottom">
		{lang s='Menu Items (If there is only one menu item them when you click on the button it will automatically click on it without opening the menu.)'}<span id="show_menu_item_dialog_ajax_load_span" style="margin: 0px 5px;"></span>
	</div>
	<br>
	<a href="javascript:{}" name="show_menu_item_dialog" id="show_menu_item_dialog" class="lcp button" title="Add"><span class="icon-plus fa fa-plus"></span> {lang s='Add'}</a>
	<form class="form-horizontal">
	<br>
		<div class="table-responsive clearfix" id="menu_items_list">
			{include file="$module_templates_back_dir/ajax.menu_items.tpl"}
		</div>
			
			<div class="row lcp panel-head border-bottom">
				{lang s='Menu Settings'}</span>
			</div>
			<br>
			<div class="form-group">
				<label for="menu_size" class="col-sm-3 control-label">{lang s='Menu size'}</label>
				<div class="col-sm-9">
					<select name="menu_size" id="menu_size" class="form-control fixed-width-sm lcp formfield">
						<option value="large">{lang s='Large'}</option>
						<option value="small">{lang s='Small'}</option>
					</select>
				</div>
			</div>

			<div class="form-group" id="">
				<label for="menu_width" class="col-sm-3 control-label">{lang s='Menu width:'}<br><span style="color: #cccccc">{lang s='(only for desktop)'}</span></label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xs pull-left lcp formfield" name="menu_width" id="menu_width" placeholder="300">&nbsp;pixels
				</div>
			</div>
			<!--
			<div class="form-group">
				<label for="menu_item_style" class="col-sm-3 control-label">{lang s='Menu item style'}</label>
				<div class="col-sm-9">
					<select name="menu_item_style" id="menu_item_style" class="form-control fixed-width-lg lcp formfield">
						<option value="icon_with_circle">{lang s='Icon with circle'}</option>
						<option value="icon_without_circle">{lang s='Icon without circle'}</option>
					</select>
				</div>
			</div>
			-->
			<div class="form-group">
				<label for="menu_item_border" class="col-sm-3 control-label">{lang s='Menu item border'}</label>
				<div class="col-sm-9">
					<select name="menu_item_border" id="menu_item_border" class="form-control fixed-width-sm lcp formfield">
						<option value="none">{lang s='None'}</option>
						<option value="solid">{lang s='Solid'}</option>
						<option value="dashed">{lang s='Dashed'}</option>
					</select>
				</div>
			</div>

			<div class="form-group" id="menu_item_border_color_field">
				<label for="menu_item_border_color" class="col-sm-3 control-label">{lang s='Item border color:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-sm lcp color formfield" name="menu_item_border_color" id="menu_item_border_color" placeholder="cccccc">
				</div>
			</div>

			<div class="form-group" id="">
				<label class="col-sm-3 control-label">{lang s='Show header:'}</label>
				<div class="col-sm-9">
					<span class="switch prestashop-switch fixed-width-lg">
						<input type="radio" name="menu_show_header" id="menu_show_header_y" value="Y">
						<label class="radioCheck" for="menu_show_header_y">{lang s='Yes'}</label>
						<input type="radio" name="menu_show_header" id="menu_show_header_n" value="N">
						<label class="radioCheck" for="menu_show_header_n">{lang s='No'}</label>
						<a class="slide-button btn"></a>
					</span>
				</div>
			</div>	

			<div id="menu_header_related_fields">

			<div class="form-group" id="">
				<label class="col-sm-3 control-label">{lang s='Header text:'}</label>
				<div class="col-sm-9">
					<div class="pull-left">
					{foreach from=$languages key=key item=value}
						<input type="text" class="form-control fixed-width-xxl lcp formfield" name="menu_header_text_{$value.iso_code|escape:'quotes':'UTF-8'}" id="menu_header_text_{$value.iso_code|escape:'quotes':'UTF-8'}" style="{if $value.id_lang != '1'}display: none;{/if}" value="">
					{/foreach}
					</div>
					<div class="pull-left" style="margin: 0px 5px;">
					<select name="menu_header_text_languages" id="menu_header_text_languages" class="form-control lcp formfield">
						{foreach from=$languages key=key item=value}
							<option value="{$value.id_lang|escape:'quotes':'UTF-8'}">{$value.iso_code|escape:'quotes':'UTF-8'}</option>
						{/foreach}
					</select>
					<span id="menu_header_text_languages_ajax_load_span" style="margin: 0px 5px;"></span>
					</div>
				</div>
			</div>

			<div class="form-group" id="">
				<label class="col-sm-3 control-label">{lang s='Show close button in header:'}</label>
				<div class="col-sm-9">
					<span class="switch prestashop-switch fixed-width-lg">
						<input type="radio" name="menu_show_close_button_in_header" id="menu_show_close_button_in_header_y" value="Y">
						<label class="radioCheck" for="menu_show_close_button_in_header_y">{lang s='Yes'}</label>
						<input type="radio" name="menu_show_close_button_in_header" id="menu_show_close_button_in_header_n" value="N">
						<label class="radioCheck" for="menu_show_close_button_in_header_n">{lang s='No'}</label>
						<a class="slide-button btn"></a>
					</span>
				</div>
			</div>	

			<div class="form-group" id="">
				<label class="col-sm-3 control-label">{lang s='Close button background color:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-sm lcp color formfield" name="menu_close_button_background_color" id="menu_close_button_background_color" placeholder="cccccc">
				</div>
			</div>

			<div class="form-group" id="">
				<label class="col-sm-3 control-label">{lang s='Close button foreground color:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-sm lcp color formfield" name="menu_close_button_foreground_color" id="menu_close_button_foreground_color" placeholder="cccccc">
				</div>
			</div>

			</div>

			<div class="form-group" id="">
				<label class="col-sm-3 control-label">{lang s='Menu background color:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-sm lcp color formfield" name="menu_background_color" id="menu_background_color" placeholder="cccccc">
				</div>
			</div>

			<div class="form-group" id="">
				<label class="col-sm-3 control-label">{lang s='Item title color:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-sm lcp color formfield" name="menu_item_title_color" id="menu_item_title_color" placeholder="cccccc">
				</div>
			</div>

			<div class="form-group" id="">
				<label class="col-sm-3 control-label">{lang s='Item subtitle color:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-sm lcp color formfield" name="menu_item_subtitle_color" id="menu_item_subtitle_color" placeholder="cccccc">
				</div>
			</div>

			<div class="form-group" id="">
				<label class="col-sm-3 control-label">{lang s='Hovered item background color:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-sm lcp color formfield" name="menu_hovered_item_background_color" id="menu_hovered_item_background_color" placeholder="cccccc">
				</div>
			</div>

			<div class="form-group" id="">
				<label class="col-sm-3 control-label">{lang s='Hovered item title color:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-sm lcp color formfield" name="menu_hovered_item_title_color" id="menu_hovered_item_title_color" placeholder="cccccc">
				</div>
			</div>

			<div class="form-group" id="">
				<label class="col-sm-3 control-label">{lang s='Hovered item subtitle color:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-sm lcp color formfield" name="menu_hovered_item_subtitle_color" id="menu_hovered_item_subtitle_color" placeholder="cccccc">
				</div>
			</div>

			<div class="form-group" id="">
				<label for="menu_width" class="col-sm-3 control-label">{lang s='Shadow size:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xs pull-left lcp formfield" name="menu_shadow_size" id="menu_shadow_size" placeholder="30">&nbsp;pixels
				</div>
			</div>

			<div class="form-group" id="">
				<label for="menu_width" class="col-sm-3 control-label">{lang s='Shadow opacity:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xs pull-left lcp formfield" name="menu_shadow_opacity" id="menu_shadow_opacity" placeholder="0.2">
				</div>
			</div>
		<hr>
			<div class="row">
			<div class="col-sm-6 col-sm-offset-3">
				<a href="javascript:{}" name="save_menu_settings" id="save_menu_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save menu settings'}</a><span id="save_menu_settings_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
			</div>
		<br>

	</form>

	<div id="dialog-add-edit-menu-item" title="{lang s='Add / Edit menu item'}" style="display: none; background: white;" class="bootstrap">
		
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

	$('input[type=radio][name=menu_show_header]').on('change', function()
	{
		if ($(this).val() == 'Y')
			$('#menu_header_related_fields').show();
		else 
			$('#menu_header_related_fields').hide();
	});

	$('#menu_item_border').on('change', function()
	{
		if ($(this).val() == 'none')
			$('#menu_item_border_color_field').hide();
		else 
			$('#menu_item_border_color_field').show();
	});


	$("#save_menu_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;
		
		var menu_header_text = {}, iso_code = null;

		$('input[id^="menu_header_text"]').each(function()
		{
			iso_code = $(this).attr('id').split('_')[3];
			menu_header_text[iso_code] = $(this).val();
		});


		var params = {
			'load': 'saveSettings',
			'divs': null,
			'params':
			{
				'data': {
					'menu_size': $('#menu_size').val(),
					'menu_width': $('#menu_width').val(),
					'menu_item_style': $('#menu_item_style').val(),
					'menu_item_border': $('#menu_item_border').val(),
					'menu_item_border_color': $('#menu_item_border_color').val(),
					'menu_show_header': $('input[name=menu_show_header]:checked').val(),
					'menu_header_text': JSON.stringify(menu_header_text),
					'menu_show_close_button_in_header': $('input[name=menu_show_close_button_in_header]:checked').val(),
					'menu_close_button_background_color': $('#menu_close_button_background_color').val(),
					'menu_close_button_foreground_color': $('#menu_close_button_foreground_color').val(),
					'menu_background_color': $('#menu_background_color').val(),
					'menu_item_title_color': $('#menu_item_title_color').val(),
					'menu_item_subtitle_color': $('#menu_item_subtitle_color').val(),
					'menu_hovered_item_background_color': $('#menu_hovered_item_background_color').val(),
					'menu_hovered_item_title_color': $('#menu_hovered_item_title_color').val(),
					'menu_hovered_item_subtitle_color': $('#menu_hovered_item_subtitle_color').val(),
					'menu_shadow_size': $('#menu_shadow_size').val(),
					'menu_shadow_opacity': $('#menu_shadow_opacity').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_menu_settings_ajax_load_span',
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



	$(document).on('click', "#show_menu_item_dialog", function()
	{
		lcp.showMenuItemDialog('add');
	});


});
{/literal}
</script>