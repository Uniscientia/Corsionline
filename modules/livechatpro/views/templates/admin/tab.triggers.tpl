{assign var=template value="`$smarty.current_dir`\\`$smarty.template`"}
<div id="tabs-triggers" class="" style="display: none;">

<div class="row">
	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 lcp border-right">
		<div class="lcp panel-head border-bottom" style="color: red;">{lang s='Triggers are actions that are triggered after the page is loaded, you can setup the chat to open a popup with a message or with a chat invitation after a certain time a visitor is on the site.'}</div>		
	</div>
</div>
<br>
<div class="row">

	<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 lcp border-right">
	
		<div class="lcp panel-head border-bottom">{lang s='Add trigger'}</div>
		<br>

			
			<div class="form-group">
				<label for="lcp_trigger_type" class="col-sm-3 control-label">{lang s='Type'}</label>
				<div class="col-sm-9">
					<select name="lcp_trigger_type" id="lcp_trigger_type" class="form-control fixed-width-xxl lcp formfield">
						<!-- <option value="BPN">{lang s='Basic - Page notification'}</option> -->
						<option value="BCI">{lang s='Basic - Chat Invitation'}</option>
					</select>
				</div>
			</div>
			
			<div class="form-group">
				<label for="lcp_trigger_name" class="col-sm-3 control-label">{lang s='Trigger Name'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl lcp formfield" name="lcp_trigger_name" id="lcp_trigger_name" placeholder="{lang s='Enter trigger name'}">
				</div>
			</div>

			<div class="form-group">
				<label for="lcp_trigger_delay" class="col-sm-3 control-label">{lang s='Delay'}</label>
				<div class="col-sm-9">
					<select name="lcp_trigger_delay" id="lcp_trigger_delay" class="form-control fixed-width-xxl lcp formfield">
						<option value="no">{lang s='No Delay'}</option>
						<option value="10_seconds">{lang s='10 seconds'}</option>
						<option value="20_seconds">{lang s='20 seconds'}</option>
						<option value="30_seconds">{lang s='30 seconds'}</option>
						<option value="45_seconds">{lang s='45 seconds'}</option>
						<option value="1_minute">{lang s='1 minute'}</option>
						<option value="2_minutes">{lang s='2 minutes'}</option>
						<option value="3_minutes">{lang s='3 minutes'}</option>
						<option value="4_minutes">{lang s='4 minutes'}</option>
						<option value="5_minutes">{lang s='5 minutes'}</option>
						<option value="10_minutes">{lang s='10 minutes'}</option>
						<option value="15_minutes">{lang s='15 minutes'}</option>
						<option value="20_minutes">{lang s='20 minutes'}</option>
						<option value="30_minutes">{lang s='30 minutes'}</option>
						<option value="1_hour">{lang s='1 hour'}</option>
					</select>
				</div>
			</div>
			
			<div class="form-group">
				<label for="lcp_trigger_visitor_page_url" class="col-sm-3 control-label">{lang s='Visitor Page URL (contains)'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl lcp formfield" name="lcp_trigger_visitor_page_url" id="lcp_trigger_visitor_page_url" placeholder="{lang s='Enter page URL'}">
				</div>
			</div>
			
			<div class="form-group">
				<label for="lcp_trigger_staff_name" class="col-sm-3 control-label">{lang s='Staff Name'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl lcp formfield" name="lcp_trigger_staff_name" id="lcp_trigger_staff_name" placeholder="{lang s='Enter staff name'}">
				</div>
			</div>
			
			<div class="form-group">
				<label for="lcp_trigger_message" class="col-sm-3 control-label">{lang s='Trigger Message'}</label>
				<div class="col-sm-9">
					<textarea class="form-control fixed-width-xxl lcp formfield" rows="3" name="lcp_trigger_message" id="lcp_trigger_message" placeholder="{lang s='Enter trigger message'}"></textarea>
				</div>
			</div>


			<div class="form-group">
				<label for="lcp_trigger_status" class="col-sm-3 control-label">{lang s='Status'}</label>
				<div class="col-sm-9">
					<select name="lcp_trigger_status" id="lcp_trigger_status" class="form-control fixed-width-md lcp formfield">
						<option value="Enabled">{lang s='Enabled'}</option>
						<option value="Disabled">{lang s='Disabled'}</option>
					</select>
				</div>
			</div>

			<div class="col-sm-6 col-sm-offset-3">
				<a href="javascript:{}" name="lcp_add_trigger" id="lcp_add_trigger" class="lcp button" title="{lang s='Add trigger'}"><span class="fa fa-bolt"></span> {lang s='Add trigger'}</a><span id="add_trigger_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
			
	
		<br><br>
	</div>
	
	<div class="col-xs-8 col-sm-8 col-md-8 col-lg-8">
		<div class="lcp panel-head border-bottom">{lang s='Triggers'}</div>
		<br>
		<table id="triggers_grid" class="lcp display compact radius5" cellspacing="0" width="100%" style="border: 1px solid #dddddd;">
		<thead>
			<tr>
				<th align="left">{lang s='Type'}</th>
				<th align="left">{lang s='Trigger Name'}</th>
				<th align="left">{lang s='Delay'}</th>
				<th align="left">{lang s='Visitor page URL'}</th>
				<th align="left">{lang s='Staff Name'}</th>
				<th align="left">{lang s='Trigger Message'}</th>
				<th align="left">{lang s='Status'}</th>
			</tr>
		</thead>
		<tfoot>
		<tr>
			<th align="left">{lang s='Type'}</th>
			<th align="left">{lang s='Trigger Name'}</th>
			<th align="left">{lang s='Delay'}</th>
			<th align="left">{lang s='Visitor page URL'}</th>
			<th align="left">{lang s='Staff Name'}</th>
			<th align="left">{lang s='Trigger Message'}</th>
			<th align="left">{lang s='Status'}</th>
		</tr>
		</tfoot>
	</table>
	</div>
		
		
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
	$(document).on('click', "#lcp_add_trigger", function()
	{
		var data = {
			'type': $('#lcp_trigger_type').val(),
			'name': $('#lcp_trigger_name').val(),
			'delay': $('#lcp_trigger_delay').val(),
			'visitor_page_url_contains': $('#lcp_trigger_visitor_page_url').val(),
			'staff_name': $('#lcp_trigger_staff_name').val(),
			'trigger_message': $('#lcp_trigger_message').val(),
			'status': $('#lcp_trigger_status').val(),
		};
		var params = {
			'load': 'addTrigger',
			'divs': null,
			'params':
			{
				'data': data,
			},
			'preloader':
			{
				'divs':
				{
					0: 'add_trigger_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			triggers_datatable.api().ajax.reload();
		});
	});
	
		var lcp_languages_datatables = new Array; $.each(lcp_languages, function( key, value ) {lcp_languages_datatables[key] = {'label': value['iso_code'], 'value': value['iso_code']};});
	
		var triggers_table = lcp_db_prefix + lcp_module_name + '_triggers';

		var triggers_editor = new $.fn.dataTable.Editor(
		{
			//ajax: lcp_grid_path + 'triggers',
			ajax:
			{
				url: lcp_grid_path + 'triggers',
				type: 'POST',
			},
			table: "#triggers_grid",
			fields: [
			{
				label: lcp.l('Type:'),
				name: triggers_table + ".type",
				type: "select",
				options: [
				/*{
					label: lcp.l('Basic - Page notification'),
					value: "BPN"
				},*/
				{
					label: lcp.l('Basic - Chat Invitation'),
					value: "BCI"
				}, ]
			},
			{
				label: lcp.l('Name:'),
				name: triggers_table + ".name",
			},
			{
				label: lcp.l('Delay:'),
				name: triggers_table + ".delay",
				type: "select",
				options: [
				{
					label: lcp.l('No Delay'),
					value: "no"
				},
				{
					label: lcp.l('10 seconds'),
					value: "10_seconds"
				},
				{
					label: lcp.l('20 seconds'),
					value: "20_seconds"
				},
				{
					label: lcp.l('30 seconds'),
					value: "30_seconds"
				},
				{
					label: lcp.l('45 seconds'),
					value: "45_seconds"
				},
				{
					label: lcp.l('1 minute'),
					value: "1_minute"
				},
				{
					label: lcp.l('2 minutes'),
					value: "2_minutes"
				},
				{
					label: lcp.l('3 minutes'),
					value: "3_minutes"
				},
				{
					label: lcp.l('4 minutes'),
					value: "4_minutes"
				},
				{
					label: lcp.l('5 minutes'),
					value: "5_minutes"
				},
				{
					label: lcp.l('10 minutes'),
					value: "10_minutes"
				},
				{
					label: lcp.l('15 minutes'),
					value: "15_minutes"
				},
				{
					label: lcp.l('20 minutes'),
					value: "20_minutes"
				},
				{
					label: lcp.l('30 minutes'),
					value: "30_minutes"
				},
				{
					label: lcp.l('1 hour'),
					value: "1_hour"
				},
				]
			},
			{
				label: lcp.l('Visitor page URL:'),
				name: triggers_table + ".visitor_page_url_contains",
			},
			{
				label: lcp.l('Staff Name:'),
				name: triggers_table + ".staff_name",
			},
			{
				label: lcp.l('Trigger Message:'),
				name: triggers_table + ".trigger_message",
			},
			{
				label: lcp.l('Status:'),
				name: triggers_table + ".status",
				type: "select",
				options: [
				{
					label: lcp.l('Enabled'),
					value: "Enabled"
				},
				{
					label: lcp.l('Disabled'),
					value: "Disabled"
				}, ]
			}],
			i18n: {
            edit: {
                button: lcp.l('Edit'),
                title:  lcp.l('Edit entry'),
                submit: lcp.l('Update')
            },
            remove: {
                button: lcp.l('Delete'),
                title:  lcp.l('Delete'),
                submit: lcp.l('Delete'),
                confirm: {
                    _: lcp.l('Are you sure you want to delete')+" %d "+lcp.l('entries?'),
                    1: lcp.l('Are sure you want to delete this entry?')
                }
            },
            error: {
                system: lcp.l('An error has occured, please contact the system administrator')
            },
            datetime: {
                previous: lcp.l('Previous'),
                next:     lcp.l('Next'),
                //months:   [ 'Janvier', 'F�vrier', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Ao�t', 'Septembre', 'Octobre', 'Novembre', 'D�cembre' ],
                //weekdays: [ 'Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam' ]
            }
        }
		});

		var triggers_editor_edit_button = {
			extend: "edit",
			editor: triggers_editor
		};
		var triggers_editor_remove_button = {
			extend: "remove",
			editor: triggers_editor
		};
		var triggers_editor_buttons = [];
		if (lcp_employee_is_superadmin == 'Y')
		{
			triggers_editor_buttons.push(triggers_editor_edit_button);
			triggers_editor_buttons.push(triggers_editor_remove_button);
		}

		var triggers_datatable = $('#triggers_grid').dataTable(
		{
			dom: 'Bfrtip',
			//"processing": true,
			//"serverSide": true,
			"pageLength": 50,
			"autoWidth": false,
			"language": {
                "url": lcp_module_url+"libraries/datatables/translations/"+lcp_iso_code+".txt"
            },
			ajax:
			{
				url: lcp_grid_path + 'triggers',
				type: 'POST',
			},
			columns: [
			{
				data: triggers_table + ".type",
				className: "dt-body-center",
				render: function(data, type, row, meta)
				{
					return (data == 'BPN') ? lcp.l('Basic - Page notification') : lcp.l('Basic - Chat Invitation');
				}
			},
			{
				data: triggers_table + ".name",
			},
			{
				data: triggers_table + ".delay",
				className: "dt-body-center",
				render: function(data, type, row, meta)
				{
					if (data == 'no') return lcp.l('No Delay');
					else if (data == '10_seconds') return lcp.l('10 seconds');
					else if (data == '20_seconds') return lcp.l('20 seconds');
					else if (data == '30_seconds') return lcp.l('30 seconds');
					else if (data == '45_seconds') return lcp.l('45 seconds');
					else if (data == '1_minute') return lcp.l('1 minute');
					else if (data == '2_minutes') return lcp.l('2 minutes');
					else if (data == '3_minutes') return lcp.l('3 minutes');
					else if (data == '4_minutes') return lcp.l('4 minutes');
					else if (data == '5_minutes') return lcp.l('5 minutes');
					else if (data == '10_minutes') return lcp.l('10 minutes');
					else if (data == '15_minutes') return lcp.l('15 minutes');
					else if (data == '20_minutes') return lcp.l('20 minutes');
					else if (data == '30_minutes') return lcp.l('30 minutes');
					else if (data == '1_hour') return lcp.l('1 hour');
				}
			},
			{
				data: triggers_table + ".visitor_page_url_contains",
			},
			{
				data: triggers_table + ".staff_name",
			},
			{
				data: triggers_table + ".trigger_message",
			},
			{
				data: triggers_table + ".status",
			}, ],
			select: true,
			buttons: triggers_editor_buttons,
		});
	
		
	

});
{/literal}
</script>