{assign var=template value="`$smarty.current_dir`\\`$smarty.template`"}
<div id="tabs-button-settings" class="tab-content" style="display: none;">
	<div class="row lcp panel-head border-bottom">
		{lang s='Button settings'}</span>
	</div>

	<form class="form-horizontal">
		<br>

		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Button icon:'}</label>
			<div class="col-sm-9">
				<div style="height: 400px; overflow-y: scroll;">
				<table border="0" width="100%">
					<tr>
					{foreach name=button_icons from=$button_icons key=key item=icon}
						<td id="button_icon_{$key}" data-icon="{$icon.ext|substr:0:-4}" class="lcp button_icons">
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
			<label class="col-sm-3 control-label">{lang s='Button color:'}</label>
			<div class="col-sm-9">
				<input type="text" class="form-control fixed-width-sm lcp color formfield" name="button_color" id="button_color" placeholder="cccccc">
			</div>
		</div>

		<div class="form-group">
			<label for="button_size" class="col-sm-3 control-label">{lang s='Button size'}</label>
			<div class="col-sm-9">
				<select name="button_size" id="button_size" class="form-control fixed-width-sm lcp formfield">
					<option value="large">{lang s='Large'}</option>
					<option value="medium">{lang s='Medium'}</option>
					<option value="small">{lang s='Small'}</option>
				</select>
			</div>
		</div>

		<div class="form-group" id="">
			<label for="button_orientation" class="col-sm-3 control-label">{lang s='Button orientation:'}</label>
			<div class="col-sm-9">
				<select name="button_orientation" id="button_orientation" class="form-control fixed-width-lg lcp formfield">
					<option value="right">{lang s='Right'}</option>
					<option value="left">{lang s='Left'}</option>
				</select>
				<p class="help-block">{lang s='The position of the chat box related to the browser window.'}</p>
			</div>
		</div>

		<div class="form-group" id="">
			<label for="button_offset_x" class="col-sm-3 control-label">{lang s='Offset X axis:'}</label>
			<div class="col-sm-9">
				<input type="text" class="form-control fixed-width-xs pull-left lcp formfield" name="button_offset_x" id="button_offset_x" placeholder="50">&nbsp;pixels
				<br><br><p class="help-block" style="margin: 0px; padding: 0px;">{lang s='The chat box distance in pixels from the left or right side of the browser window.'}</p>
			</div>
		</div>

		<div class="form-group" id="">
			<label for="button_offset_y" class="col-sm-3 control-label">{lang s='Offset Y axis:'}</label>
			<div class="col-sm-9">
				<input type="text" class="form-control fixed-width-xs pull-left lcp formfield" name="button_offset_y" id="button_offset_y" placeholder="50">&nbsp;pixels
				<br><br><p class="help-block" style="margin: 0px; padding: 0px;">{lang s='The chat box distance in pixels from the bottom of the browser window.'}</p>
			</div>
		</div>

		<div class="form-group" id="">
			<label for="button_pulsate_speed" class="col-sm-3 control-label">{lang s='Pulsate speed:'}</label>
			<div class="col-sm-9">
				<input type="text" class="form-control fixed-width-xs pull-left lcp formfield" name="button_pulsate_speed" id="button_pulsate_speed" placeholder="2">&nbsp;seconds
				<br><br><p class="help-block" style="margin: 0px; padding: 0px;">{lang s='For the animation of the button. 0 means disabled'}</p>
			</div>
		</div>
		<!--
		<div class="form-group" id="">
			<label for="button_icon_slide_speed" class="col-sm-3 control-label">{lang s='Icon slide speed:'}</label>
			<div class="col-sm-9">
				<input type="text" class="form-control fixed-width-xs pull-left lcp formfield" name="button_icon_slide_speed" id="button_icon_slide_speed" placeholder="0.8">&nbsp;seconds
				<br><br><p class="help-block" style="margin: 0px; padding: 0px;">{lang s='For the sliding icons inside the button. 0 means disabled'}</p>
			</div>
		</div>
		-->
		<div class="form-group" id="">
			<label class="col-sm-3 control-label">{lang s='Enable button drag:'}</label>
			<div class="col-sm-9">
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="button_enable_drag" id="button_enable_drag_y" value="Y">
					<label class="radioCheck" for="button_enable_drag_y">{lang s='Yes'}</label>
					<input type="radio" name="button_enable_drag" id="button_enable_drag_n" value="N">
					<label class="radioCheck" for="button_enable_drag_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
			</div>
		</div>	

		<hr>
			<div class="row">
			<div class="col-sm-6 col-sm-offset-3">
				<a href="javascript:{}" name="save_button_settings" id="save_button_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_button_settings_ajax_load_span" style="margin: 0px 5px;"></span>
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


	$("#save_button_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;
		
		//console.log($('td[id^="button_icon"].selected').data('icon')+'.svg');

		var params = {
			'load': 'saveSettings',
			'divs': null,
			'params':
			{
				'data': {
					'button_icon': $('td[id^="button_icon"].selected').data('icon')+'.svg',
					'button_color': $('#button_color').val(),
					'button_size': $('#button_size').val(),
					'button_orientation': $('#button_orientation').val(),
					'button_offset_x': $('#button_offset_x').val(),
					'button_offset_y': $('#button_offset_y').val(),
					'button_pulsate_speed': $('#button_pulsate_speed').val(),
					//'button_icon_slide_speed': $('#button_icon_slide_speed').val(),
					'button_enable_drag': $('input[name=button_enable_drag]:checked').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_button_settings_ajax_load_span',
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



	$('td[id^="button_icon"]').on('click', function()
	{
		var icon = $(this).data('icon');
		$('td[id^="button_icon"]').each(function( el ) {  $(this).attr('style', "background-color: #ffffff"); $(this).removeClass('selected'); });
		$(this).attr('style', "background-color: #e6e6e6");
		$(this).addClass('selected');

		var color = $(this).find('path').attr('fill').substr(1).toUpperCase();

		$('#button_color').val( color ).trigger('focus').trigger('blur').trigger('change');

	});



});
{/literal}
</script>