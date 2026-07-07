{assign var=template value="`$smarty.current_dir`\\`$smarty.template`"}
<div id="tabs-translations" class="tab-content" style="display: none;">
	<div class="row lcp panel-head border-bottom">
		{lang s='Translations'} <span style="color: red">({lang s='If the save is NOT made when you press the SAVE TRANSLATIONS BUTTON! Please make sure the PHP setting max_input_vars = 9999. If it not, please contact your hosting provider to change it.'})</span>
	</div>
	<br>
	<div style="line-height: 25px;" class="pull-left">{lang s='Select language:'}</div>
	<select name="translations" id="translations" class="form-control fixed-width-sm pull-left lcp formfield" style="margin: 0px 5px;">
		{foreach from=$languages key=key item=value}
			<option value="{$value.id_lang|escape:'quotes':'UTF-8'}">{$value.iso_code|escape:'quotes':'UTF-8'}</option>
		{/foreach}
	</select>
	<a href="javascript:{}" name="save_translations" id="save_translations" class="lcp button" title="Save below translations"><span class="icon-save fa fa-save"></span> {lang s='Save below translations'}</a>
	
	<div id="ajax_translations_div">
		{include file="$module_templates_back_dir/ajax.translations.tpl"}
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
	$(document).on('change', "#translations", function()
	{
		var data = {
			'iso_code': $('#translations option:selected').text(),
		};
		/*fac request ajax sa iau setarile*/
		var params = {
			'load': 'getTranslations',
			'divs': 
			{
				0: 'ajax_translations_div',
			},
			'params':
			{
				'data': data,
			},
			'preloader':
			{
				'divs':
				{
					0: 'lang_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			//var res = JSON.parse(result);
			//$("#ajax_translations_div").html(res.response['ajax.translations.tpl']);
		});
	});


 	$("#save_translations").on('click', function()
	{
		var section_file_name = [],
			section_text_from_files = [],
			language_variables = [];

		$("input[name='section_file_name[]']").each(function() {
		    section_file_name.push($(this).val());
		});
		$("input[name='section_text_from_files[]']").each(function() {
		    section_text_from_files.push($(this).val());
		});
		$("textarea[name='language_variables[]']").each(function() {
		    language_variables.push($(this).val());
		});

		var data = {
			'iso_code': $('#translations option:selected').text(),
			'section_file_name': section_file_name,
			'section_text_from_files': section_text_from_files,
			'language_variables': language_variables,
		};

		var params = {
			'load': 'saveTranslations',
			'divs': null,
			'params':
			{
				'data': data,
			},
			'preloader':
			{
				'divs':
				{
					0: 'lang_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};

		lcp.ajaxController(params, function(result)
		{
			$('#translations').trigger('change');
			var res = JSON.parse(result);
			if (res.success == true)
				alert(lcp.l('The save was succesfull!'));
			else
				alert(lcp.l('The save was not made! Please make sure the PHP setting max_input_vars = 9999. If it not, please contact your hosting provider to change it.'));
			//$("#ajax_translations_div").html(res.response['ajax.translations.tpl']);
		});
	});

});
{/literal}
</script>