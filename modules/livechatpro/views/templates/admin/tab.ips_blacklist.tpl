{assign var=template value="`$smarty.current_dir`\\`$smarty.template`"}
<div id="tabs-ips-blacklist" class="tab-content" style="display: none;">
<div class="row lcp panel-head border-bottom">
		{lang s='IPs blacklist'}
	</div>
	<br>
	
	<form class="form-horizontal">

	
	<div class="form-group">
			<label for="list_of_ips" class="col-sm-3 control-label">{lang s='List of ips:'}</label>
			<div class="col-sm-9">
				<textarea class="form-control fixed-width-xxl lcp formfield" rows="15" name="list_of_ips" id="list_of_ips" placeholder="188.x.x.x">{$blacklisted_ips|escape:'quotes':'UTF-8'}</textarea>
				<p class="help-block">{lang s='You must enter each IP per new line.'}</p>
			</div>
		</div>
		
		<hr>

		<div class="row">
		<div class="col-sm-6 col-sm-offset-3">
			<a href="javascript:{}" name="save_ips_blacklist" id="save_ips_blacklist" style="display: inline-block;" class="lcp button" title="Save above list"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above list'}</a><span id="save_ips_blacklist_ajax_load_span" style="margin: 0px 5px;"></span>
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
 	$("#save_ips_blacklist").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;
		
		var params = {
			'load': 'saveIpsBlacklist',
			'divs': null,
			'params':
			{
				'data': {
					'list_of_ips': $('#list_of_ips').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_ips_blacklist_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			alert(lcp.l('The list was succesfully updated!'));
		});
	});








});
{/literal}
</script>