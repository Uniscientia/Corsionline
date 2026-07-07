{assign var=template value="`$smarty.current_dir`\\`$smarty.template`"}
<div id="tabs-clear-database">
	<div class="lcp panel-head border-bottom">{lang s='Clear the database'}</div>
	<br>
	<div class="col-sm-6 col-sm-offset-3" style="text-align: left">
		<select name="lcp_clean_database_select" id="lcp_clean_database_select" class="form-control fixed-width-lg pull-left lcp formfield" style="margin: 0px 5px;">
			<option value="10 years">{lang s='Everything'}</option>
			<option value="1 week">{lang s='1 Week old'}</option>
			<option value="1 month">{lang s='1 Month old'}</option>
			<option value="6 months">{lang s='6 Months old'}</option>
		</select>
		<a href="javascript:{}" name="lcp_clear_database" id="lcp_clear_database" class="lcp button pull-left" title="Clear database"><span class="fa fa-database"></span> {lang s='Clear database'}</a><span id="clear_database_ajax_load_span" style="margin: 0px 5px;"></span>
		<br>
		<br>
		{lang s='This will clear the chat history and logs related to them.'}
		
	</div>
	<div class="clearfix"></div>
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

	$("#lcp_clear_database").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;
		
		var q = confirm(lcp.l("Are you sure you want to clear the database?"));
		if (q != true) 
			return false;
		
		if (lcp_employee_is_superadmin != 'Y') 
			return alert(lcp.l("Only the admin can clear the database!"));
		

		var params = {
			'load': 'clearDatabase',
			'divs': null,
			'params':
			{
				'data': {
					'from': $('#lcp_clean_database_select').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'clear_database_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			alert(lcp.l('The database was succesfully cleared!'));
		});
	});



});
{/literal}
</script>